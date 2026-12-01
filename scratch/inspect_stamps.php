<?php
// Inspect root stamp.png and assets/stamp.png and assets/1.png
foreach (['stamp.png', 'assets/stamp.png', 'assets/1.png', 'assets/stamp_hd.png'] as $relPath) {
    $path = __DIR__ . '/../' . $relPath;
    if (!file_exists($path)) continue;
    $info = getimagesize($path);
    echo "$relPath: " . $info[0] . "x" . $info[1] . ", size: " . filesize($path) . " bytes\n";
}
