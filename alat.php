<?php
$pageTitle = 'Informasi Alat Stasiun Meteorologi Supadio';
if (file_exists(__DIR__ . '/includes/header.php')) {
    include __DIR__ . '/includes/header.php';
}

if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

function alat_slug(string $nama): string {
    return strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $nama), '-'));
}

// Pakai versi kecil (assets/img/alat/thumb/) kalau sudah dibuat dengan buat-thumb.php,
// supaya halaman tidak memuat foto asli kamera yang berukuran besar.
function alat_thumb(string $foto): string {
    $thumb = 'assets/img/alat/thumb/' . basename($foto);
    return file_exists(__DIR__ . '/' . $thumb) ? $thumb : $foto;
}

$kategoriAlat = [
    [
        'id' => 'curah-hujan',
        'nama' => 'Curah Hujan & Penguapan',
        'ringkasan' => 'Instrumen pengukur jumlah curah hujan, intensitas, durasi hujan, laju penguapan air permukaan, serta tinggi dan suhu air di Taman Alat Stamet Supadio.',
        'alat' => [
            [
                'nama' => 'Penakar Hujan OBS',
                'foto' => 'assets/img/alat/penakarobs.JPG',
                'deskripsi' => 'Penakar hujan manual (non-recording) yang juga dikenal sebagai ombrometer untuk mengukur jumlah curah hujan selama 24 jam dalam satuan milimeter (mm).',
                'uraian' => 'Air hujan masuk melalui corong penakar lalu terkumpul di dalam tabung penampung. Pada jam pengamatan (standar BMKG pukul 07.00 waktu setempat), air yang tertampung diukur menggunakan gelas ukur berskala. Jika volume melebihi kapasitas gelas ukur, pengukuran dilakukan bertahap hingga seluruh air terukur.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Penakar Hujan Hellman',
                'foto' => 'assets/img/alat/Hellman.jpg',
                'deskripsi' => 'Penakar hujan pencatat otomatis (recording) yang merekam jumlah, durasi, intensitas, serta waktu terjadinya hujan pada kertas grafik (pias).',
                'uraian' => 'Air hujan yang masuk ke corong dialirkan ke wadah pelampung sehingga pena naik dan menggores grafik pada pias. Saat curah hujan mencapai 10 mm, air otomatis keluar melalui pipa hevel dan pena turun kembali ke angka 0, lalu mulai mencatat lagi jika hujan masih berlanjut.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Open Pan Evaporimeter',
                'foto' => 'assets/img/alat/evaporimeter.JPG',
                'deskripsi' => 'Panci penguapan berbentuk bulat (diameter 120 cm, bahan stainless steel) yang diletakkan di atas dudukan untuk mengukur laju penguapan air dalam selang waktu tertentu.',
                'uraian' => 'Perangkat ini dilengkapi beberapa instrumen pendukung, yaitu <button type="button" class="komponen-link" data-komponen="hook-gauge">hook gauge &amp; still well</button> untuk mengukur tinggi permukaan air secara manual, sensor <button type="button" class="komponen-link" data-komponen="water-level">water level</button> ultrasonik, <button type="button" class="komponen-link" data-komponen="water-temp">termometer air</button> (apung/digital Pt100) untuk suhu air, serta <button type="button" class="komponen-link" data-komponen="cup-counter">anemometer cup counter</button> untuk kecepatan angin di sekitar panci.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'suhu-tekanan',
        'nama' => 'Suhu, Kelembaban & Tekanan',
        'ringkasan' => 'Peralatan untuk memantau suhu udara harian (minimum/maksimum), tingkat kelembaban udara, serta tekanan atmosfer di permukaan stasiun.',
        'alat' => [
            [
                'nama' => 'Sangkar Meteorologi',
                'foto' => 'assets/img/alat/sangkarmeteo.JPG',
                'deskripsi' => 'Bangunan pelindung instrumen pengukur suhu dan kelembaban udara agar terhindar dari radiasi matahari langsung dan hujan, namun sirkulasi udara tetap bebas.',
                'uraian' => 'Dindingnya dirancang berkisi-kisi ganda (double-louvred), beratap dua lapis berventilasi, lantai berselang-seling, serta dicat putih non-higroskopis untuk mengurangi panas radiasi. Di dalamnya diletakkan termometer konvensional (maksimum, minimum, bola kering, bola basah) maupun sensor digital.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Termometer Bola Kering & Bola Basah',
                'foto' => 'assets/img/alat/Termometer BB & BK.jpg',
                'deskripsi' => 'Pasangan termometer air raksa di dalam sangkar meteorologi untuk mengukur suhu udara aktual dan menentukan tingkat kelembaban udara.',
                'uraian' => 'Termometer bola kering dibiarkan terbuka mengukur suhu udara langsung, sedangkan bola sensor termometer bola basah dibungkus kain/sumbu yang selalu basah sehingga suhunya turun akibat penguapan. Selisih pembacaan keduanya digunakan untuk menghitung kelembaban relatif (%RH).',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Sensor Suhu & Kelembaban',
                'foto' => 'assets/img/alat/sensor suhu.JPG',
                'deskripsi' => 'Termometer dan higrometer digital (seperti sensor TempRH HMP155) untuk mengukur suhu dan kelembaban udara secara otomatis.',
                'uraian' => 'Pengukuran suhu memanfaatkan elemen Pt100 dan kelembaban menggunakan sensor HUMICAP. Perubahan kondisi udara diubah menjadi sinyal listrik, diproses menjadi data suhu (°C) dan kelembaban relatif (%RH), lalu dikirim ke data logger atau sistem AWS.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Barometer',
                'foto' => 'assets/img/alat/barometer.jpeg',
                'deskripsi' => 'Alat pengukur tekanan udara konvensional berbentuk tabung berisi air raksa yang merupakan salah satu instrumen pengamatan tekanan paling awal.',
                'uraian' => 'Tekanan atmosfer menekan permukaan air raksa sehingga kolom cairan di dalam tabung naik atau turun. Pembacaan dilakukan dengan melihat nilai tekanan pada skala tabung lalu dikoreksi terhadap suhu udara di sekitar alat.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Barograf',
                'foto' => 'assets/img/alat/barograph.jpeg',
                'deskripsi' => 'Alat pencatat otomatis perubahan tekanan udara terhadap waktu dalam bentuk grafik pada kertas pias.',
                'uraian' => 'Menggunakan kapsul aneroid yang mengembang atau mengempis saat tekanan udara berubah. Gerakan mekanis kapsul diteruskan melalui tuas ke pena pencatat yang menggores kertas grafik pada drum berputar.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'angin',
        'nama' => 'Angin (Arah & Kecepatan)',
        'ringkasan' => 'Instrumen pengukur arah datangnya angin dan kecepatan tiupan angin secara manual maupun digital real-time untuk mendukung cuaca dan penerbangan.',
        'alat' => [
            [
                'nama' => 'Anemometer',
                'foto' => 'assets/img/alat/anemometer.jpg',
                'deskripsi' => 'Alat pengukur arah dan kecepatan angin secara manual maupun otomatis untuk mendukung pengamatan cuaca permukaan dan penerbangan.',
                'uraian' => 'Bekerja berdasarkan putaran cawan (cup) atau sensor ultrasonik akibat dorongan angin. Variasi anemometer yang tersedia meliputi <button type="button" class="komponen-link" data-komponen="cup-counter">Anemometer Cup Counter</button>, <button type="button" class="komponen-link" data-komponen="anemometer-05">Anemometer 0,5 m</button>, <button type="button" class="komponen-link" data-komponen="anemometer-1">Anemometer 1 m</button> di dekat panci penguapan, serta <button type="button" class="komponen-link" data-komponen="anemometer-awos">Anemometer AWOS</button> untuk kebutuhan bandara.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'radiasi',
        'nama' => 'Radiasi & Penyinaran Matahari',
        'ringkasan' => 'Alat untuk mencatat lama penyinaran matahari dalam satu hari serta mengukur intensitas radiasi matahari global yang mencapai permukaan bumi.',
        'alat' => [
            [
                'nama' => 'Campbell Stokes',
                'foto' => 'assets/img/alat/campbellstokes.JPG',
                'deskripsi' => 'Alat pengukur lama penyinaran matahari harian berupa bola kaca pejal yang memfokuskan cahaya matahari ke kertas pias.',
                'uraian' => 'Bola kaca bertindak sebagai lensa yang membakar jejak pada pias seiring pergerakan matahari dari timur ke barat; jika tertutup awan, jejak akan terputus. Jenis pias disesuaikan dengan posisi matahari: lengkung panjang (15 Okt–29 Feb), lurus (1 Mar–11 Apr & 3 Sep–14 Okt), dan lengkung pendek (12 Apr–2 Sep).',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Pyranometer (Kipp & Zonen)',
                'foto' => 'assets/img/alat/pyranometer.JPG',
                'deskripsi' => 'Sensor pengukur intensitas radiasi matahari global yang mencapai permukaan bumi dalam satuan W/m².',
                'uraian' => 'Terdiri dari elemen sensor termal (thermopile) di bawah kubah kaca transparan yang menangkap panas dari radiasi matahari. Perubahan suhu tersebut diubah menjadi sinyal tegangan listrik yang kemudian dicatat oleh data logger sebagai nilai intensitas radiasi.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'udara-atas',
        'nama' => 'Pengamatan Udara Atas',
        'ringkasan' => 'Peralatan untuk mengamati profil cuaca vertikal (suhu, kelembaban, tekanan, arah dan kecepatan angin) hingga lapisan atmosfer atas.',
        'alat' => [
            [
                'nama' => 'Radiosonde (RAOB)',
                'foto' => 'assets/img/alat/balonrason.jpeg',
                'deskripsi' => 'Perangkat pemancar cuaca udara atas yang diterbangkan menggunakan balon berisi gas ringan untuk mengirim data profil atmosfer secara real-time.',
                'uraian' => 'Rutin diluncurkan dua kali sehari pada 00 UTC dan 12 UTC. Saat balon naik, sensor mengukur tekanan, suhu, kelembaban, serta arah dan kecepatan angin vertikal lalu mentransmisikannya ke stasiun penerima hingga balon pecah di ketinggian tertentu.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Theodolite / Pibal',
                'foto' => 'assets/img/alat/theodolite.JPG',
                'deskripsi' => 'Instrumen optik untuk metode pengamatan Pilot Balon (Pibal) guna mengukur arah dan kecepatan angin di berbagai lapisan ketinggian udara.',
                'uraian' => 'Balon lateks berisi gas helium/hidrogen dilepaskan dengan laju naik tetap (malam hari ditambah lampu kecil). Pengamat membidik balon setiap menit menggunakan teropong theodolite untuk mencatat sudut azimuth (horizontal) dan elevasi (vertikal), lalu mengolahnya menjadi sandi PILOT (PPAA/PPBB).',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'otomatis',
        'nama' => 'Sistem Otomatis (AWS & AWOS)',
        'ringkasan' => 'Stasiun pengamatan otomatis terpadu untuk pemantauan cuaca permukaan dan dukungan operasional penerbangan Bandara Internasional Supadio.',
        'alat' => [
            [
                'nama' => 'Automatic Weather Station (AWS)',
                'foto' => 'assets/img/alat/aws.JPG',
                'deskripsi' => 'Stasiun pengamatan cuaca otomatis terpadu yang mengukur dan merekam berbagai parameter meteorologi permukaan secara kontinu tanpa pencatatan manual.',
                'uraian' => 'Terdiri dari beberapa sensor elektronik (suhu, kelembaban, tekanan, arah & kecepatan angin, curah hujan, dan radiasi matahari) yang terhubung ke data logger. Data dikirim otomatis melalui jaringan komunikasi (GSM/satelit/LAN) ke server BMKG secara real-time.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Automatic Rain Gauge (ARG)',
                'foto' => 'assets/img/alat/arg.jpg',
                'deskripsi' => 'Stasiun pengukur curah hujan otomatis berdiri sendiri yang bekerja dengan prinsip ember jungkir dan terhubung ke jaringan pengiriman data.',
                'uraian' => 'Air hujan masuk melalui corong ke mekanisme <button type="button" class="komponen-link" data-komponen="tipping-bucket">tipping bucket</button>. Setiap kali bucket mencapai volume tertentu (misal 0,2 mm), bucket berjungkir dan memicu pulsa listrik melalui reed switch untuk dibaca data logger dan dikirim otomatis.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'AWOS Bandara (Met Garden)',
                'foto' => 'assets/img/alat/AWOS Bandara.jpeg',
                'deskripsi' => 'Automated Weather Observing System (AWOS) adalah sistem pengamatan cuaca otomatis khusus penerbangan di area Meteorological Garden dan sekitar landasan pacu.',
                'uraian' => 'Mengumpulkan data krusial penerbangan secara kontinu—angin, suhu, kelembaban, tekanan (QNH/QFE), curah hujan, jarak pandang, tinggi dasar awan, dan deteksi petir—untuk ditampilkan langsung di ruang pengamat cuaca dan menara ATC.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Ceilometer AWOS',
                'foto' => 'assets/img/alat/Ceilometer AWOS.jpeg',
                'deskripsi' => 'Alat pengukur ketinggian dasar awan (cloud base height) dan tutupan awan secara otomatis sebagai bagian dari sistem AWOS.',
                'uraian' => 'Bekerja dengan prinsip LIDAR (Light Detection and Ranging) dengan menembakkan pulsa laser vertikal ke atas. Selang waktu antara pancaran dan pantulan sinar dari partikel awan dihitung untuk menentukan tinggi dasar awan dalam kaki (feet) atau meter.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'RVR (Runway Visual Range)',
                'foto' => 'assets/img/alat/RVR AWOS.jpg',
                'deskripsi' => 'Sistem pengukur jarak pandang mendatar di sepanjang landasan pacu (runway) untuk mendukung penerbangan saat kabut, asap, atau hujan lebat.',
                'uraian' => 'Menggunakan sensor forward scatter meter atau transmissometer di tepi landasan untuk mengukur hamburan/pelemahan cahaya di udara. Nilai tersebut diolah bersama intensitas lampu landasan untuk mengetahui seberapa jauh pilot dapat melihat landasan pacu.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Lightning Detector (LD AWOS)',
                'foto' => 'assets/img/alat/LD AWOS.jpg',
                'deskripsi' => 'Alat pendeteksi aktivitas petir (awan-ke-tanah maupun antar-awan) secara otomatis dan real-time di sekitar area bandara.',
                'uraian' => 'Sensor menangkap gelombang elektromagnetik dan perubahan medan listrik akibat sambaran petir. Sistem mengolah sinyal tersebut untuk memetakan arah, jarak, serta intensitas petir guna memberikan peringatan dini bagi keselamatan kru darat dan penerbangan.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'kualitas-udara',
        'nama' => 'Kualitas Udara',
        'ringkasan' => 'Peralatan pemantau kimia air hujan serta konsentrasi partikulat debu dan polutan udara di sekitar Stasiun Meteorologi Supadio.',
        'alat' => [
            [
                'nama' => 'ARWS (Automatic Rain Water Sampler)',
                'foto' => 'assets/img/alat/ARWS.JPG',
                'deskripsi' => 'Alat pengambil sampel air hujan otomatis untuk memantau kualitas kimia air hujan, seperti tingkat keasaman (pH) dan kandungan ion polutan.',
                'uraian' => 'Dilengkapi sensor hujan yang menggerakkan tutup mekanis. Saat kering, tutup melindungi wadah air hujan dari debu kering; begitu hujan turun mengenai sensor, tutup otomatis bergeser agar corong menampung sampel air hujan murni untuk diuji di laboratorium.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'HVAS (High Volume Air Sampler)',
                'foto' => 'assets/img/alat/HVAS.JPG',
                'deskripsi' => 'Alat pemantau kualitas udara untuk mengukur konsentrasi partikulat debu tersuspensi total (TSP) di udara ambien.',
                'uraian' => 'Udara lingkungan dihisap dalam volume besar menggunakan pompa/blower melewati kertas filter khusus selama periode tertentu (umumnya 24 jam). Konsentrasi debu (µg/m³) dihitung dari selisih berat filter sebelum dan sesudah pengukuran dibagi total volume udara.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Sensor PM2.5',
                'foto' => 'assets/img/alat/pm25.jpg',
                'deskripsi' => 'Instrumen otomatis untuk memantau konsentrasi partikulat debu halus berukuran ≤ 2,5 mikrometer di udara secara kontinu dan real-time.',
                'uraian' => 'Udara disedot melewati pemisah ukuran (cyclone/impactor) agar hanya partikel halus ≤ 2,5 mikron yang masuk ke ruang ukur. Sensor memakai metode hamburan sinar laser atau atenuasi sinar beta untuk menghitung kepadatan partikel menjadi data konsentrasi (µg/m³).',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'radar-cuaca',
        'nama' => 'Radar Cuaca',
        'ringkasan' => 'Sistem penginderaan jauh untuk memantau posisi, pergerakan, dan intensitas awan hujan di wilayah Kalimantan Barat secara real-time.',
        'alat' => [
            [
                'nama' => 'Radar Cuaca Pontianak',
                'foto' => 'assets/img/alat/Radar PONT.jpeg',
                'deskripsi' => 'Sistem penginderaan jauh (remote sensing) berkubah (radome) yang memantau posisi, pergerakan, dan intensitas awan hujan di Kalimantan Barat secara real-time.',
                'uraian' => 'Antena di dalam kubah berputar dan memancarkan pulsa gelombang mikro ke atmosfer. Pantulan (echo) dari butiran hujan diolah untuk menentukan jarak awan serta tingkat kelebatan hujan (satuan dBZ) dan potensi awan konvektif/badai (Cumulonimbus).',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Citra & MEWS Radar',
                'foto' => 'assets/img/alat/citra radar.JPG',
                'deskripsi' => 'Visualisasi pengolahan data radar cuaca serta sistem pendukung peringatan dini meteorologi (Meteorological Early Warning System/MEWS).',
                'uraian' => 'Data mentah radar diolah komputer menjadi citra berwarna—biru/hijau untuk hujan ringan, kuning/oranye untuk sedang hingga lebat, dan merah/ungu untuk sangat lebat atau potensi cuaca ekstrem—guna membantu prakirawan menerbitkan peringatan dini.',
                'di_stamet' => '',
            ],
        ],
    ],
];

// Ratakan daftar semua alat untuk grid
$semuaAlat = [];
foreach ($kategoriAlat as $kat) {
    foreach ($kat['alat'] as $item) {
        $item['kategori_id'] = $kat['id'];
        $item['kategori_nama'] = $kat['nama'];
        $semuaAlat[] = $item;
    }
}

// Mode halaman kategori (?kategori=...)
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
  .alat-page {
    --navy: #071d49;
    --blue: #1454df;
    --blue2: #087fca;
    --ink: #15233d;
    --muted: #64748b;
    --line: #e2e8f0;
    --surface: #fff;
    --bg: #f4f6f9;
    --radius: 10px;
    background: var(--bg);
    color: var(--ink);
  }
  .alat-page *, .alat-page *::before, .alat-page *::after { box-sizing: border-box; }
  .alat-page [hidden] { display: none !important; }
  .alat-wrap { max-width: 1080px; margin: 0 auto; padding: 0 1.25rem; }

  /* === 1. HERO === */
  .hero-intro {
    position: relative;
    width: 100%;
    min-height: 340px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: var(--navy);
    color: #fff;
    padding: 3rem 0;
  }
  .hero-bg {
    position: absolute;
    inset: 0;
    background-image: url('assets/img/alat/taman-alat.jpg');
    background-size: cover;
    background-position: center;
    opacity: 0.45;
  }
  .hero-overlay {
    position: absolute;
    inset: 0;
    background: rgba(7, 29, 73, 0.72);
  }
  .hero-inner {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
  }
  .hero-content {
    max-width: 680px;
    text-align: left;
    margin: 0;
    animation: heroFadeUp 0.5s ease-out;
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
    display: inline-block;
    color: #fff;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 4px;
    text-decoration-thickness: 1px;
  }
  .hero-cta:hover { text-decoration-thickness: 2px; }
  @keyframes heroFadeUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: none; }
  }

  /* === 2. DAFTAR ALAT (SEARCH + CAROUSEL CHIP + GRID) === */
  .alat-daftar { padding: 2.5rem 0 4.5rem; scroll-margin-top: 80px; }

  .alat-search {
    display: flex; align-items: center; background: var(--surface);
    border: 1px solid var(--line); border-radius: 8px; padding: .25rem 1rem;
    transition: border-color .2s, box-shadow .2s;
  }
  .alat-search:focus-within { border-color: var(--blue); box-shadow: 0 8px 24px rgba(20,84,223,.1); }
  .alat-search svg { color: var(--muted); flex-shrink: 0; margin-right: .6rem; }
  .alat-search-input {
    width: 100%; border: none; background: transparent; font-size: 1rem; color: var(--ink);
    outline: none; padding: .6rem 0; -webkit-appearance: none; appearance: none;
  }
  .alat-search-input::-webkit-search-cancel-button { display: none; }
  .alat-search-clear {
    border: none; background: none; color: var(--muted); font-size: 1.4rem; line-height: 1;
    cursor: pointer; padding: .25rem .4rem;
  }
  .alat-search-clear:hover { color: var(--navy); }

  /* Carousel Chip 1 Baris + Tombol Panah */
  .alat-chips-carousel {
    position: relative;
    display: flex;
    align-items: center;
    gap: .5rem;
    margin: 1.1rem 0 .25rem;
  }
  .alat-chips {
    display: flex;
    flex-wrap: nowrap;
    gap: .5rem;
    overflow-x: auto;
    padding: .25rem 0 .5rem;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    flex: 1;
    min-width: 0;
  }
  .alat-chips::-webkit-scrollbar { display: none; }

  .alat-chip {
    flex: 0 0 auto;
    min-height: 40px;
    padding: .45rem 1rem;
    border-radius: 999px;
    border: 1.5px solid var(--line);
    background: var(--surface);
    color: var(--ink);
    font: inherit;
    font-size: .9rem;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: background .15s, border-color .15s, color .15s;
  }
  .alat-chip:hover { border-color: var(--blue); color: var(--blue); }
  .alat-chip.aktif { background: var(--blue); border-color: var(--blue); color: #fff; }

  .chip-nav-btn {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid var(--line);
    background: var(--surface);
    color: var(--navy);
    font-size: 1.25rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background .15s, color .15s, border-color .15s;
    margin-bottom: .25rem;
  }
  .chip-nav-btn:hover {
    background: var(--blue);
    border-color: var(--blue);
    color: #fff;
  }
  .chip-nav-btn.is-disabled {
    opacity: .35;
    pointer-events: none;
  }
  @media (max-width: 640px) {
    .chip-nav-btn { display: none; }
    .alat-chips-carousel { margin: 1rem -1.25rem .25rem; }
    .alat-chips { padding: .25rem 1.25rem .5rem; }
  }

  .alat-count { margin: .25rem 0 1rem; font-size: .9rem; color: var(--muted); }

  .alat-grid { display: grid; gap: .9rem; grid-template-columns: repeat(2, 1fr); }
  @media (min-width: 700px)  { .alat-grid { grid-template-columns: repeat(3, 1fr); gap: 1.1rem; } }
  @media (min-width: 1000px) { .alat-grid { grid-template-columns: repeat(4, 1fr); gap: 1.25rem; } }

  /* Sembunyikan label kategori saat sedang memfilter 1 kategori spesifik */
  .alat-grid.hide-kat .alat-kartu-kat {
    display: none;
  }

  .alat-kartu {
    display: flex; flex-direction: column; background: var(--surface); border: 1px solid var(--line);
    border-radius: 8px; overflow: hidden; text-decoration: none; color: inherit;
    transition: border-color .15s, opacity .4s ease-out, transform .4s ease-out;
  }
  .alat-kartu:hover, .alat-kartu:focus-visible { border-color: var(--blue); }
  .alat-kartu:hover h3, .alat-kartu:focus-visible h3 { color: var(--blue); }
  .alat-kartu-img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; background: #e2e8f0; display: block; }
  .alat-kartu-body { padding: .7rem .85rem .85rem; display: flex; flex-direction: column; gap: .2rem; }
  .alat-kartu-body h3 { margin: 0; font-size: .96rem; font-weight: 600; line-height: 1.35; color: var(--navy); }
  .alat-kartu-kat { font-size: .8rem; color: var(--muted); }

  .alat-kosong { text-align: center; padding: 2.5rem 1rem; color: var(--muted); }

  /* === 3. HALAMAN KATEGORI (?kategori=...) === */
  .alat-kategori-page { max-width: 1080px; margin: 0 auto; padding: 2.5rem 1.25rem 4.5rem; }
  .alat-btn-back {
    display: inline-flex; align-items: center; gap: .4rem; padding: .55rem 1.1rem; border-radius: 999px;
    background: var(--surface); border: 1px solid var(--line); color: var(--navy);
    font-size: .88rem; font-weight: 600; text-decoration: none; margin-bottom: 1.75rem; transition: all .2s;
  }
  .alat-btn-back:hover { border-color: var(--blue); color: var(--blue); }

  .alat-kategori-header {
    background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
    padding: 2rem; margin-bottom: 2rem;
  }
  .alat-kategori-meta {
    font-size: .78rem; font-weight: 700; color: var(--blue); letter-spacing: .06em;
    text-transform: uppercase; margin-bottom: .4rem;
  }
  .alat-kategori-header h1 { margin: 0 0 .65rem; font-size: clamp(1.6rem, 3vw, 2.25rem); color: var(--navy); }
  .alat-kategori-header p { margin: 0; font-size: 1rem; line-height: 1.65; color: var(--muted); max-width: 720px; }

  .alat-list { display: flex; flex-direction: column; gap: 1.75rem; }

  .alat-detail-card {
    position: relative; background: var(--surface); border: 1px solid var(--line);
    border-radius: var(--radius); overflow: hidden; display: grid; grid-template-columns: 1fr;
    scroll-margin-top: 90px; content-visibility: auto; contain-intrinsic-size: auto 320px;
    transition: border-color .3s, box-shadow .3s, opacity .4s ease-out, transform .4s ease-out;
  }
  .alat-detail-card.is-targeted {
    border-color: var(--blue);
    box-shadow: 0 0 0 4px rgba(20,84,223,.18), 0 12px 28px rgba(7,29,73,.12);
  }
  @media (min-width: 820px) { .alat-detail-card { grid-template-columns: 320px 1fr; } }

  .alat-detail-media { position: relative; background: #e2e8f0; min-height: 200px; }
  .alat-detail-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
  @media (min-width: 820px) {
    .alat-detail-media { min-height: 0; }
    .alat-detail-media img { position: absolute; inset: 0; }
  }

  .alat-detail-body { padding: 1.5rem 3.5rem 1.65rem 1.75rem; display: flex; flex-direction: column; justify-content: center; }
  .alat-detail-body h2 { margin: 0 0 .55rem; font-size: 1.45rem; color: var(--navy); }
  .alat-desc { margin: 0; line-height: 1.6; color: var(--ink); font-size: .96rem; font-weight: 500; }
  .alat-uraian { margin: .85rem 0 0; line-height: 1.7; color: var(--muted); font-size: .94rem; }
  .alat-stamet-box {
    margin-top: 1.1rem; background: #f8fafc; border: 1px solid var(--line);
    border-radius: 6px; padding: .85rem 1rem; font-size: .91rem; line-height: 1.65; color: var(--ink);
  }
  .alat-stamet-box strong { color: var(--navy); }

  /* Teks biru komponen yang bisa diklik */
  .komponen-link {
    background: none;
    border: none;
    padding: 0;
    margin: 0;
    font: inherit;
    font-weight: 600;
    color: var(--blue);
    text-decoration: underline;
    text-underline-offset: 3px;
    cursor: pointer;
  }
  .komponen-link:hover { color: var(--blue2); }

  /* Pop-up kecil komponen (klik di mana pun untuk tutup) */
  .komponen-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(7, 29, 73, 0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    z-index: 10000;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
  }
  .komponen-backdrop.show {
    opacity: 1;
    pointer-events: auto;
  }
  .komponen-popup {
    background: #fff;
    border-radius: 12px;
    width: 100%;
    max-width: 340px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(7, 29, 73, 0.25);
    transform: translateY(10px);
    transition: transform 0.2s ease;
  }
  .komponen-backdrop.show .komponen-popup {
    transform: translateY(0);
  }
  .komponen-popup img {
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
    display: block;
    background: #e2e8f0;
  }
  .komponen-popup-body {
    padding: 0.9rem 1.1rem 1.1rem;
  }
  .komponen-popup-body h3 {
    margin: 0 0 0.35rem;
    font-size: 1.05rem;
    color: var(--navy);
  }
  .komponen-popup-body p {
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.55;
    color: var(--muted);
  }

  .alat-share {
    position: absolute; top: 14px; right: 14px; z-index: 5; width: 40px; height: 40px; border-radius: 50%;
    border: 1px solid var(--line); background: rgba(255,255,255,.92); color: var(--navy);
    display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
    box-shadow: 0 4px 12px rgba(7,29,73,.08); transition: all .2s ease;
  }
  .alat-share:hover { border-color: var(--blue); color: var(--blue); background: #eef4ff; }

  .alat-toast {
    position: fixed; left: 50%; bottom: 28px; transform: translate(-50%, 16px);
    background: var(--navy); color: #fff; padding: .7rem 1.25rem; border-radius: 999px;
    font-size: .88rem; font-weight: 600; box-shadow: 0 12px 28px rgba(7,29,73,.28);
    opacity: 0; pointer-events: none; transition: opacity .25s ease, transform .25s ease; z-index: 9999;
  }
  .alat-toast.show { opacity: 1; transform: translate(-50%, 0); }

  /* === 4. ANIMASI SCROLL REVEAL (ringan: hanya opacity & translateY, tanpa will-change) === */
  .reveal {
    opacity: 0;
    transform: translateY(14px);
  }
  .reveal.is-visible {
    opacity: 1;
    transform: none;
  }
  @keyframes gantiGrid {
    from { opacity: .45; }
    to { opacity: 1; }
  }
  .alat-grid.ganti { animation: gantiGrid .22s ease-out; }

  @media (prefers-reduced-motion: reduce) {
    .hero-content, .alat-grid.ganti { animation: none; }
    .reveal { opacity: 1; transform: none; transition: none; }
  }

  @media (max-width: 768px) {
    .alat-detail-body { padding: 1.25rem 1.25rem 1.5rem; }
    .alat-kategori-header { padding: 1.4rem; }
  }
</style>

<div class="alat-page">

<?php if ($kategoriAktif !== null): ?>
  <!-- === MODE: HALAMAN KATEGORI (?kategori=...) === -->
  <main class="alat-kategori-page">
    <a href="alat.php#daftar-alat" class="alat-btn-back">← Kembali ke Semua Alat</a>

    <div class="alat-kategori-header reveal is-visible">
      <div class="alat-kategori-meta"><?= e(count($kategoriAktif['alat']) . ' Instrumen') ?></div>
      <h1><?= e($kategoriAktif['nama']) ?></h1>
      <p><?= e($kategoriAktif['ringkasan']) ?></p>
    </div>

    <div class="alat-list">
      <?php foreach ($kategoriAktif['alat'] as $item): ?>
        <?php $alatSlug = alat_slug($item['nama']); ?>
        <article class="alat-detail-card reveal" id="<?= e($alatSlug) ?>">
          <button type="button" class="alat-share" data-slug="<?= e($alatSlug) ?>" data-nama="<?= e($item['nama']) ?>" title="Salin link <?= e($item['nama']) ?>" aria-label="Salin link <?= e($item['nama']) ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="18" cy="5" r="3"></circle>
              <circle cx="6" cy="12" r="3"></circle>
              <circle cx="18" cy="19" r="3"></circle>
              <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
              <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
            </svg>
          </button>

          <div class="alat-detail-media">
            <img src="<?= e(alat_thumb($item['foto'])) ?>" alt="<?= e($item['nama']) ?>" loading="lazy" decoding="async" onerror="this.parentElement.style.display='none'">
          </div>

          <div class="alat-detail-body">
            <h2><?= e($item['nama']) ?></h2>
            <p class="alat-desc"><?= e($item['deskripsi']) ?></p>

            <?php if (!empty($item['uraian'])): ?>
              <p class="alat-uraian"><?= $item['uraian'] ?></p>
            <?php endif; ?>

            <?php if (!empty($item['di_stamet'])): ?>
              <div class="alat-stamet-box">
                <strong>Di Stamet Supadio.</strong> <?= e($item['di_stamet']) ?>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </main>

  <div id="alatToast" class="alat-toast" role="status" aria-live="polite">Link berhasil disalin</div>

  <!-- Pop-up kecil komponen -->
  <div id="komponenBackdrop" class="komponen-backdrop" aria-hidden="true">
    <div class="komponen-popup" role="dialog" aria-modal="true" aria-labelledby="komponenJudul">
      <img id="komponenFoto" src="" alt="">
      <div class="komponen-popup-body">
        <h3 id="komponenJudul"></h3>
        <p id="komponenKet"></p>
      </div>
    </div>
  </div>

  <script>
    function highlightTarget() {
      const hash = window.location.hash.substring(1);
      if (!hash) return;
      const target = document.getElementById(hash);
      if (!target) return;
      target.classList.add('is-visible', 'is-targeted');
      setTimeout(() => target.classList.remove('is-targeted'), 2800);
    }
    window.addEventListener('DOMContentLoaded', highlightTarget);
    window.addEventListener('hashchange', highlightTarget);

    // Animasi scroll ringan di halaman detail alat
    const detailCards = document.querySelectorAll('.alat-detail-card.reveal');
    if ('IntersectionObserver' in window) {
      const obs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });
      detailCards.forEach(el => obs.observe(el));
    } else {
      detailCards.forEach(el => el.classList.add('is-visible'));
    }

    // Pop-up kecil komponen
    const dataKomponen = {
      'hook-gauge': {
        nama: 'Hook Gauge & Still Well',
        foto: <?= json_encode(alat_thumb('assets/img/alat/hook gauge.JPG')) ?>,
        ket: 'Alat berbentuk kail berskala yang dipasang di atas bejana penenang (still well) untuk mengukur perubahan tinggi permukaan air secara manual (1 putaran mikrometer = 1 mm).'
      },
      'water-level': {
        nama: 'Sensor Water Level',
        foto: <?= json_encode(alat_thumb('assets/img/alat/water level, water temp.JPG')) ?>,
        ket: 'Sensor ultrasonik otomatis yang memancarkan gelombang ke permukaan air untuk memantau perubahan tinggi muka air di dalam panci penguapan.'
      },
      'water-temp': {
        nama: 'Termometer Air (Water Temp)',
        foto: <?= json_encode(alat_thumb('assets/img/alat/water level, water temp.JPG')) ?>,
        ket: 'Mengukur suhu permukaan air panci penguapan menggunakan elemen Pt100 (digital) atau termometer apung konvensional.'
      },
      'tipping-bucket': {
        nama: 'Tipping Bucket',
        foto: <?= json_encode(alat_thumb('assets/img/alat/tippingbucket.JPG')) ?>,
        ket: 'Mekanisme ember jungkir di dalam ARG yang berjungkir tiap kapasitas tertentu (umumnya 0,2 mm) dan memicu pulsa listrik ke data logger.'
      },
      'cup-counter': {
        nama: 'Anemometer (Cup Counter)',
        foto: <?= json_encode(alat_thumb('assets/img/alat/anemometer.jpg')) ?>,
        ket: 'Mengukur kecepatan angin berdasarkan jumlah putaran tiga cawan (cup) dalam selang waktu tertentu, baik secara mekanis maupun digital (m/s).'
      },
      'anemometer-05': {
        nama: 'Anemometer 0,5 m',
        foto: <?= json_encode(alat_thumb('assets/img/alat/anemometer 0.5 m.jpg')) ?>,
        ket: 'Dipasang pada ketinggian 0,5 meter di atas permukaan tanah untuk mengukur pergerakan angin dekat permukaan.'
      },
      'anemometer-1': {
        nama: 'Anemometer 1 m',
        foto: <?= json_encode(alat_thumb('assets/img/alat/anemometer 1 m.JPG')) ?>,
        ket: 'Dipasang pada ketinggian 1 meter di atas permukaan tanah untuk kebutuhan mikrometeorologi dan pendukung perhitungan penguapan.'
      },
      'anemometer-awos': {
        nama: 'Anemometer AWOS',
        foto: <?= json_encode(alat_thumb('assets/img/alat/anemometer awos.JPG')) ?>,
        ket: 'Sensor arah dan kecepatan angin otomatis yang terintegrasi dengan sistem AWOS di area landasan pacu untuk mendukung keselamatan penerbangan.'
      }
    };

    const backdrop = document.getElementById('komponenBackdrop');
    const kpFoto = document.getElementById('komponenFoto');
    const kpJudul = document.getElementById('komponenJudul');
    const kpKet = document.getElementById('komponenKet');

    document.addEventListener('click', (ev) => {
      const btn = ev.target.closest('.komponen-link');
      if (btn) {
        const info = dataKomponen[btn.dataset.komponen];
        if (!info) return;
        kpFoto.src = info.foto;
        kpFoto.alt = info.nama;
        kpJudul.textContent = info.nama;
        kpKet.textContent = info.ket;
        backdrop.classList.add('show');
        backdrop.setAttribute('aria-hidden', 'false');
        return;
      }

      if (backdrop.classList.contains('show')) {
        backdrop.classList.remove('show');
        backdrop.setAttribute('aria-hidden', 'true');
      }
    });

    const toast = document.getElementById('alatToast');
    let toastTimer = null;

    function showToast(message) {
      toast.textContent = message;
      toast.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
    }

    document.querySelectorAll('.alat-share').forEach(btn => {
      btn.addEventListener('click', async () => {
        const slug = btn.getAttribute('data-slug');
        const nama = btn.getAttribute('data-nama');
        const url = `${window.location.origin}${window.location.pathname}${window.location.search}#${slug}`;
        try {
          if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(url);
          } else {
            const temp = document.createElement('input');
            temp.value = url;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            temp.remove();
          }
          showToast(`Link "${nama}" berhasil disalin`);
        } catch (err) {
          prompt(`Salin link untuk ${nama}:`, url);
        }
      });
    });
  </script>

<?php else: ?>
  <!-- === MODE: HALAMAN UTAMA (HERO + CARI + CAROUSEL CHIP + GRID) === -->
  <section class="hero-intro">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-inner">
      <div class="hero-content">
        <h1>Informasi Alat Operasional Stasiun Meteorologi Supadio</h1>
        <p>
          Mengenal alat pengamatan cuaca di Stamet Supadio, mulai dari foto, kegunaan, hingga unsur cuaca yang diukur tiap alat.
        </p>
        <a href="#daftar-alat" class="hero-cta">Lihat semua alat</a>
      </div>
    </div>
  </section>

  <section class="alat-daftar" id="daftar-alat">
    <div class="alat-wrap">

      <div class="alat-search">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="search" id="alatCari" class="alat-search-input" placeholder="Cari nama alat (contoh: hujan, angin, radar)" enterkeyhint="search" autocomplete="off" aria-label="Cari alat">
        <button type="button" id="alatCariHapus" class="alat-search-clear" aria-label="Hapus pencarian" hidden>×</button>
      </div>

      <!-- Carousel Chip 1 Baris -->
      <div class="alat-chips-carousel">
        <button type="button" class="chip-nav-btn" id="chipPrev" aria-label="Geser kategori ke kiri">‹</button>
        <div class="alat-chips" id="chipTrack" role="group" aria-label="Filter kategori">
          <button type="button" class="alat-chip aktif" data-filter="semua" aria-pressed="true">Semua (<?= count($semuaAlat) ?>)</button>
          <?php foreach ($kategoriAlat as $kat): ?>
            <button type="button" class="alat-chip" data-filter="<?= e($kat['id']) ?>" aria-pressed="false"><?= e($kat['nama']) ?></button>
          <?php endforeach; ?>
        </div>
        <button type="button" class="chip-nav-btn" id="chipNext" aria-label="Geser kategori ke kanan">›</button>
      </div>

      <p class="alat-count" id="alatJumlah" aria-live="polite"><?= count($semuaAlat) ?> alat</p>

      <div class="alat-grid" id="alatGrid">
        <?php foreach ($semuaAlat as $n => $a): ?>
          <a class="alat-kartu reveal"
             href="alat.php?kategori=<?= e($a['kategori_id']) ?>#<?= e(alat_slug($a['nama'])) ?>"
             data-kategori="<?= e($a['kategori_id']) ?>"
             data-cari="<?= e(strtolower($a['nama'] . ' ' . $a['kategori_nama'])) ?>">
            <img class="alat-kartu-img" src="<?= e(alat_thumb($a['foto'])) ?>" alt="<?= e($a['nama']) ?>"<?= $n < 8 ? '' : ' loading="lazy"' ?> decoding="async" onerror="this.style.visibility='hidden'">
            <div class="alat-kartu-body">
              <h3><?= e($a['nama']) ?></h3>
              <span class="alat-kartu-kat"><?= e($a['kategori_nama']) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <p class="alat-kosong" id="alatKosong" hidden>Tidak ada alat yang cocok. Coba kata kunci lain atau pilih kategori "Semua".</p>

    </div>
  </section>

  <script>
    (function () {
      const grid = document.getElementById('alatGrid');
      const kartu = Array.from(document.querySelectorAll('.alat-kartu'));
      const chips = Array.from(document.querySelectorAll('.alat-chip'));
      const chipTrack = document.getElementById('chipTrack');
      const chipPrev = document.getElementById('chipPrev');
      const chipNext = document.getElementById('chipNext');
      const input = document.getElementById('alatCari');
      const hapus = document.getElementById('alatCariHapus');
      const jumlah = document.getElementById('alatJumlah');
      const kosong = document.getElementById('alatKosong');
      const valid = new Set(chips.map(c => c.dataset.filter));
      let filter = 'semua';

      // Scroll reveal ringan (tidak merender ulang saat mengetik di search bar)
      if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              obs.unobserve(entry.target);
            }
          });
        }, { threshold: 0.05, rootMargin: '0px 0px -15px 0px' });
        kartu.forEach(k => obs.observe(k));
      } else {
        kartu.forEach(k => k.classList.add('is-visible'));
      }

      function transisiGrid() {
        grid.classList.remove('ganti');
        void grid.offsetWidth;
        grid.classList.add('ganti');
      }

      function updateChipArrows() {
        if (!chipTrack) return;
        const maxScroll = chipTrack.scrollWidth - chipTrack.clientWidth;
        chipPrev.classList.toggle('is-disabled', chipTrack.scrollLeft <= 2);
        chipNext.classList.toggle('is-disabled', chipTrack.scrollLeft >= maxScroll - 2);
      }

      if (chipPrev && chipNext && chipTrack) {
        chipPrev.addEventListener('click', () => chipTrack.scrollBy({ left: -260, behavior: 'smooth' }));
        chipNext.addEventListener('click', () => chipTrack.scrollBy({ left: 260, behavior: 'smooth' }));
        let menunggu = false;
        chipTrack.addEventListener('scroll', () => {
          if (menunggu) return;
          menunggu = true;
          requestAnimationFrame(() => { updateChipArrows(); menunggu = false; });
        }, { passive: true });
        window.addEventListener('resize', updateChipArrows);
        updateChipArrows();
      }

      function terapkan(perbaruiUrl) {
        const kata = input.value.toLowerCase().trim();
        let tampil = 0;

        kartu.forEach(k => {
          const cocokKategori = filter === 'semua' || k.dataset.kategori === filter;
          const cocokKata = !kata || k.dataset.cari.includes(kata);
          const ok = cocokKategori && cocokKata;
          k.hidden = !ok;
          if (ok) {
            tampil++;
            // Hanya paksa langsung terlihat saat pengguna aktif memfilter/mencari
            if (perbaruiUrl) k.classList.add('is-visible');
          }
        });

        jumlah.textContent = tampil + ' alat';
        kosong.hidden = tampil !== 0;
        hapus.hidden = !kata;

        // Sembunyikan label kategori jika sedang memfilter 1 kategori tertentu
        grid.classList.toggle('hide-kat', filter !== 'semua');

        chips.forEach(c => {
          const aktif = c.dataset.filter === filter;
          c.classList.toggle('aktif', aktif);
          c.setAttribute('aria-pressed', aktif ? 'true' : 'false');
        });

        if (perbaruiUrl) {
          const p = new URLSearchParams();
          if (filter !== 'semua') p.set('f', filter);
          if (kata) p.set('q', input.value.trim());
          const qs = p.toString();
          history.replaceState(null, '', location.pathname + (qs ? '?' + qs : '') + location.hash);
        }
      }

      chips.forEach(c => c.addEventListener('click', () => {
        filter = c.dataset.filter;
        terapkan(true);
        transisiGrid();
      }));
      input.addEventListener('input', () => terapkan(true));
      hapus.addEventListener('click', () => { input.value = ''; terapkan(true); input.focus(); });

      const params = new URLSearchParams(location.search);
      const f = params.get('f');
      if (f && valid.has(f)) filter = f;
      input.value = params.get('q') || '';
      terapkan(false);

      if (filter !== 'semua') {
        const aktif = chips.find(c => c.dataset.filter === filter);
        if (aktif) aktif.scrollIntoView({ inline: 'center', block: 'nearest' });
      }
      setTimeout(updateChipArrows, 100);
    })();
  </script>
<?php endif; ?>

</div>

<?php
if (file_exists(__DIR__ . '/includes/footer.php')) {
    include __DIR__ . '/includes/footer.php';
}
?>