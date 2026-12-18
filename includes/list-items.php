<?php
function renderList(array $items): void {
    if (!$items) { echo '<p class="empty-state">Belum ada konten. Tambahkan melalui database.</p>'; return; }
    foreach ($items as $item) {
        echo '<a class="list-item" href="detail.php?id='.(int)$item['id'].'">';
        echo '<img src="'.e($item['gambar'] ?: 'assets/img/placeholder.jpg').'" alt="">';
        echo '<span><strong>'.e($item['judul']).'</strong><small>'.e(date_id($item['tanggal_publikasi'])).'</small></span>';
        echo '</a>';
    }
}
