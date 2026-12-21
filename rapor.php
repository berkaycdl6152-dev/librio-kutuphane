<?php require 'header.php';
function cubuk(array $rows, string $label, string $val = 'c'): void {
    if (!$rows) { echo '<p class="muted">Veri yok.</p>'; return; }
    $max = max(array_column($rows, $val));
    echo '<table class="bars">';
    foreach ($rows as $r) {
        $w = $max ? round($r[$val] / $max * 100) : 0;
        echo '<tr><td class="lbl">' . e($r[$label]) . '</td><td class="bar"><div style="width:' . $w . '%"></div></td><td class="num">' . (int)$r[$val] . '</td></tr>';
    }
    echo '</table>';
}
$toplam  = (int)$pdo->query('SELECT COUNT(*) FROM loans')->fetchColumn();
$aktif   = (int)$pdo->query('SELECT COUNT(*) FROM loans WHERE iade_tarihi IS NULL')->fetchColumn();
$geciken = (int)$pdo->query('SELECT COUNT(*) FROM loans WHERE iade_tarihi IS NULL AND son_tarih < CURDATE()')->fetchColumn();
$iade    = $toplam - $aktif;
$gecIade = (int)$pdo->query('SELECT COUNT(*) FROM loans WHERE iade_tarihi IS NOT NULL AND iade_tarihi > son_tarih')->fetchColumn();
$oran    = $iade ? round($gecIade / $iade * 100) : 0;

$enCokKitap = $pdo->query('SELECT b.baslik, COUNT(*) AS c FROM loans l JOIN books b ON b.id = l.book_id GROUP BY b.id, b.baslik ORDER BY c DESC, b.baslik LIMIT 5')->fetchAll();
$enAktifUye = $pdo->query('SELECT m.ad_soyad, COUNT(*) AS c FROM loans l JOIN members m ON m.id = l.member_id GROUP BY m.id, m.ad_soyad ORDER BY c DESC, m.ad_soyad LIMIT 5')->fetchAll();
$kategori   = $pdo->query("SELECT COALESCE(b.kategori, 'Kategorisiz') AS k, COUNT(*) AS c FROM loans l JOIN books b ON b.id = l.book_id GROUP BY k ORDER BY c DESC")->fetchAll();
$aylik      = $pdo->query("SELECT DATE_FORMAT(alis_tarihi, '%Y-%m') AS ay, COUNT(*) AS c FROM loans WHERE alis_tarihi >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY ay ORDER BY ay")->fetchAll();
$hicVerilmemis = $pdo->query('SELECT baslik, yazar FROM books WHERE id NOT IN (SELECT book_id FROM loans) ORDER BY baslik')->fetchAll();
$tukenen    = $pdo->query('SELECT baslik FROM books WHERE mevcut = 0 ORDER BY baslik')->fetchAll();
?>
<h1>Raporlar</h1>
<div class="stats">
  <div class="stat"><span><?= $toplam ?></span>Toplam ödünç</div>
  <div class="stat"><span><?= $aktif ?></span>Şu an ödünçte</div>
  <div class="stat warn"><span><?= $geciken ?></span>Geciken</div>
  <div class="stat"><span>%<?= $oran ?></span>Geç iade oranı</div>
</div>
<div class="grid2">
  <div class="card"><h3>En çok ödünç alınan kitaplar</h3><?php cubuk($enCokKitap, 'baslik'); ?></div>
  <div class="card"><h3>En aktif üyeler</h3><?php cubuk($enAktifUye, 'ad_soyad'); ?></div>
  <div class="card"><h3>Kategoriye göre ödünç</h3><?php cubuk($kategori, 'k'); ?></div>
  <div class="card"><h3>Aylık ödünç sayısı (son 6 ay)</h3><?php cubuk($aylik, 'ay'); ?></div>
  <div class="card"><h3>Hiç ödünç verilmemiş kitaplar</h3>
    <?php if ($hicVerilmemis): ?><ul><?php foreach ($hicVerilmemis as $k): ?><li><?= e($k['baslik']) ?> <span class="muted">– <?= e($k['yazar']) ?></span></li><?php endforeach; ?></ul>
    <?php else: ?><p class="muted">Tüm kitaplar en az bir kez ödünç verilmiş.</p><?php endif; ?></div>
  <div class="card"><h3>Stoğu tükenen kitaplar</h3>
    <?php if ($tukenen): ?><ul><?php foreach ($tukenen as $k): ?><li><?= e($k['baslik']) ?></li><?php endforeach; ?></ul>
    <?php else: ?><p class="muted">Stoğu tükenen kitap yok.</p><?php endif; ?></div>
</div>
<?php require 'footer.php'; ?>
