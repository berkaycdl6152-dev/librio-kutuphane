<?php
require_once __DIR__ . '/config.php';

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $s = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $s->execute([trim($_POST['username'] ?? '')]);

    $u = $s->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['user'] = $u['username'];

        go('index.php');
    }

    $hata = 'Kullanıcı adı veya şifre hatalı.';
}
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#172d46">

    <title>LIBRIO | Yönetici Girişi</title>

    <link rel="icon" type="image/png" href="assets/logo.png">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login">

    <form method="post" class="card">

        <div style="text-align:center; margin-bottom:25px;">

            <img
                src="assets/logo.png"
                alt="LIBRIO Logo"
                style="width:100px; height:100px; object-fit:contain;"
            >

            <h1 style="color:#203e60; letter-spacing:3px; margin:10px 0 5px;">
                LIBRIO
            </h1>

            <p class="muted" style="letter-spacing:2px;">
                YOUR DIGITAL LIBRARY
            </p>

        </div>

        <h2 style="text-align:center;">Yönetici Girişi</h2>

        <p class="muted" style="text-align:center; margin-bottom:25px;">
            Kütüphane yönetim sistemine hoş geldiniz.
        </p>

        <?php if ($hata): ?>
            <div class="alert error">
                <?= e($hata) ?>
            </div>
        <?php endif; ?>

        <label>
            Kullanıcı adı
            <input
                type="text"
                name="username"
                required
                autofocus
                autocomplete="username"
            >
        </label>

        <label>
            Şifre
            <input
                type="password"
                name="password"
                required
                autocomplete="current-password"
            >
        </label>

        <button type="submit">Giriş Yap</button>

        <p class="muted" style="text-align:center; margin-top:25px;">
            LIBRIO – Your Digital Library
        </p>

    </form>

</body>
</html>
