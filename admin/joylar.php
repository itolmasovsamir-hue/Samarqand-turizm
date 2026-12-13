<?php
/**
 * Admin: joylarni qo'shish (INSERT), ko'rish (SELECT), o'chirish (DELETE).
 * Tahrirlash - joy_tahrir.php (UPDATE).
 */
require_once dirname(__DIR__) . '/includes/sorovlar.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: joylar';
$adminSahifa = 'joylar';

/** Joy formasini tekshirish (joy_tahrir.php da ham ishlatiladi) */
function joy_tekshir(array $kirish): array
{
    $t = [
        'nomi'       => tozala($kirish['nomi'] ?? ''),
        'tavsif'     => tozala($kirish['tavsif'] ?? ''),
        'kategoriya' => tozala($kirish['kategoriya'] ?? ''),
        'rasm'       => basename(tozala($kirish['rasm'] ?? '')),
        'ish_vaqti'  => tozala($kirish['ish_vaqti'] ?? ''),
        'narx'       => tozala($kirish['narx'] ?? '0'),
    ];
    $x = [];
    if (mb_strlen($t['nomi']) < 3 || mb_strlen($t['nomi']) > 100) $x['nomi'] = "Nomi 3-100 belgi bo'lishi kerak.";
    if (mb_strlen($t['tavsif']) < 10 || mb_strlen($t['tavsif']) > 1000) $x['tavsif'] = "Tavsif 10-1000 belgi bo'lishi kerak.";
    if (!isset(KATEGORIYALAR[$t['kategoriya']])) $x['kategoriya'] = 'Kategoriyani tanlang.';
    if (!in_array($t['rasm'], rasmlar_royxati(), true)) $x['rasm'] = 'Rasmni ro\'yxatdan tanlang.';
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d - ([01]\d|2[0-3]):[0-5]\d$/', $t['ish_vaqti'])) $x['ish_vaqti'] = 'Ish vaqti "08:00 - 19:00" formatida bo\'lsin.';
    if ($m = v_son($t['narx'], 0, 10000000, 'Narx')) $x['narx'] = $m;
    $t['narx'] = (int)$t['narx'];
    return [$x, $t];
}
function rasmlar_royxati(): array
{
    return array_values(array_filter(scandir(dirname(__DIR__) . '/images'), fn($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f)));
}

$xatolar = [];
$f = ['nomi' => '', 'tavsif' => '', 'kategoriya' => 'tarixiy', 'rasm' => '', 'ish_vaqti' => '09:00 - 18:00', 'narx' => '0'];

if (basename($_SERVER['SCRIPT_NAME']) === 'joylar.php' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_tekshir()) {
        flash("Xavfsizlik tokeni noto'g'ri.", 'xato');
        yonaltir('joylar.php');
    }
    if (post('amal') === 'ochir') {
        // DELETE
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
        $st = db()->prepare('DELETE FROM joylar WHERE id = ?');
        $st->execute([$id]);
        flash($st->rowCount() ? "Joy #$id va unga tegishli buyurtma/sharhlar o'chirildi." : 'Joy topilmadi.', $st->rowCount() ? 'ok' : 'xato');
        yonaltir('joylar.php');
    }
    // INSERT
    [$xatolar, $f] = joy_tekshir($_POST);
    if (!$xatolar) {
        db()->prepare('INSERT INTO joylar (nomi, tavsif, kategoriya, rasm, ish_vaqti, narx, layklar) VALUES (?,?,?,?,?,?,0)')
            ->execute([$f['nomi'], $f['tavsif'], $f['kategoriya'], $f['rasm'], $f['ish_vaqti'], $f['narx']]);
        flash('Yangi joy qo\'shildi: ' . $f['nomi'], 'ok');
        yonaltir('joylar.php');
    }
}

if (basename($_SERVER['SCRIPT_NAME']) !== 'joylar.php') return; // joy_tahrir.php faqat funksiyalarni oladi

$joylar = joylar_qidir('', '', 'nomi');
require dirname(__DIR__) . '/includes/header.php';
?>
    <main class="admin-main">
      <?php require __DIR__ . '/_menyu.php'; ?>
      <h1>Joylarni boshqarish</h1>
      <details class="qoshish-panel"<?= $xatolar ? ' open' : '' ?>>
        <summary>➕ Yangi joy qo'shish</summary>
        <?php require __DIR__ . '/_joy_forma.php'; ?>
      </details>
      <div class="jadval-orash">
        <table>
          <thead><tr><th>#</th><th>Rasm</th><th>Nomi</th><th>Kategoriya</th><th>Ish vaqti</th><th>Narx</th><th>❤</th><th>Sharh</th><th>Amallar</th></tr></thead>
          <tbody>
            <?php foreach ($joylar as $j): ?>
              <tr>
                <td><?= (int)$j['id'] ?></td>
                <td><img src="../images/<?= e($j['rasm']) ?>" alt="" class="mini-rasm" /></td>
                <td><a href="../joy.php?id=<?= (int)$j['id'] ?>"><?= e($j['nomi']) ?></a></td>
                <td><?= e(KATEGORIYALAR[$j['kategoriya']] ?? $j['kategoriya']) ?></td>
                <td><?= e($j['ish_vaqti']) ?></td>
                <td><?= som((int)$j['narx']) ?></td>
                <td><?= (int)$j['layklar'] ?></td>
                <td><?= (int)$j['sharh_soni'] ?></td>
                <td class="amallar">
                  <a class="kichik-tugma" href="joy_tahrir.php?id=<?= (int)$j['id'] ?>">✏ Tahrirlash</a>
                  <form method="post" class="ichki-forma" data-tasdiq="«<?= e($j['nomi']) ?>» joyini o'chirmoqchimisiz? Unga tegishli buyurtma va sharhlar ham o'chadi!">
                    <?= csrf_input() ?><input type="hidden" name="amal" value="ochir" /><input type="hidden" name="id" value="<?= (int)$j['id'] ?>" />
                    <button type="submit" class="kichik-tugma qizil">🗑 O'chirish</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
