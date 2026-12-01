<?php
$rootStamp = __DIR__ . '/../stamp.png';
if (file_exists($rootStamp)) {
    $info = getimagesize($rootStamp);
    echo "Root stamp.png: " . $info[0] . "x" . $info[1] . " (" . filesize($rootStamp) . " bytes)\n";
} else {
    echo "Root stamp.png does not exist\n";
}

$assetsStamp = __DIR__ . '/../assets/stamp.png';
if (file_exists($assetsStamp)) {
    $info = getimagesize($assetsStamp);
    echo "Assets stamp.png: " . $info[0] . "x" . $info[1] . " (" . filesize($assetsStamp) . " bytes)\n";
}
