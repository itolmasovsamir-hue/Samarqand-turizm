<?php
/**
 * Login tizimi. Foydalanuvchi va admin uchun umumiy kirish funksiyasi
 * (admin/login.php ham shu faylni ishlatadi, faqat $adminRejim = true bo'ladi).
 */
require_once __DIR__ . '/includes/functions.php';
$adminRejim = $adminRejim ?? false;
$root = $root ?? '';
$sarlavha = $adminRejim ? 'Admin paneliga kirish' : 'Tizimga kirish';

$u = joriy_foydalanuvchi();
if ($u && (!$adminRejim || $u['rol'] === 'admin')) {
    yonaltir($adminRejim ? 'index.php' : 'profil.php');
}

$xato = '';
$email = '';
$qaytish = get('qaytish');
// Faqat sayt ichidagi nisbiy manzilga qaytarish (ochiq yo'naltirish zaifligidan himoya)
if (!preg_match('~^[a-z_]+\.php(\?[\w=&%.-]*)?$~i', $qaytish)) $qaytish = '';

// Parolni taxmin qilish (brute force) hujumidan himoya: 5 ta xato urinishdan so'ng 60 soniya kutish
$_SESSION['urinish'] = $_SESSION['urinish'] ?? ['soni' => 0, 'vaqt' => 0];
$bloklangan = $_SESSION['urinish']['soni'] >= 5 && time() - $_SESSION['urinish']['vaqt'] < 60;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mb_strtolower(post('email'));
    $parol = (string)($_POST['parol'] ?? '');
    if ($bloklangan) {
        $xato = 'Juda ko\'p noto\'g\'ri urinish. ' . (60 - (time() - $_SESSION['urinish']['vaqt'])) . ' soniyadan keyin qayta urining.';
    } elseif (!csrf_tekshir()) {
        $xato = "Xavfsizlik tokeni noto'g'ri. Sahifani yangilang.";
    } elseif (v_email($email) || $parol === '') {
        $xato = 'Elektron pochta va parolni to\'g\'ri kiriting.';
    } else {
        $st = db()->prepare('SELECT id, ism, parol_hash, rol FROM foydalanuvchilar WHERE email = ?');
        $st->execute([$email]);
        $foyd = $st->fetch();
        if ($foyd && password_verify($parol, $foyd['parol_hash'])) {
            if ($adminRejim && $foyd['rol'] !== 'admin') {
                $xato = "Sizda administrator huquqi yo'q.";
            } else {
                $_SESSION['urinish'] = ['soni' => 0, 'vaqt' => 0];
                kirish_qil($foyd, !empty($_POST['eslab']));
                flash('Xush kelibsiz, ' . $foyd['ism'] . '!', 'ok');
                if ($adminRejim) yonaltir('index.php');
                yonaltir($qaytish ?: ($foyd['rol'] === 'admin' ? 'admin/index.php' : 'profil.php'));
            }
        } else {
            $_SESSION['urinish']['soni']++;
            $_SESSION['urinish']['vaqt'] = time();
            $xato = "Elektron pochta yoki parol noto'g'ri.";
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
    <main>
      <div class="auth-quti<?= $adminRejim ? ' admin-auth' : '' ?>">
        <h1><?= $adminRejim ? '🔐 Admin paneliga kirish' : 'Tizimga kirish' ?></h1>
        <?php if ($xato): ?><div class="flash flash-xato"><?= e($xato) ?></div><?php endif; ?>
        <form method="post" id="loginForma" novalidate>
          <?= csrf_input() ?>
          <label for="email">Elektron pochta</label>
          <input type="email" id="email" name="email" value="<?= e($email) ?>" required data-qoida="email" autocomplete="username" />
          <label for="parol">Parol</label>
          <div class="parol-quti">
            <input type="password" id="parol" name="parol" required data-qoida="majburiy" autocomplete="current-password" />
            <button type="button" class="parol-korsat" data-maqsad="parol" aria-label="Parolni ko'rsatish">👁</button>
          </div>
          <label class="checkbox-label"><input type="checkbox" name="eslab" value="1" /> Meni eslab qol (<?= ESLAB_QOLISH_KUN ?> kun, kuki orqali)</label>
          <button type="submit">Kirish</button>
          <?php if (!$adminRejim): ?>
            <p>Akkauntingiz yo'qmi? <a href="register.php">Ro'yxatdan o'ting</a></p>
          <?php endif; ?>
          <p class="demo-info">Demo: <?= $adminRejim ? 'admin@samarqand.uz / Admin123' : 'samir@example.uz / Samir123' ?></p>
        </form>
      </div>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
