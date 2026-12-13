<?php
require_once dirname(__DIR__) . '/includes/buyurtma.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: buyurtmani tahrirlash';
$adminSahifa = 'buyurtmalar';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$st = db()->prepare('SELECT * FROM buyurtmalar WHERE id = ?');
$st->execute([$id]);
$f = $st->fetch();
if (!$f) {
    flash('Buyurtma topilmadi.', 'xato');
    yonaltir('buyurtmalar.php');
}
$xatolar = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_tekshir()) {
        $xatolar['umumiy'] = "Xavfsizlik tokeni noto'g'ri.";
    } else {
        [$xatolar, $toza] = buyurtma_tekshir($_POST);
        $holat = post('holat');
        if (!in_array($holat, HOLATLAR, true)) $xatolar['holat'] = "Holat noto'g'ri.";
        if (!$xatolar) {
            db()->prepare('UPDATE buyurtmalar SET joy_id=?, ism=?, email=?, telefon=?, sana=?, odamlar=?, tur=?, gid=?, xabar=?, narx=?, holat=? WHERE id=?')
                ->execute([$toza['joy_id'], $toza['ism'], $toza['email'], $toza['telefon'], $toza['sana'], $toza['odamlar'],
                           $toza['tur'], $toza['gid'], $toza['xabar'], $toza['narx'], $holat, $id]);
            flash("Buyurtma #$id muvaffaqiyatli tahrirlandi.", 'ok');
            yonaltir('buyurtmalar.php');
        }
        $f = array_merge($f, $toza, ['holat' => $holat]);
    }
}
$joylar = joylar_royxati();
require dirname(__DIR__) . '/includes/header.php';
?>
    <main class="admin-main">
      <?php require __DIR__ . '/_menyu.php'; ?>
      <h1>Buyurtma #<?= (int)$id ?> ni tahrirlash</h1>
      <?php if ($xatolar): ?>
        <div class="flash flash-xato">Xatoliklar: <ul><?php foreach ($xatolar as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <?php ob_start(); $tugmaMatni = 'Saqlash'; require dirname(__DIR__) . '/includes/buyurtma_forma.php'; $forma = ob_get_clean();
      // Admin uchun "holat" maydonini formaga qo'shamiz
      $holatHtml = '<label for="holat">Holat</label><select id="holat" name="holat">';
      foreach (HOLATLAR as $h) $holatHtml .= '<option value="' . $h . '"' . ($f['holat'] === $h ? ' selected' : '') . '>' . holat_nomi($h) . '</option>';
      $holatHtml .= '</select>';
      echo str_replace('<div class="narx-oyna"', $holatHtml . '<div class="narx-oyna"', $forma); ?>
    </main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
