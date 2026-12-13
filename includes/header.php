<?php
/**
 * Umumiy sarlavha (header). Har bir sahifada $sahifa (faol menyu) va $sarlavha o'zgaruvchilari beriladi.
 * $root - sahifa ichki papkada bo'lsa '../' bo'ladi.
 */
$root     = $root ?? '';
$sahifa   = $sahifa ?? '';
$sarlavha = $sarlavha ?? 'Bosh sahifa';
$u        = joriy_foydalanuvchi();
$menyu = [
    'index'    => ['index.php', 'Bosh sahifa'],
    'joylar'   => ['joylar.php', 'Joylar'],
    'taomlar'  => ['taomlar.php', 'Taomlar'],
    'galereya' => ['galereya.php', 'Galereya va xarita'],
    'aloqa'    => ['aloqa.php', 'Buyurtma va aloqa'],
];
?><!doctype html>
<html lang="uz">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
    <meta name="root" content="<?= e($root) ?>" />
    <title><?= e($sarlavha) ?> | <?= e(SAYT_NOMI) ?></title>
    <link rel="stylesheet" href="<?= $root ?>css/style.css" />
    <link rel="stylesheet" href="<?= $root ?>css/dinamik.css" />
    <script>
      // Sahifa yuklanishidan oldin tungi rejimni qo'llash (miltillashsiz)
      if (localStorage.getItem('mavzu') === 'tungi') document.documentElement.classList.add('tungi');
    </script>
  </head>
  <body>
    <div class="elon">
      Diqqat! Bu o&#39;quv loyihasi: narxlar namunaviy.
      <a href="<?= $root ?>joylar.php#narxlar">Tafsilotlar</a>
    </div>
    <header id="sarlavha">
      <div class="yuqori">
        <span class="tel">+998 00 000 00 00</span>
        <a class="logo" href="<?= $root ?>index.php">SAMARQAND</a>
        <div class="yuqori-amallar">
          <button type="button" class="mavzu-tugma" id="mavzuTugma" title="Tungi / kunduzgi rejim" aria-label="Tungi rejim">🌙</button>
          <?php if ($u): ?>
            <?php if ($u['rol'] === 'admin'): ?>
              <a class="tugma" href="<?= $root ?>admin/index.php">Admin panel</a>
            <?php endif; ?>
            <a class="tugma" href="<?= $root ?>profil.php">👤 <?= e($u['ism']) ?></a>
            <a class="tugma" href="<?= $root ?>logout.php">Chiqish</a>
          <?php else: ?>
            <a class="tugma" href="<?= $root ?>login.php">Kirish</a>
            <a class="tugma" href="<?= $root ?>register.php">Ro'yxatdan o'tish</a>
          <?php endif; ?>
        </div>
        <button type="button" class="burger" id="burger" aria-label="Menyu" aria-expanded="false"><span></span><span></span><span></span></button>
      </div>
      <nav id="asosiyMenyu">
        <ul>
          <?php foreach ($menyu as $kalit => [$href, $nomi]): ?>
            <?php if ($kalit === 'joylar'): ?>
              <li class="tushuvchi">
                <a class="m<?= $sahifa === $kalit ? ' faol' : '' ?>" href="<?= $root . $href ?>"><?= $nomi ?></a>
                <ul class="ichki">
                  <?php foreach (db()->query('SELECT id, nomi FROM joylar ORDER BY id LIMIT 6') as $j): ?>
                    <li><a href="<?= $root ?>joy.php?id=<?= (int)$j['id'] ?>"><?= e($j['nomi']) ?></a></li>
                  <?php endforeach; ?>
                </ul>
              </li>
            <?php else: ?>
              <li><a class="m<?= $sahifa === $kalit ? ' faol' : '' ?>" href="<?= $root . $href ?>"><?= $nomi ?></a></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      </nav>
    </header>
    <div id="toastlar" class="toastlar" aria-live="polite"></div>
    <?php foreach (flash() as $f): ?>
      <div class="flash flash-<?= e($f['tur']) ?>"><?= e($f['xabar']) ?><button type="button" class="flash-yop" aria-label="Yopish">×</button></div>
    <?php endforeach; ?>
