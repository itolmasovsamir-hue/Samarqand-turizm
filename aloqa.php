<?php
require_once __DIR__ . '/includes/buyurtma.php';
$sahifa = 'aloqa';
$sarlavha = 'Sayohatga buyurtma va aloqa';
$u = joriy_foydalanuvchi();
$joylar = joylar_royxati();
$xatolar = [];

// Boshlang'ich qiymatlar: tizimga kirgan foydalanuvchi ma'lumotlari va bosh sahifadagi reja formasi (GET)
$f = [
    'ism'     => $u['ism'] ?? '',
    'email'   => $u['email'] ?? '',
    'telefon' => $u['telefon'] ?? '',
    'joy_id'  => get('joy'),
    'sana'    => get('sana'),
    'odamlar' => get('odam') ?: '1',
    'gid'     => get('gid'),
];

// ==== 1. Formadan kelgan ma'lumotlarni qabul qilish ($_POST) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_tekshir()) {
        $xatolar['umumiy'] = "Xavfsizlik tokeni noto'g'ri. Sahifani yangilab qayta urinib ko'ring.";
    } else {
        // ==== 2-3. Tozalash va validatsiya ====
        [$xatolar, $f] = buyurtma_tekshir($_POST);
        if (!$xatolar) {
            // ==== 6. Bazaga qo'shish (INSERT, prepared statement) ====
            $st = db()->prepare('INSERT INTO buyurtmalar
                (foydalanuvchi_id, joy_id, ism, email, telefon, sana, odamlar, tur, gid, xabar, narx, holat, yaratilgan)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $st->execute([
                $u['id'] ?? null, $f['joy_id'], $f['ism'], $f['email'], $f['telefon'], $f['sana'],
                $f['odamlar'], $f['tur'], $f['gid'], $f['xabar'], $f['narx'], 'yangi', date('Y-m-d H:i:s'),
            ]);
            $id = db()->lastInsertId();
            flash("Buyurtmangiz qabul qilindi! Buyurtma raqami: #$id. Jami narx: " . som($f['narx']) . '.', 'ok');
            yonaltir($u ? 'profil.php' : 'aloqa.php');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
    <main>
      <h1>Sayohatga buyurtma va aloqa</h1>
      <?php if ($xatolar): ?>
        <div class="flash flash-xato">
          Formada xatoliklar bor:
          <ul><?php foreach ($xatolar as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>
      <?php if (!$u): ?>
        <p class="ogohlantirish">Maslahat: <a href="login.php?qaytish=aloqa.php">tizimga kirsangiz</a>, buyurtmalaringizni shaxsiy kabinetda kuzatib, tahrirlay olasiz.</p>
      <?php endif; ?>
      <?php $tugmaMatni = 'Buyurtma yuborish'; require __DIR__ . '/includes/buyurtma_forma.php'; ?>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
