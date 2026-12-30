<?php
// Membuat versi kecil dari foto alat supaya halaman cepat dimuat.
// Cara pakai (sekali saja, ulangi kalau ada foto baru), dari folder yang sama dengan alat.php:
//   php buat-thumb.php          (hanya foto baru/berubah)
//   php buat-thumb.php --ulang  (buat ulang semua, misalnya setelah mengubah $fokus)
// Dua folder hasil:
//   thumb/ : dipotong ke rasio 4:3, dipakai di grid supaya rapi
//   full/  : rasio asli (tidak dipotong) tapi diperkecil, dipakai di halaman detail dan popup
// Foto asli tidak diubah.
// Hasilnya masuk ke assets/img/alat/thumb/ dengan nama file yang sama. Foto asli tidak diubah.

if (PHP_SAPI !== 'cli') {
    exit("Jalankan lewat terminal: php buat-thumb.php\n");
}
if (!function_exists('imagecreatefromjpeg')) {
    exit("Ekstensi GD belum aktif di PHP.\n");
}

ini_set('memory_limit', '768M');

$sumber = __DIR__ . '/assets/img/alat';
$tujuan = $sumber . '/thumb';
$tujuanFull = $sumber . '/full';
$lebarMaks = 1000;
$mutuJpeg = 78;
$ulang = in_array('--ulang', $argv ?? [], true);

// Titik tengah potongan per foto (x, y: 0 = kiri/atas, 1 = kanan/bawah). Default 0.5, 0.5 (tengah).
// Isi hanya untuk foto yang objek utamanya tidak di tengah, contoh:
//   'Hellman.jpg' => [0.5, 0.35],   // objek di bagian atas foto potret
$fokus = [
];

if (!is_dir($sumber)) {
    exit("Folder tidak ditemukan: $sumber\n");
}
foreach ([$tujuan, $tujuanFull] as $d) {
    if (!is_dir($d)) mkdir($d, 0755, true);
}

$dibuat = 0;
$dilewati = 0;

foreach (scandir($sumber) as $nama) {
    $path = $sumber . '/' . $nama;
    if (!is_file($path)) continue;

    $ext = strtolower(pathinfo($nama, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) continue;

    $hasil = $tujuan . '/' . $nama;
    if (!$ulang && file_exists($hasil) && filemtime($hasil) >= filemtime($path)) {
        $dilewati++;
        continue;
    }

    $img = $ext === 'png' ? @imagecreatefrompng($path) : @imagecreatefromjpeg($path);
    if (!$img) {
        echo "Gagal dibaca: $nama\n";
        continue;
    }

    // Foto dari HP/kamera sering tersimpan miring, putar sesuai data EXIF
    if ($ext !== 'png' && function_exists('exif_read_data')) {
        $exif = @exif_read_data($path);
        $sudut = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
        if ($sudut !== 0) {
            $putar = imagerotate($img, $sudut, 0);
            if ($putar) {
                imagedestroy($img);
                $img = $putar;
            }
        }
    }

    // Potong ke 4:3 di sekitar titik fokus
    // Versi full: rasio asli, hanya diperkecil
    $w = imagesx($img);
    $h = imagesy($img);
    $hasilFull = $tujuanFull . '/' . $nama;
    $full = ($w > $lebarMaks) ? imagescale($img, $lebarMaks, (int) round($h * $lebarMaks / $w)) : $img;
    if ($ext === 'png') {
        imagepng($full, $hasilFull, 7);
    } else {
        imageinterlace($full, true);
        imagejpeg($full, $hasilFull, $mutuJpeg);
    }
    if ($full !== $img) imagedestroy($full);

    [$fx, $fy] = $fokus[$nama] ?? [0.5, 0.5];
    if ($w * 3 > $h * 4) {          // terlalu lebar: potong kiri-kanan
        $cw = (int) round($h * 4 / 3); $ch = $h;
    } else {                         // terlalu tinggi: potong atas-bawah
        $cw = $w; $ch = (int) round($w * 3 / 4);
    }
    $cx = (int) max(0, min($w - $cw, round($fx * $w - $cw / 2)));
    $cy = (int) max(0, min($h - $ch, round($fy * $h - $ch / 2)));
    $pot = imagecrop($img, ['x' => $cx, 'y' => $cy, 'width' => $cw, 'height' => $ch]);
    if ($pot) {
        imagedestroy($img);
        $img = $pot;
        $w = $cw; $h = $ch;
    }
    if ($w > $lebarMaks) {
        $kecil = imagescale($img, $lebarMaks, (int) round($h * $lebarMaks / $w));
        if ($kecil) {
            imagedestroy($img);
            $img = $kecil;
        }
    }

    if ($ext === 'png') {
        imagepng($img, $hasil, 7);
    } else {
        imageinterlace($img, true);
        imagejpeg($img, $hasil, $mutuJpeg);
    }
    imagedestroy($img);

    $dibuat++;
    printf("%-45s %7.0f KB -> %5.0f KB\n", $nama, filesize($path) / 1024, filesize($hasil) / 1024);
}

echo "\nSelesai: $dibuat dibuat, $dilewati dilewati.\n";