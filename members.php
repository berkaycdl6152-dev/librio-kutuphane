<?php require 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sil'])) {
    try {
        $pdo->prepare('DELETE FROM members WHERE id=?')->execute([(int)$_POST['sil']]);
        flash('Üye silindi.');
    } catch (PDOException $ex) {
        flash('Bu üyenin ödünç kaydı olduğu için silinemez.');
    }
    go('members.php');
}
$q = trim($_GET['q'] ?? '');
$s = $pdo->prepare('SELECT m.*, (SELECT COUNT(*) FROM loans l WHERE l.member_id=m.id AND l.iade_tarihi IS NULL) AS aktif
    FROM members m WHERE ad_soyad LIKE :q1 OR email LIKE :q2 OR telefon LIKE :q3 ORDER BY ad_soyad');
$s->execute([':q1' => "%$q%", ':q2' => "%$q%", ':q3' => "%$q%"]);
$members = $s->fetchAll();
?>
<h1>Üyeler</h1>
<form method="get" class="inline">
  <input name="q" placeholder="Ad, e-posta veya telefon ara…" value="<?= e($q) ?>">
  <button>Ara</button>
  <a class="btn" href="member_form.php">+ Yeni üye</a>
</form>
<table>
<tr><th>Ad soyad</th><th>E-posta</th><th>Telefon</th><th>Kayıt tarihi</th><th>Ödünçte</th><th></th></tr>
<?php foreach ($members as $m): ?>
<tr>
  <td><?= e($m['ad_soyad']) ?></td><td><?= e($m['email']) ?></td><td><?= e($m['telefon']) ?></td><td><?= e($m['kayit_tarihi']) ?></td>
  <td><?= (int)$m['aktif'] ?></td>
  <td class="actions">
    <a href="gecmis.php?uye=<?= $m['id'] ?>">Geçmiş</a>
    <a href="member_form.php?id=<?= $m['id'] ?>">Düzenle</a>
    <form method="post" onsubmit="return confirm('Silinsin mi?')"><button name="sil" value="<?= $m['id'] ?>" class="link danger">Sil</button></form>
  </td>
</tr>
<?php endforeach; if (!$members): ?><tr><td colspan="6">Kayıt bulunamadı.</td></tr><?php endif; ?>
</table>
<?php require 'footer.php'; ?>
