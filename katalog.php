<?php
require_once __DIR__ . '/config.php';

$q = trim($_GET['q'] ?? '');
$kat = trim($_GET['kategori'] ?? '');
$limit = 12;

$kategoriler = $pdo->query("SELECT kategori, COUNT(*) AS c FROM books WHERE kategori IS NOT NULL AND kategori <> '' GROUP BY kategori ORDER BY kategori")->fetchAll();

$where = []; $p = [];
if ($q !== '') {
    $where[] = '(baslik LIKE :q1 OR yazar LIKE :q2 OR isbn LIKE :q3)';
    $p[':q1'] = $p[':q2'] = $p[':q3'] = "%$q%";
}
if ($kat !== '') { $where[] = 'kategori = :kat'; $p[':kat'] = $kat; }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$s = $pdo->prepare("SELECT COUNT(*) FROM books $w");
$s->execute($p);
$toplam = (int)$s->fetchColumn();
$sayfaSayisi = max(1, (int)ceil($toplam / $limit));
$sayfa = min(max(1, (int)($_GET['sayfa'] ?? 1)), $sayfaSayisi);
$offset = ($sayfa - 1) * $limit;

$s = $pdo->prepare("SELECT id, baslik, yazar, kategori, yayin_yili, kapak, mevcut FROM books $w ORDER BY baslik LIMIT $limit OFFSET $offset");
$s->execute($p);
$kitaplar = $s->fetchAll();

function katalog_url(array $ek = []): string {
    global $q, $kat;
    $par = array_filter(array_merge(['q' => $q, 'kategori' => $kat], $ek), fn($v) => $v !== '' && $v !== null && $v !== 1);
    return 'katalog.php' . ($par ? '?' . http_build_query($par) : '');
}

$sayfaBasligi = 'Kitap Kataloğu | LIBRIO';
$aktif = 'katalog';
require __DIR__ . '/public_header.php';
?>

<main>

<section class="catalog-hero">
    <span class="hero-label">KİTAP KATALOĞU</span>
    <h1>Koleksiyonu keşfedin</h1>
    <p>Kütüphanedeki kitapları arayın, kategoriye göre inceleyin.</p>
    <form method="get" action="katalog.php" class="catalog-search">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Kitap, yazar veya ISBN ara…">
        <?php if ($kat !== ''): ?><input type="hidden" name="kategori" value="<?= e($kat) ?>"><?php endif; ?>
        <button>Ara</button>
    </form>
</section>

<div class="chips">
    <a class="chip <?= $kat === '' ? 'active' : '' ?>" href="<?= e(katalog_url(['kategori' => ''])) ?>">Tümü</a>
    <?php foreach ($kategoriler as $k): ?>
        <a class="chip <?= $kat === $k['kategori'] ? 'active' : '' ?>" href="<?= e(katalog_url(['kategori' => $k['kategori']])) ?>"><?= e($k['kategori']) ?><small><?= (int)$k['c'] ?></small></a>
    <?php endforeach; ?>
</div>

<p class="muted catalog-count"><?= $toplam ?> kitap bulundu<?= $q !== '' ? ' · “' . e($q) . '”' : '' ?></p>

<?php if ($kitaplar): ?>
    <section class="book-grid">
        <?php foreach ($kitaplar as $b) echo kitap_karti($b); ?>
    </section>
<?php else: ?>
    <div class="empty-state">Aramanızla eşleşen kitap bulunamadı. <a href="katalog.php">Tüm kitapları göster</a></div>
<?php endif; ?>

<?php if ($sayfaSayisi > 1): ?>
    <div class="pager">
        <?php if ($sayfa > 1): ?><a href="<?= e(katalog_url(['sayfa' => $sayfa - 1])) ?>">← Önceki</a><?php endif; ?>
        <span>Sayfa <?= $sayfa ?> / <?= $sayfaSayisi ?></span>
        <?php if ($sayfa < $sayfaSayisi): ?><a href="<?= e(katalog_url(['sayfa' => $sayfa + 1])) ?>">Sonraki →</a><?php endif; ?>
    </div>
<?php endif; ?>

<section class="public-cta">
    <span>ÜYE OLUN</span>
    <h2>Beğendiğiniz kitabı ödünç almak<br>ister misiniz?</h2>
    <div class="cta-actions"><a href="kayit.php">Üye Ol →</a></div>
</section>

</main>

<?php require __DIR__ . '/public_footer.php'; ?>
