<?php
// Check if 1.png or mr.png or any other image contains blue circular stamp or if stamp image exists in assets
$files = glob(__DIR__ . '/../assets/*.png');
foreach ($files as $f) {
    echo "File: " . basename($f) . ", Size: " . filesize($f) . " bytes\n";
}
