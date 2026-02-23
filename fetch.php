<?php

header('Content-Type: application/json');

$url = "https://iss-mimic.github.io/Mimic/";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$html = curl_exec($ch);
curl_close($ch);

if (!$html) {
    echo json_encode(['error' => 'Failed to fetch page']);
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


$value = shell_exec("node " . __DIR__ . "/scraper/scraper.js");

echo json_encode([
    "percentage" => (int) $value
]);