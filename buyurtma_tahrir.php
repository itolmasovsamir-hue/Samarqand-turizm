<?php
require_once __DIR__ . '/includes/buyurtma.php';
$u = login_talab();
$sarlavha = 'Buyurtmani tahrirlash';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;

// Faqat o'z buyurtmasini va faqat "yangi" holatdagisini tahrirlash mumkin
$st = db()->prepare("SELECT * FROM buyurtmalar WHERE id = ? AND foydalanuvchi_id = ? AND holat = 'yangi'");
$st->execute([$id, $u['id']]);
$f = $st->fetch();
if (!$f) {
    flash('Buyurtma topilmadi yoki uni tahrirlab bo\'lmaydi.', 'xato');
    yonaltir('profil.php');
}
$xatolar = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_tekshir()) {
        $xatolar['umumiy'] = "Xavfsizlik tokeni noto'g'ri.";
    } else {
        [$xatolar, $toza] = buyurtma_tekshir($_POST);
        if (!$xatolar) {
            // UPDATE - ma'lumotlarni tahrirlash
            db()->prepare('UPDATE buyurtmalar SET joy_id=?, ism=?, email=?, telefon=?, sana=?, odamlar=?, tur=?, gid=?, xabar=?, narx=?
                           WHERE id = ? AND foydalanuvchi_id = ?')
                ->execute([$toza['joy_id'], $toza['ism'], $toza['email'], $toza['telefon'], $toza['sana'], $toza['odamlar'],
                           $toza['tur'], $toza['gid'], $toza['xabar'], $toza['narx'], $id, $u['id']]);
            flash("Buyurtma #$id yangilandi. Yangi narx: " . som($toza['narx']), 'ok');
            yonaltir('profil.php');
        }
        $f = array_merge($f, $toza);
    }
}
$joylar = joylar_royxati();
require __DIR__ . '/includes/header.php';
?>
    <main>
      <p class="non-yol"><a href="profil.php">Shaxsiy kabinet</a> › Buyurtma #<?= (int)$id ?></p>
      <h1>Buyurtma #<?= (int)$id ?> ni tahrirlash</h1>
      <?php if ($xatolar): ?>
        <div class="flash flash-xato">Xatoliklarni tuzating: <ul><?php foreach ($xatolar as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <?php $tugmaMatni = "O'zgarishlarni saqlash"; require __DIR__ . '/includes/buyurtma_forma.php'; ?>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
