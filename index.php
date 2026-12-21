<?php

require_once __DIR__ . '/config.php';

// Giriş yapmamış ziyaretçileri tanıtım sayfasına yönlendir.
if (empty($_SESSION['user'])) {
    require __DIR__ . '/home.php';
    exit;
}

// Yönetim paneli
require_once __DIR__ . '/header.php';

// İSTATİSTİKLER
$kitap = (int) $pdo->query(
    'SELECT COUNT(*) FROM books'
)->fetchColumn();

$uye = (int) $pdo->query(
    'SELECT COUNT(*) FROM members'
)->fetchColumn();

$aktif = (int) $pdo->query(
    'SELECT COUNT(*) FROM loans WHERE iade_tarihi IS NULL'
)->fetchColumn();

// GECİKEN İADELER
$geciken = $pdo->query("
    SELECT
        l.*,
        b.baslik,
        m.ad_soyad
    FROM loans l
    JOIN books b ON b.id = l.book_id
    JOIN members m ON m.id = l.member_id
    WHERE l.iade_tarihi IS NULL
    AND l.son_tarih < CURDATE()
    ORDER BY l.son_tarih ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="dashboard">

    <!-- KARŞILAMA ALANI -->
    <div class="welcome-section">

        <div>
            <span class="welcome-label">
                LIBRIO MANAGEMENT SYSTEM
            </span>

            <h1>
                Hoş Geldiniz, <?= e($_SESSION['user']) ?>!
            </h1>

            <p>
                Kütüphanenizin genel durumunu buradan takip edebilirsiniz.
            </p>
        </div>

        <div class="welcome-icon">📚</div>

    </div>


    <!-- GENEL İSTATİSTİKLER -->
    <h2 class="section-title">Genel Bakış</h2>

    <div class="stats">

        <div class="stat">
            <div class="stat-icon">📚</div>
            <span><?= $kitap ?></span>
            <p>Toplam Kitap</p>
        </div>

        <div class="stat">
            <div class="stat-icon">👥</div>
            <span><?= $uye ?></span>
            <p>Kayıtlı Üye</p>
        </div>

        <div class="stat">
            <div class="stat-icon">📖</div>
            <span><?= $aktif ?></span>
            <p>Ödünçteki Kitap</p>
        </div>

        <div class="stat warn">
            <div class="stat-icon">⏰</div>
            <span><?= count($geciken) ?></span>
            <p>Geciken İade</p>
        </div>

    </div>


    <!-- HIZLI İŞLEMLER -->
    <h2 class="section-title">Hızlı İşlemler</h2>

    <div class="dashboard-actions">

        <a href="books.php" class="dashboard-action">
            <span>📚</span>

            <div>
                <strong>Kitapları Yönet</strong>
                <small>Kitapları görüntüle ve düzenle</small>
            </div>
        </a>

        <a href="members.php" class="dashboard-action">
            <span>👥</span>

            <div>
                <strong>Üyeleri Yönet</strong>
                <small>Üye kayıtlarını görüntüle</small>
            </div>
        </a>

        <a href="loans.php" class="dashboard-action">
            <span>📋</span>

            <div>
                <strong>Ödünç İşlemleri</strong>
                <small>Kitap ödünç ve iade işlemleri</small>
            </div>
        </a>

    </div>


    <!-- GECİKEN İADELER -->
    <div class="late-section">

        <div class="section-heading">

            <div>
                <h2>Geciken İadeler</h2>

                <p>
                    İade tarihi geçmiş kitapların listesi.
               