<?php

header('Content-Type: application/json');

$url = "https://iss-mimic.github.io/Mimic/";

$html = file_get_contents($url);

if ($html === false) {
    echo json_encode(['error' => 'Failed to fetch data']);
    exit;
}

// Extract NODE3000005 value
preg_match('/NODE3000005[^0-9]*([0-9]+)/', $html, $matches);

if (!isset($matches[1])) {
    echo json_encode(['error' => 'Value not found']);
    exit;
}

$value = (int)$matches[1];

echo json_encode([
    'percentage' => $value
]);