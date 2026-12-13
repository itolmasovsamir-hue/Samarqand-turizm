<?php
require_once __DIR__ . '/includes/functions.php';
$sahifa = 'galereya';
$sarlavha = 'Galereya va xarita';
$rasmlar = db()->query('SELECT id, nomi, rasm FROM joylar ORDER BY id')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
    <main>
      <h1>Galereya</h1>
      <p>Rasmni bosing — kattalashtirilgan ko'rinish ochiladi (← → tugmalari bilan almashtirish, Esc bilan yopish).</p>
      <!-- JS: Lightbox (modal oyna) -->
      <div class="galereya" id="galereya">
        <?php foreach ($rasmlar as $r): ?>
          <img src="images/<?= e($r['rasm']) ?>" alt="<?= e($r['nomi']) ?>" loading="lazy" class="lightbox-rasm" />
        <?php endforeach; ?>
      </div>
      <h2>Samarqand xaritasi</h2>
      <p>Xaritadagi joylarni bosing, ular haqidagi ma'lumotga o'tasiz.</p>
      <div class="xarita">
        <img src="images/xarita.jpg" alt="Samarqand xaritasi" usemap="#samarqand" width="800" height="500" />
        <map name="samarqand">
          <area shape="rect" coords="80,80,260,170" href="joy.php?id=1" alt="Registon" />
          <area shape="rect" coords="300,60,480,150" href="joy.php?id=2" alt="Gur-Amir" />
          <area shape="rect" coords="540,100,660,220" href="joy.php?id=3" alt="Shohi Zinda" />
          <area shape="rect" coords="200,300,400,400" href="joy.php?id=4" alt="Bibi-Xonim" />
        </map>
      </div>
    </main>
    <div class="lightbox" id="lightbox" hidden>
      <button type="button" class="lb-yop" aria-label="Yopish">×</button>
      <button type="button" class="lb-oldingi" aria-label="Oldingi">‹</button>
      <figure><img id="lbRasm" src="" alt="" /><figcaption id="lbIzoh"></figcaption></figure>
      <button type="button" class="lb-keyingi" aria-label="Keyingi">›</button>
    </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
