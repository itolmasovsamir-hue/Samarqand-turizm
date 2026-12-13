<?php
require_once __DIR__ . '/includes/sorovlar.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$joy = joy_ol($id);
if (!$joy) {
    http_response_code(404);
    flash('Bunday joy topilmadi.', 'xato');
    yonaltir('joylar.php');
}
$sahifa = 'joylar';
$sarlavha = $joy['nomi'];
$sharhlar = sharhlar_ol($id);
$u = joriy_foydalanuvchi();
require __DIR__ . '/includes/header.php';
?>
    <main>
      <p class="non-yol"><a href="joylar.php">Joylar</a> › <?= e($joy['nomi']) ?></p>
      <div class="joy-batafsil">
        <img src="images/<?= e($joy['rasm']) ?>" alt="<?= e($joy['nomi']) ?>" class="lightbox-rasm" />
        <div>
          <span class="belgi"><?= e(KATEGORIYALAR[$joy['kategoriya']] ?? '') ?></span>
          <h1><?= e($joy['nomi']) ?></h1>
          <p><?= e($joy['tavsif']) ?></p>
          <p>🕑 Ish vaqti: <b><?= e($joy['ish_vaqti']) ?></b></p>
          <p>🎟 Kirish narxi: <b><?= (int)$joy['narx'] > 0 ? som((int)$joy['narx']) : 'Bepul' ?></b></p>
          <button type="button" class="layk-tugma katta" data-id="<?= (int)$joy['id'] ?>">❤ Yoqdi: <span><?= (int)$joy['layklar'] ?></span></button>
          <a class="pdf-tugma" href="aloqa.php?joy=<?= (int)$joy['id'] ?>">Shu joyga buyurtma berish</a>
        </div>
      </div>

      <section class="bolim">
        <h2>Sharhlar (<span id="sharhSoni"><?= count($sharhlar) ?></span>)</h2>
        <?php if ($u): ?>
          <!-- AJAX: sharh sahifa yangilanmasdan qo'shiladi (api/sharh.php) -->
          <form id="sharhForma" class="sharh-forma" data-joy="<?= (int)$joy['id'] ?>" novalidate>
            <label>Bahoingiz</label>
            <div class="yulduzlar" id="yulduzlar" role="radiogroup" aria-label="Baho">
              <?php for ($i = 1; $i <= 5; $i++): ?><span data-baho="<?= $i ?>" role="radio" tabindex="0">★</span><?php endfor; ?>
            </div>
            <input type="hidden" name="baho" id="sharhBaho" value="5" />
            <label for="sharhMatn">Sharh matni</label>
            <textarea id="sharhMatn" name="matn" rows="3" maxlength="500" data-hisoblagich="sharhHisob" placeholder="Taassurotlaringiz bilan bo'lishing..."></textarea>
            <small class="hisoblagich" id="sharhHisob">0 / 500</small>
            <button type="submit">Sharh qoldirish</button>
          </form>
        <?php else: ?>
          <p class="ogohlantirish">Sharh qoldirish uchun <a href="login.php?qaytish=<?= e(urlencode('joy.php?id=' . $id)) ?>">tizimga kiring</a>.</p>
        <?php endif; ?>
        <div id="sharhlarRoyxati" class="sharhlar">
          <?php foreach ($sharhlar as $s): ?>
            <div class="sharh">
              <div class="sharh-bosh"><b><?= e($s['ism']) ?></b><span class="baho"><?= str_repeat('★', (int)$s['baho']) . str_repeat('☆', 5 - (int)$s['baho']) ?></span><time><?= e(substr($s['yaratilgan'], 0, 16)) ?></time></div>
              <p><?= nl2br(e($s['matn'])) ?></p>
            </div>
          <?php endforeach; ?>
          <?php if (!$sharhlar): ?><p class="bosh" id="sharhBosh">Hali sharhlar yo'q. Birinchi bo'ling!</p><?php endif; ?>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
