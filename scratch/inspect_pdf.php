<?php
$pdfContent = file_get_contents(__DIR__ . '/test_proposal.pdf');
preg_match_all('/\/Type\s*\/Page\b/', $pdfContent, $matches);
echo "Total pages in test_proposal.pdf: " . count($matches[0]) . "\n";
