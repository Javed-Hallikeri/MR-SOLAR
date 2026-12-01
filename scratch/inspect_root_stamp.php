<?php
// Script to inspect pixels of root stamp.png vs assets/1.png
$imRoot = imagecreatefrompng(__DIR__ . '/../stamp.png');
$w = imagesx($imRoot);
$h = imagesy($imRoot);
echo "Root stamp.png dimensions: {$w}x{$h}\n";

// Let's check non-transparent bounding box
$minX = $w; $maxX = 0; $minY = $h; $maxY = 0;
for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgb = imagecolorat($imRoot, $x, $y);
        $alpha = ($rgb >> 24) & 0x7F;
        if ($alpha < 120) {
            if ($x < $minX) $minX = $x;
            if ($x > $maxX) $maxX = $x;
            if ($y < $minY) $minY = $y;
            if ($y > $maxY) $maxY = $y;
        }
    }
}
echo "Content Bounding Box: X=[$minX, $maxX], Y=[$minY, $maxY], Width=" . ($maxX-$minX+1) . ", Height=" . ($maxY-$minY+1) . "\n";
