<?php
ob_start();

require_once __DIR__ . '/config.php';

if (empty($_SESSION['user'])) {
    go('login.php');
}
?>
<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#203e60">

    <meta name="description" content="LIBRIO Dijital Kütüphane Yönetim Sistemi. Kitapları keşfedin, kütüphanenizi kolayca yönetin.">

    <title>LIBRIO | Dijital Kütüphane</title>

    <link rel="icon" type="image/png" href="assets/logo.png">

    <link rel="stylesheet" href="assets/style.css">

    <style>
        /* MOBİL NAVİGASYON */

        .mobile-nav-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .menu-toggle {
            display: none;
            background: transparent;
            border: 1px solid #ffffff55;
            color: white;
            font-size: 25px;
            padding: 5px 12px;
            border-radius: 6px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .nav-account {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        @media (max-width: 768px) {

            nav {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                padding: 12px 16px;
                gap: 12px;
            }

            .mobile-nav-header {
                width: 100%;
            }

            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                width: 100%;
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links > a,
            .nav-account > a {
                display: block;
                padding: 12px 8px;
                border-top: 1px solid #ffffff20;
            }

            .nav-account {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                gap: 0;
                margin-left: 0;
            }
        }
    </style>

</head>

<body>

<nav>

    <div class="mobile-nav-header">

        <a href="index.php" class="brand">

            <img src="assets/logo.png" alt="LIBRIO Logo">

            <span>LIBRIO</span>

        </a>

        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Menüyü aç veya kapat"
            aria-expanded="false"
        >
            ☰
        </button>

    </div>

    <div class="nav-links" id="navLinks">

        <a href="index.php">Panel</a>

        <a href="books.php">Kitaplar</a>

        <a href="members.php">Üyeler</a>

        <a href="loans.php">Ödünç / İade</a>

        <a href="gecmis.php">Geçmiş</a>

        <a href="rapor.php">Raporlar</a>

        <span class="nav-account">

            <a href="sifre.php">Şifre değiştir</a>

            <a href="logout.php">
                Çıkış (<?= e($_SESSION['user']) ?>)
            </a>

        </span>

    </div>

</nav>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    menuToggle.addEventListener("click", function () {

        navLinks.classList.toggle("active");

        const isOpen = navLinks.classList.contains("active");

        menuToggle.setAttribute("aria-expanded", isOpen);

        menuToggle.innerHTML = isOpen ? "✕" : "☰";

    });

});
</script>

<main>

<?php if (!empty($_SESSION['msg'])): ?>

    <div class="alert">
        <?= e($_SESSION['msg']) ?>
    </div>

    <?php unset($_SESSION['msg']); ?>

<?php endif; ?>