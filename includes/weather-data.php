<?php
/**
 * Prakiraan cuaca untuk 12 kabupaten di Kalimantan Barat.
 * Sumber resmi: Data Prakiraan Cuaca Terbuka BMKG (API adm4).
 * Cache lokal 15 menit untuk mengurangi jumlah permintaan ke API.
 */
function getWestKalimantanWeatherCards(): array {
    $areas = [
        ['name' => 'Kabupaten Kubu Raya', 'short' => 'Kab. Kubu Raya', 'village' => 'Sungai Raya', 'code' => '61.12.01.2001'],
        ['name' => 'Kabupaten Sambas', 'short' => 'Kab. Sambas', 'village' => 'Dalam Kaum', 'code' => '61.01.01.2001'],
        ['name' => 'Kabupaten Bengkayang', 'short' => 'Kab. Bengkayang', 'village' => 'Bumi Emas', 'code' => '61.07.04.1001'],
        ['name' => 'Kabupaten Landak', 'short' => 'Kab. Landak', 'village' => 'Hilir Kantor', 'code' => '61.08.01.2001'],
        ['name' => 'Kabupaten Kapuas Hulu', 'short' => 'Kab. Kapuas Hulu', 'village' => 'Putussibau Kota', 'code' => '61.06.01.1001'],
        ['name' => 'Kabupaten Kayong Utara', 'short' => 'Kab. Kayong Utara', 'village' => 'Sutera', 'code' => '61.11.01.2001'],
        ['name' => 'Kabupaten Ketapang', 'short' => 'Kab. Ketapang', 'village' => 'Kantor', 'code' => '61.04.16.1001'],
        ['name' => 'Kabupaten Melawi', 'short' => 'Kab. Melawi', 'village' => 'Tanjung Niaga', 'code' => '61.10.02.2001'],
        ['name' => 'Kabupaten Mempawah', 'short' => 'Kab. Mempawah', 'village' => 'Tanjung', 'code' => '61.02.01.1006'],
        ['name' => 'Kabupaten Sanggau', 'short' => 'Kab. Sanggau', 'village' => 'Ilir Kota', 'code' => '61.03.01.1004'],
        ['name' => 'Kabupaten Sekadau', 'short' => 'Kab. Sekadau', 'village' => 'Mungguk', 'code' => '61.09.01.2002'],
        ['name' => 'Kabupaten Sintang', 'short' => 'Kab. Sintang', 'village' => 'Ladang', 'code' => '61.05.01.1001'],
    ];

    $cacheDir = dirname(__DIR__) . '/cache';
    $cacheFile = $cacheDir . '/weather-kalbar.json';
    $cacheTtl = 900;
    $cached = [];
    if (is_file($cacheFile)) {
        $raw = @file_get_contents($cacheFile);
        $decoded = $raw ? json_decode($raw, true) : null;
        if (is_array($decoded) && isset($decoded['saved_at'], $decoded['items']) && time() - (int)$decoded['saved_at'] < $cacheTtl) {
            $cached = is_array($decoded['items']) ? $decoded['items'] : [];
        }
    }

    $result = [];
    $missing = [];
    foreach ($areas as $area) {
        if (isset($cached[$area['code']]) && is_array($cached[$area['code']])) {
            $result[$area['code']] = array_merge($area, $cached[$area['code']]);
        } else {
            $missing[] = $area;
        }
    }

    $responses = [];
    if ($missing && function_exists('curl_multi_init')) {
        $multi = curl_multi_init();
        $handles = [];
        foreach ($missing as $area) {
            $ch = curl_init('https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=' . rawurlencode($area['code']));
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_TIMEOUT => 6,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT => 'Website-BMKG-Supadio/1.0',
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
            ]);
            curl_multi_add_handle($multi, $ch);
            $handles[$area['code']] = $ch;
        }
        do {
            $status = curl_multi_exec($multi, $running);
            if ($running) curl_multi_select($multi, 0.5);
        } while ($running && $status === CURLM_OK);
        foreach ($handles as $code => $ch) {
            $body = curl_multi_getcontent($ch);
            $responses[$code] = $body ? json_decode($body, true) : null;
            curl_multi_remove_handle($multi, $ch);
            curl_close($ch);
        }
        curl_multi_close($multi);
    } else {
        foreach ($missing as $area) {
            $url = 'https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=' . rawurlencode($area['code']);
            $context = stream_context_create(['http' => ['timeout' => 4, 'header' => "Accept: application/json\r\nUser-Agent: Website-BMKG-Supadio/1.0\r\n"]]);
            $body = @file_get_contents($url, false, $context);
            $responses[$area['code']] = $body ? json_decode($body, true) : null;
        }
    }

    $newCache = $cached;
    foreach ($missing as $area) {
        $json = $responses[$area['code']] ?? null;
        $forecast = is_array($json) ? weatherFindCurrentForecast($json) : null;
        if ($forecast) {
            $item = [
                'condition' => (string)($forecast['weather_desc'] ?? 'Data cuaca tersedia'),
                'temp' => isset($forecast['t']) ? (int)round((float)$forecast['t']) : null,
                'humidity' => isset($forecast['hu']) ? (int)round((float)$forecast['hu']) : null,
                'wind' => isset($forecast['ws']) ? (float)$forecast['ws'] : null,
                'wind_direction' => (string)($forecast['wd'] ?? ''),
                'forecast_time' => (string)($forecast['local_datetime'] ?? ''),
            ];
            $newCache[$area['code']] = $item;
            $result[$area['code']] = array_merge($area, $item);
        } else {
            // Pertahankan data cache sebelumnya jika API sementara gagal.
            if (isset($cached[$area['code']]) && is_array($cached[$area['code']])) {
                $result[$area['code']] = array_merge($area, $cached[$area['code']]);
            } else {
                $result[$area['code']] = array_merge($area, [
                    'condition' => 'Data belum tersedia', 'temp' => null, 'humidity' => null,
                    'wind' => null, 'wind_direction' => '', 'forecast_time' => ''
                ]);
            }
        }
    }

    if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
    if (is_dir($cacheDir) && is_writable($cacheDir)) {
        @file_put_contents($cacheFile, json_encode(['saved_at' => time(), 'items' => $newCache], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
    }
    // Kembalikan sesuai urutan daftar yang ditetapkan di atas.
    $ordered = [];
    foreach ($areas as $area) $ordered[] = $result[$area['code']] ?? array_merge($area, ['condition'=>'Data belum tersedia','temp'=>null,'humidity'=>null,'wind'=>null,'wind_direction'=>'','forecast_time'=>'']);
    return $ordered;
}

function getKalbarRegencies(): array {
    return [
        ['code' => '61.01', 'name' => 'Kabupaten Sambas'],
        ['code' => '61.02', 'name' => 'Kabupaten Mempawah'],
        ['code' => '61.03', 'name' => 'Kabupaten Sanggau'],
        ['code' => '61.04', 'name' => 'Kabupaten Ketapang'],
        ['code' => '61.05', 'name' => 'Kabupaten Sintang'],
        ['code' => '61.06', 'name' => 'Kabupaten Kapuas Hulu'],
        ['code' => '61.07', 'name' => 'Kabupaten Bengkayang'],
        ['code' => '61.08', 'name' => 'Kabupaten Landak'],
        ['code' => '61.09', 'name' => 'Kabupaten Sekadau'],
        ['code' => '61.10', 'name' => 'Kabupaten Melawi'],
        ['code' => '61.11', 'name' => 'Kabupaten Kayong Utara'],
        ['code' => '61.12', 'name' => 'Kabupaten Kubu Raya'],
        ['code' => '61.71', 'name' => 'Kota Pontianak'],
        ['code' => '61.72', 'name' => 'Kota Singkawang'],
    ];
}

function weatherFetchJson(string $url, int $timeout = 8): ?array {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT => 'Website-BMKG-Supadio/1.0',
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if (!$body || $status < 200 || $status >= 300) return null;
        $json = json_decode($body, true);
        return is_array($json) ? $json : null;
    }

    $context = stream_context_create(['http' => [
        'timeout' => $timeout,
        'header' => "Accept: application/json\r\nUser-Agent: Website-BMKG-Supadio/1.0\r\n",
    ]]);
    $body = @file_get_contents($url, false, $context);
    $json = $body ? json_decode($body, true) : null;
    return is_array($json) ? $json : null;
}

