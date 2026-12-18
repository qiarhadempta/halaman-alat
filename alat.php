<?php
$pageTitle = 'Informasi Alat Stasiun Meteorologi Supadio';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}

if (!function_exists('e')) {
    function e(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$kategoriAlat = [
    [
        'id' => 'curah-hujan',
        'nomor' => '01',
        'nama' => 'Curah Hujan & Penguapan',
        'singkat' => '4 Instrumen',
        'ikon' => 'assets/img/alat/penakarobs.jpg',
        'ringkasan' => 'Instrumen yang digunakan untuk mengukur jumlah curah hujan, intensitas, durasi hujan, serta laju penguapan air di permukaan Taman Alat Stamet Supadio.',
        'alat' => [
            [
                'nama' => 'Penakar Hujan OBS',
                'parameter' => 'Curah hujan (mm)',
                'foto' => 'assets/img/alat/penakar-hujan-obs.jpg',
                'deskripsi' => 'Alat pengukur curah hujan manual yang menampung air hujan di dalam tabung dan diukur setiap pagi menggunakan gelas ukur berskala milimeter.',
            ],
            [
                'nama' => 'Penakar Hujan Hellman',
                'parameter' => 'Intensitas & durasi hujan',
                'foto' => 'assets/img/alat/hellman.jpg',
                'deskripsi' => 'Penakar hujan otomatis tipe mekanik yang mencatat jumlah dan waktu kejadian hujan secara kontinu pada kertas pias.',
            ],
            [
                'nama' => 'Tipping Bucket',
                'parameter' => 'Curah hujan otomatis (mm)',
                'foto' => 'assets/img/alat/tipping-bucket.jpg',
                'deskripsi' => 'Sensor penakar hujan elektronik yang bekerja dengan sistem jungkat-jungkit (bucket) untuk mengirim sinyal digital setiap 0,2 mm atau 0,5 mm hujan.',
            ],
            [
                'nama' => 'Open Pan Evaporimeter',
                'parameter' => 'Penguapan air (mm)',
                'foto' => 'assets/img/alat/open-pan.jpg',
                'deskripsi' => 'Panci penguapan terbuka untuk mengukur laju penguapan air permukaan yang dipengaruhi suhu, angin, dan radiasi matahari.',
            ],
        ],
    ],
    [
        'id' => 'suhu-tekanan',
        'nomor' => '02',
        'nama' => 'Suhu, Kelembaban & Tekanan',
        'singkat' => '3 Instrumen',
        'ikon' => 'assets/img/alat/sangkarmeteo.jpg',
        'ringkasan' => 'Peralatan untuk memantau suhu udara harian (minimum/maksimum), tingkat kelembaban udara, serta tekanan atmosfer di permukaan stasiun.',
        'alat' => [
            [
                'nama' => 'Sangkar Meteorologi',
                'parameter' => 'Suhu (°C) & Kelembaban (%)',
                'foto' => 'assets/img/alat/sangkar-meteorologi.jpg',
                'deskripsi' => 'Kotak kayu berkisi putih tempat meletakkan termometer bola kering, bola basah, maksimum, dan minimum agar terlindung dari radiasi matahari langsung.',
            ],
            [
                'nama' => 'Barometer',
                'parameter' => 'Tekanan udara (hPa / mb)',
                'foto' => 'assets/img/alat/barometer.jpg',
                'deskripsi' => 'Alat untuk mengukur tekanan atmosfer di permukaan stasiun pada waktu pengamatan.',
            ],
            [
                'nama' => 'Barograf',
                'parameter' => 'Perubahan tekanan udara',
                'foto' => 'assets/img/alat/barograf.jpg',
                'deskripsi' => 'Alat perekam tekanan udara secara terus-menerus pada kertas grafik (pias) selama periode harian atau mingguan.',
            ],
        ],
    ],
    [
        'id' => 'angin',
        'nomor' => '03',
        'nama' => 'Angin (Arah & Kecepatan)',
        'singkat' => '3 Instrumen',
        'ikon' => 'assets/img/alat/anemometer.jpg',
        'ringkasan' => 'Instrumen pengukur arah datangnya angin dan kecepatan tiupan angin secara manual maupun digital real-time untuk mendukung informasi cuaca dan penerbangan.',
        'alat' => [
            [
                'nama' => 'Anemometer (Cup Counter)',
                'parameter' => 'Kecepatan angin (m/s / knot)',
                'foto' => 'assets/img/alat/cup-counter.jpg',
                'deskripsi' => 'Anemometer bermangkuk tiga yang berputar mengikuti tiupan angin untuk menghitung rata-rata kecepatan angin.',
            ],
            [
                'nama' => 'Wind Vane',
                'parameter' => 'Arah angin (derajat)',
                'foto' => 'assets/img/alat/wind-vane.jpg',
                'deskripsi' => 'Penunjuk arah datangnya angin dengan sirip penyeimbang yang selalu menghadap ke arah mata angin asal tiupan.',
            ],
            [
                'nama' => 'Wind Anemometer Digital',
                'parameter' => 'Arah & kecepatan real-time',
                'foto' => 'assets/img/alat/wind-digital.jpg',
                'deskripsi' => 'Sensor angin elektronik yang menampilkan data arah dan kecepatan angin secara langsung pada layar monitor ruang observasi.',
            ],
        ],
    ],
    [
        'id' => 'radiasi',
        'nomor' => '04',
        'nama' => 'Radiasi & Penyinaran Matahari',
        'singkat' => '3 Instrumen',
        'ikon' => 'assets/img/alat/campbellstokes.jpg',
        'ringkasan' => 'Alat untuk mencatat lama penyinaran matahari dalam satu hari serta mengukur intensitas radiasi matahari global yang mencapai permukaan bumi.',
        'alat' => [
            [
                'nama' => 'Campbell Stokes',
                'parameter' => 'Lama penyinaran (jam)',
                'foto' => 'assets/img/alat/campbell-stokes.jpg',
                'deskripsi' => 'Bola kaca padat yang memfokuskan sinar matahari ke kertas pias khusus untuk mencatat lamanya penyinaran matahari dalam sehari.',
            ],
            [
                'nama' => 'Actinograph',
                'parameter' => 'Intensitas radiasi matahari',
                'foto' => 'assets/img/alat/actinograph.jpg',
                'deskripsi' => 'Alat mekanik dengan sensor dwilogam hitam-putih untuk mencatat total radiasi matahari pada kertas pias.',
            ],
            [
                'nama' => 'Pyranometer',
                'parameter' => 'Radiasi global (W/m²)',
                'foto' => 'assets/img/alat/pyranometer.jpg',
                'deskripsi' => 'Sensor elektronik untuk mengukur intensitas radiasi matahari global (langsung dan baur) secara akurat.',
            ],
        ],
    ],
    [
        'id' => 'udara-atas',
        'nomor' => '05',
        'nama' => 'Pengamatan Udara Atas',
        'singkat' => '2 Instrumen',
        'ikon' => '',
        'ringkasan' => 'Peralatan untuk mengamati profil cuaca vertikal (suhu, kelembaban, tekanan, arah dan kecepatan angin) hingga lapisan atmosfer atas.',
        'alat' => [
            [
                'nama' => 'Radiosonde (RAOB)',
                'parameter' => 'Suhu, kelembaban, tekanan & angin atas',
                'foto' => 'assets/img/alat/radiosonde.jpg',
                'deskripsi' => 'Sensor yang diterbangkan menggunakan balon cuaca ke lapisan atmosfer atas untuk mengirimkan profil cuaca vertikal secara real-time.',
            ],
            [
                'nama' => 'Theodolite / Pibal',
                'parameter' => 'Arah & kecepatan angin atas',
                'foto' => 'assets/img/alat/theodolite.jpg',
                'deskripsi' => 'Teropong optik untuk melacak pergerakan Pilot Balon (Pibal) guna menghitung arah dan kecepatan angin di tiap ketinggian.',
            ],
        ],
    ],
    [
        'id' => 'otomatis',
        'nomor' => '06',
        'nama' => 'Sistem Otomatis (Terpadu)',
        'singkat' => '2 Instrumen',
        'ikon' => 'assets/img/alat/awosmetgarden.jpg',
        'ringkasan' => 'Stasiun pengamatan otomatis modern yang menggabungkan berbagai sensor cuaca dan mengirimkan data secara telemetri ke server BMKG.',
        'alat' => [
            [
                'nama' => 'Automatic Weather Station (AWS)',
                'parameter' => 'Multi-parameter cuaca',
                'foto' => 'assets/img/alat/aws.jpg',
                'deskripsi' => 'Stasiun cuaca otomatis terpadu yang menggabungkan berbagai sensor (suhu, kelembaban, angin, tekanan, hujan, radiasi) dan mengirim data otomatis ke server.',
            ],
            [
                'nama' => 'Automatic Rain Gauge (ARG)',
                'parameter' => 'Curah hujan otomatis (mm)',
                'foto' => 'assets/img/alat/arg.jpg',
                'deskripsi' => 'Unit pengukur curah hujan otomatis mandiri berbasis panel surya dan logger telemetri.',
            ],
        ],
    ],
];

// Ratakan daftar semua alat untuk fitur Search
$semuaAlat = [];
foreach ($kategoriAlat as $kat) {
    foreach ($kat['alat'] as $item) {
        $item['kategori_id'] = $kat['id'];
        $item['kategori_nama'] = $kat['nama'];
        $semuaAlat[] = $item;
    }
}

// Cek apakah sedang membuka halaman kategori tertentu via URL (?kategori=...)
$kategoriAktif = null;
if (isset($_GET['kategori']) && $_GET['kategori'] !== '') {
    foreach ($kategoriAlat as $kat) {
        if ($kat['id'] === $_GET['kategori']) {
            $kategoriAktif = $kat;
            break;
        }
    }
}
?>

<style>
  :root {
    --navy: #071d49;
    --blue: #1454df;
    --blue2: #087fca;
    --ink: #15233d;
    --muted: #64748b;
    --line: #e2e8f0;
    --surface: #fff;
    --bg: #f4f6f9;
    --radius: 20px;
  }

  * { box-sizing: border-box; }

  body {
    margin: 0;
    font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    background: var(--bg);
    color: var(--ink);
    overflow-x: hidden;
  }

  /* === 1. HERO / TRANSISI PEMBUKA FOTO TAMAN ALAT === */
  .hero-intro {
    position: relative;
    width: 100%;
    min-height: 440px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: var(--navy);
    color: #fff;
    padding: 4rem 0; /* ubah padding samping jadi 0 agar diatur penuh oleh .hero-inner */
  }

  .hero-bg {
    position: absolute;
    inset: 0;
    background-image: url('assets/img/alat/taman-alat.jpg');
    background-size: cover;
    background-position: center;
    transform: scale(1.08);
    animation: heroZoomOut 1.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    opacity: 0.45;
  }

  .hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(7, 29, 73, 0.85) 0%, rgba(7, 29, 73, 0.45) 100%);
  }

  .hero-inner {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1200px; /* sesuaikan angka ini dengan max-width container di header.php */
    margin: 0 auto;
    padding: 0 24px;   /* tambahkan padding kiri-kanan agar sejajar persis dengan logo */
  }

  .hero-content {
    max-width: 680px;
    text-align: left;
    margin: 0;
    animation: heroFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  .hero-eyebrow {
    display: inline-block;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    padding: 0.4rem 0.9rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.25);
    margin-bottom: 1rem;
  }

  .hero-content h1 {
    font-size: clamp(2rem, 4.5vw, 3.25rem);
    font-weight: 800;
    line-height: 1.15;
    margin: 0 0 1rem;
    letter-spacing: -0.02em;
  }

  .hero-content p {
    font-size: clamp(0.98rem, 1.8vw, 1.15rem);
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.88);
    margin: 0 0 1.75rem;
    max-width: 600px;
  }

  .hero-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 1.6rem;
    border-radius: 999px;
    background: var(--blue);
    color: #fff;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 10px 24px rgba(20, 84, 223, 0.35);
    transition: transform 0.2s, background 0.2s;
  }
  .hero-cta:hover {
    background: var(--blue2);
    transform: translateY(-2px);
  }

  @keyframes heroZoomOut {
    from { transform: scale(1.12); opacity: 0.2; }
    to { transform: scale(1); opacity: 1; }
  }
  @keyframes heroFadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* === 2. SEARCH BAR DI ATAS CAROUSEL === */
  .alat-section {
    position: relative;
    width: 100%;
    padding: 3rem 0 5rem;
    overflow: hidden;
    background: var(--bg);
  }

  .search-wrapper {
    max-width: 640px;
    margin: 0 auto 2.5rem;
    padding: 0 1rem;
    position: relative;
    z-index: 15;
  }

  .search-box {
    display: flex;
    align-items: center;
    background: #f8fafc;
    border: 1.5px solid var(--line);
    border-radius: 999px;
    padding: 0.45rem 1.15rem;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
  }
  .search-box:focus-within {
    border-color: var(--blue);
    background: #fff;
    box-shadow: 0 8px 24px rgba(20, 84, 223, 0.1);
  }
  .search-box svg {
    color: var(--muted);
    flex-shrink: 0;
    margin-right: 0.65rem;
  }
  .search-input {
    width: 100%;
    border: none;
    background: transparent;
    font-size: 0.96rem;
    color: var(--ink);
    outline: none;
    padding: 0.45rem 0;
  }
  .search-clear {
    background: none;
    border: none;
    color: var(--muted);
    font-size: 1.2rem;
    cursor: pointer;
    display: none;
    padding: 0 0.25rem;
  }
  .search-clear:hover { color: var(--navy); }

  /* Hasil Pencarian Instan */
  .search-results {
    max-width: 1080px;
    margin: 0 auto 2.5rem;
    padding: 0 1rem;
    display: none;
  }
  .search-results.active { display: block; }

  .search-results-header {
    font-size: 0.92rem;
    color: var(--muted);
    margin-bottom: 1rem;
    text-align: center;
  }

  .search-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 1.25rem;
  }

  .search-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 6px 18px rgba(7, 29, 73, 0.05);
  }
  .search-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    background: #e2e8f0;
  }
  .search-card-body {
    padding: 1.15rem;
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
    flex: 1;
  }
  .search-card-cat {
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--blue);
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }
  .search-card h3 {
    margin: 0;
    font-size: 1.1rem;
    color: var(--navy);
  }
  .search-card p {
    margin: 0;
    font-size: 0.9rem;
    color: var(--muted);
    line-height: 1.55;
  }
  .search-card-param {
    margin-top: auto !important;
    padding-top: 0.75rem;
    border-top: 1px solid var(--line);
    font-size: 0.82rem !important;
    color: var(--ink) !important;
  }

  /* === 3. CAROUSEL KATEGORI BESAR === */
  .carousel-shell {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1380px;
    margin: 0 auto;
    padding: 0 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
  }

  .picker-nav-btn {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    border: 1px solid var(--line);
    background: var(--surface);
    color: var(--navy);
    font-size: 1.5rem;
    line-height: 1;
    cursor: pointer;
    flex-shrink: 0;
    box-shadow: 0 8px 20px rgba(7, 29, 73, 0.08);
    transition: all 0.2s;
    z-index: 12;
  }
  .picker-nav-btn:hover {
    background: var(--blue);
    border-color: var(--blue);
    color: #fff;
  }

  .drum-viewport {
    position: relative;
    width: 100%;
    height: 400px;
    overflow: visible;
    touch-action: pan-y;
    user-select: none;
  }

  .drum-card {
    position: absolute;
    left: 50%;
    top: 50%;
    width: min(440px, 84vw);
    min-height: 330px;
    padding: 2.25rem 2rem;
    background: var(--surface);
    border: 1.5px solid var(--line);
    border-radius: var(--radius);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: left;
    cursor: pointer;
    box-shadow: 0 10px 30px rgba(7, 29, 73, 0.06);
    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.45s ease,
                border-color 0.25s,
                box-shadow 0.25s;
    z-index: 1;
    text-decoration: none;
    color: inherit;
  }

  .drum-card.is-active {
    border-color: var(--blue);
    box-shadow: 0 24px 55px rgba(7, 29, 73, 0.14);
    z-index: 6;
  }

  .card-top {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.25rem;
  }

  .icon-box {
    width: 62px;
    height: 62px;
    border-radius: 50%;
    overflow: hidden;
    background: #eef4ff;
    border: 2px solid var(--line);
    flex-shrink: 0;
  }
  .icon-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .drum-card.is-active .icon-box {
    border-color: var(--blue);
  }

  .card-meta {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--blue);
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 0.2rem;
  }

  .card-name {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--navy);
    line-height: 1.25;
  }

  .card-desc {
    font-size: 0.96rem;
    line-height: 1.65;
    color: var(--muted);
    margin: 0 0 1.5rem;
    flex: 1;
  }

  .card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 1rem;
    border-top: 1px solid var(--line);
  }

  .card-count {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--ink);
  }

  .card-cta {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--blue);
    opacity: 0;
    transition: opacity 0.25s;
  }
  .drum-card.is-active .card-cta {
    opacity: 1;
  }

  .picker-hint {
    text-align: center;
    margin-top: 1rem;
    font-size: 0.85rem;
    color: var(--muted);
    position: relative;
    z-index: 2;
  }

  /* === 4. TAMPILAN DAFTAR ALAT PER KATEGORI (?kategori=...) === */
  .kategori-page {
    max-width: 1080px;
    margin: 0 auto;
    padding: 2.5rem 1.25rem 4.5rem;
  }

  .btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.55rem 1.1rem;
    border-radius: 999px;
    background: var(--surface);
    border: 1px solid var(--line);
    color: var(--navy);
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    margin-bottom: 1.75rem;
    transition: all 0.2s;
  }
  .btn-back:hover {
    border-color: var(--blue);
    color: var(--blue);
  }

  .kategori-header {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 6px 20px rgba(7, 29, 73, 0.04);
  }
  .kategori-header .card-meta { margin-bottom: 0.4rem; }
  .kategori-header h1 {
    margin: 0 0 0.65rem;
    font-size: clamp(1.6rem, 3vw, 2.25rem);
    color: var(--navy);
  }
  .kategori-header p {
    margin: 0;
    font-size: 1rem;
    line-height: 1.65;
    color: var(--muted);
    max-width: 720px;
  }

  .alat-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }

  .alat-detail-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: var(--radius);
    overflow: hidden;
    display: grid;
    grid-template-columns: 1fr;
    box-shadow: 0 8px 24px rgba(7, 29, 73, 0.05);
  }
  @media (min-width: 768px) {
    .alat-detail-card {
      grid-template-columns: 360px 1fr;
    }
  }
  .alat-detail-card img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    background: #e2e8f0;
    display: block;
  }
  @media (min-width: 768px) {
    .alat-detail-card img {
      height: 100%;
      min-height: 250px;
    }
  }
  .alat-detail-body {
    padding: 1.75rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .detail-badge {
    align-self: flex-start;
    display: inline-block;
    padding: 0.3rem 0.75rem;
    border-radius: 6px;
    background: #e8edff;
    color: var(--blue);
    font-size: 0.78rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
  }
  .alat-detail-body h2 {
    margin: 0 0 0.75rem;
    font-size: 1.4rem;
    color: var(--navy);
  }
  .alat-detail-body p {
    margin: 0;
    line-height: 1.7;
    color: var(--ink);
    font-size: 0.98rem;
  }

  @media (max-width: 768px) {
    .picker-nav-btn { width: 42px; height: 42px; font-size: 1.2rem; }
    .drum-viewport { height: 390px; }
    .drum-card { padding: 1.6rem 1.4rem; min-height: 310px; }
    .card-name { font-size: 1.15rem; }
  }
</style>

<?php if ($kategoriAktif !== null): ?>
  <!-- === MODE 2: HALAMAN DETAIL KATEGORI (?kategori=...) === -->
  <main class="kategori-page">
    <a href="alat.php#kategori-alat" class="btn-back">← Kembali ke Semua Kategori</a>

    <div class="kategori-header">
      <div class="card-meta">Kategori <?= e($kategoriAktif['nomor']) ?> · <?= e($kategoriAktif['singkat']) ?></div>
      <h1><?= e($kategoriAktif['nama']) ?></h1>
      <p><?= e($kategoriAktif['ringkasan']) ?></p>
    </div>

    <div class="alat-list">
      <?php foreach ($kategoriAktif['alat'] as $item): ?>
        <article class="alat-detail-card">
          <img src="<?= e($item['foto']) ?>" alt="<?= e($item['nama']) ?>" loading="lazy" onerror="this.style.display='none'">
          <div class="alat-detail-body">
            <span class="detail-badge">Parameter: <?= e($item['parameter']) ?></span>
            <h2><?= e($item['nama']) ?></h2>
            <p><?= e($item['deskripsi']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </main>

<?php else: ?>
  <!-- === MODE 1: HALAMAN UTAMA (HERO + SEARCH + CAROUSEL KATEGORI) === -->
  <section class="hero-intro">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-inner">
      <div class="hero-content">
        <span class="hero-eyebrow">Taman Alat · BMKG Kalbar</span>
        <h1>Informasi Alat Operasional Stasiun Meteorologi Supadio</h1>
        <p>
          Selamat datang di halaman panduan digital Taman Alat Stamet Supadio, Pontianak. Halaman ini berisi informasi instrumen pengamatan meteorologi yang digunakan BMKG untuk memantau cuaca, mulai dari fungsi hingga parameter yang diukur.
        </p>
        <a href="#kategori-alat" class="hero-cta">Jelajahi Kategori Alat ↓</a>
      </div>
    </div>
  </section>

  <section class="alat-section" id="kategori-alat">
    <!-- Kolom Pencarian Alat -->
    <div class="search-wrapper">
      <div class="search-box">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" id="searchInput" class="search-input" placeholder="Cari nama alat atau parameter (contoh: hujan, suhu, campbell stokes)...">
        <button type="button" id="searchClear" class="search-clear" aria-label="Hapus pencarian">×</button>
      </div>
    </div>

    <!-- Hasil Pencarian (muncul saat pengguna mengetik) -->
    <div class="search-results" id="searchResults">
      <div class="search-results-header" id="searchCount"></div>
      <div class="search-grid" id="searchGrid"></div>
    </div>

    <!-- Carousel Kategori Besar -->
    <div id="carouselContainer">
      <div class="carousel-shell">
        <button type="button" class="picker-nav-btn" id="btnPrev" aria-label="Kategori sebelumnya">‹</button>

        <div class="drum-viewport" id="drumViewport">
          <?php foreach ($kategoriAlat as $i => $kat): ?>
            <div class="drum-card" data-index="<?= $i ?>" data-url="alat.php?kategori=<?= e($kat['id']) ?>">
              <div>
                <div class="card-top">
                  <div class="icon-box">
                    <?php if ($kat['ikon'] !== ''): ?>
                      <img src="<?= e($kat['ikon']) ?>" alt="<?= e($kat['nama']) ?>" onerror="this.style.display='none'">
                    <?php endif; ?>
                  </div>
                  <div>
                    <div class="card-meta">Kategori <?= e($kat['nomor']) ?></div>
                    <div class="card-name"><?= e($kat['nama']) ?></div>
                  </div>
                </div>
                <p class="card-desc"><?= e($kat['ringkasan']) ?></p>
              </div>

              <div class="card-footer">
                <span class="card-count"><?= e($kat['singkat']) ?></span>
                <span class="card-cta">Lihat Semua Alat →</span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <button type="button" class="picker-nav-btn" id="btnNext" aria-label="Kategori berikutnya">›</button>
      </div>

    </div>
  </section>

  <script>
    const semuaAlat = <?= json_encode($semuaAlat, JSON_UNESCAPED_UNICODE) ?>;

    // === 1. LOGIKA CAROUSEL ===
    const viewport = document.getElementById('drumViewport');
    const cards = Array.from(document.querySelectorAll('.drum-card'));
    const total = cards.length;
    let activeIndex = 0;

    function renderDrum() {
      const w = window.innerWidth;
      const xStep = w < 640 ? 290 : w < 1024 ? 360 : 455;

      cards.forEach((card, i) => {
        let diff = i - activeIndex;
        if (diff > total / 2) diff -= total;
        if (diff < -total / 2) diff += total;

        const absDiff = Math.abs(diff);
        const xOffset = diff * xStep;
        const scale = diff === 0 ? 1 : absDiff === 1 ? 0.84 : 0.7;
        const opacity = diff === 0 ? 1 : absDiff === 1 ? 0.52 : 0;

        card.style.transform = `translate(-50%, -50%) translateX(${xOffset}px) scale(${scale})`;
        card.style.opacity = opacity;
        card.style.pointerEvents = absDiff <= 1 ? 'auto' : 'none';
        card.classList.toggle('is-active', diff === 0);
      });
    }

    function step(dir) {
      activeIndex = (activeIndex + dir + total) % total;
      renderDrum();
    }

    document.getElementById('btnPrev').addEventListener('click', () => step(-1));
    document.getElementById('btnNext').addEventListener('click', () => step(1));

    cards.forEach((card, i) => {
      card.addEventListener('click', () => {
        if (i !== activeIndex) {
          activeIndex = i;
          renderDrum();
        } else {
          window.location.href = card.getAttribute('data-url');
        }
      });
    });

    let wheelLock = false;
    viewport.addEventListener('wheel', e => {
      if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) {
        e.preventDefault();
        if (wheelLock) return;
        wheelLock = true;
        step(e.deltaX > 0 ? 1 : -1);
        setTimeout(() => { wheelLock = false; }, 240);
      }
    }, { passive: false });

    let startX = null;
    viewport.addEventListener('touchstart', e => {
      startX = e.touches[0].clientX;
    }, { passive: true });

    viewport.addEventListener('touchend', e => {
      if (startX === null) return;
      const diffX = startX - e.changedTouches[0].clientX;
      if (Math.abs(diffX) > 30) step(diffX > 0 ? 1 : -1);
      startX = null;
    });

    window.addEventListener('resize', renderDrum);
    renderDrum();

    // === 2. LOGIKA SEARCH BAR ===
    const searchInput = document.getElementById('searchInput');
    const searchClear = document.getElementById('searchClear');
    const searchResults = document.getElementById('searchResults');
    const searchCount = document.getElementById('searchCount');
    const searchGrid = document.getElementById('searchGrid');
    const carouselContainer = document.getElementById('carouselContainer');

    function handleSearch() {
      const keyword = searchInput.value.toLowerCase().trim();
      searchClear.style.display = keyword ? 'block' : 'none';

      if (!keyword) {
        searchResults.classList.remove('active');
        carouselContainer.style.display = 'block';
        renderDrum();
        return;
      }

      const cocok = semuaAlat.filter(item =>
        item.nama.toLowerCase().includes(keyword) ||
        item.parameter.toLowerCase().includes(keyword) ||
        item.deskripsi.toLowerCase().includes(keyword) ||
        item.kategori_nama.toLowerCase().includes(keyword)
      );

      carouselContainer.style.display = 'none';
      searchResults.classList.add('active');
      searchGrid.innerHTML = '';

      if (cocok.length === 0) {
        searchCount.textContent = `Tidak ditemukan alat untuk kata kunci "${searchInput.value}".`;
        return;
      }

      searchCount.textContent = `Menampilkan ${cocok.length} alat untuk "${searchInput.value}":`;
      cocok.forEach(item => {
        const card = document.createElement('article');
        card.className = 'search-card';
        card.innerHTML = `
          <img src="${item.foto}" alt="${item.nama}" loading="lazy" onerror="this.style.display='none'">
          <div class="search-card-body">
            <span class="search-card-cat">${item.kategori_nama}</span>
            <h3>${item.nama}</h3>
            <p>${item.deskripsi}</p>
            <p class="search-card-param"><strong>Parameter:</strong> ${item.parameter}</p>
          </div>
        `;
        searchGrid.appendChild(card);
      });
    }

    searchInput.addEventListener('input', handleSearch);
    searchClear.addEventListener('click', () => {
      searchInput.value = '';
      handleSearch();
      searchInput.focus();
    });
  </script>
<?php endif; ?>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>