<?php
require __DIR__ . '/joylar.php'; // joy_tekshir() va rasmlar_royxati() funksiyalari
$sarlavha = 'Admin: joyni tahrirlash';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$f = joy_ol($id);
if (!$f) {
    flash('Joy topilmadi.', 'xato');
    yonaltir('joylar.php');
}
$xatolar = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_tekshir()) {
        $xatolar['nomi'] = "Xavfsizlik tokeni noto'g'ri.";
    } else {
        [$xatolar, $toza] = joy_tekshir($_POST);
        if (!$xatolar) {
            // UPDATE
            db()->prepare('UPDATE joylar SET nomi=?, tavsif=?, kategoriya=?, rasm=?, ish_vaqti=?, narx=? WHERE id=?')
                ->execute([$toza['nomi'], $toza['tavsif'], $toza['kategoriya'], $toza['rasm'], $toza['ish_vaqti'], $toza['narx'], $id]);
            flash('Joy yangilandi: ' . $toza['nomi'], 'ok');
            yonaltir('joylar.php');
        }
        $f = array_merge($f, $toza);
    }
}
require dirname(__DIR__) . '/includes/header.php';
?>
    <main class="admin-main">
      <?php require __DIR__ . '/_menyu.php'; ?>
      <p class="non-yol"><a href="joylar.php">Joylar</a> › #<?= (int)$id ?></p>
      <h1>«<?= e($f['nomi']) ?>» ni tahrirlash</h1>
      <?php require __DIR__ . '/_joy_forma.php'; ?>
    </main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