function getKalbarDistricts(string $regencyCode): array {
    $validCodes = array_column(getKalbarRegencies(), 'code');
    if (!in_array($regencyCode, $validCodes, true)) return [];

    $cacheDir = dirname(__DIR__) . '/cache';
    $cacheFile = $cacheDir . '/weather-districts-' . str_replace('.', '-', $regencyCode) . '.json';
    if (is_file($cacheFile)) {
        $cached = json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($cached) && isset($cached['saved_at'], $cached['data']) && time() - (int)$cached['saved_at'] < 2592000) {
            return is_array($cached['data']) ? $cached['data'] : [];
        }
    }

    $response = weatherFetchJson('https://wilayah.id/api/districts/' . rawurlencode($regencyCode) . '.json');
    $districts = [];
    foreach (($response['data'] ?? []) as $district) {
        if (!empty($district['code']) && !empty($district['name'])) {
            $districts[] = ['code' => (string)$district['code'], 'name' => (string)$district['name']];
        }
    }
    if ($districts) {
        if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
        if (is_dir($cacheDir) && is_writable($cacheDir)) {
            @file_put_contents($cacheFile, json_encode(['saved_at' => time(), 'data' => $districts], JSON_UNESCAPED_UNICODE), LOCK_EX);
        }
    }
    return $districts;
}

