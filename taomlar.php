<?php
require_once __DIR__ . '/includes/functions.php';
$sahifa = 'taomlar';
$sarlavha = 'Samarqand taomlari';
$taomlar = [
    ['Palov', '1 porsiya', 90000, 'Asosiy'],
    ["Lag'mon", '1 porsiya', 40000, 'Asosiy'],
    ['Shashlik', '1 six', 25000, 'Asosiy'],
    ['Samsa', '1 dona', 12000, 'Gazak'],
    ['Non', '1 dona', 8000, 'Non'],
    ['Qatlama', '1 dona', 15000, 'Non'],
    ['Sharbat', '1 stakan', 10000, 'Ichimlik'],
];
require __DIR__ . '/includes/header.php';
?>
    <main>
      <h1>Samarqand taomlari</h1>
      <div class="kartalar">
        <article class="karta"><img src="images/palov.jpg" alt="Palov" /><div><h3>Samarqand palovi</h3><p>Guruch, go'sht, sabzi va ziravorlardan tayyorlanadi.</p></div></article>
        <article class="karta"><img src="images/non.jpg" alt="Non" /><div><h3>Samarqand noni</h3><p>Yumaloq, qalin va tandirda pishirilgan non.</p></div></article>
        <article class="karta"><img src="images/siyob.jpg" alt="Siyob bozori" /><div><h3>Siyob bozori</h3><p>Shirinliklar, quruq mevalar va ziravorlar bozori.</p></div></article>
      </div>
      <h2>Nimalarni tatib ko'rish kerak</h2>
      <ul class="royxat">
        <li>Palov</li><li>Shashlik</li><li>Lag'mon</li><li>Samsa</li><li>Qatlama va sharbatlar</li>
      </ul>
      <h2>Taomlar narxi (namuna)</h2>
      <!-- JS: jadvalni ustun sarlavhasini bosib saralash va yozib filtrlash -->
      <div class="jadval-asbob">
        <input type="search" id="taomFiltr" placeholder="🔍 Taom nomini yozing..." />
        <span>Ustun nomini bosib saralang ⇅</span>
      </div>
      <table id="taomJadval" class="saralanadigan">
        <thead><tr><th data-tur="matn">Taom</th><th data-tur="matn">Turi</th><th data-tur="matn">Porsiya</th><th data-tur="son">Narx</th></tr></thead>
        <tbody>
          <?php foreach ($taomlar as [$nomi, $porsiya, $narx, $tur]): ?>
            <tr><td><?= e($nomi) ?></td><td><?= e($tur) ?></td><td><?= e($porsiya) ?></td><td data-qiymat="<?= $narx ?>"><?= som($narx) ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p class="natija-soni" id="taomSoni"></p>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
