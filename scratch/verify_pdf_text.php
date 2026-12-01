<?php
$pdf_content = file_get_contents(__DIR__ . '/test_proposal.pdf');
preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $pdf_content, $matches);

$all_decompressed = '';
foreach ($matches[1] as $stream) {
    $decompressed = @gzuncompress($stream);
    if ($decompressed !== false) {
        $all_decompressed .= $decompressed . "\n";
    }
}

if (strpos($all_decompressed, 'QUALITY ASSURANCE') !== false) {
    echo "SUCCESS: Found 'QUALITY ASSURANCE' in decompressed PDF stream!\n";
} else {
    echo "FAILED: 'QUALITY ASSURANCE' not found.\n";
}

if (strpos($all_decompressed, 'Standard Engineering') !== false) {
    echo "SUCCESS: Found 'Standard Engineering' in decompressed PDF stream!\n";
} else {
    echo "FAILED: 'Standard Engineering' not found.\n";
}

if (strpos($all_decompressed, 'Net Metering Coordination') !== false) {
    echo "SUCCESS: Found 'Net Metering Coordination' in decompressed PDF stream!\n";
} else {
    echo "FAILED: 'Net Metering Coordination' not found.\n";
}
