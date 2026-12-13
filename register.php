<?php
require_once __DIR__ . '/includes/buyurtma.php';
$sarlavha = "Ro'yxatdan o'tish";
if (joriy_foydalanuvchi()) yonaltir('profil.php');

$xatolar = [];
$f = ['ism' => '', 'email' => '', 'telefon' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Qabul qilish va tozalash
    $f = [
        'ism'     => post('ism'),
        'email'   => mb_strtolower(post('email')),
        'telefon' => telefon_format(post('telefon')),
    ];
    $parol  = (string)($_POST['parol'] ?? '');   // parol tozalanmaydi, faqat xeshlanadi
    $parol2 = (string)($_POST['parol2'] ?? '');

    if (!csrf_tekshir()) $xatolar['umumiy'] = "Xavfsizlik tokeni noto'g'ri.";
    // Validatsiya
    if ($m = v_ism($f['ism'])) $xatolar['ism'] = $m;
    if ($m = v_email($f['email'])) $xatolar['email'] = $m;
    if ($m = v_telefon($f['telefon'])) $xatolar['telefon'] = $m;
    if ($m = v_parol($parol)) $xatolar['parol'] = $m;
    if ($parol !== $parol2) $xatolar['parol2'] = 'Parollar mos kelmadi.';
    if (empty($_POST['rozilik'])) $xatolar['rozilik'] = 'Foydalanish shartlariga rozilik bildiring.';

    if (!isset($xatolar['email'])) {
        $st = db()->prepare('SELECT 1 FROM foydalanuvchilar WHERE email = ?');
        $st->execute([$f['email']]);
        if ($st->fetchColumn()) $xatolar['email'] = "Bu elektron pochta allaqachon ro'yxatdan o'tgan.";
    }

    if (!$xatolar) {
        // Bazaga qo'shish: parol password_hash() bilan xeshlanadi
        db()->prepare('INSERT INTO foydalanuvchilar (ism, email, telefon, parol_hash, rol, yaratilgan) VALUES (?,?,?,?,?,?)')
            ->execute([$f['ism'], $f['email'], $f['telefon'], password_hash($parol, PASSWORD_DEFAULT), 'user', date('Y-m-d H:i:s')]);
        $id = (int)db()->lastInsertId();
        kirish_qil(['id' => $id]);
        flash("Xush kelibsiz, {$f['ism']}! Ro'yxatdan muvaffaqiyatli o'tdingiz.", 'ok');
        yonaltir('profil.php');
    }
}
require __DIR__ . '/includes/header.php';
?>
    <main>
      <div class="auth-quti">
        <h1>Ro'yxatdan o'tish</h1>
        <?php if (isset($xatolar['umumiy'])): ?><div class="flash flash-xato"><?= e($xatolar['umumiy']) ?></div><?php endif; ?>
        <form method="post" id="royxatForma" novalidate>
          <?= csrf_input() ?>
          <label for="ism">Ism familiya *</label>
          <input type="text" id="ism" name="ism" value="<?= e($f['ism']) ?>" maxlength="60" required data-qoida="ism" />
          <?= xato($xatolar, 'ism') ?>
          <label for="email">Elektron pochta *</label>
          <!-- AJAX: pochta band yoki yo'qligi darhol tekshiriladi (api/email_tekshir.php) -->
          <input type="email" id="email" name="email" value="<?= e($f['email']) ?>" maxlength="120" required data-qoida="email" data-band-tekshir="1" autocomplete="email" />
          <small class="email-holat" id="emailHolat"></small>
          <?= xato($xatolar, 'email') ?>
          <label for="telefon">Telefon *</label>
          <input type="text" id="telefon" name="telefon" value="<?= e($f['telefon']) ?>" placeholder="+998 90 123 45 67" required data-qoida="telefon" />
          <?= xato($xatolar, 'telefon') ?>
          <label for="parol">Parol *</label>
          <div class="parol-quti">
            <input type="password" id="parol" name="parol" required data-qoida="parol" autocomplete="new-password" />
            <button type="button" class="parol-korsat" data-maqsad="parol" aria-label="Parolni ko'rsatish">👁</button>
          </div>
          <div class="kuch-chiziq"><span id="kuchChiziq"></span></div>
          <small id="kuchMatn" class="kuch-matn">Kamida 8 belgi, harf va raqam</small>
          <?= xato($xatolar, 'parol') ?>
          <label for="parol2">Parolni takrorlang *</label>
          <input type="password" id="parol2" name="parol2" required data-qoida="parol2" autocomplete="new-password" />
          <?= xato($xatolar, 'parol2') ?>
          <label class="checkbox-label"><input type="checkbox" name="rozilik" value="1" required /> Foydalanish shartlariga roziman</label>
          <?= xato($xatolar, 'rozilik') ?>
          <button type="submit">Ro'yxatdan o'tish</button>
          <p>Akkauntingiz bormi? <a href="login.php">Kirish</a></p>
        </form>
      </div>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
