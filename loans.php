<?php require 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['ver'])) {
        $bid = (int)$_POST['book_id']; $mid = (int)$_POST['member_id']; $gun = max(1, (int)$_POST['gun']);
        $pdo->beginTransaction();
        $u = $pdo->prepare('UPDATE books SET mevcut = mevcut - 1 WHERE id=? AND mevcut > 0');
        $u->execute([$bid]);
        if ($u->rowCount()) {
            $pdo->prepare('INSERT INTO loans (book_id, member_id, alis_tarihi, son_tarih) VALUES (?,?,CURDATE(),DATE_ADD(CURDATE(), INTERVAL ? DAY))')
                ->execute([$bid, $mid, $gun]);
            $pdo->commit(); flash('Kitap ödünç verildi.');
        } else {
            $pdo->rollBack(); flash('Bu kitabın mevcut kopyası kalmadı.');
        }
    } elseif (isset($_POST['iade'])) {
        $lid = (int)$_POST['iade'];
        $pdo->beginTransaction();
        $s = $pdo->prepare('SELECT book_id FROM loans WHERE id=? AND iade_tarihi IS NULL FOR UPDATE');
        $s->execute([$lid]);
        if ($row = $s->fetch()) {
            $pdo->prepare('UPDATE loans SET iade_tarihi = CURDATE() WHERE id=?')->execute([$lid]);
            $pdo->prepare('UPDATE books SET mevcut = mevcut + 1 WHERE id=?')->execute([$row['book_id']]);
            flash('Kitap iade alındı.');
        }
        $pdo->commit();
    }
    go('loans.php');
}
$books   = $pdo->query('SELECT id, baslik, yazar FROM books WHERE mevcut > 0 ORDER BY baslik')->fetchAll();
$members = $pdo->query('SELECT id, ad_soyad FROM members ORDER BY ad_soyad')->fetchAll();
$loans   = $pdo->query('SELECT l.*, b.baslik, m.ad_soyad FROM loans l
    JOIN books b ON b.id=l.book_id JOIN members m ON m.id=l.member_id
    ORDER BY (l.iade_tarihi IS NULL) DESC, l.alis_tarihi DESC, l.id DESC LIMIT 100')->fetchAll();
?>
<h1>Ödünç / İade</h1>
<form method="post" class="card row">
  <select name="book_id" required>
    <option value="">Kitap seç…</option>
    <?php foreach ($books as $b): ?><option value="<?= $b['id'] ?>"><?= e($b['baslik']) ?> — <?= e($b['yazar']) ?></option><?php endforeach; ?>
  </select>
  <select name="member_id" required>
    <option value="">Üye seç…</option>
    <?php foreach ($members as $m): ?><option value="<?= $m['id'] ?>"><?= e($m['ad_soyad']) ?></option><?php endforeach; ?>
  </select>
  <input type="number" name="gun" value="14" min="1" title="Gün sayısı" style="width:80px"> gün
  <button name="ver" value="1">Ödünç ver</button>
</form>
<table>
<tr><th>Kitap</th><th>Üye</th><th>Alış</th><th>Son tarih</th><th>İade</th><th></th></tr>
<?php foreach ($loans as $l):
  $gecikti = !$l['iade_tarihi'] && $l['son_tarih'] < date('Y-m-d'); ?>
<tr class="<?= $gecikti ? 'late' : '' ?>">
  <td><?= e($l['baslik']) ?></td><td><?= e($l['ad_soyad']) ?></td>
  <td><?= e($l['alis_tarihi']) ?></td><td><?= e($l['son_tarih']) ?></td>
  <td><?= $l['iade_tarihi'] ? e($l['iade_tarihi']) : ($gecikti ? 'GECİKTİ' : 'Ödünçte') ?></td>
  <td><?php if (!$l['iade_tarihi']): ?>
    <form method="post"><button name="iade" value="<?= $l['id'] ?>">İade al</button></form>
  <?php endif; ?></td>
</tr>
<?php endforeach; if (!$loans): ?><tr><td colspan="6">Henüz kayıt yok.</td></tr><?php endif; ?>
</table>
<?php require 'footer.php'; ?>
