<?php
// Check color distribution of assets/mr.png and assets/1.png
foreach (['mr.png', '1.png', 'sign.png'] as $fname) {
    $path = __DIR__ . '/../assets/' . $fname;
    if (!file_exists($path)) continue;
    $im = imagecreatefrompng($path);
    if (!$im) continue;
    
    $w = imagesx($im);
    $h = imagesy($im);
    $blueCount = 0;
    $totalSample = 0;
    
    for ($x = 0; $x < $w; $x += 10) {
        for ($y = 0; $y < $h; $y += 10) {
            $rgb = imagecolorat($im, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            $alpha = ($rgb >> 24) & 0x7F;
            if ($alpha < 100) {
                $totalSample++;
                if ($b > $r + 30 && $b > $g + 20) {
                    $blueCount++;
                }
            }
        }
    }
    echo "$fname ($w x $h): total sampled pixels = $totalSample, blue pixels = $blueCount (" . round(($blueCount/max(1,$totalSample))*100, 1) . "%)\n";
}
