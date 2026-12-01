<?php
$zip = new ZipArchive();
if ($zip->open(__DIR__ . '/../demo.docx') === TRUE) {
    echo "Files in demo.docx:\n";
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        if (strpos($name, 'word/') === 0 || strpos($name, 'document.xml') !== false) {
            echo " - $name\n";
        }
    }
    $zip->close();
} else {
    echo "Failed to open demo.docx\n";
}
