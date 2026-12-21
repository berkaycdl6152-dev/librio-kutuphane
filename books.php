<?php
require_once __DIR__ . '/header.php';

// KİTAP SİLME İŞLEMİ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sil'])) {

    $id = (int) $_POST['sil'];

    if ($id > 0) {
        try {
            $s = $pdo->prepare('SELECT kapak FROM books WHERE id = ?');
            $s->execute([$id]);

            $kapak = $s->fetchColumn();

            $pdo->prepare('DELETE FROM books WHERE id = ?')
                ->execute([$id]);

            // Kapak fotoğrafını sil
            if ($kapak) {
                $dosya = __DIR__ . '/uploads/' . basename($kapak);

                if (is_file($dosya)) {
                    unlink($dosya);
                }
            }

            flash('Kitap başarıyla silindi.');

        } catch (PDOException $ex) {
            flash('Bu kitabın ödünç kaydı olduğu için silinemez.');
        }
    }

    go('books.php');
}

// KİTAP ARAMA
$q = trim($_GET['q'] ?? '');

$s = $pdo->prepare("
    SELECT *
    FROM books
    WHERE baslik LIKE :q1
       OR yazar LIKE :q2
       OR isbn LIKE :q3
       OR kategori LIKE :q4
    ORDER BY baslik ASC
");

$aranan = '%' . $q . '%';

$s->execute([
    ':q1' => $aranan,
    ':q2' => $aranan,
    ':q3' => $aranan,
    ':q4' => $aranan
]);

$books = $s->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Kitaplar</h1>

<form method="get" class="inline">

    <input
        type="search"
        name="q"
        placeholder="Başlık, yazar, ISBN veya kategori ara..."
        value="<?= e($q) ?>"
    >

    <button type="submit">Ara</button>

    <a class="btn" href="book_form.php">
        + Yeni kitap
    </a>

</form>

<table>

<thead>
<tr>
    <th>Kapak</th>
    <th>Başlık</th>
    <th>Yazar</th>
    <th>ISBN</th>
    <th>Kategori</th>
    <th>Yıl</th>
    <th>Mevcut / Toplam</th>
    <th>İşlemler</th>
</tr>
</thead>

<tbody>

<?php foreach ($books as $b): ?>

<tr>

    <td>
        <?php if (!empty($b['kapak'])): ?>

            <img
                class="kapak"
                src="uploads/<?= e(basename($b['kapak'])) ?>"
                alt="<?= e($b['baslik']) ?> kapak"
                loading="lazy"
            >

        <?php else: ?>

            <div class="kapak yok">📕</div>

        <?php endif; ?>
    </td>

    <td><?= e($b['baslik']) ?></td>

    <td><?= e($b['yazar']) ?></td>

    <td><?= e($b['isbn']) ?></td>

    <td><?= e($b['kategori']) ?></td>

    <td><?= e($b['yayin_yili']) ?></td>

    <td>
        <?= (int)$b['mevcut'] ?> /
        <?= (int)$b['adet'] ?>
    </td>

    <td class="actions">

        <a href="gecmis.php?kitap=<?= (int)$b['id'] ?>">
            Geçmiş
        </a>

        <a href="book_form.php?id=<?= (int)$b['id'] ?>">
            Düzenle
        </a>

        <form
            method="post"
            onsubmit="return confirm('Bu kitabı silmek istediğinize emin misiniz?');"
        >

            <button
                type="submit"
                name="sil"
                value="<?= (int)$b['id'] ?>"
                class="link danger"
            >
                Sil
            </button>

        </form>

    </td>

</tr>

<?php endforeach; ?>

<?php if (empty($books)): ?>

<tr>
    <td colspan="8">Kitap bulunamadı.</td>
</tr>

<?php endif; ?>

</tbody>

</table>

<?php require_once __DIR__ . '/footer.php'; ?>
