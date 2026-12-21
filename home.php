<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user'])) {
    go('index.php');
}

$kitap = $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
$uye = $pdo->query('SELECT COUNT(*) FROM members')->fetchColumn();
$yeni = $pdo->query('SELECT id, baslik, yazar, kategori, yayin_yili, kapak, mevcut FROM books ORDER BY id DESC LIMIT 4')->fetchAll();

$sayfaBasligi = 'LIBRIO | Your Digital Library';
$aktif = 'home';
require __DIR__ . '/public_header.php';
?>

<main>

<section class="hero-public">
    <div class="hero-content">
        <span class="hero-label">YOUR DIGITAL LIBRARY</span>

        <h1>
            Bilginin dünyasına<br>
            <span>yeni bir kapı açın.</span>
        </h1>

        <p>
            Kitaplarınızı, koleksiyonunuzu ve kütüphane
            süreçlerinizi tek bir merkezden yönetin.
        </p>

        <div class="hero-actions">
            <a href="katalog.php" class="hero-button">Kataloğu Keşfet →</a>
            <a href="login.php" class="hero-button ghost">Sisteme Giriş Yap</a>
        </div>
    </div>

    <div class="hero-logo">
        <img src="assets/logo.png" alt="LIBRIO Logo">
    </div>
</section>

<section class="public-stats">
    <div>
        <strong><?= (int)$kitap ?></strong>
        <span>Katalogdaki Kitap</span>
    </div>

    <div>
        <strong><?= (int)$uye ?></strong>
        <span>Kayıtlı Üye</span>
    </div>

    <div>
        <strong>7/24</strong>
        <span>Dijital Erişim</span>
    </div>
</section>

<?php if ($yeni): ?>
<section class="showcase">
    <div class="showcase-head">
        <div>
            <span>KATALOG</span>
            <h2>Yeni eklenen kitaplar</h2>
        </div>
        <a href="katalog.php">Tüm kataloğu gör →</a>
    </div>
    <div class="book-grid">
        <?php foreach ($yeni as $b) echo kitap_karti($b); ?>
    </div>
</section>
<?php endif; ?>

<section class="public-features">
    <div class="public-section-heading">
        <span>LIBRIO EXPERIENCE</span>
        <h2>Modern kütüphanecilik,<br>tek bir platformda.</h2>
    </div>

    <div class="feature-grid">
        <article class="feature-card">
            <span>01</span>
            <h3>Kitap Yönetimi</h3>
            <p>Kitap koleksiyonunuzu kolayca kaydedin, düzenleyin ve takip edin.</p>
        </article>

        <article class="feature-card">
            <span>02</span>
            <h3>Üye Takibi</h3>
            <p>Kütüphane üyelerinizi ve kayıt bilgilerini merkezi olarak yönetin.</p>
        </article>

        <article class="feature-card">
            <span>03</span>
            <h3>Ödünç İşlemleri</h3>
            <p>Ödünç alma, iade ve geciken işlemleri kontrol altında tutun.</p>
        </article>
    </div>
</section>

<section class="public-cta">
    <span>DISCOVER LIBRIO</span>
    <h2>Kütüphanenizi yönetmenin<br>daha akıllı bir yolu.</h2>
    <div class="cta-actions">
        <a href="login.php">Yönetim Paneline Git →</a>
        <a href="katalog.php" class="ghost">Kataloğu İncele</a>
    </div>
</section>

</main>

<?php require __DIR__ . '/public_footer.php'; ?>
