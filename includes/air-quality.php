<?php
/**
 * Informasi kualitas udara (PM2.5) BMKG untuk wilayah Kalimantan Barat.
 * Sumber resmi: https://www.bmkg.go.id/kualitas-udara/pm25
 * Cache lokal 30 menit untuk mengurangi permintaan ke server BMKG.
 */

function getKalbarAirQualityStations(): array {
    return [
        ['file' => 'pm25_spd.json',  'slug' => 'pm25_spd',  'name' => 'Supadio',  'area' => 'Kubu Raya'],
        ['file' => 'pm25_ptn2.json', 'slug' => 'pm25_ptn2', 'name' => 'Mempawah', 'area' => 'Mempawah'],
        ['file' => 'pm25_stg.json',  'slug' => 'pm25_stg',  'name' => 'Sintang',  'area' => 'Sintang'],
    ];
}

/** Warna kategori ISPU mengikuti ambang resmi BMKG. */
function airQualityCategoryColor(string $category): string {
    switch (strtolower(trim($category))) {
        case 'baik': return '#007b00';
        case 'sedang': return '#0133cc';
        case 'tidak sehat': return '#f0b100';
        case 'sangat tidak sehat': return '#ff0000';
        case 'berbahaya': return '#0f172a';
        default: return '#64748b';
    }
}

/** Pengambilan HTTP sederhana dengan cURL dan cadangan stream. */
function airQualityRequest(string $url, array $extraHeaders = []): ?string {
    $headers = array_merge([
        'Accept: application/json, text/plain, */*',
        'Referer: https://www.bmkg.go.id/kualitas-udara/pm25',
    ], $extraHeaders);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $body = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($body !== false && $status >= 200 && $status < 300) ? (string)$body : null;
    }

    $context = stream_context_create(['http' => [
        'timeout' => 10,
        'header' => implode("\r\n", $headers),
        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/124.0.0.0 Safari/537.36',
    ]]);
    $body = @file_get_contents($url, false, $context);
    return $body !== false ? (string)$body : null;
}

/**
 * Mengambil daftar PM2.5 seluruh stasiun BMKG.
 * Halaman BMKG memuat token sesi di payload Nuxt yang wajib dikirim sebagai X-API-KEY.
 */
function airQualityFetchList(): array {
    $base = 'https://www.bmkg.go.id';
    $page = airQualityRequest($base . '/kualitas-udara/pm25');
    if (!$page) return [];
    if (!preg_match('/"([A-Za-z0-9]{8}\.[A-Za-z0-9_\-]{30,}\.[A-Za-z0-9_\-]{20,})"/', $page, $match)) return [];

    $json = airQualityRequest($base . '/api/kualitas-udara/pm25', ['X-API-KEY: ' . $match[1]]);
    if (!$json) return [];

    $decoded = json_decode($json, true);
    if (!is_array($decoded)) return [];

    $map = [];
    foreach ($decoded as $item) {
        if (is_array($item) && !empty($item['nama_file'])) {
            $map[(string)$item['nama_file']] = $item;
        }
    }
    return $map;
}

/** Susun data sesuai urutan stasiun yang ditampilkan. */
function airQualityNormalize(array $map, array $stations): array {
    $result = [];
    foreach ($stations as $station) {
        $row = $map[$station['file']] ?? null;
        $value = (is_array($row) && isset($row['PM25']) && $row['PM25'] !== null) ? (float)$row['PM25'] : null;
        $category = is_array($row) ? trim((string)($row['KONDISI'] ?? '')) : '';
        $hour = (is_array($row) && isset($row['JAM'])) ? (int)$row['JAM'] : null;

        $result[] = [
            'name' => $station['name'],
            'area' => $station['area'],
            'value' => $value,
            'category' => $category !== '' ? $category : null,
            'hour' => $hour,
            'color' => $category !== '' ? airQualityCategoryColor($category) : '#64748b',
            'url' => 'https://www.bmkg.go.id/kualitas-udara/pm25/' . $station['slug'],
        ];
    }
    return $result;
}

function getKalbarAirQuality(): array {
    $stations = getKalbarAirQualityStations();
    $cacheDir = dirname(__DIR__) . '/cache';
    $cacheFile = $cacheDir . '/air-quality-kalbar.json';
    $cacheTtl = 1800;

    $cached = null;
    if (is_file($cacheFile)) {
        $decoded = json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($decoded) && isset($decoded['saved_at'], $decoded['stations']) && is_array($decoded['stations'])) {
            $cached = $decoded;
            if (time() - (int)$decoded['saved_at'] < $cacheTtl) {
                return airQualityNormalize($decoded['stations'], $stations);
            }
        }
    }

    $fresh = airQualityFetchList();
    if ($fresh) {
        if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
        if (is_dir($cacheDir) && is_writable($cacheDir)) {
            @file_put_contents($cacheFile, json_encode(['saved_at' => time(), 'stations' => $fresh], JSON_UNESCAPED_UNICODE), LOCK_EX);
        }
        return airQualityNormalize($fresh, $stations);
    }

    // Jika pengambilan gagal, gunakan data cache lama bila ada.
    if ($cached) return airQualityNormalize($cached['stations'], $stations);
    return airQualityNormalize([], $stations);
}
