<?php

header('Content-Type: application/json');

$url = "https://iss-mimic.github.io/Mimic/";
$html = file_get_contents($url);

if ($html === false) {
    echo json_encode(['error' => 'Failed to fetch data']);
    exit;
}

libxml_use_internal_errors(true);

$dom = new DOMDocument();
$dom->loadHTML($html);

$element = $dom->getElementById('NODE3000005');

if (!$element) {
    echo json_encode(['error' => 'NODE3000005 not found']);
    exit;
}

$value = trim($element->textContent);
$value = (int)$value;

echo json_encode([
    'percentage' => $value
]);