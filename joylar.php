<?php
require_once __DIR__ . '/includes/sorovlar.php';
$sahifa = 'joylar';
$sarlavha = 'Diqqatga sazovor joylar';

// JavaScript o'chiq bo'lsa ham ishlashi uchun GET parametrlari server tomonda ham qayta ishlanadi
$q   = mb_substr(get('q'), 0, 60);
$kat = get('kategoriya');
$sar = get('saralash') ?: 'mashhur';
$joylar = joylar_qidir($q, $kat, $sar);
$narxlar = db()->query('SELECT nomi, ish_vaqti, narx FROM joylar ORDER BY narx DESC, nomi')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
    <main>
      <h1>Diqqatga sazovor joylar</h1>
      <!-- AJAX: yozish jarayonida qidiruv, filtr va saralash (api/joylar.php) -->
      <form class="filtr-panel" id="joyFiltr" action="joylar.php" method="get">
        <input type="search" name="q" id="joyQidiruv" value="<?= e($q) ?>" placeholder="🔍 Joy nomi yoki tavsifi bo'yicha qidiring..." autocomplete="off" />
        <select name="saralash" id="joySaralash">
          <option value="mashhur"<?= $sar === 'mashhur' ? ' selected' : '' ?>>Eng mashhur</option>
          <option value="arzon"<?= $sar === 'arzon' ? ' selected' : '' ?>>Avval arzon</option>
          <option value="qimmat"<?= $sar === 'qimmat' ? ' selected' : '' ?>>Avval qimmat</option>
          <option value="nomi"<?= $sar === 'nomi' ? ' selected' : '' ?>>Nomi (A-Z)</option>
        </select>
        <input type="hidden" name="kategoriya" id="joyKategoriya" value="<?= e($kat) ?>" />
        <div class="kategoriya-tugmalar">
          <button type="button" data-kat="" class="<?= $kat === '' ? 'faol' : '' ?>">Barchasi</button>
          <?php foreach (KATEGORIYALAR as $k => $nomi): ?>
            <button type="button" data-kat="<?= e($k) ?>" class="<?= $kat === $k ? 'faol' : '' ?>"><?= e($nomi) ?></button>
          <?php endforeach; ?>
        </div>
        <noscript><button type="submit">Qidirish</button></noscript>
      </form>
      <p class="natija-soni" id="joySoni">Topildi: <b><?= count($joylar) ?></b> ta joy</p>
      <div class="kartalar" id="joyKartalar">
        <?php foreach ($joylar as $j) echo joy_kartasi($j); ?>
        <?php if (!$joylar): ?><p class="bosh">Hech narsa topilmadi.</p><?php endif; ?>
      </div>

      <h2 id="narxlar">Ish vaqti va narxlar</h2>
      <table>
        <caption style="text-align: left; padding: 6px 0">Namunaviy ma'lumot (bazadan, narx bo'yicha kamayish tartibida)</caption>
        <thead><tr><th>Joy</th><th>Ish vaqti</th><th>Kirish narxi</th></tr></thead>
        <tbody>
          <?php foreach ($narxlar as $n): ?>
            <tr><td><?= e($n['nomi']) ?></td><td><?= e($n['ish_vaqti']) ?></td><td><?= (int)$n['narx'] > 0 ? som((int)$n['narx']) : 'Bepul' ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p><a class="pdf-tugma" href="files/marshrut.pdf" target="_blank">Marshrutni ochish (PDF)</a></p>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
