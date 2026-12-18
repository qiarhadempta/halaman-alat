<?php
// Start the session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Stasiun Meteorologi Kelas I Supadio';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Portal informasi cuaca dan layanan Stasiun Meteorologi Kelas I Supadio, BMKG Kalimantan Barat.">
  <title><?= e($pageTitle) ?> | BMKG Supadio</title>
  <link rel="stylesheet" href="assets/css/style.css?v=50">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=person">
  <!-- USERWAY ACCESSIBILITY WIDGET -->
  <script>
  (function(d) {
      var s = d.createElement("script");
      s.setAttribute("data-position", "5");
      s.setAttribute("data-mobile", "true");
      s.setAttribute("data-account", "pitEWf75EJ");
      s.setAttribute("src", "https://cdn.userway.org/widget.js");
      (d.head || d.documentElement).appendChild(s);
  })(document);
  </script>
  <!-- AKHIR USERWAY -->

  <!-- ========================================== -->
  <!-- CSS MEGA MENU INTERAKTIF & MODERN          -->
  <!-- ========================================== -->
  <style>
    /* ========================================== */
    /* TOPBAR STYLES (INTERNAL FOR RELIABILITY)   */
    /* ========================================== */
    .topbar {
      background: #222222 !important;
      color: #ffffff !important;
      font-size: 11px !important;
      font-weight: 500 !important;
      padding: 8px clamp(18px, 4vw, 48px) !important;
      border-bottom: 1px solid #333333 !important;
      width: 100% !important;
      display: flex !important;
      justify-content: space-between !important;
      align-items: center !important;
      box-sizing: border-box !important;
      margin: 0 !important;
    }

    .topbar-left, .topbar-right {
      display: flex !important;
      align-items: center !important;
      white-space: nowrap !important;
    }

    .topbar-date, .topbar-link {
      color: #ffffff !important;
      text-decoration: none !important;
      font-weight: 600 !important;
      opacity: 1 !important;
    }

    #topbar-clock {
      color: #00ff00 !important;
      font-weight: 700 !important;
      margin-left: 8px !important;
      font-family: 'Monaco', 'Consolas', monospace !important;
    }

    @media (max-width: 768px) {
      .topbar {
        padding: 8px 15px !important;
        justify-content: space-between !important;
      }
      .topbar-date, .topbar-link {
        font-size: 9px !important;
      }
    }

    /* Mengatur Navigasi Utama */
    .site-header { position: sticky; top: 0; z-index: 1000; }
    .main-nav { position: static; display: flex; align-items: center; height: 100%; }
    .main-nav > ul { display: flex; list-style: none; margin: 0; padding: 0; gap: 24px; align-items: center; height: 100%; }
    
    /* Item Menu Utama */
    .main-nav > ul > li { 
        position: relative; /* Diubah ke relative agar dropdown menempel pada menu ini */
        height: 100%; 
        display: flex; 
        align-items: center; 
    } 
    .main-nav > ul > li > a { 
        text-decoration: none; 
        color: #ffffff; 
        font-weight: 600; 
        font-size: 13.5px; 
        text-transform: uppercase; 
        padding: 10px 0; 
        display: flex; 
        align-items: center; 
        gap: 6px; 
        transition: color 0.3s, opacity 0.3s;
        opacity: 0.9;
    }
    .main-nav > ul > li > a:hover { opacity: 1; color: #79d1fb; }
    
    /* PANAH DROPDOWN SVG MODERN */
    .nav-arrow { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); margin-top: 1px; }
    .mega-menu-item:hover > a .nav-arrow { transform: rotate(180deg); color: #79d1fb; }
    
    /* ======================================= */
    /* KOTAK MEGA MENU (TIDAK TERPOTONG)       */
    /* ======================================= */
    .dropdown-menu { 
        visibility: hidden; 
        opacity: 0; 
        position: absolute; 
        top: 100%; 
        right: -10px; /* Menempel di sisi kanan menu yang diklik */
        left: auto;
        margin: 15px 0 0 0; 
        background: #ffffff; 
        box-shadow: 0 20px 40px -10px rgba(0,0,0,0.15), 0 0 1px rgba(0,0,0,0.1); 
        border: 1px solid #e2e8f0; 
        border-radius: 16px; 
        padding: 30px 40px; 
        z-index: 1001; 
        width: max-content; /* Lebar menyesuaikan konten di dalamnya */
        max-width: 90vw; /* Batas maksimal agar tidak melebihi layar */
        transform: translateY(15px); 
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        pointer-events: none;
    }

    /* Jembatan Transparan (Mencegah kursor hilang) */
    .dropdown-menu::before {
        content: '';
        position: absolute;
        top: -25px; /* Menutup area dari kotak ke teks menu */
        left: 0;
        right: 0;
        height: 25px;
        background: transparent;
    }

    /* Segitiga Penunjuk ke Teks Menu */
    .dropdown-menu::after {
        content: '';
        position: absolute;
        top: -9px;
        right: 35px; /* Posisi horizontal segitiga penunjuk */
        width: 18px;
        height: 18px;
        background: #ffffff;
        border-left: 1px solid #e2e8f0;
        border-top: 1px solid #e2e8f0;
        transform: rotate(45deg);
        border-radius: 2px;
    }
    
    .mega-menu-item:hover .dropdown-menu { 
        visibility: visible; 
        opacity: 1; 
        transform: translateY(0); 
        pointer-events: auto;
    }

    /* GRID MENU */
    .mega-menu-content .row { display: flex; gap: 30px; flex-wrap: wrap; text-align: left; }
    .col-md-3, .col-md-4 { flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 20px; }
    
    /* Tipografi Kategori Menu */
    .mega-menu-content ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 4px; }
    .mega-menu-title { 
        font-weight: 800; 
        color: #0f172a; 
        font-size: 12px; 
        text-transform: uppercase; 
        letter-spacing: 0.5px;
        border-bottom: 2px solid #f1f5f9; 
        padding-bottom: 8px; 
        margin-bottom: 6px;
        display: block;
    }
    .mega-menu-title a { color: inherit; text-decoration: none; }
    .mega-menu-title a:hover { color: #1454df; }
    
    /* Link Sub-menu */
    .mega-menu-content ul li a { 
        text-decoration: none; 
        color: #475569; 
        font-size: 13.5px; 
        font-weight: 500;
        display: block; 
        padding: 8px 12px; 
        border-radius: 6px;
        transition: all 0.2s ease; 
        margin-left: -12px;
        text-transform: none; /* Memastikan huruf tidak kapital semua */
    }
    .mega-menu-content ul li a:hover { 
        color: #1454df; 
        background: #f8fafc;
        transform: translateX(4px); 
    }
    
    /* ======================================= */
    /* IKON & KARTU INFO MODERN                */
    /* ======================================= */
    .info-card {
        background: linear-gradient(145deg, #f8fafc, #f1f5f9);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        text-align: left;
        display: flex;
        flex-direction: column;
        height: 100%;
        box-sizing: border-box;
    }
    
    /* Lingkaran Ikon Modern */
    .icon-modern {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 14px;
        margin-bottom: 16px;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.1);
    }
    .icon-modern svg { width: 28px; height: 28px; }

    .info-card h3 { font-size: 16px; margin: 0 0 8px 0; color: #0f172a; font-weight: 800; }
    .info-card span { font-size: 12.5px; color: #64748b; line-height: 1.5; margin-bottom: 24px; display: block; }
    
    .btn-selengkapnya { 
        background: #2563eb; 
        color: #fff !important; 
        border: none; 
        padding: 10px 16px; 
        border-radius: 8px; 
        font-size: 13px; 
        font-weight: 700; 
        text-align: center;
        cursor: pointer; 
        text-decoration: none; 
        margin-top: auto; 
        transition: all 0.3s ease; 
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
    }
    .btn-selengkapnya:hover { 
        background: #1d4ed8; 
        box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
        transform: translateY(-2px);
    }

    /* Responsif Mobile Menu */
    @media (max-width: 1024px) {
        .main-nav > ul { flex-direction: column; background: #0f172a; position: absolute; top: 100%; left: 0; width: 100%; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); display: none; align-items: flex-start; height: auto; z-index: 1000;}
        .main-nav.active > ul { display: flex; }
        .main-nav > ul > li { width: 100%; position: static; } /* Kembalikan ke static untuk mobile */
        .dropdown-menu { display: none; position: relative; top: 0; right: 0; margin: 10px 0; transform: none; width: 100%; max-width: none; box-shadow: none; padding: 15px; border: none; border-left: 2px solid #334155; border-radius: 0; background: transparent; }
        .dropdown-menu::before, .dropdown-menu::after { display: none; } /* Sembunyikan jembatan dan panah di mobile */
        .mega-menu-item:hover .dropdown-menu, .mega-menu-item.active .dropdown-menu { display: block; pointer-events: auto; }
        .mega-menu-content .row { flex-direction: column; gap: 20px; }
        .mega-menu-title { color: #fff; border-color: #334155; }
        .mega-menu-content ul li a { color: #cbd5e1; }
        .mega-menu-content ul li a:hover { color: #79d1fb; background: rgba(255,255,255,0.05); }
        .info-card { background: rgba(255,255,255,0.05); border-color: #334155; }
        .info-card h3, .info-card span { color: #f8fafc; }
        .icon-modern { background: rgba(37, 99, 235, 0.2); color: #79d1fb; }
    }
  </style>
</head>
<body>
<?php include __DIR__ . '/topbar.php'; ?>
<header class="site-header">
  <a class="brand" href="beranda2.php" aria-label="Beranda BMKG Supadio">
    <img class="brand-logo" src="assets/img/logo-bmkg.png" alt="Logo BMKG">
    <span class="brand-copy">
      <strong>Badan Meteorologi Klimatologi dan Geofisika</strong>
      <small>Stasiun Meteorologi Kelas I Supadio</small>
    </span>
  </a>
  
  <button class="menu-toggle" id="menu-toggle-btn" aria-label="Buka menu" aria-expanded="false" aria-controls="main-nav">☰</button>
  
  <nav id="main-nav" class="main-nav">
    <ul>
        <!-- MENU PROFIL -->
        <li class="dropdown mega-menu-item"> 
            <a href="#">Profil <svg class="nav-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></a>
            <ul class="dropdown-menu">
                <li class="mega-menu-content">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="icon-modern">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                                </div>
                                <h3>Tentang BMKG</h3>
                                <span>Sejarah, Tugas dan Fungsi, Visi dan Misi, serta Filosofi Logo BMKG.</span>
                                <a href="https://www.bmkg.go.id/profil" class="btn-selengkapnya">Selengkapnya</a>
                            </div>
                        </div>    
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Profil UPT</span>
                                <ul>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=struktur-organisasi">Struktur Organisasi</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=pejabat-bmkg-kalbar">Pejabat BMKG Kalbar</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=profil">Profil Instansi</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=transparansi-kinerja/">Laporan Transparansi</a></li>
                                    <li><a href="https://elhkpn.kpk.go.id/portal/user/pengumuman_lhkpn/VFRoMlZTdHZRelZpZUVKNWNWSXlSa3BwZWtWVGR6WnlUSGtyUWtoWWFFODVkMWsyU0VOTU9FRjFjRUl5YzJaWk1HNDRkRTVDYVdWMlpsUXlUeTl5Wnc9PQ==">LHKPN</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Publikasi Publik</span>
                                <ul>
                                    <li><a href="artikel.php">Artikel</a></li>
                                    <li><a href="berita.php">Berita Utama</a></li>
                                    <li><a href="buletin.php">Buletin Resmi</a></li>
                                    <li><a href="kegiatan.php">Kegiatan</a></li>
                                    <li><a href="siaran-pers.php">Siaran Pers</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/ppid/">PPID BMKG</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Layanan Publik</span>
                                <ul>
                                    <li><a href="https://kalbar.bmkg.go.id/ptsp/">Pelayanan Satu Pintu (PTSP)</a></li>
                                    <li><a href="https://lpse.bmkg.go.id/eproc4">Layanan Pengadaan (LPSE)</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=laporan-pengaduan">Pengaduan Masyarakat</a></li>
                                    <li><a href="https://jdih.bmkg.go.id/">Informasi Hukum (JDIH)</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=wbs">Whistle Blowing System</a></li>
                                </ul>
                            </div>
                            <div style="margin-top:15px;">
                                <span class="mega-menu-title">Penilaian</span>
                                <ul>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=indeks-kepuasan-masyarakat">Indeks Kepuasan</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=indeks-pemahaman-masyarakat">Indeks Pemahaman</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </li>

        <!-- MENU CUACA -->
        <li class="dropdown mega-menu-item"> 
            <a href="#">Cuaca <svg class="nav-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></a>
            <ul class="dropdown-menu">
                <li class="mega-menu-content">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="icon-modern">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-5h1.79a4.5 4.5 0 1 1 0 9Z"></path></svg>
                                </div>
                                <h3>Informasi Cuaca</h3>
                                <span>Layanan cuaca publik, prakiraan penerbangan, peringatan dini, dan cuaca maritim terkini.</span>
                                <a href="https://cuaca.bmkg.go.id/" class="btn-selengkapnya">Selengkapnya</a>
                            </div>
                        </div>    
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title"><a href="https://web-meteo.bmkg.go.id/id/">Peringatan Dini</a></span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/cuaca/peringatan-dini-cuaca/61" target="_blank">Cuaca 2-3 Jam Ke Depan</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=peringatan-dini-cuaca-tiga-hari-kedepan" target="_blank">Cuaca 3 Hari Ke Depan</a></li>
                                    <li><a href="https://www.bmkg.go.id/cuaca/peringatan-dini-cuaca" target="_blank">Peta Peringatan Cuaca</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=kebakaran-hutan-dan-lahan" target="_blank">Peringatan Karhutla</a></li>
                                    <li><a href="https://maritim.bmkg.go.id/peringatan/gelombang_tinggi/" target="_blank">Peringatan Gelombang Tinggi</a></li>
                                </ul>
                            </div>
                        </div>    
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Prakiraan Cuaca</span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/cuaca/prakiraan-cuaca/61" target="_blank">Prakiraan Kelurahan</a></li>
                                    <li><a href="https://www.bmkg.go.id/cuaca/prakiraan-angin" target="_blank">Prakiraan Angin</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=prospek-cuaca-mingguan" target="_blank">Prospek Mingguan</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=analisis-dan-prospek-cuaca" target="_blank">Analisis Cuaca</a></li>
                                </ul>
                            </div>
                            <div style="margin-top: 15px;">
                                <span class="mega-menu-title">Pengamatan</span>
                                <ul>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=citra-satelit" target="_blank">Satelit Cuaca</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=citra-radar" target="_blank">Radar Cuaca</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title"><a href="https://inasiam.bmkg.go.id/#4.11/-0.4/113.85">Penerbangan</a></span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/cuaca/bandara/WIOO" target="_blank">Cuaca Bandara</a></li>
                                    <li><a href="https://www.bmkg.go.id/cuaca/bandara/potensi-awan-cb" target="_blank">Potensi Awan CB</a></li>
                                </ul>
                            </div>
                            <div style="margin-top: 15px;">
                                <span class="mega-menu-title"><a href="https://maritim.bmkg.go.id">Maritim & Perairan</a></span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/cuaca/maritim" target="_blank">Cuaca Perairan</a></li>
                                    <li><a href="https://www.bmkg.go.id/cuaca/maritim/pelabuhan/XV001" target="_blank">Cuaca Pelabuhan</a></li>
                                    <li><a href="https://maritim.bmkg.go.id/cuaca/pasut" target="_blank">Prakiraan Pasang Surut</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </li> 

        <!-- MENU IKLIM -->
        <li class="dropdown mega-menu-item"> 
            <a href="#">Iklim <svg class="nav-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></a>
            <ul class="dropdown-menu">
                <li class="mega-menu-content">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="icon-modern">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 14.76V3.5a2.5 2.5 0 0 0-5 0v11.26a4.5 4.5 0 1 0 5 0z"></path></svg>
                                </div>
                                <h3>Informasi Iklim</h3>
                                <span>Peringatan dini, analisis historis, prediksi musim, dan data perubahan iklim.</span>
                                <a href="https://iklim.bmkg.go.id/" class="btn-selengkapnya">Selengkapnya</a>
                            </div>
                        </div>    
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Prediksi Iklim</span>
                                <ul>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=prakiraan-hujan-bulanan">Prakiraan Hujan Bulanan</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=prakiraan-hujan-dasarian">Prakiraan Hujan Dasarian</a></li>
                                    <li><a href="https://www.bmkg.go.id/iklim/prakiraan-musim.bmkg" target="_blank">Prakiraan Musim</a></li>
                                </ul>   
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Kondisi Iklim</span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/iklim/dinamika-atmosfir.bmkg" target="_blank">Dinamika Atmosfer</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=informasi-hari-tanpa-hujan" target="_blank">Hari Tanpa Hujan (HTH)</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=analisis-hujan-bulanan">Analisis Hujan Bulanan</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=analisis-hujan-dasarian">Analisis Hujan Dasarian</a></li>
                                    <li><a href="https://www.bmkg.go.id/iklim/ketersediaan-air-tanah.bmkg?p=tingkat-ketersediaan-air-bagi-tanaman-juli-2021&tag=&lang=ID" target="_blank">Air Tersedia Bagi Tanaman</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Perubahan Iklim</span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/iklim/fakta-perubahan-iklim">Fakta Perubahan Iklim</a></li>
                                    <li><a href="https://www.bmkg.go.id/iklim/anomali-suhu-udara" target="_blank">Anomali Suhu Udara</a></li>
                                    <li><a href="https://www.bmkg.go.id/iklim/analisis-laju-perubahan-suhu-udara" target="_blank">Laju Perubahan Suhu</a></li>
                                    <li><a href="https://www.bmkg.go.id/iklim/analisis-laju-perubahan-curah-hujan" target="_blank">Laju Perubahan Curah Hujan</a></li>
                                    <li><a href="https://www.bmkg.go.id/iklim/proyeksi-perubahan-suhu-udara" target="_blank">Proyeksi Perubahan Suhu</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </li> 
                       
        <!-- MENU KUALITAS UDARA -->
        <li class="dropdown mega-menu-item"> 
            <a href="#">Udara <svg class="nav-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></a>
            <ul class="dropdown-menu" style="max-width: 900px;">
                <li class="mega-menu-content">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="icon-modern">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"></path></svg>
                                </div>
                                <h3>Kualitas Udara</h3>
                                <span>Pemantauan partikulat, analisis gas, dan prakiraan kualitas udara.</span>
                                <a href="#" class="btn-selengkapnya">Selengkapnya</a>
                            </div>
                        </div>    
                        <div class="col-md-4">
                            <div>
                                <span class="mega-menu-title">Pemantauan</span>
                                <ul>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=kualitas-udara">Partikulat (PM2.5)</a></li>
                                    <li><a href="https://www.bmkg.go.id/kualitas-udara/gas-rumah-kaca">Gas Rumah Kaca</a></li>
                                </ul>   
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div>
                                <span class="mega-menu-title">Analisis Parameter</span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/kualitas-udara/so2" target="_blank">Sulfur Dioksida (SO₂)</a></li>
                                    <li><a href="https://www.bmkg.go.id/kualitas-udara/so2" target="_blank">Nitrogen Dioksida (NO₂)</a></li>
                                    <li><a href="https://www.bmkg.go.id/kualitas-udara/spm">Partikulat (SPM)</a></li>
                                    <li><a href="https://www.bmkg.go.id/kualitas-udara/kimia-air-hujan">Kimia Air Hujan</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </li>

        <!-- MENU GEMPA BUMI -->
        <li class="dropdown mega-menu-item"> 
            <a href="#">Gempa <svg class="nav-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></a>
            <ul class="dropdown-menu">                                            
                <li class="mega-menu-content">
                    <div class="row"> 
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="icon-modern">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                                </div>
                                <h3>Informasi Gempa</h3>
                                <span>Peringatan dini tsunami, info gempa terkini, dan edukasi mitigasi.</span>
                                <a href="https://www.bmkg.go.id/gempabumi" class="btn-selengkapnya">Selengkapnya</a>
                            </div>
                        </div>  
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Gempa & Tsunami</span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/gempabumi">Gempabumi Terkini</a></li>
                                    <li><a href="https://www.bmkg.go.id/gempabumi/gempabumi-m5">Gempabumi M5.0+</a></li>
                                    <li><a href="https://www.bmkg.go.id/gempabumi/gempabumi-dirasakan">Gempabumi Dirasakan</a></li>                                            
                                    <li><a href="https://www.bmkg.go.id/gempabumi/berpotensi-tsunami">Potensi Tsunami</a></li>
                                    <li><a href="https://kalbar.bmkg.go.id/?page=data-gempabumi-kalimantan-barat">Data Gempa Kalbar</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Guncangan & Skala</span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/gempabumi/ulasan-guncangan-tanah" target="_blank">Ulasan Guncangan Tanah</a></li>
                                    <li><a href="https://www.bmkg.go.id/gempabumi/peta-isoseismal" target="_blank">Peta Isoseismal</a></li>
                                    <li><a href="https://www.bmkg.go.id/gempabumi/skala-mmi" target="_blank">Skala MMI</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div>
                                <span class="mega-menu-title">Mitigasi Bencana</span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/gempabumi/mitigasi/edukasi-gempabumi-tsunami" target="_blank">Edukasi Gempa & Tsunami</a></li>
                                    <li><a href="https://www.bmkg.go.id/gempabumi/mitigasi/antisipasi-gempabumi" target="_blank">Langkah Antisipasi</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </li>
                        
        <!-- MENU GEOFISIKA -->
        <li class="dropdown mega-menu-item"> 
            <a href="#">Geofisika <svg class="nav-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg></a>
            <ul class="dropdown-menu" style="max-width: 900px;">  
                <li class="mega-menu-content">
                    <div class="row">   
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="icon-modern">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
                                </div>
                                <h3>Geofisika</h3>
                                <span>Informasi tanda waktu, hilal, gerhana, magnet bumi, dan petir.</span>
                                <a href="#" class="btn-selengkapnya">Selengkapnya</a>
                            </div>
                        </div>  
                        <div class="col-md-4">
                            <div>
                                <span class="mega-menu-title">Geofisika Potensial</span>
                                <ul>
                                    <li><a href="https://www.bmkg.go.id/geofisika-potensial/gaya-berat">Gaya Berat</a></li>
                                    <li><a href="https://www.bmkg.go.id/geofisika-potensial/magnet-bumi">Magnet Bumi</a></li>
                                    <li><a href="http://182.16.248.20/geofisika-potensial/kalkulator-magnet-bumi.bmkg">Kalkulator Magnet Bumi</a></li>
                                    <li><a href="https://www.bmkg.go.id/geofisika-potensial/peta-sambaran-petir">Peta Sambaran Petir</a></li>
                                </ul>
                            </div>
                        </div>  
                        <div class="col-md-4">
                            <div>
                                <span class="mega-menu-title">Tanda Waktu</span>
                                <ul>
                                    <li><a href="https://ntp.bmkg.go.id/Jam.BMKG">Tanda Waktu Nasional</a></li>
                                    <li><a href="https://www.bmkg.go.id/tanda-waktu/hilal-gerhana">Hilal dan Gerhana</a></li>
                                    <li><a href="https://www.bmkg.go.id/tanda-waktu/hari-tanpa-bayangan">Hari Tanpa Bayangan</a></li>
                                    <li><a href="https://www.bmkg.go.id/tanda-waktu/peta-ketinggian-hilal">Peta Ketinggian Hilal</a></li>
                                </ul> 
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </li>
    </ul>
  </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('menu-toggle-btn');
    const mainNav = document.getElementById('main-nav');
    
    if (toggleBtn && mainNav) {
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            mainNav.classList.toggle('active');
        });
    }

    if(window.innerWidth <= 1024) {
        const megaItems = document.querySelectorAll('.mega-menu-item > a');
        megaItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');
            });
        });
    }
});
</script>

<main>
