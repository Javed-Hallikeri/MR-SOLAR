<?php
foreach (glob(__DIR__ . '/../assets/*.*') as $f) {
    $info = getimagesize($f);
    echo basename($f) . ": " . ($info ? $info[0] . "x" . $info[1] . " (" . $info['mime'] . ")" : "unknown") . "\n";
}
