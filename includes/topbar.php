<?php
function tanggal_ind($tanggal, $cetak_hari = false)
{
    $hari = array ( 1 =>    'SENIN',
                'SELASA',
                'RABU',
                'KAMIS',
                'JUMAT',
                'SABTU',
                'MINGGU'
            );
            
    $bulan = array (1 =>   'JANUARI',
                'FEBRUARI',
                'MARET',
                'APRIL',
                'MEI',
                'JUNI',
                'JULI',
                'AGUSTUS',
                'SEPTEMBER',
                'OKTOBER',
                'NOVEMBER',
                'DESEMBER'
            );
    $split 	  = explode('-', $tanggal);
    $tgl_ind = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];
    
    if ($cetak_hari) {
        $num = date('N', strtotime($tanggal));
        return $hari[$num] . ', ' . $tgl_ind;
    }
    return $tgl_ind;
}
?>
<div class="topbar">
    <div class="topbar-left">
        <span class="topbar-date">
            <?= tanggal_ind(date('Y-m-d'), true); ?>
        </span>
    </div>
    <div class="topbar-right">
        <a href="https://jam.bmkg.go.id/Jam.BMKG" target="_blank" class="topbar-link">
            STANDAR WAKTU INDONESIA <span id="topbar-clock">00:00:00 WIB</span> | <span id="topbar-utc">00:00:00 UTC</span>
        </a>
    </div>
</div>

<script>
// Ambil timestamp dari server PHP (waktu saat halaman dimuat)
var serverTimeMs = <?php echo time() * 1000; ?>;
// Catat waktu lokal saat script mulai berjalan
var initLocalTimeMs = Date.now();

function updateClock() {
    var currentLocalTimeMs = Date.now();
    // Hitung selisih waktu berjalan di browser sejak halaman dimuat
    var elapsedTime = currentLocalTimeMs - initLocalTimeMs;
    
    // Waktu saat ini = waktu server + waktu yang sudah berjalan
    var now = new Date(serverTimeMs + elapsedTime);
    
    // Format Waktu Indonesia Barat (WIB / UTC+7)
    // Menggunakan en-GB agar formatnya konsisten HH:MM:SS (pakai titik dua, bukan titik)
    var optionsWIB = { timeZone: 'Asia/Jakarta', hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' };
    var timeWIB = now.toLocaleTimeString('en-GB', optionsWIB) + ' WIB';
    
    // Format Waktu UTC yang benar
    var optionsUTC = { timeZone: 'UTC', hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' };
    var timeUTC = now.toLocaleTimeString('en-GB', optionsUTC) + ' UTC';
    
    // Update elemen HTML
    document.getElementById('topbar-clock').textContent = timeWIB;
    document.getElementById('topbar-utc').textContent = timeUTC;
}

// Jalankan fungsi setiap 1000 milidetik (1 detik)
setInterval(updateClock, 1000);
updateClock();
</script>