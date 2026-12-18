</main>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
/* CSS Diletakkan di sini dengan !important untuk memaksa browser melewati cache lama */
.site-footer {
    background-color: #171a20 !important;
    color: #dbe3ef !important;
    margin-top: 54px !important;
    border-top: 4px solid #1454df !important;
    font-family: 'Inter', sans-serif !important;
}

/* 1. Baris Logo Partner - Lebar disamakan dengan Card di atasnya */
.footer-partners {
    display: flex !important;
    flex-direction: row !important;
    justify-content: space-between !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 20px !important;
    padding: 35px 0 !important; 
    max-width: 1200px !important; 
    width: calc(100% - 40px) !important; 
    margin: 0 auto !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
}
.footer-partners a {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-decoration: none !important;
}
.footer-partners img {
    height: 75px !important;
    max-height: 75px !important;
    width: auto !important;
    max-width: 100% !important;
    opacity: 0.8 !important;
    transition: opacity 0.3s !important;
    object-fit: contain !important;
    margin: 0 !important;
    display: block !important;
}
.footer-partners a:hover img {
    opacity: 1 !important;
}

/* 2. Top Footer (Grid 3 Kolom) */
.footer-top {
    display: grid !important;
    grid-template-columns: 1.2fr 1.5fr 1fr !important;
    gap: 42px !important;
    padding: 42px 0 !important; 
    max-width: 1200px !important; 
    width: calc(100% - 40px) !important; 
    margin: 0 auto !important;
}

/* Kolom 1: Profil (Diperbarui sesuai gambar referensi) */
.footer-brand {
    display: flex !important;
    flex-direction: column !important;
}
.footer-brand .footer-logo {
    width: 65px !important;
    height: auto !important;
    margin-bottom: 15px !important;
    display: block !important;
}
.footer-brand h3 {
    font-size: 15px !important;
    font-weight: 500 !important;
    color: #aebbd0 !important;
    margin: 0 0 16px 0 !important;
    letter-spacing: normal !important;
    border: none !important;
    text-transform: none !important;
    padding-bottom: 0 !important;
}

/* List Kontak Sesuai Referensi Gambar */
.footer-contact-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    color: #8d9ab0 !important;
    font-size: 14px !important;
    line-height: 1.6 !important;
}
.footer-contact-list li {
    display: flex !important;
    align-items: flex-start !important;
    gap: 12px !important;
    margin-bottom: 14px !important;
}
.footer-contact-list li i {
    margin-top: 4px !important;
    font-size: 16px !important;
    color: #8d9ab0 !important;
    width: 16px !important;
    text-align: center !important;
}
.footer-contact-list li a {
    color: inherit !important;
    text-decoration: none !important;
    transition: color 0.2s !important;
}
.footer-contact-list li a:hover {
    color: #fff !important;
}

/* Ikon Kotak Sosial Media Sesuai Referensi Gambar */
.footer-social-squares {
    display: flex !important;
    gap: 10px !important;
    margin-top: 16px !important;
}
.footer-social-squares a {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    width: 38px !important;
    height: 38px !important;
    border: 1px solid #475569 !important;
    border-radius: 4px !important;
    color: #8d9ab0 !important;
    font-size: 16px !important;
    text-decoration: none !important;
    transition: all 0.3s ease !important;
}
.footer-social-squares a:hover {
    border-color: #0ea5e9 !important;
    color: #0ea5e9 !important;
    background-color: rgba(14, 165, 233, 0.05) !important;
}

/* Kolom 2: Portal Informasi Links */
.footer-links-col h3, .footer-video h3 {
    font-size: 13px !important;
    text-transform: uppercase !important;
    letter-spacing: .5px !important;
    margin: 0 0 18px !important;
    color: #fff !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    padding-bottom: 12px !important;
    font-weight: 700 !important;
}
.footer-links {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 10px 20px !important;
}
.link-group {
    display: flex !important;
    flex-direction: column !important;
    gap: 12px !important;
}
.link-group a {
    font-size: 13px !important;
    color: #aebbd0 !important;
    text-decoration: none !important;
    transition: color .2s !important;
    display: flex !important;
    align-items: flex-start !important;
    line-height: 1.4 !important;
}
.link-group a:hover {
    color: #fff !important;
}
.link-group a:before {
    content: '◆' !important;
    font-size: 9px !important;
    color: #0ea5e9 !important;
    margin-right: 10px !important;
    margin-top: 4px !important;
}

