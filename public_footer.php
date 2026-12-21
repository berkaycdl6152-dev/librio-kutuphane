<?php
if (!isset($ayar)) { $ayar = require __DIR__ . '/site_ayarlar.php'; }
$sosyal = array_filter(['Instagram' => $ayar['instagram'], 'GitHub' => $ayar['github'], 'LinkedIn' => $ayar['linkedin']]);
?>
<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <div class="footer-logo">
                <img src="assets/logo.png" alt="">
                <strong><?= e($ayar['marka']) ?></strong>
            </div>
            <span class="footer-slogan"><?= e($ayar['slogan']) ?></span>
            <p><?= e($ayar['aciklama']) ?></p>
            <?php if ($sosyal): ?>
                <div class="footer-social">
                    <?php foreach ($sosyal as $ad => $url): ?>
                        <a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($ad) ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <h4>HIZLI BAĞLANTILAR</h4>
            <div class="footer-links">
                <a href="home.php">Ana Sayfa</a>
                <a href="katalog.php">Kitap Kataloğu</a>
                <a href="kayit.php">Üye Ol</a>
                <a href="iletisim.php">İletişim</a>
                <a href="login.php">Yönetici Girişi</a>
            </div>
        </div>

        <div>
            <h4>İLETİŞİM</h4>
            <div class="footer-contact">
                <?php if ($ayar['eposta'] !== ''): ?><a href="mailto:<?= e($ayar['eposta']) ?>">✉️ <?= e($ayar['eposta']) ?></a><?php endif; ?>
                <?php if ($ayar['adres'] !== ''): ?><span>📍 <?= e($ayar['adres']) ?></span><?php endif; ?>
                <?php if ($ayar['saatler'] !== ''): ?><span>🕒 <?= e($ayar['saatler']) ?></span><?php endif; ?>
                <a href="iletisim.php">İletişim sayfasına git →</a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© <?= date('Y') ?> <?= e($ayar['marka']) ?>. Tüm hakları saklıdır.</p>
        <p>PHP ve MySQL ile geliştirilmiştir.</p>
    </div>
</footer>

</body>
</html>
