<?php
require_once __DIR__ . '/config.php';
$hata = ''; $ok = false;
$v = ['ad_soyad' => '', 'email' => '', 'telefon' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['website'])) exit; // bot tuzağı (gizli alan)
    $v = ['ad_soyad' => trim($_POST['ad_soyad'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'telefon' => trim($_POST['telefon'] ?? '')];
    if (preg_match_all('/./us', $v['ad_soyad']) < 3) $hata = 'Ad soyad en az 3 karakter olmalı.';
    elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $hata = 'Geçerli bir e-posta adresi girin.';
    elseif ($v['telefon'] !== '' && !preg_match('/^[0-9+\s()-]{7,20}$/', $v['telefon'])) $hata = 'Telefon numarası geçersiz.';
    else {
        $s = $pdo->prepare('SELECT COUNT(*) FROM members WHERE email = ?');
        $s->execute([$v['email']]);
        if ($s->fetchColumn() > 0) $hata = 'Bu e-posta ile zaten bir üyelik var.';
        else {
            $pdo->prepare('INSERT INTO members (ad_soyad, email, telefon) VALUES (?,?,?)')
                ->execute([$v['ad_soyad'], $v['email'], $v['telefon']]);
            $ok = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Üye Ol</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login">
<div class="card">
  <h2>📚 Kütüphane Üyeliği</h2>
  <?php if ($ok): ?>
    <div class="alert">Kaydın alındı, hoş geldin <?= e($v['ad_soyad']) ?>! Kitap ödünç almak için kütüphane görevlisine başvurabilirsin.</div>
    <a href="login.php">← Giriş sayfasına dön</a>
  <?php else: ?>
    <?php if ($hata): ?><div class="alert error"><?= e($hata) ?></div><?php endif; ?>
    <form method="post">
      <label>Ad soyad * <input name="ad_soyad" value="<?= e($v['ad_soyad']) ?>" required></label>
      <label>E-posta * <input type="email" name="email" value="<?= e($v['email']) ?>" required></label>
      <label>Telefon <input name="telefon" value="<?= e($v['telefon']) ?>"></label>
      <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="display:none">
      <button>Üye ol</button>
      <p class="muted"><a href="login.php">Görevli girişine dön</a></p>
    </form>
  <?php endif; ?>
</div>
</body></html>