/* Kolom 3: Video */
.footer-video {
    display: flex !important;
    flex-direction: column !important;
}
.footer-video .video-card {
    display: block !important;
    position: relative !important;
    border-radius: 8px !important;
    overflow: hidden !important;
    aspect-ratio: 16/9 !important;
    background-color: #0b2a5d !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3) !important;
    width: 100% !important;
}
.footer-video .video-card img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    transition: transform 0.4s ease !important;
    display: block !important;
}
.footer-video .video-card:hover img {
    transform: scale(1.05) !important;
}
.footer-video .play {
    position: absolute !important;
    left: 50% !important;
    top: 50% !important;
    transform: translate(-50%, -50%) !important;
    display: grid !important;
    place-items: center !important;
    width: 48px !important;
    height: 48px !important;
    border-radius: 50% !important;
    background: #f10c1b !important;
    color: #fff !important;
    font-size: 18px !important;
    padding-left: 3px !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
    z-index: 2 !important;
    transition: transform 0.3s !important;
}
.footer-video .video-card:hover .play {
    transform: translate(-50%, -50%) scale(1.1) !important;
}

/* 3. Baris Copyright */
.footer-bottom {
    text-align: center !important;
    padding: 16px 15px !important;
    background: #111317 !important;
    border-top: 1px solid rgba(255, 255, 255, 0.05) !important;
    color: #8d9ab0 !important;
    font-size: 12px !important;
}

/* Responsif Mobile */
@media(max-width: 900px){
    .footer-top { grid-template-columns: 1fr 1fr !important; }
    .footer-top > div:last-child { grid-column: span 2 !important; }
    .footer-partners { justify-content: center !important; gap: 30px !important; }
}
@media(max-width: 640px){
    .footer-top { grid-template-columns: 1fr !important; gap: 36px !important; padding: 30px 0 !important; }
    .footer-top > div:last-child { grid-column: auto !important; }
    .footer-links { grid-template-columns: 1fr !important; }
    .footer-partners img { height: 45px !important; max-height: 45px !important; }
    .footer-partners { padding: 25px 0 !important; gap: 20px !important; justify-content: center !important; }
}
</style>

