<?php require 'header.php';

// Kapak resmini doğrular ve uploads/ klasörüne rastgele bir adla kaydeder.
function kapak_yukle(array $f, string &$hata): ?string {
    if ($f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) { $hata = 'Dosya yüklenemedi (hata kodu ' . $f['error'] . ').'; return null; }
    if ($f['size'] > 2 * 1024 * 1024) { $hata = 'Kapak resmi en fazla 2 MB olabilir.'; return null; }
    $izinli = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $bilgi = @getimagesize($f['tmp_name']);
    if (!$bilgi || !isset($izinli[$bilgi['mime']])) { $hata = 'Sadece JPG, PNG veya WEBP resim yükleyebilirsin.'; return null; }
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $ad = bin2hex(random_bytes(8)) . '.' . $izinli[$bilgi['mime']];
    if (!move_uploaded_file($f['tmp_name'], "$dir/$ad")) { $hata = 'Dosya kaydedilemedi.'; return null; }
    return $ad;
}

$id = (int)($_GET['id'] ?? 0);
$b = ['baslik'=>'','yazar'=>'','isbn'=>'','kategori'=>'','yayin_yili'=>'','adet'=>1,'mevcut'=>1,'kapak'=>null];
if ($id) {
    $s = $pdo->prepare('SELECT * FROM books WHERE id=?'); $s->execute([$id]);
    $b = $s->fetch() ?: exit('Kitap bulunamadı.');
}
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik = trim($_POST['baslik'] ?? ''); $yazar = trim($_POST['yazar'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '') ?: null; $kat = trim($_POST['kategori'] ?? '') ?: null;
    $yil = (int)($_POST['yayin_yili'] ?? 0) ?: null; $adet = max(1, (int)($_POST['adet'] ?? 1));
    $eskiKapak = $b['kapak'];
    $b = array_merge($b, ['baslik'=>$baslik,'yazar'=>$yazar,'isbn'=>$isbn,'kategori'=>$kat,'yayin_yili'=>$yil,'adet'=>$adet]);

    if ($baslik === '' || $yazar === '') $hata = 'Başlık ve yazar zorunludur.';
    $yeni = null;
    if (!$hata) $yeni = kapak_yukle($_FILES['kapak'] ?? ['error' => UPLOAD_ERR_NO_FILE], $hata);

    if (!$hata) {
        $kapak = $eskiKapak;
        if ($yeni) $kapak = $yeni;
        elseif (!empty($_POST['kapak_sil'])) $kapak = null;
        try {
            if ($id) {
                $s = $pdo->prepare('SELECT adet, mevcut FROM books WHERE id=?'); $s->execute([$id]);
                $eski = $s->fetch(); $oduncte = $eski['adet'] - $eski['mevcut'];
                if ($adet < $oduncte) {
                    $hata = "Şu an $oduncte kopya ödünçte; adet bundan az olamaz.";
                } else {
                    $pdo->prepare('UPDATE books SET baslik=?, yazar=?, isbn=?, kategori=?, yayin_yili=?, adet=?, mevcut=?, kapak=? WHERE id=?')
                        ->execute([$baslik,$yazar,$isbn,$kat,$yil,$adet,$adet-$oduncte,$kapak,$id]);
                }
            } else {
                $pdo->prepare('INSERT INTO books (baslik,yazar,isbn,kategori,yayin_yili,adet,mevcut,kapak) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute([$baslik,$yazar,$isbn,$kat,$yil,$adet,$adet,$kapak]);
            }
            if (!$hata) {
                if ($eskiKapak && $eskiKapak !== $kapak) @unlink(__DIR__ . '/uploads/' . basename($eskiKapak));
                flash('Kitap kaydedildi.'); go('books.php');
            }
        } catch (PDOException $ex) {
            $hata = 'Kayıt hatası (ISBN zaten kayıtlı olabilir).';
        }
    }
    if ($hata && $yeni) @unlink(__DIR__ . '/uploads/' . $yeni); // hata olduysa yüklenen dosyayı geri sil
    $b['kapak'] = $eskiKapak;
}
?>
<h1><?= $id ? 'Kitabı düzenle' : 'Yeni kitap' ?></h1>
<?php if ($hata): ?><div class="alert error"><?= e($hata) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card">
  <label>Başlık * <input name="baslik" value="<?= e($b['baslik']) ?>" required></label>
  <label>Yazar * <input name="yazar" value="<?= e($b['yazar']) ?>" required></label>
  <label>ISBN <input name="isbn" value="<?= e($b['isbn']) ?>"></label>
  <label>Kategori <input name="kategori" value="<?= e($b['kategori']) ?>"></label>
  <label>Yayın yılı <input type="number" name="yayin_yili" value="<?= e($b['yayin_yili']) ?>"></label>
  <label>Adet <input type="number" min="1" name="adet" value="<?= e($b['adet']) ?>"></label>
  <label>Kapak resmi (JPG, PNG, WEBP – en fazla 2 MB)
    <?php if ($b['kapak']): ?>
      <img class="kapak-onizleme" src="uploads/<?= e($b['kapak']) ?>" alt="Kapak">
    <?php endif; ?>
    <input type="file" name="kapak" accept="image/jpeg,image/png,image/webp">
  </label>
  <?php if ($b['kapak']): ?>
    <label><input type="checkbox" name="kapak_sil" value="1"> Mevcut kapağı kaldır</label>
  <?php endif; ?>
  <button>Kaydet</button> <a href="books.php">İptal</a>
</form>
<?php require 'footer.php'; ?>
