<?php require 'header.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eski = $_POST['eski'] ?? ''; $yeni = $_POST['yeni'] ?? ''; $tekrar = $_POST['tekrar'] ?? '';
    $s = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $s->execute([$_SESSION['user']]);
    $u = $s->fetch();
    if (!$u || !password_verify($eski, $u['password_hash'])) $hata = 'Mevcut şifre hatalı.';
    elseif (strlen($yeni) < 6) $hata = 'Yeni şifre en az 6 karakter olmalı.';
    elseif ($yeni !== $tekrar) $hata = 'Yeni şifreler eşleşmiyor.';
    elseif ($yeni === $eski) $hata = 'Yeni şifre eskisiyle aynı olamaz.';
    else {
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($yeni, PASSWORD_DEFAULT), $u['id']]);
        session_regenerate_id(true);
        flash('Şifren güncellendi.');
        go('index.php');
    }
}
?>
<h1>Şifre değiştir</h1>
<?php if ($hata): ?><div class="alert error"><?= e($hata) ?></div><?php endif; ?>
<form method="post" class="card">
  <label>Mevcut şifre <input type="password" name="eski" autocomplete="current-password" required></label>
  <label>Yeni şifre (en az 6 karakter) <input type="password" name="yeni" autocomplete="new-password" required></label>
  <label>Yeni şifre (tekrar) <input type="password" name="tekrar" autocomplete="new-password" required></label>
  <button>Şifreyi güncelle</button> <a href="index.php">İptal</a>
</form>
<?php require 'footer.php'; ?>
