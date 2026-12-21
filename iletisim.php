<?php
$sayfaBasligi = 'İletişim | LIBRIO';
$aktif = 'iletisim';
require __DIR__ . '/public_header.php';

$kartlar = [];
if ($ayar['eposta'] !== '')  $kartlar[] = ['✉️', 'E-posta', '<a href="mailto:' . e($ayar['eposta']) . '">' . e($ayar['eposta']) . '</a>'];
if ($ayar['adres'] !== '')   $kartlar[] = ['📍', 'Adres', '<p>' . e($ayar['adres']) . '</p>'];
if ($ayar['saatler'] !== '') $kartlar[] = ['🕒', 'Çalışma Saatleri', '<p>' . e($ayar['saatler']) . '</p>'];
foreach (['instagram' => 'Instagram', 'github' => 'GitHub', 'linkedin' => 'LinkedIn'] as $k => $ad) {
    if ($ayar[$k] !== '') $kartlar[] = ['🔗', $ad, '<a href="' . e($ayar[$k]) . '" target="_blank" rel="noopener">' . e($ad) . ' sayfamız</a>'];
}
?>

<main>

<section class="catalog-hero">
    <span class="hero-label">İLETİŞİM</span>
    <h1>Bize ulaşın</h1>
    <p>Sorularınız, önerileriniz ve üyelik talepleriniz için buradayız.</p>
</section>

<?php if ($kartlar): ?>
    <section class="contact-grid">
        <?php foreach ($kartlar as [$ikon, $baslik, $icerik]): ?>
            <div class="contact-card">
                <span class="ic"><?= $ikon ?></span>
                <h3><?= e($baslik) ?></h3>
                <?= $icerik ?>
            </div>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <div class="empty-state">İletişim bilgileri yakında eklenecek.</div>
<?php endif; ?>

<section class="faq">
    <h2>Sık sorulanlar</h2>
    <details>
        <summary>Nasıl üye olurum?</summary>
        <p><a href="kayit.php">Üye Ol</a> sayfasından kaydınızı oluşturabilirsiniz. Kitap ödünç almak için kütüphane görevlisine başvurmanız yeterlidir.</p>
    </details>
    <details>
        <summary>Bir kitabın rafta olup olmadığını nereden görürüm?</summary>
        <p><a href="katalog.php">Kitap Kataloğu</a>'nda her kitabın üzerinde “Rafta” ya da “Ödünçte” rozeti bulunur.</p>
    </details>
    <details>
        <summary>Ödünç süresi ne kadar?</summary>
        <p>Varsayılan ödünç süresi 14 gündür. Süre dolmadan kitabı iade etmeniz gerekir.</p>
    </details>
</section>

</main>

<?php require __DIR__ . '/public_footer.php'; ?>
