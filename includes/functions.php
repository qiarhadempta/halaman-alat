<?php
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function excerpt(string $text, int $limit = 120): string {
    $text = trim(strip_tags($text));
    if (mb_strlen($text) <= $limit) return $text;
    return mb_substr($text, 0, $limit) . '…';
}
function date_id(?string $date): string {
    if (!$date) return '';
    $ts = strtotime($date);
    return $ts ? date('d F Y', $ts) : $date;
}
function date_id_lengkap(?string $date): string {
    if (!$date) return '';
    $ts = strtotime($date);
    if (!$ts) return $date;
    $hari = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
    $bulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    return $hari[date('l', $ts)] . ', ' . date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}
// Membuat tabel galeri foto konten (foto tambahan di bawah narasi) bila belum ada.
function ensure_konten_gambar_table(PDO $pdo): void {
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS konten_gambar (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            konten_id BIGINT UNSIGNED NOT NULL,
            gambar VARCHAR(500) NOT NULL,
            urutan INT NOT NULL DEFAULT 0,
            FOREIGN KEY (konten_id) REFERENCES konten(id) ON DELETE CASCADE
        ) ENGINE=InnoDB'
    );
}
// Menangani unggahan satu file gambar dari sebuah field form.
// Mengembalikan path baru (assets/img/...) bila ada unggahan valid, nilai lama bila
// tidak ada unggahan, atau null bila kosong/gagal. Pesan kegagalan diisi ke $error.
function unggah_gambar(string $field, ?string $lama, string &$error): ?string {
    $lama = ($lama !== null && trim($lama) !== '') ? trim($lama) : null;
    if (empty($_FILES[$field]['name'])) return $lama;
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $diizinkan = ['jpg','jpeg','png','webp','gif'];
    if (($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !in_array($ext, $diizinkan, true)) {
        $error = 'Berkas yang diunggah harus berupa gambar (JPG, PNG, WEBP, GIF).';
        return $lama;
    }
    $dir = __DIR__ . '/../assets/img';
    if (!is_dir($dir)) { mkdir($dir, 0775, true); }
    $namaBaru = time() . '_' . uniqid() . '.' . $ext;
    if (move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $namaBaru)) {
        return 'assets/img/' . $namaBaru;
    }
    $error = 'Gagal mengunggah gambar.';
    return $lama;
}
// Menyimpan unggahan galeri foto (field gambar_galeri[]) untuk sebuah konten.
function simpan_galeri_konten(PDO $pdo, int $kontenId): void {
    if ($kontenId <= 0 || empty($_FILES['gambar_galeri']['name'][0])) return;
    $dir = __DIR__ . '/../assets/img';
    if (!is_dir($dir)) { mkdir($dir, 0775, true); }
    $urutan = (int)$pdo->query('SELECT COALESCE(MAX(urutan),0) FROM konten_gambar WHERE konten_id = ' . $kontenId)->fetchColumn();
    $diizinkan = ['jpg','jpeg','png','webp','gif'];
    $jumlah = count($_FILES['gambar_galeri']['name']);
    for ($i = 0; $i < $jumlah; $i++) {
        if (($_FILES['gambar_galeri']['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
        $ext = strtolower(pathinfo($_FILES['gambar_galeri']['name'][$i], PATHINFO_EXTENSION));
        if (!in_array($ext, $diizinkan, true)) continue;
        $namaBaru = time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['gambar_galeri']['tmp_name'][$i], $dir . '/' . $namaBaru)) {
            $urutan++;
            $pdo->prepare('INSERT INTO konten_gambar (konten_id,gambar,urutan) VALUES (?,?,?)')->execute([$kontenId, 'assets/img/' . $namaBaru, $urutan]);
        }
    }
}
