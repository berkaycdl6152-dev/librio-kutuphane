<?php require 'header.php';
$uye = (int)($_GET['uye'] ?? 0); $kitap = (int)($_GET['kitap'] ?? 0);
$where = []; $p = []; $baslik = 'Ödünç geçmişi';
if ($uye) {
    $s = $pdo->prepare('SELECT ad_soyad FROM members WHERE id=?'); $s->execute([$uye]);
    if (($ad = $s->fetchColumn()) === false) exit('Üye bulunamadı.');
    $where[] = 'l.member_id = ?'; $p[] = $uye; $baslik .= ' – ' . $ad;
}
if ($kitap) {
    $s = $pdo->prepare('SELECT baslik FROM books WHERE id=?'); $s->execute([$kitap]);
    if (($ad = $s->fetchColumn()) === false) exit('Kitap bulunamadı.');
    $where[] = 'l.book_id = ?'; $p[] = $kitap; $baslik .= ' – ' . $ad;
}
$sql = 'SELECT l.*, b.baslik, m.ad_soyad, DATEDIFF(COALESCE(l.iade_tarihi, CURDATE()), l.son_tarih) AS gecikme
        FROM loans l JOIN books b ON b.id = l.book_id JOIN members m ON m.id = l.member_id'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . ' ORDER BY l.alis_tarihi DESC, l.id DESC';
$s = $pdo->prepare($sql); $s->execute($p);
$rows = $s->fetchAll();
$aktif = count(array_filter($rows, fn($r) => !$r['iade_tarihi']));
$gecikmis = count(array_filter($rows, fn($r) => !$r['iade_tarihi'] && (int)$r['gecikme'] > 0));
?>
<h1><?= e($baslik) ?></h1>
<div class="summary">
  <span class="pill-stat"><strong><?= count($rows) ?></strong> kayıt</span>
  <span class="pill-stat"><strong><?= $aktif ?></strong> ödünçte</span>
  <?php if ($gecikmis): ?><span class="pill-stat warn"><strong><?= $gecikmis ?></strong> gecikmiş</span><?php endif; ?>
  <?php if ($uye || $kitap): ?><a href="gecmis.php">Tüm geçmişi göster</a><?php endif; ?>
</div>
<table>
<tr><th>Kitap</th><th>Üye</th><th>Alış</th><th>Son tarih</th><th>İade</th><th>Durum</th></tr>
<?php foreach ($rows as $l):
  $g = (int)$l['gecikme'];
  if (!$l['iade_tarihi']) { $durum = $g > 0 ? "$g gün gecikti" : 'Ödünçte'; $sinif = $g > 0 ? 'out' : 'wait'; }
  else { $durum = $g > 0 ? "$g gün geç iade" : 'Zamanında iade'; $sinif = $g > 0 ? 'warn' : 'ok'; } ?>
<tr class="<?= (!$l['iade_tarihi'] && $g > 0) ? 'late' : '' ?>">
  <td><a href="gecmis.php?kitap=<?= $l['book_id'] ?>"><?= e($l['baslik']) ?></a></td>
  <td><a href="gecmis.php?uye=<?= $l['member_id'] ?>"><?= e($l['ad_soyad']) ?></a></td>
  <td><?= e($l['alis_tarihi']) ?></td><td><?= e($l['son_tarih']) ?></td>
  <td><?= $l['iade_tarihi'] ? e($l['iade_tarihi']) : '—' ?></td>
  <td><span class="badge <?= $sinif ?>"><?= e($durum) ?></span></td>
</tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6">Kayıt yok.</td></tr><?php endif; ?>
</table>
<?php require 'footer.php'; ?>
