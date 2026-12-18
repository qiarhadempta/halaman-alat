<?php
require_once __DIR__ . '/weather-data.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

$action = (string)($_GET['action'] ?? '');
$response = null;
$status = 200;

if ($action === 'regencies') {
    $response = ['items' => getKalbarRegencies()];
} elseif ($action === 'districts') {
    $regencyCode = (string)($_GET['regency'] ?? '');
    $items = getKalbarDistricts($regencyCode);
    if ($items) {
        $response = ['items' => $items];
    } else {
        $status = 404;
        $response = ['error' => 'Daftar kecamatan belum tersedia.'];
    }
} elseif ($action === 'forecast') {
    $districtCode = (string)($_GET['district'] ?? '');
    $forecast = getKalbarDistrictForecast($districtCode);
    if ($forecast) {
        $response = $forecast;
    } else {
        $status = 502;
        $response = ['error' => 'Prakiraan untuk kecamatan ini sedang tidak tersedia. Silakan coba kembali.'];
    }
} else {
    $status = 400;
    $response = ['error' => 'Permintaan cuaca tidak valid.'];
}

http_response_code($status);
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
