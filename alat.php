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
function alat_full(string $foto): string {
    $f = 'assets/img/alat/full/' . basename($foto);
    return file_exists(__DIR__ . '/' . $f) ? $f : $foto;
}

// cara_kerja boleh berupa teks biasa atau daftar langkah (array). Untuk pencarian, ratakan jadi teks.
function alat_teks_cara($cara): string {
    return is_array($cara) ? implode(' ', $cara) : (string) $cara;
}

function alat_thumb(string $foto): string {
    $thumb = 'assets/img/alat/thumb/' . basename($foto);
    return file_exists(__DIR__ . '/' . $thumb) ? $thumb : $foto;
}

$kategoriAlat = [
    [
        'id' => 'curah-hujan',
        'nama' => 'Curah Hujan & Penguapan',
        'ringkasan' => 'Alat untuk mengukur jumlah curah hujan, lama dan tingkat kelebatan hujan, laju penguapan air, serta tinggi dan suhu air di Taman Alat Stamet Supadio.',
        'alat' => [
            [
                'nama' => 'Penakar Hujan OBS',
                'foto' => 'assets/img/alat/obsnew.jpeg',
                'deskripsi' => 'Penakar hujan manual (ombrometer) yang dipakai untuk mengukur total curah hujan selama 24 jam dalam satuan milimeter (mm).',
                'cara_kerja' => 'Air hujan masuk lewat corong lalu mengalir dan terkumpul di dalam tabung penampung. Pada jam pengamatan, air yang tertampung dituang ke <button type="button" class="komponen-link" data-komponen="gelas-ukur">gelas ukur berskala</button> untuk dibaca dalam milimeter. Jika airnya melebihi kapasitas gelas ukur, pengukuran dilakukan beberapa kali sampai seluruh air terukur, lalu hasilnya dijumlahkan.',
                'uraian' => 'Alat ini tidak mencatat sendiri, jadi hanya memberi jumlah hujan per pengamatan dan tidak menunjukkan kapan hujan mulai dan berhenti. Pengamatan dilakukan setiap hari pukul 07.00 waktu setempat, sesuai ketentuan BMKG.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Penakar Hujan Hellman',
                'foto' => 'assets/img/alat/newhellman.jpeg',
                'deskripsi' => 'Penakar hujan otomatis yang mencatat jumlah, lama, dan waktu terjadinya hujan dalam bentuk garis grafik pada kertas pias.',
                'cara_kerja' => 'Air hujan masuk melalui corong ke tabung yang berisi pelampung. Saat permukaan air naik, pelampung ikut terangkat dan menggerakkan pena yang menggambar grafik pada <button type="button" class="komponen-link" data-komponen="hellman-closeup">kertas pias</button>. Tinggi garis menunjukkan jumlah hujan. Begitu curah hujan mencapai 10 mm, air keluar otomatis lewat pipa hevel sehingga pena turun lagi ke angka 0 dan siap mencatat kembali jika hujan masih turun. Silinder pias diputar oleh jam berpegas yang harus diputar ulang secara berkala, dan penanya memakai tinta jenis cartridge.',
                'uraian' => 'Dari grafiknya bisa diketahui lama hujan, intensitasnya dalam selang waktu tertentu, dan kapan hujan terjadi. Di Stamet Supadio, kertas pias Hellman diambil dan diganti setiap pagi pukul 07.00 waktu setempat.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Open Pan Evaporimeter',
                'foto' => 'assets/img/alat/evaporimeternew.jpeg',
                'deskripsi' => 'Panci penguapan berbentuk bulat berdiameter 120 cm berbahan stainless steel untuk mengukur seberapa cepat air menguap dalam waktu tertentu.',
                'cara_kerja' => 'Panci diisi air lalu dibiarkan terbuka terkena matahari dan angin, sehingga air perlahan menguap dan tinggi permukaannya turun. Tinggi air diukur dengan <button type="button" class="komponen-link" data-komponen="hook-gauge">hook gauge &amp; still well</button>: hook gauge dipasang di atas still well, sekrup diputar pelan sampai ujung kailnya tepat menyentuh permukaan air, lalu skalanya dibaca. Besar penguapan didapat dari selisih tinggi air antar pengamatan, dengan memperhitungkan curah hujan yang ikut masuk ke panci.',
                'uraian' => 'Selain pengukuran manual itu, panci dilengkapi sensor <button type="button" class="komponen-link" data-komponen="water-level">water level</button> otomatis yang memakai gelombang ultrasonik, <button type="button" class="komponen-link" data-komponen="water-temp">termometer air</button> untuk memantau suhu air, serta <button type="button" class="komponen-link" data-komponen="cup-counter">anemometer cup counter</button> untuk mengukur angin di sekitar panci.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'suhu-tekanan',
        'nama' => 'Suhu, Kelembaban & Tekanan',
        'ringkasan' => 'Peralatan untuk memantau suhu udara harian (terendah dan tertinggi), tingkat kelembaban udara, serta tekanan udara di permukaan stasiun.',
        'alat' => [
            [
                'nama' => 'Sangkar Meteorologi',
                'foto' => 'assets/img/alat/newsangkarmeteo.jpeg',
                'deskripsi' => 'Bangunan kecil berbentuk kotak berventilasi untuk melindungi alat pengukur suhu dan kelembaban dari sinar matahari langsung dan hujan, tanpa menghambat aliran udara.',
                'cara_kerja' => 'Dindingnya berkisi ganda sehingga udara bebas keluar masuk, tetapi sinar matahari langsung dan air hujan tidak mengenai alat di dalamnya. Atapnya dua lapis dengan ruang udara di antaranya, dan lantainya tersusun berselang seling untuk menjaga ventilasi. Bagian dalam dan luar dicat putih dengan cat yang tidak menyerap air agar pemanasan akibat radiasi berkurang. Alat di dalamnya juga dipasang tidak menyentuh dinding, supaya yang terbaca benar mewakili suhu udara sekitar.',
                'uraian' => 'Di dalam sangkar ini ditempatkan termometer konvensional (maksimum, minimum, bola kering, bola basah), thermohygrograph, sensor digital, serta barometer digital.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Termometer Bola Kering & Bola Basah',
                'foto' => 'assets/img/alat/termobbbk.jpeg',
                'deskripsi' => 'Sepasang termometer air raksa di dalam sangkar meteorologi untuk mengetahui suhu udara saat itu dan menghitung kelembaban udara.',
                'cara_kerja' => 'Termometer bola kering dibiarkan terbuka sehingga langsung menunjukkan suhu udara. Ujung sensor termometer bola basah dibungkus kain atau sumbu yang selalu basah. Saat udara melewatinya, air menguap dan menyerap panas, sehingga suhunya lebih rendah daripada bola kering. Selisih pembacaan keduanya dipakai untuk menentukan kelembaban relatif udara (%RH).',
                'uraian' => '',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Thermohygrograph',
                'foto' => 'assets/img/alat/thermo.jpeg',
                'deskripsi' => 'Alat pencatat otomatis yang merekam perubahan suhu dan kelembaban udara secara bersamaan dalam bentuk grafik pada kertas pias.',
                'cara_kerja' => 'Suhu diukur dengan lempeng bimetal, yaitu dua logam yang memuai berbeda sehingga melengkung saat suhu berubah. Kelembaban diukur dengan berkas rambut atau serat khusus yang memanjang saat udara lembab dan memendek saat udara kering. Gerakan keduanya diteruskan ke dua pena terpisah yang menggambar garis grafik pada pias di silinder yang berputar.',
                'uraian' => 'Alat ini diletakkan di dalam sangkar meteorologi. Di Stamet Supadio, kertas pias thermohygrograph diambil dan diganti setiap hari Senin.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Sensor Suhu & Kelembaban',
                'foto' => 'assets/img/alat/vaisala.jpeg',
                'deskripsi' => 'Sensor digital otomatis (menggunakan <button type="button" class="komponen-link" data-komponen="vaisala-probe">probe Vaisala</button>) untuk mengukur suhu dan kelembaban udara secara terus menerus.',
                'cara_kerja' => 'Probe memakai dua sensor: Pt100 untuk suhu dan sensor kapasitif HUMICAP untuk kelembaban. Saat suhu berubah, hambatan listrik Pt100 ikut berubah (naik saat suhu naik, turun saat suhu turun). Saat kelembaban berubah, kapasitansi sensor kelembaban ikut berubah. Perubahan itu diubah menjadi sinyal listrik, diolah menjadi suhu (°C) dan kelembaban relatif (%RH), lalu dikirim ke data logger.',
                'uraian' => 'Sensor ini terhubung langsung ke sistem pengamatan otomatis (AWS) sehingga datanya dapat dipantau langsung tanpa perlu pembacaan manual.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Barometer',
                'foto' => 'assets/img/alat/newbarometer.jpeg',
                'deskripsi' => 'Alat pengukur tekanan udara konvensional berbentuk tabung berisi air raksa.',
                'cara_kerja' => 'Tekanan udara luar menekan permukaan air raksa sehingga tinggi cairan di dalam tabung naik atau turun mengikuti tekanan. Pengamat membaca tinggi air raksa pada skala tabung, lalu hasilnya dikoreksi dengan suhu udara di sekitar alat.',
                'uraian' => '',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Barograf',
                'foto' => 'assets/img/alat/barographnew.jpeg',
                'deskripsi' => 'Alat yang mencatat perubahan tekanan udara terhadap waktu secara otomatis dalam bentuk grafik pada kertas pias.',
                'cara_kerja' => 'Di dalamnya ada kapsul logam kedap udara (aneroid) yang mengembang saat tekanan naik dan mengempis saat tekanan turun. Gerakan kapsul diteruskan lewat tuas pengungkit ke pena pencatat, yang menggores kertas grafik pada drum yang berputar pelan. Hasilnya berupa grafik tekanan udara terhadap waktu.',
                'uraian' => 'Di Stamet Supadio, kertas pias barograf diambil dan diganti setiap pagi pukul 08.00 waktu setempat.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'angin',
        'nama' => 'Angin (Arah & Kecepatan)',
        'ringkasan' => 'Alat untuk mengetahui dari mana arah angin bertiup serta seberapa kencang kecepatannya, baik secara manual maupun otomatis untuk cuaca dan penerbangan.',
        'alat' => [
            [
                'nama' => 'Anemometer',
                'foto' => 'assets/img/alat/anemometernew.jpeg',
                'deskripsi' => 'Alat pengukur arah dan kecepatan angin secara manual maupun otomatis guna mendukung pengamatan cuaca dan keselamatan penerbangan.',
                'cara_kerja' => 'Angin mendorong tiga cawan (cup) sehingga rangkaian cawan berputar pada porosnya. Makin kencang angin, makin cepat putarannya, sehingga kecepatan angin ditentukan dari jumlah putaran dalam selang waktu tertentu. Pada tipe konvensional, putaran diteruskan secara mekanis ke penghitung (counter). Pada tipe digital, putaran dibaca sensor di dalam housing, diubah menjadi sinyal listrik, lalu ditampilkan sebagai kecepatan angin dalam m/s.',
                'uraian' => 'Beberapa jenis anemometer yang ada meliputi <button type="button" class="komponen-link" data-komponen="cup-counter">Anemometer Cup Counter</button>, <button type="button" class="komponen-link" data-komponen="anemometer-05">Anemometer 0,5 m</button>, <button type="button" class="komponen-link" data-komponen="anemometer-1">Anemometer 1 m</button> di dekat panci penguapan, serta <button type="button" class="komponen-link" data-komponen="anemometer-awos">Anemometer AWOS</button> untuk kebutuhan bandara.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'radiasi',
        'nama' => 'Radiasi & Penyinaran Matahari',
        'ringkasan' => 'Peralatan untuk mencatat berapa lama matahari bersinar dalam sehari serta mengukur kuatnya radiasi matahari yang sampai ke permukaan bumi.',
        'alat' => [
            [
                'nama' => 'Campbell Stokes',
                'foto' => 'assets/img/alat/campbellstokesnew.jpeg',
                'deskripsi' => 'Alat pencatat lama penyinaran matahari harian yang memakai bola kaca pejal untuk memfokuskan cahaya matahari ke kertas pias.',
                'cara_kerja' => 'Bola kaca bekerja seperti lensa yang memfokuskan sinar matahari ke pias, sehingga meninggalkan bekas bakar. Seiring matahari bergerak dari timur ke barat, titik fokus ikut berpindah dan membentuk jejak memanjang. Panjang jejak dibaca dengan skala untuk mengetahui lama penyinaran dalam jam. Jika matahari tertutup awan, cahayanya tidak cukup kuat untuk membakar pias sehingga jejaknya terputus.',
                'uraian' => 'Jenis pias yang dipasang mengikuti posisi matahari: <button type="button" class="komponen-link" data-komponen="pias-panjang">lengkung panjang</button> (15 Okt sampai 29 Feb), <button type="button" class="komponen-link" data-komponen="pias-lurus">lurus</button> (1 Mar sampai 11 Apr dan 3 Sep sampai 14 Okt), serta <button type="button" class="komponen-link" data-komponen="pias-pendek">lengkung pendek</button> (12 Apr sampai 2 Sep).',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Pyranometer',
                'foto' => 'assets/img/alat/pyranometernew.jpeg',
                'deskripsi' => 'Sensor pengukur kekuatan radiasi matahari yang mencapai permukaan bumi dalam satuan W/m².',
                'cara_kerja' => 'Pada pyranometer jenis thermopile, yang paling umum dipakai, sensor di bawah kubah kaca bening menyerap radiasi matahari dan menjadi hangat. Perbedaan suhu di dalam sensor menghasilkan tegangan listrik kecil yang sebanding dengan kuatnya radiasi. Sinyal ini dicatat data logger sebagai nilai intensitas radiasi.',
                'uraian' => '',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'udara-atas',
        'nama' => 'Pengamatan Udara Atas',
        'ringkasan' => 'Peralatan untuk mengetahui kondisi cuaca ke arah atas (suhu, kelembaban, tekanan, serta arah dan kecepatan angin) hingga lapisan atmosfer atas.',
        'alat' => [
            [
                'nama' => 'Radiosonde',
                'foto' => 'assets/img/alat/rason.jpeg',
                'deskripsi' => 'Alat pemancar cuaca yang diterbangkan menggunakan balon berisi gas hidrogen untuk mengirim data lapisan udara atas secara langsung.',
                'cara_kerja' => [
                    '<strong>Peluncuran.</strong> Transmitter radiosonde diikatkan ke balon cuaca lalu dilepas ke udara.',
                    '<strong>Pengiriman data.</strong> Selama naik, sensor mengukur tekanan, suhu, kelembaban, serta arah dan kecepatan angin di tiap ketinggian, lalu mengirimkannya terus ke stasiun penerima di darat.',
                    '<strong>Jatuh kembali.</strong> Setelah mencapai ketinggian tertentu, balon pecah dan perangkat jatuh ke permukaan.',
                ],
                'uraian' => 'Selain balon, perangkat ini terdiri dari <button type="button" class="komponen-link" data-komponen="rason-unwinder">unwinder</button> dan <button type="button" class="komponen-link" data-komponen="rason-transmitter">transmitter</button>. Balon rutin dilepaskan dua kali sehari pada 00 UTC dan 12 UTC, yaitu pukul 07.00 dan 19.00 WIB. Datanya dipakai untuk prakiraan cuaca, keselamatan penerbangan, dan analisis kestabilan atmosfer.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Pilot Balon (Pibal)',
                'foto' => 'assets/img/alat/pibal.JPEG',
                'deskripsi' => 'Alat optik untuk pengamatan Pilot Balon (Pibal) guna mengetahui arah dan kecepatan angin di berbagai ketinggian udara.',
                'cara_kerja' => [
                    '<strong>Balon dan gas.</strong> Sebuah <button type="button" class="komponen-link" data-komponen="balon-pibal">balon lateks</button> berisi gas hidrogen dilepaskan agar naik dengan kecepatan tetap. Saat malam hari, balon diberi lampu kecil agar tetap terlihat.',
                    '<strong>Pembidikan.</strong> Pengamat membidik balon memakai <button type="button" class="komponen-link" data-komponen="theodolite">teropong theodolite</button> dan mencatat sudut arah mendatar (azimuth) serta sudut kemiringan (elevasi) setiap menit, sampai balon pecah, masuk awan, atau hilang dari pandangan.',
                    '<strong>Pengolahan data.</strong> Sudut tiap menit dimasukkan ke aplikasi pengolahan Pibal untuk menghitung arah dan kecepatan angin di tiap lapisan ketinggian. Hasilnya diubah menjadi sandi PILOT (PPAA/PPBB) lalu dikirim ke pusat data BMKG.',
                ],
                'uraian' => '',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'otomatis',
        'nama' => 'Sistem Otomatis (AWS & AWOS)',
        'ringkasan' => 'Stasiun pengamatan otomatis terpadu untuk memantau cuaca permukaan dan mendukung operasional penerbangan di Bandara Internasional Supadio.',
        'alat' => [
            [
                'nama' => 'Automatic Weather Station (AWS)',
                'foto' => 'assets/img/alat/awsnew.jpeg',
                'deskripsi' => 'Stasiun pengamatan cuaca otomatis yang mengukur dan menyimpan berbagai unsur cuaca permukaan terus menerus tanpa pencatatan manual.',
                'cara_kerja' => 'Sensor elektronik untuk suhu, kelembaban, tekanan, arah dan kecepatan angin, curah hujan, serta radiasi matahari terhubung ke sebuah data logger. Data logger membaca, mengolah, dan menyimpan data, lalu mengirimkannya secara otomatis lewat jaringan komunikasi ke server BMKG hampir seketika (real time).',
                'uraian' => '',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Automatic Rain Gauge (ARG)',
                'foto' => 'assets/img/alat/arg.jpg',
                'deskripsi' => 'Alat pengukur curah hujan otomatis yang berdiri sendiri dengan prinsip ember jungkir dan langsung mengirim data ke sistem.',
                'cara_kerja' => 'Air hujan masuk melalui corong ke bagian <button type="button" class="komponen-link" data-komponen="tipping-bucket">tipping bucket</button>. Saat wadah kecilnya terisi penuh sesuai kapasitas (misalnya 0,2 mm), ember berjungkir dan membuang air. Tiap satu kali jungkir menghasilkan satu pulsa listrik lewat reed switch, yang dihitung oleh data logger. Jumlah pulsa dikalikan kapasitas ember menjadi nilai curah hujan, jadi makin sering ember berjungkir, makin besar hujan yang tercatat.',
                'uraian' => '',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Automated Weather Observing System (AWOS)',
                'foto' => 'assets/img/alat/awos.jpeg',
                'deskripsi' => 'Automated Weather Observing System (AWOS) adalah sistem pengamatan cuaca otomatis khusus penerbangan di sekitar landasan pacu bandara.',
                'cara_kerja' => 'Sensor di sekitar landasan pacu dan Meteorological Garden mengukur data penting untuk penerbangan secara terus menerus, yaitu angin, suhu, kelembaban, tekanan udara (QNH/QFE), curah hujan, jarak pandang, tinggi dasar awan, dan deteksi petir. Data dikumpulkan lalu ditampilkan langsung di ruang pengamat cuaca dan menara pengawas lalu lintas udara (ATC) sebagai acuan operasional pesawat.',
                'uraian' => 'Di Stamet Supadio terdapat 3 sistem AWOS yang beroperasi, yaitu AWOS 15, AWOS 33, dan AWOS Met Garden.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Ceilometer',
                'foto' => 'assets/img/alat/ceilo.jpeg',
                'deskripsi' => 'Alat pengukur tinggi dasar awan dan tutupan awan secara otomatis yang tergabung dalam sistem AWOS.',
                'cara_kerja' => 'Alat menembakkan pulsa sinar laser lurus ke atas (prinsip LIDAR). Saat sinar mengenai partikel awan, sebagian cahaya memantul kembali ke penerima di alat. Selang waktu antara pancaran dan pantulan dipakai untuk menghitung ketinggian dasar awan dari permukaan tanah, dalam satuan kaki (feet) atau meter.',
                'uraian' => '',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Runway Visual Range (RVR)',
                'foto' => 'assets/img/alat/rvr.jpeg',
                'deskripsi' => 'Alat pengukur jarak pandang mendatar di sepanjang landasan pacu untuk membantu penerbangan saat kabut, asap, atau hujan lebat.',
                'cara_kerja' => 'Sensor di tepi landasan, umumnya berjenis forward scatter meter atau transmissometer, mengukur seberapa besar cahaya terhambur atau melemah akibat kabut, asap, atau hujan di udara. Nilai itu diolah bersama tingkat terang lampu landasan untuk memperkirakan seberapa jauh pilot dapat melihat tanda atau lampu landasan pacu.',
                'uraian' => '',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Lightning Detector',
                'foto' => 'assets/img/alat/ld.jpeg',
                'deskripsi' => 'Alat pendeteksi aktivitas petir otomatis yang memantau dan memperkirakan jarak serta intensitas petir di sekitar area bandara.',
                'cara_kerja' => 'Sensor menangkap gelombang elektromagnetik dan perubahan medan listrik yang ditimbulkan sambaran petir. Sinyalnya diolah secara langsung untuk memperkirakan jarak petir dan seberapa kuat aktivitasnya di sekitar bandara.',
                'uraian' => 'Informasi ini membantu menjaga keselamatan petugas darat dan penerbangan.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'kualitas-udara',
        'nama' => 'Kualitas Udara',
        'ringkasan' => 'Peralatan untuk memantau kandungan kimia air hujan serta jumlah partikel debu dan polutan udara di sekitar Stasiun Meteorologi Supadio.',
        'alat' => [
            [
                'nama' => 'Automatic Rain Water Sampler (ARWS)',
                'foto' => 'assets/img/alat/arwsnew.jpeg',
                'deskripsi' => 'Alat pengambil sampel air hujan otomatis untuk menguji kualitas kimia air hujan, seperti tingkat keasaman (pH) dan kandungan polutan.',
                'cara_kerja' => 'Alat punya sensor hujan yang terhubung ke tutup mekanis. Saat cuaca kering, tutup menutup wadah sampel agar tidak kemasukan debu kering. Begitu hujan mengenai sensor, tutup bergeser sehingga corong terbuka dan menampung air hujan murni untuk dianalisis di laboratorium.',
                'uraian' => 'Analisis sampel air hujan BMKG dilakukan di laboratorium kualitas udara, antara lain dengan alat ion chromatograph. Di Stamet Supadio, sampel air hujan diambil setiap hari Senin.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'High Volume Air Sampler (HVAS)',
                'foto' => 'assets/img/alat/hvasnew.jpeg',
                'deskripsi' => 'Alat pemantau kualitas udara untuk mengukur banyaknya debu tersuspensi (SPM atau debu total) yang melayang di udara.',
                'cara_kerja' => 'Pompa menghisap udara di sekitar alat dalam jumlah besar melewati kertas filter khusus (misalnya serat kaca) selama waktu tertentu, umumnya 24 jam. Partikel debu tertahan di permukaan filter. Konsentrasi debu (µg/m³) dihitung dari selisih berat filter sebelum dan sesudah penghisapan, dibagi total volume udara yang lewat.',
                'uraian' => 'Di Stamet Supadio, sampel filter udara diambil setiap 5 hari sekali untuk kemudian dikirim dan diuji di laboratorium.',
                'di_stamet' => '',
            ],
            [
                'nama' => 'Sensor PM2.5',
                'foto' => 'assets/img/alat/shelter.jpeg',
                'deskripsi' => 'Alat otomatis untuk memantau kadar partikel debu halus berukuran 2,5 mikrometer atau lebih kecil di udara secara terus menerus.',
                'cara_kerja' => 'BMKG mengukur PM2.5 dengan metode beta attenuation (penyinaran sinar beta). Udara dihisap lewat pipa dan melewati pemisah ukuran agar hanya partikel 2,5 mikrometer atau lebih kecil yang lolos, lalu debunya menempel pada kertas filter. Filter disinari sinar beta: makin banyak debu yang menempel, makin banyak sinar beta yang terserap. Selisih sinar yang sampai ke detektor dipakai untuk menghitung konsentrasi PM2.5.',
                'uraian' => 'Konsentrasi dinyatakan dalam µg/m³ dan dipakai sebagai acuan kualitas udara, termasuk saat terjadi kabut asap.',
                'di_stamet' => '',
            ],
        ],
    ],
    [
        'id' => 'radar-cuaca',
        'nama' => 'Radar Cuaca',
        'ringkasan' => 'Sistem pengamatan jarak jauh untuk memantau posisi, arah gerak, dan tingkat kelebatan awan hujan di wilayah Kalimantan Barat secara langsung.',
        'alat' => [
            [
                'nama' => 'Radar Cuaca Pontianak',
                'foto' => 'assets/img/alat/radar.jpeg',
                'deskripsi' => 'Sistem pemantau jarak jauh berkubah (radome) yang melihat posisi, pergerakan, dan kelebatan awan hujan di Kalimantan Barat secara real-time.',
                'cara_kerja' => 'Antena di dalam kubah berputar sambil memancarkan pulsa gelombang mikro ke udara. Saat gelombang mengenai butiran air hujan atau awan tebal, sebagian energinya memantul kembali ke antena sebagai gema (echo). Waktu tempuh gelombang menentukan jarak awan, sedangkan kuat lemahnya pantulan (dalam satuan dBZ) menunjukkan tingkat kelebatan hujan dan potensi awan badai (Cumulonimbus).',
                'uraian' => 'Data pantulan diolah menjadi <button type="button" class="komponen-link" data-komponen="citra-radar">citra &amp; MEWS radar</button>, yang dipakai prakirawan untuk memantau arah gerak awan hujan dan menerbitkan peringatan dini cuaca.',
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

  /* === GRID: Tetap 4:3 seragam, tapi foto UTUH (tidak kepotong) === */
  .alat-kartu-img {
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: contain;
    background: #eef1f6;
    padding: 0.65rem;
    display: block;
  }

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
  .alat-kategori-header p { margin: 0; font-size: 1rem; line-height: 1.65; color: var(--muted); text-align: justify; }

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
  /* Kolom foto dikunci 320px agar semua teks rata kiri lurus */
  @media (min-width: 820px) { .alat-detail-card { grid-template-columns: 320px 1fr; } }

  .alat-detail-media {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    background: #eef1f6;
  }
  .alat-detail-media img {
    display: block;
    max-width: 100%;
    max-height: 300px;
    width: auto;
    height: auto;
    object-fit: contain;
    border-radius: 6px;
  }

  .alat-detail-body { padding: 1.5rem 3.5rem 1.65rem 1.75rem; display: flex; flex-direction: column; justify-content: center; }
  .alat-detail-body h2 { margin: 0 0 .55rem; font-size: 1.45rem; color: var(--navy); }
  .alat-desc { margin: 0; line-height: 1.6; color: var(--ink); font-size: .96rem; font-weight: 500; text-align: justify; }
  .alat-uraian { margin: .85rem 0 0; line-height: 1.7; color: var(--muted); font-size: .94rem; text-align: justify; }

  /* Bagian "Cara kerja": label kecil biru (senada dengan label kategori), isi sama seperti uraian */
  .alat-carakerja { margin-top: 1.1rem; }
  .alat-carakerja-label {
    font-size: .76rem; font-weight: 700; color: var(--blue); letter-spacing: .06em;
    text-transform: uppercase; margin-bottom: .35rem;
  }
  .alat-carakerja-teks { margin: 0; line-height: 1.7; color: var(--muted); font-size: .94rem; text-align: justify; }
  .alat-carakerja-langkah { margin: 0; padding-left: 1.25rem; color: var(--muted); font-size: .94rem; line-height: 1.7; }
  .alat-carakerja-langkah li { margin: 0 0 .4rem; padding-left: .2rem; text-align: justify; }
  .alat-carakerja-langkah li:last-child { margin-bottom: 0; }
  .alat-carakerja-langkah strong { color: var(--navy); font-weight: 600; }
  .alat-stamet-box {
    margin-top: 1.1rem; background: #f8fafc; border: 1px solid var(--line);
    border-radius: 6px; padding: .85rem 1rem; font-size: .91rem; line-height: 1.65; color: var(--ink); text-align: justify;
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
    position: relative;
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
    height: auto;
    max-height: 55vh;
    object-fit: contain;
    display: block;
    background: #eef1f6;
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

  .komponen-share {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 5;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid var(--line);
    background: rgba(255, 255, 255, 0.94);
    color: var(--navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(7, 29, 73, 0.12);
    transition: all 0.2s ease;
  }
  .komponen-share:hover {
    border-color: var(--blue);
    color: var(--blue);
    background: #eef4ff;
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
            <img src="<?= e(alat_full($item['foto'])) ?>" alt="<?= e($item['nama']) ?>" loading="lazy" decoding="async" onerror="this.parentElement.style.display='none'">
          </div>

          <div class="alat-detail-body">
            <h2><?= e($item['nama']) ?></h2>
            <p class="alat-desc"><?= $item['deskripsi'] ?></p>

            <?php if (!empty($item['cara_kerja'])): ?>
              <div class="alat-carakerja">
                <div class="alat-carakerja-label">Cara kerja</div>
                <?php if (is_array($item['cara_kerja'])): ?>
                  <ol class="alat-carakerja-langkah">
                    <?php foreach ($item['cara_kerja'] as $langkah): ?>
                      <li><?= $langkah ?></li>
                    <?php endforeach; ?>
                  </ol>
                <?php else: ?>
                  <p class="alat-carakerja-teks"><?= $item['cara_kerja'] ?></p>
                <?php endif; ?>
              </div>
            <?php endif; ?>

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
      <button type="button" id="komponenShare" class="komponen-share" title="Salin link komponen" aria-label="Salin link komponen">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="18" cy="5" r="3"></circle>
          <circle cx="6" cy="12" r="3"></circle>
          <circle cx="18" cy="19" r="3"></circle>
          <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
          <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
        </svg>
      </button>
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
      'gelas-ukur': {
        nama: 'Gelas Ukur Penakar Hujan OBS',
        foto: <?= json_encode(alat_full('assets/img/alat/gelasukur.jpeg')) ?>,
        ket: 'Gelas ukur berskala milimeter (mm) yang dipakai untuk mengukur volume air hujan yang tertampung di dalam tabung penakar OBS setiap pukul 07.00 waktu setempat.'
      },
      'hellman-closeup': {
        nama: 'Kertas Pias & Bagian Dalam Hellman',
        foto: <?= json_encode(alat_full('assets/img/alat/hellman-closeup.jpg')) ?>,
        ket: 'Tampilan dekat bagian dalam penakar hujan Hellman yang berisi pena pencatat, silinder kertas pias, serta mekanisme pelampung dan pipa hevel.'
      },
      'vaisala-probe': {
        nama: 'Probe Vaisala HMP155',
        foto: <?= json_encode(alat_full('assets/img/alat/probenew.jpg')) ?>,
        ket: 'Tampilan sensor inti (probe) Vaisala HMP155 untuk suhu dan kelembaban udara sebelum dimasukkan ke dalam pelindung radiasi (radiation shield) di tiang AWS.'
      },
      'pias-panjang': {
        nama: 'Pias Lengkung Panjang',
        foto: <?= json_encode(alat_full('assets/img/alat/lengkungpjg.jpeg')) ?>,
        ket: 'Kertas pias Campbell Stokes berbentuk lengkung panjang yang digunakan pada periode 15 Oktober hingga 29 Februari.'
      },
      'pias-lurus': {
        nama: 'Pias Lurus',
        foto: <?= json_encode(alat_full('assets/img/alat/lurus.jpeg')) ?>,
        ket: 'Kertas pias Campbell Stokes berbentuk lurus yang digunakan pada periode 1 Maret hingga 11 April dan 3 September hingga 14 Oktober.'
      },
      'pias-pendek': {
        nama: 'Pias Lengkung Pendek',
        foto: <?= json_encode(alat_full('assets/img/alat/lengkungpdk.jpeg')) ?>,
        ket: 'Kertas pias Campbell Stokes berbentuk lengkung pendek yang digunakan pada periode 12 April hingga 2 September.'
      },
      'rason-unwinder': {
        nama: 'Unwinder Radiosonde',
        foto: <?= json_encode(alat_full('assets/img/alat/unwinder.jpeg')) ?>,
        ket: 'Alat pengulur tali yang menjaga jarak aman antara balon dan perangkat pemancar radiosonde saat mulai diterbangkan.'
      },
      'rason-transmitter': {
        nama: 'Transmitter Radiosonde',
        foto: <?= json_encode(alat_full('assets/img/alat/transmitter.jpeg')) ?>,
        ket: 'Unit sensor sekaligus pemancar radio yang mengukur tekanan, suhu, kelembaban, dan angin lalu mengirimkan datanya ke stasiun penerima di darat.'
      },
      'hook-gauge': {
        nama: 'Hook Gauge & Still Well',
        foto: <?= json_encode(alat_full('assets/img/alat/hook gauge.JPG')) ?>,
        ket: 'Hook gauge berbentuk kail dengan batang berskala dan sekrup pengatur untuk menempatkan ujung jarum tepat di permukaan air; satu putaran penuh mikrometer sama dengan 1 mm. Still well adalah bejana logam berbentuk silinder berkaki tiga tempat hook gauge diletakkan. Lubang di dasarnya membuat tinggi air di dalamnya sama dengan air di panci, dan permukaannya tetap tenang saat dibaca.'
      },
      'water-level': {
        nama: 'Sensor Water Level',
        foto: <?= json_encode(alat_full('assets/img/alat/water level, water temp.JPG')) ?>,
        ket: 'Sensor ultrasonik otomatis yang memancarkan gelombang ke permukaan air untuk memantau perubahan tinggi muka air di dalam panci penguapan.'
      },
      'water-temp': {
        nama: 'Termometer Air (Water Temp)',
        foto: <?= json_encode(alat_full('assets/img/alat/water level, water temp.JPG')) ?>,
        ket: 'Mengukur suhu air panci penguapan dengan termometer apung konvensional (air raksa untuk suhu maksimum, alkohol untuk minimum) atau termometer digital berelemen Pt100, yang hambatan listriknya berubah mengikuti suhu lalu dikonversi menjadi nilai °C.'
      },
      'tipping-bucket': {
        nama: 'Tipping Bucket',
        foto: <?= json_encode(alat_full('assets/img/alat/tippingbucket.JPG')) ?>,
        ket: 'Mekanisme ember jungkir di dalam ARG yang berjungkir tiap kapasitas tertentu (umumnya 0,2 mm) lalu mengirim sinyal hitungan ke data logger.'
      },
      'cup-counter': {
        nama: 'Anemometer (Cup Counter)',
        foto: <?= json_encode(alat_full('assets/img/alat/anemometer.jpg')) ?>,
        ket: 'Mengukur kecepatan angin berdasarkan jumlah putaran tiga cawan (cup) dalam selang waktu tertentu, baik secara mekanis maupun digital (m/s).'
      },
      'anemometer-05': {
        nama: 'Anemometer 0,5 m',
        foto: <?= json_encode(alat_full('assets/img/alat/anemometer 0.5 m.jpg')) ?>,
        ket: 'Dipasang pada ketinggian 0,5 meter di atas permukaan tanah untuk mengukur pergerakan angin dekat permukaan.'
      },
      'anemometer-1': {
        nama: 'Anemometer 1 m',
        foto: <?= json_encode(alat_full('assets/img/alat/anemometer 1 m.JPG')) ?>,
        ket: 'Dipasang pada ketinggian 1 meter di atas permukaan tanah untuk kebutuhan mikrometeorologi dan pendukung perhitungan penguapan.'
      },
      'anemometer-awos': {
        nama: 'Anemometer AWOS',
        foto: <?= json_encode(alat_full('assets/img/alat/anemometer awos.JPG')) ?>,
        ket: 'Sensor arah dan kecepatan angin otomatis yang terhubung dengan sistem AWOS di area landasan pacu untuk mendukung keselamatan penerbangan.'
      },
      'balon-pibal': {
        nama: 'Balon Lateks (Pibal)',
        foto: <?= json_encode(alat_full('assets/img/alat/lateks.jpeg')) ?>,
        ket: 'Balon berbahan karet lateks yang diisi gas hidrogen agar naik dengan kecepatan tetap. Saat malam hari biasanya diberi lampu kecil supaya posisi balon tetap terlihat jelas melalui teropong theodolite.'
      },
      'theodolite': {
        nama: 'Theodolite (Pibal)',
        foto: <?= json_encode(alat_full('assets/img/alat/teodolitbaru.jpeg')) ?>,
        ket: 'Alat optik berupa teropong berpenunjuk sudut yang dipakai untuk melacak pergerakan balon pibal setiap menit, guna mencatat sudut arah mendatar (azimuth) dan kemiringan (elevasi).'
      },
      'citra-radar': {
        nama: 'Citra & MEWS Radar',
        foto: <?= json_encode(alat_full('assets/img/alat/citra radar.JPG')) ?>,
        ket: 'Tampilan hasil olahan data mentah radar menjadi peta berwarna untuk sistem peringatan dini cuaca (MEWS). Warna biru atau hijau menunjukkan hujan ringan, kuning atau oranye berarti sedang sampai lebat, sedangkan merah atau ungu menandakan hujan sangat lebat hingga potensi cuaca ekstrem.'
      }
    };

    const backdrop = document.getElementById('komponenBackdrop');
    const kpFoto = document.getElementById('komponenFoto');
    const kpJudul = document.getElementById('komponenJudul');
    const kpKet = document.getElementById('komponenKet');
    const kpShare = document.getElementById('komponenShare');

    const toast = document.getElementById('alatToast');
    let toastTimer = null;
    let activeKomponenKey = null;

    function showToast(message) {
      toast.textContent = message;
      toast.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
    }

    async function salinLink(url, nama) {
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
    }

    function bukaKomponen(key) {
      const info = dataKomponen[key];
      if (!info) return;
      activeKomponenKey = key;
      kpFoto.src = info.foto;
      kpFoto.alt = info.nama;
      kpJudul.textContent = info.nama;
      kpKet.textContent = info.ket;
      kpShare.title = `Salin link ${info.nama}`;
      kpShare.setAttribute('aria-label', `Salin link ${info.nama}`);
      backdrop.classList.add('show');
      backdrop.setAttribute('aria-hidden', 'false');
    }

    function tutupKomponen() {
      backdrop.classList.remove('show');
      backdrop.setAttribute('aria-hidden', 'true');
      activeKomponenKey = null;

      // Bersihkan parameter ?komponen=... dari URL saat pop-up ditutup
      const url = new URL(window.location.href);
      if (url.searchParams.has('komponen')) {
        url.searchParams.delete('komponen');
        history.replaceState(null, '', url.pathname + url.search + url.hash);
      }
    }

    // Event klik tombol komponen-link dan area luar pop-up
    document.addEventListener('click', (ev) => {
      const btn = ev.target.closest('.komponen-link');
      if (btn) {
        bukaKomponen(btn.dataset.komponen);
        return;
      }

      // Hanya tutup jika klik di area backdrop (luar kotak pop-up)
      if (ev.target === backdrop && backdrop.classList.contains('show')) {
        tutupKomponen();
      }
    });

    // Tutup pop-up pakai tombol Esc
    document.addEventListener('keydown', (ev) => {
      if (ev.key === 'Escape' && backdrop.classList.contains('show')) {
        tutupKomponen();
      }
    });

    // Tombol copy link di dalam pop-up komponen
    kpShare.addEventListener('click', (ev) => {
      ev.stopPropagation();
      if (!activeKomponenKey || !dataKomponen[activeKomponenKey]) return;
      const url = new URL(window.location.href);
      url.searchParams.set('komponen', activeKomponenKey);
      url.hash = '';
      salinLink(url.toString(), dataKomponen[activeKomponenKey].nama);
    });

    // Tombol copy link di kartu alat utama
    document.querySelectorAll('.alat-share').forEach(btn => {
      btn.addEventListener('click', () => {
        const slug = btn.getAttribute('data-slug');
        const nama = btn.getAttribute('data-nama');
        const url = new URL(window.location.href);
        url.searchParams.delete('komponen');
        url.hash = slug;
        salinLink(url.toString(), nama);
      });
    });

    // Otomatis buka pop-up jika link hasil scan QR memiliki ?komponen=...
    window.addEventListener('DOMContentLoaded', () => {
      const params = new URLSearchParams(window.location.search);
      const komp = params.get('komponen');
      if (komp && dataKomponen[komp]) {
        bukaKomponen(komp);
      }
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
             data-cari="<?= e(strtolower($a['nama'] . ' ' . $a['kategori_nama'] . ' ' . html_entity_decode(strip_tags($a['deskripsi'] . ' ' . alat_teks_cara($a['cara_kerja'] ?? '') . ' ' . $a['uraian']), ENT_QUOTES, 'UTF-8'))) ?>">
            <img class="alat-kartu-img" src="<?= e(alat_full($a['foto'])) ?>" alt="<?= e($a['nama']) ?>"<?= $n < 8 ? '' : ' loading="lazy"' ?> decoding="async" onerror="this.style.visibility='hidden'">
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