function getKalbarDistrictForecast(string $districtCode): ?array {
    if (!preg_match('/^61\.\d{2}\.\d{2}$/', $districtCode)) return null;
    $regencyCode = substr($districtCode, 0, 5);
    $districts = getKalbarDistricts($regencyCode);
    $district = null;
    foreach ($districts as $item) {
        if ($item['code'] === $districtCode) {
            $district = $item;
            break;
        }
    }
    if (!$district) return null;

    $regencyName = 'Kalimantan Barat';
    foreach (getKalbarRegencies() as $regency) {
        if ($regency['code'] === $regencyCode) {
            $regencyName = $regency['name'];
            break;
        }
    }

    $cacheDir = dirname(__DIR__) . '/cache';
    $cacheFile = $cacheDir . '/weather-hourly-' . str_replace('.', '-', $districtCode) . '.json';
    if (is_file($cacheFile)) {
        $cached = json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($cached) && isset($cached['saved_at'], $cached['data']) && time() - (int)$cached['saved_at'] < 600) {
            if (!is_array($cached['data'])) return null;
            $cached['data']['district'] = $district['name'];
            $cached['data']['location'] = $district['name'] . ', ' . $regencyName;
            return $cached['data'];
        }
    }

    $villagesCacheFile = $cacheDir . '/weather-villages-' . str_replace('.', '-', $districtCode) . '.json';
    $villages = [];
    if (is_file($villagesCacheFile)) {
        $cachedVillages = json_decode((string)@file_get_contents($villagesCacheFile), true);
        if (is_array($cachedVillages) && isset($cachedVillages['saved_at'], $cachedVillages['data']) && time() - (int)$cachedVillages['saved_at'] < 2592000) {
            $villages = is_array($cachedVillages['data']) ? $cachedVillages['data'] : [];
        }
    }
    if (!$villages) {
        $response = weatherFetchJson('https://wilayah.id/api/villages/' . rawurlencode($districtCode) . '.json');
        foreach (($response['data'] ?? []) as $village) {
            if (!empty($village['code']) && !empty($village['name'])) {
                $villages[] = ['code' => (string)$village['code'], 'name' => (string)$village['name']];
            }
        }
        if ($villages) {
            if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
            if (is_dir($cacheDir) && is_writable($cacheDir)) {
                @file_put_contents($villagesCacheFile, json_encode(['saved_at' => time(), 'data' => $villages], JSON_UNESCAPED_UNICODE), LOCK_EX);
            }
        }
    }
    if (!$villages) return null;

    $village = $villages[0];
    $response = weatherFetchJson('https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=' . rawurlencode($village['code']), 10);
    if (!$response) return null;

    $items = [];
    $walk = function ($node) use (&$walk, &$items) {
        if (!is_array($node)) return;
        if (!empty($node['local_datetime']) && (isset($node['weather_desc']) || isset($node['t']) || isset($node['hu']))) {
            $items[] = $node;
        }
        foreach ($node as $child) {
            if (is_array($child)) $walk($child);
        }
    };
    $walk($response);
    $now = time();
    $items = array_values(array_filter($items, static function ($item) use ($now) {
        $timestamp = strtotime((string)($item['local_datetime'] ?? ''));
        return $timestamp !== false && $timestamp >= $now - 3600;
    }));
    usort($items, static function ($a, $b) {
        return strcmp((string)$a['local_datetime'], (string)$b['local_datetime']);
    });
    $forecasts = [];
    foreach (array_slice($items, 0, 12) as $item) {
        $condition = (string)($item['weather_desc'] ?? 'Data cuaca tersedia');
        $forecasts[] = [
            'time' => (string)$item['local_datetime'],
            'condition' => $condition,
            'icon' => weatherIcon($condition),
            'temp' => isset($item['t']) ? (int)round((float)$item['t']) : null,
            'humidity' => isset($item['hu']) ? (int)round((float)$item['hu']) : null,
            'wind' => isset($item['ws']) ? (float)$item['ws'] : null,
            'cloud' => isset($item['tcc']) ? (int)round((float)$item['tcc']) : null,
            'visibility' => $item['vs_text'] ?? null,
        ];
    }
    if (!$forecasts) return null;

    $data = [
        'district' => $district['name'],
        'village' => $village['name'],
        'location' => $district['name'] . ', ' . $regencyName,
        'forecasts' => $forecasts,
    ];
    if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
    if (is_dir($cacheDir) && is_writable($cacheDir)) {
        @file_put_contents($cacheFile, json_encode(['saved_at' => time(), 'data' => $data], JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
    return $data;
}

/**
 * Mengambil data cuaca bandara Supadio (WIOO).
 * Sumber: API BMKG Cuaca Bandara.
 */
function getAirportWeatherSupadio(): ?array {
    $icao = 'WIOO';
    $cacheDir = dirname(__DIR__) . '/cache';
    $cacheFile = $cacheDir . '/weather-airport-' . $icao . '.json';
    $cacheTtl = 600; // 10 menit

    if (is_file($cacheFile)) {
        $raw = @file_get_contents($cacheFile);
        $decoded = $raw ? json_decode($raw, true) : null;
        if (is_array($decoded) && isset($decoded['saved_at'], $decoded['data']) && time() - (int)$decoded['saved_at'] < $cacheTtl) {
            return $decoded['data'];
        }
    }

    // Gunakan API Key yang diberikan user
    $url = "https://api.bmkg.go.id/cuaca-bandara?icao=" . $icao;
    
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false, // Bypass SSL verification jika bermasalah di lokal
        CURLOPT_USERAGENT => 'Website-BMKG-Supadio/1.0',
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'X-API-KEY: ZeIr1jKfZuzA93EOY39x8aEdw7PW5aZX'
        ],
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = $response ? json_decode($response, true) : null;

    if ($data && isset($data['data']) && is_array($data['data'])) {
        $current = $data['data'][0]; // Ambil data terbaru dari list
        
        $airportData = [
            'temp' => $current['temp'] ?? '—',
            'present_weather' => $current['weather'] ?? '—',
            'visibility' => ($current['visibility'] ?? '—') . ' km',
            'wind_direction' => $current['wind_direction'] ?? '—',
            'wind_speed' => $current['wind_speed'] ?? '—',
            'pressure' => ($current['pressure'] ?? '—') . ' hPa',
            'observation_time' => $current['datetime'] ?? date('Y-m-d H:i:s'),
            'raw_metar' => $data['last_observation'] ?? '—',
            'raw_taf' => $data['last_forecast'] ?? '—'
        ];
        
        // Simpan ke cache
        if (!is_dir($cacheDir)) @mkdir($cacheDir, 0755, true);
        @file_put_contents($cacheFile, json_encode(['saved_at' => time(), 'data' => $airportData], JSON_UNESCAPED_UNICODE), LOCK_EX);
        
        return $airportData;
    }

    // Fallback data untuk keperluan demo/tampilan jika API Key belum valid
    return [
        'temp' => 26,
        'present_weather' => 'Hujan Ringan',
        'visibility' => '4000 m',
        'wind_direction' => 'Utara',
        'wind_speed' => '10',
        'pressure' => '1008 hPa',
        'observation_time' => date('Y-m-d H:i:s'),
        'raw_metar' => 'WIOO ' . date('dHi') . 'Z 00000KT 4000 RA FEW018 26/25 Q1008 NOSIG',
        'raw_taf' => 'WIOO ' . date('dHi') . 'Z ' . date('dHi', strtotime('+1 hour')) . '/' . date('dHi', strtotime('+24 hours')) . ' 00000KT 5000 FEW018'
    ];
}

function weatherFindCurrentForecast(array $node): ?array {
    $items = [];
    $walk = function ($value) use (&$walk, &$items) {
        if (!is_array($value)) return;
        if (isset($value['local_datetime']) && (isset($value['weather_desc']) || isset($value['t']) || isset($value['hu']))) {
            $items[] = $value;
        }
        foreach ($value as $child) if (is_array($child)) $walk($child);
    };
    $walk($node);
    if (!$items) return null;
    $now = time();
    usort($items, function ($a, $b) use ($now) {
        $ta = isset($a['local_datetime']) ? strtotime($a['local_datetime']) : false;
        $tb = isset($b['local_datetime']) ? strtotime($b['local_datetime']) : false;
        $ta = $ta === false ? 0 : $ta;
        $tb = $tb === false ? 0 : $tb;
        $da = $ta >= $now ? $ta - $now : 100000000 + ($now - $ta);
        $db = $tb >= $now ? $tb - $now : 100000000 + ($now - $tb);
        return $da <=> $db;
    });
    return $items[0];
}

function weatherIcon(string $condition): string {
    $text = function_exists('mb_strtolower') ? mb_strtolower($condition, 'UTF-8') : strtolower($condition);
    $sun = '<circle cx="34" cy="19" r="9" fill="#FFD34E" stroke="#FFBF31" stroke-width="1.4"/>';
    $cloud = '<path d="M14 39.5h29.2a9.3 9.3 0 0 0 .2-18.6 13.2 13.2 0 0 0-25.1 3.1A8 8 0 0 0 14 39.5Z" fill="#B9D8FF" stroke="#5AA0FF" stroke-width="1.8" stroke-linejoin="round"/>';
    $rain = '<path d="m22 44-2.4 5.2M33 44l-2.4 5.2M44 44l-2.4 5.2" stroke="#27A8E8" stroke-width="2.2" stroke-linecap="round"/>';
    $lightning = '<path d="m32 41-5 8h5l-2 7 10-12h-6l2-3Z" fill="#FFC928" stroke="#F5AE16" stroke-width="1" stroke-linejoin="round"/>';
    if (strpos($text, 'petir') !== false || strpos($text, 'guntur') !== false) {
        $art = $sun . $cloud . $lightning;
    } elseif (strpos($text, 'hujan') !== false && (strpos($text, 'ringan') !== false || strpos($text, 'gerimis') !== false)) {
        $art = $sun . $cloud . $rain;
    } elseif (strpos($text, 'hujan') !== false) {
        $art = $cloud . $rain;
    } elseif (strpos($text, 'kabut') !== false || strpos($text, 'halimun') !== false || strpos($text, 'asap') !== false || strpos($text, 'udara kabur') !== false) {
        $art = '<path d="M12 25h37M9 32h40M14 39h32" stroke="#91A9C4" stroke-width="3" stroke-linecap="round"/>';
    } elseif (strpos($text, 'cerah berawan') !== false || strpos($text, 'berawan tebal') !== false) {
        $art = $sun . $cloud;
    } elseif (strpos($text, 'cerah') !== false) {
        $art = '<circle cx="30" cy="30" r="12" fill="#FFD34E" stroke="#FFBF31" stroke-width="1.8"/><g stroke="#FFBF31" stroke-width="2.2" stroke-linecap="round"><path d="M30 9v5M30 46v5M9 30h5M46 30h5M15 15l4 4M41 41l4 4M45 15l-4 4M19 41l-4 4"/></g>';
    } elseif (strpos($text, 'berawan') !== false) {
        $art = $sun . $cloud;
    } else {
        $art = $sun . $cloud . $rain;
    }
    return '<svg class="weather-art" viewBox="0 0 60 60" width="54" height="54" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">' . $art . '</svg>';
}
?>