<footer class="site-footer">
  <!-- Baris Logo Partner -->
  <div class="footer-partners">
    <a href="https://wbs.bmkg.go.id/" target="_blank" rel="noopener">
        <img src="assets/img/WBS Whistle Blowing System Logo.png" alt="WBS Whistle Blowing System">
    </a>
    <a href="https://dataonline.bmkg.go.id/dataonline-home" target="_blank" rel="noopener">
        <img src="assets/img/DataOnline White Swirl Logo.png" alt="DataOnline BMKG">
    </a>
    <a href="https://www.lapor.go.id/instansi/badan-meteorologi-klimatologi-dan-geofisika" target="_blank" rel="noopener">
        <img src="assets/img/LAPOR! Chat Bubble Logo.png" alt="LAPOR!">
    </a>
    <a href="https://spse.inaproc.id/bmkg" target="_blank" rel="noopener">
        <img src="assets/img/INAPROC SPSE People Checkmark Logo.png" alt="INAPROC SPSE">
    </a>
    <a href="https://wmo.int/" target="_blank" rel="noopener">
        <img src="assets/img/World Meteorological Organization Emblem.png" alt="World Meteorological Organization">
    </a>
    <a href="https://kalbar.bmkg.go.id/?page=survey-anti-korupsi" target="_blank" rel="noopener">
        <img src="assets/img/Indeks Persepsi Korupsi Logo.png" alt="Indeks Persepsi Korupsi">
    </a>
  </div>

  <div class="footer-top">
   <!-- Kolom 1: Profil BMKG (Tampilan Bergaris Sesuai Gambar) -->
    <div class="footer-brand">
      <img src="assets/img/logo-bmkg.png" alt="Logo BMKG" class="footer-logo">
      
      <!-- Judul Stasiun -->
      <h3>Stasiun Meteorologi Kelas I Supadio</h3>
      
      <!-- Informasi Kontak Bertingkat -->
      <ul class="footer-contact-list">
          <li>
            <i class="fa fa-map-marker"></i> 
            <span>Jl. Adi Sucipto Km 17 Bandara Supadio Pontianak,<br>Kec. Sungai Raya, Kab. Kubu Raya, Prov. Kalimantan<br>Barat 78381</span>
          </li>
          <li>
            <i class="fa fa-phone"></i> 
            <span>0561-721142</span>
          </li>
          <li>
            <i class="fa fa-whatsapp"></i> 
            <a href="https://api.whatsapp.com/send?phone=628115711567" target="_blank">+62811-5711-567</a>
          </li>
          <li>
            <i class="fa fa-envelope"></i> 
            <a href="mailto:stamet.supadio@bmkg.go.id">stamet.supadio@bmkg.go.id</a>
          </li>
      </ul>
      
      <!-- Ikon Media Sosial -->
      <div class="footer-social-squares">
          <a href="https://www.facebook.com/profile.php?id=61551732017986" target="_blank" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
          <a href="https://twitter.com/bmkgkalbar_" target="_blank" aria-label="Twitter"><i class="fa fa-twitter"></i></a>
          <a href="https://www.instagram.com/bmkg_kalbar/" target="_blank" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
          <a href="https://www.youtube.com/@BMKGKALBAR" target="_blank" aria-label="YouTube"><i class="fa fa-youtube"></i></a>
      </div>
    </div>

    <!-- Kolom 2: Portal Informasi -->
    <div class="footer-links-col">
      <h3>PORTAL INFORMASI</h3>
      <div class="footer-links">
        <div class="link-group">
            <a href="http://web.meteo.bmkg.go.id/" target="_blank">Informasi Cuaca</a>
            <a href="http://maritim.bmkg.go.id/" target="_blank">Cuaca Maritim</a>
            <a href="http://aviation.bmkg.go.id/" target="_blank">Cuaca Penerbangan</a>
            <a href="http://iklim.bmkg.go.id/" target="_blank">Informasi Iklim</a>
            <a href="http://inatews.bmkg.go.id/" target="_blank">InaTEWS (Indonesia Tsunami Early Warning System)</a>
            <a href="http://dataonline.bmkg.go.id/" target="_blank">Data Online BMKG</a>
            <a href="https://mail.bmkg.go.id/" target="_blank">Email BMKG</a>
        </div>
        <div class="link-group">
            <a href="http://hukum.bmkg.go.id/" target="_blank">JDIH BMKG</a>
            <a href="http://inspektorat.bmkg.go.id/" target="_blank">Inspektorat BMKG</a>
            <a href="http://seleksicpns.sestama.bmkg.go.id/auth/login" target="_blank">SKI / SKP BMKG</a>
            <a href="http://pusdiklat.bmkg.go.id/" target="_blank">Pusdiklat BMKG</a>
            <a href="http://puslitbang.bmkg.go.id/" target="_blank">Puslitbang BMKG</a>
            <a href="https://ptsp.bmkg.go.id/" target="_blank">PTSP BMKG Pusat</a>
            <a href="https://stmkg.ac.id/" target="_blank">STMKG</a>
        </div>
      </div>
    </div>

    <!-- Kolom 3: Video Zona Integritas -->
    <div class="footer-video">
      <h3>VIDEO PEMBANGUNAN ZONA INTEGRITAS</h3>
      <!-- Tautan langsung menuju YouTube dengan thumbnail otomatis dari URL video Anda -->
      <a class="video-card" href="https://youtu.be/evMO8bVXRpU?si=0n5iuOUx2UGjY_Wv" target="_blank" rel="noopener">
         <img src="https://i.ytimg.com/vi/evMO8bVXRpU/hqdefault.jpg" alt="Video Pembangunan Zona Integritas">
         <b class="play" aria-hidden="true">▶</b>
      </a>
    </div>
  </div>

  <!-- Baris Hak Cipta -->
  <div class="footer-bottom">
    © 2026 Stasiun Meteorologi Kelas I Supadio — Badan Meteorologi Klimatologi dan Geofisika
  </div>
</footer>
<script src="assets/js/main.js?v=12"></script>
</body>
</html>
