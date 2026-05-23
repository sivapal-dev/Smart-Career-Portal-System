<?php
function search_files($dir, $pattern) {
    $results = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getPathname());
            if (stripos($content, $pattern) !== false) {
                $results[] = $file->getPathname();
            }
        }
    }
    return $results;
}

$dir = dirname(__DIR__);
echo "=== Search for 'resume_details' ===\n";
$res1 = search_files($dir, 'resume_details');
foreach ($res1 as $f) {
    echo $f . "\n";
}

echo "\n=== Search for 'candidate_applications' ===\n";
$res2 = search_files($dir, 'candidate_applications');
foreach ($res2 as $f) {
    echo $f . "\n";
}
?>
