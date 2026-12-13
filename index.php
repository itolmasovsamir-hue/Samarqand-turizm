<?php
require_once __DIR__ . '/includes/functions.php';
$sahifa = 'index';
$sarlavha = 'Bosh sahifa';

// Turli so'rovlar: statistika (COUNT, SUM) va eng ko'p yoqtirilgan joylar (ORDER BY ... LIMIT)
$pdo = db();
$stat = [
    'joylar'  => (int)$pdo->query('SELECT COUNT(*) FROM joylar')->fetchColumn(),
    'buyurtma'=> (int)$pdo->query("SELECT COUNT(*) FROM buyurtmalar WHERE holat <> 'bekor'")->fetchColumn(),
    'mehmon'  => (int)$pdo->query("SELECT COALESCE(SUM(odamlar),0) FROM buyurtmalar WHERE holat <> 'bekor'")->fetchColumn(),
    'sharh'   => (int)$pdo->query('SELECT COUNT(*) FROM sharhlar')->fetchColumn(),
];
$topJoylar = $pdo->query('SELECT * FROM joylar ORDER BY layklar DESC, id LIMIT 4')->fetchAll();
$joylar = joylar_royxati();

require __DIR__ . '/includes/header.php';
?>
    <section class="banner">
      <div class="banner-matn">
        <h1>Samarqand sehrini his eting</h1>
        <p>
          2750 yildan ortiq tarixga ega Sharq gavhari: Registon, Gur-Amir, Shohi
          Zinda va Siyob bozori sizni kutmoqda.
        </p>
      </div>
      <!-- AJAX: joy, odam soni yoki gid tanlanganda narx serverdan (api/narx.php) hisoblab olinadi -->
      <form class="reja" id="rejaForma" action="aloqa.php" method="get">
        <h2>Sayohatni rejalashtiring</h2>
        <label for="b-joy">Joy</label>
        <select id="b-joy" name="joy">
          <?php foreach ($joylar as $j): ?>
            <option value="<?= (int)$j['id'] ?>"><?= e($j['nomi']) ?></option>
          <?php endforeach; ?>
        </select>
        <label for="b-sana">Sana</label>
        <input type="date" id="b-sana" name="sana" min="<?= date('Y-m-d') ?>" />
        <label for="b-odam">Odamlar soni</label>
        <input type="number" id="b-odam" name="odam" min="1" max="50" value="1" />
        <label class="checkbox-label"><input type="checkbox" id="b-gid" name="gid" value="1" /> Gid xizmati</label>
        <div class="narx-oyna" id="rejaNarx">Taxminiy narx: <b>—</b></div>
        <button type="submit">Reja tuzish</button>
      </form>
    </section>
    <main>
      <div class="bolim">
        <h2>Samarqandga xush kelibsiz</h2>
        <p id="kirish">
          Samarqand Buyuk ipak yo'lidagi eng muhim shaharlardan biri bo'lib,
          Amir Temur va Ulug'bek davrida gullab-yashnagan. Bu saytda tarixiy
          joylar, taomlar, narxlar va marshrutlar bilan tanishasiz.
        </p>
        <ul class="royxat">
          <li>YuNESKO Butunjahon merosi ro'yxatiga kiritilgan shahar</li>
          <li>Registon, Bibi-Xonim, Gur-Amir kabi me'moriy durdonalar</li>
          <li>Ulug'bek rasadxonasi: o'rta asr astronomiyasi markazi</li>
        </ul>
      </div>

      <!-- JS: sahifaga ko'ringanda raqamlar 0 dan sanaladi (IntersectionObserver) -->
      <div class="bolim statistika">
        <div class="stat"><b class="sanagich" data-son="<?= $stat['joylar'] ?>">0</b><span>Tarixiy joylar</span></div>
        <div class="stat"><b class="sanagich" data-son="<?= $stat['buyurtma'] ?>">0</b><span>Buyurtmalar</span></div>
        <div class="stat"><b class="sanagich" data-son="<?= $stat['mehmon'] ?>">0</b><span>Mehmonlar</span></div>
        <div class="stat"><b class="sanagich" data-son="<?= $stat['sharh'] ?>">0</b><span>Sharhlar</span></div>
      </div>

      <div class="bolim">
        <h2>Eng mashhur joylar</h2>
        <div class="kartalar">
          <?php foreach ($topJoylar as $j): ?>
            <article class="karta">
              <a href="joy.php?id=<?= (int)$j['id'] ?>"><img src="images/<?= e($j['rasm']) ?>" alt="<?= e($j['nomi']) ?>" loading="lazy" /></a>
              <div>
                <h3><?= e($j['nomi']) ?></h3>
                <p><?= e($j['tavsif']) ?></p>
                <button type="button" class="layk-tugma" data-id="<?= (int)$j['id'] ?>">❤ <span><?= (int)$j['layklar'] ?></span></button>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="bolim">
        <h2>Milliy taomlar va bozor</h2>
        <div class="kartalar">
          <article class="karta">
            <img src="images/palov.jpg" alt="Samarqand palovi" />
            <div><h3>Samarqand palovi</h3><p>Mashhur milliy taom.</p></div>
          </article>
          <article class="karta">
            <img src="images/non.jpg" alt="Samarqand noni" />
            <div><h3>Samarqand noni</h3><p>Tandirda pishadi.</p></div>
          </article>
          <article class="karta">
            <img src="images/siyob.jpg" alt="Siyob bozori" />
            <div><h3>Siyob bozori</h3><p>Quruq meva va shirinliklar.</p></div>
          </article>
        </div>
      </div>
      <div class="bolim">
        <div class="haqida">
          <div>
            <h2>Amir Temur maqbarasi</h2>
            <p>Gur-Amir ("amir qabri") Temur va uning avlodlari dafn etilgan, ko'k gumbazli maqbaradir.</p>
          </div>
        </div>
      </div>
      <div class="bolim">
        <h2>Bir kunlik marshrut</h2>
        <ol>
          <li>Ertalab: Gur-Amir maqbarasi</li>
          <li>Tushga yaqin: Registon maydoni</li>
          <li>Tushlik: Siyob bozori va Samarqand noni</li>
          <li>Kun oxiri: Shohi Zinda majmuasi</li>
          <li>Kechqurun: Registonda yoritish shousi</li>
        </ol>
        <p><a class="pdf-tugma" href="files/marshrut.pdf" download>Marshrutni PDF yuklab olish</a></p>
      </div>
      <div class="bolim">
        <h2>Registon: Video ko'rinishi</h2>
        <video controls muted preload="none" poster="images/registon.jpg">
          <source src="video/video.mp4" type="video/mp4" />
          Brauzeringiz videoni qo'llab-quvvatlamaydi.
        </video>
        <h2>Audio tanishtiruv</h2>
        <audio controls>
          <source src="audio/tanishtiruv.mp3" type="audio/mpeg" />
          Brauzeringiz audioni qo'llab-quvvatlamaydi.
        </audio>
      </div>
      <div class="bolim">
        <h2>Voqealar</h2>
        <div class="yangiliklar">
          <article class="yangilik"><time>Mart</time><h3>Navro'z bayrami</h3><p>Registonda xalq sayillari.</p></article>
          <article class="yangilik"><time>Aprel</time><h3>Sharq taronalari</h3><p>Xalqaro musiqa festivali.</p></article>
          <article class="yangilik"><time>Kuz</time><h3>Hosil bayrami</h3><p>Siyob bozorida ko'rgazma.</p></article>
        </div>
      </div>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
