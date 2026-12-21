<?php require 'header.php';
$id = (int)($_GET['id'] ?? 0);
$m = ['ad_soyad'=>'','email'=>'','telefon'=>''];
if ($id) {
    $s = $pdo->prepare('SELECT * FROM members WHERE id=?'); $s->execute([$id]);
    $m = $s->fetch() ?: exit('Üye bulunamadı.');
}
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $m = ['ad_soyad'=>trim($_POST['ad_soyad']), 'email'=>trim($_POST['email']), 'telefon'=>trim($_POST['telefon'])];
    $tekrar = false;
    if ($m['email'] !== '') {
        $c = $pdo->prepare('SELECT COUNT(*) FROM members WHERE email = ? AND id <> ?');
        $c->execute([$m['email'], $id]);
        $tekrar = $c->fetchColumn() > 0;
    }
    if ($m['ad_soyad'] === '') $hata = 'Ad soyad zorunludur.';
    elseif ($m['email'] !== '' && !filter_var($m['email'], FILTER_VALIDATE_EMAIL)) $hata = 'Geçerli bir e-posta girin.';
    elseif ($tekrar) $hata = 'Bu e-posta ile kayıtlı başka bir üye var.';
    else {
        if ($id) $pdo->prepare('UPDATE members SET ad_soyad=?, email=?, telefon=? WHERE id=?')->execute([$m['ad_soyad'],$m['email'],$m['telefon'],$id]);
        else     $pdo->prepare('INSERT INTO members (ad_soyad,email,telefon) VALUES (?,?,?)')->execute([$m['ad_soyad'],$m['email'],$m['telefon']]);
        flash('Üye kaydedildi.'); go('members.php');
    }
}
?>
<h1><?= $id ? 'Üyeyi düzenle' : 'Yeni üye' ?></h1>
<?php if ($hata): ?><div class="alert error"><?= e($hata) ?></div><?php endif; ?>
<form method="post" class="card">
  <label>Ad soyad * <input name="ad_soyad" value="<?= e($m['ad_soyad']) ?>" required></label>
  <label>E-posta <input name="email" value="<?= e($m['email']) ?>"></label>
  <label>Telefon <input name="telefon" value="<?= e($m['telefon']) ?>"></label>
  <button>Kaydet</button> <a href="members.php">İptal</a>
</form>
<?php require 'footer.php'; ?>
