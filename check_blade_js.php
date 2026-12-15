<?php

$root = __DIR__;
$files = [];
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root.DIRECTORY_SEPARATOR.'resources'.DIRECTORY_SEPARATOR.'views')
);

foreach ($iterator as $file) {
    if ($file->isFile() && str_ends_with($file->getFilename(), '.blade.php')) {
        $files[] = $file->getPathname();
    }
}

sort($files);
$failed = [];
$tmpDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'crave-blade-js-'.getmypid();
mkdir($tmpDir, 0777, true);

foreach ($files as $file) {
    $source = file_get_contents($file);
    preg_match_all('/<script\b[^>]*>(.*?)<\/script>/is', $source, $matches, PREG_OFFSET_CAPTURE);

    foreach ($matches[1] as $index => [$script, $offset]) {
        $script = preg_replace('/\{\{!!.*?\{!!|\{\{!!.*?\!!\}\}/s', 'null', $script);
        $script = preg_replace('/\{\{.*?\}\}/s', 'null', $script);
        $script = preg_replace('/\@json\((?:[^()]|\([^)]*\))*\)/', 'null', $script);
        $script = preg_replace('/\{!!.*?!!\}/s', 'null', $script);

        $line = substr_count(substr($source, 0, $offset), "\n") + 1;
        $tmpFile = $tmpDir.DIRECTORY_SEPARATOR.basename($file, '.blade.php').'-'.($index + 1).'.js';
        file_put_contents($tmpFile, $script);

        exec('node --check '.escapeshellarg($tmpFile).' 2>&1', $output, $exitCode);
        if ($exitCode !== 0) {
            $failed[] = [
                'file' => str_replace($root.DIRECTORY_SEPARATOR, '', $file),
                'line' => $line,
                'message' => implode("\n", $output),
            ];
        }
        $output = [];
    }
}

foreach (glob($tmpDir.DIRECTORY_SEPARATOR.'*') as $tmpFile) {
    unlink($tmpFile);
}
rmdir($tmpDir);

if ($failed !== []) {
    foreach ($failed as $item) {
        fwrite(STDERR, "{$item['file']}: inline script near source line {$item['line']}\n{$item['message']}\n");
    }
    exit(1);
}

echo "No Blade inline JavaScript syntax errors found.\n";
