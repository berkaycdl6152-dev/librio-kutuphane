<?php
// Ortak misafir sayfası üst bölümü.
// Kullanım: require'dan önce $sayfaBasligi ve $aktif ('home', 'katalog', 'iletisim') tanımlayın.
// İsteğe bağlı: $sayfaAciklama (arama motoru ve paylaşım önizlemesi için).
if (!function_exists('e')) { function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } }
$ayar = require __DIR__ . '/site_ayarlar.php';
$sayfaBasligi = $sayfaBasligi ?? ($ayar['marka'] . ' | ' . $ayar['slogan']);
$sayfaAciklama = $sayfaAciklama ?? $ayar['aciklama'];
$aktif = $aktif ?? '';
$cssSurum = @filemtime(__DIR__ . '/assets/style.css');
$host = preg_replace('/[^a-z0-9.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? '');
$taban = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . $host;

// Katalog ve ana sayfada kullanılan kitap kartı
function kitap_karti(array $b): string {
    $kapak = $b['kapak']
        ? '<img src="uploads/' . e($b['kapak']) . '" alt="' . e($b['baslik']) . ' kapağı" loading="lazy">'
        : '<div class="cover-empty">📕</div>';
    $durum = (int)$b['mevcut'] > 0 ? '<span class="badge ok">Rafta</span>' : '<span class="badge out">Ödünçte</span>';
    $meta = implode(' · ', array_filter([$b['kategori'] ?? '', $b['yayin_yili'] ?? '']));
    return '<article class="book-card"><div class="book-cover">' . $kapak . '</div><div class="book-info">'
        . $durum . '<h3>' . e($b['baslik']) . '</h3><p class="book-author">' . e($b['yazar']) . '</p>'
        . '<p class="book-meta">' . e($meta) . '</p></div></article>';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172d46">
    <meta name="description" content="<?= e($sayfaAciklama) ?>">
    <title><?= e($sayfaBasligi) ?></title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="apple-touch-icon" href="assets/logo.png">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($ayar['marka']) ?>">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:title" content="<?= e($sayfaBasligi) ?>">
    <meta property="og:description" content="<?= e($sayfaAciklama) ?>">
    <meta property="og:image" content="<?= e($taban) ?>/assets/logo.png">
    <meta name="twitter:card" content="summary">
    <link rel="stylesheet" href="assets/style.css?v=<?= (int)$cssSurum ?>">
</head>
<body class="public-home">

<header class="public-nav">
    <a href="home.php" class="public-brand">
        <img src="assets/logo.png" alt="<?= e($ayar['marka']) ?>">
        <span><?= e($ayar['marka']) ?></span>
    </a>

    <div class="public-menu">
        <a href="home.php" class="<?= $aktif === 'home' ? 'active' : '' ?>">Ana Sayfa</a>
        <a href="katalog.php" class="<?= $aktif === 'katalog' ? 'active' : '' ?>">Kitap Kataloğu</a>
        <a href="iletisim.php" class="<?= $aktif === 'iletisim' ? 'active' : '' ?>">İletişim</a>
    </div>

    <a href="login.php" class="public-login">Yönetici Girişi →</a>
</header>
