<?php
$zip = new ZipArchive();
if ($zip->open(__DIR__ . '/../demo.docx') === TRUE) {
    $docXml = $zip->getFromName('word/document.xml');
    echo "document.xml length: " . strlen($docXml) . "\n";
    echo "First 500 chars:\n" . substr($docXml, 0, 500) . "\n";
    $zip->close();
}
