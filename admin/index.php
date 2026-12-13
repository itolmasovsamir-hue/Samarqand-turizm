<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
$admin = admin_talab();
$root = '../';
$sarlavha = 'Admin: boshqaruv paneli';
$adminSahifa = 'index';
$stat = umumiy_statistika();
$joyStat = joylar_statistikasi();
$maxSoni = max(1, ...array_map(fn($r) => (int)$r['soni'], $joyStat));
$oxirgi = db()->query('SELECT b.id, b.ism, b.sana, b.narx, b.holat, j.nomi AS joy_nomi FROM buyurtmalar b JOIN joylar j ON j.id = b.joy_id ORDER BY b.id DESC LIMIT 5')->fetchAll();
$obunachilar = db()->query('SELECT email, yaratilgan FROM obunachilar ORDER BY id DESC LIMIT 8')->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
    <main class="admin-main">
      <?php require __DIR__ . '/_menyu.php'; ?>
      <h1>Boshqaruv paneli</h1>
      <p>Salom, <b><?= e($admin['ism']) ?></b>! Statistika har 15 soniyada AJAX orqali avtomatik yangilanadi
        <span class="jonli" id="statVaqt">● jonli</span></p>
      <!-- AJAX #8: api/admin.php?amal=statistika -->
      <div class="stat-kartalar" id="statKartalar">
        <div class="stat-karta"><b data-stat="foydalanuvchilar"><?= $stat['foydalanuvchilar'] ?></b><span>Foydalanuvchilar</span></div>
        <div class="stat-karta"><b data-stat="buyurtmalar"><?= $stat['buyurtmalar'] ?></b><span>Jami buyurtmalar</span></div>
        <div class="stat-karta sariq"><b data-stat="yangi"><?= $stat['yangi'] ?></b><span>Yangi buyurtmalar</span></div>
        <div class="stat-karta yashil"><b data-stat="daromad"><?= som($stat['daromad']) ?></b><span>Tasdiqlangan daromad</span></div>
        <div class="stat-karta"><b data-stat="sharhlar"><?= $stat['sharhlar'] ?></b><span>Sharhlar</span></div>
        <div class="stat-karta"><b data-stat="obunachilar"><?= $stat['obunachilar'] ?></b><span>Obunachilar</span></div>
      </div>

      <div class="admin-ikki">
        <section>
          <h2>Joylar bo'yicha buyurtmalar (GROUP BY)</h2>
          <div class="diagramma" id="joyDiagramma">
            <?php foreach ($joyStat as $r): ?>
              <div class="diag-qator">
                <span class="diag-nom"><?= e($r['nomi']) ?></span>
                <span class="diag-chiziq"><i style="width: <?= round((int)$r['soni'] / $maxSoni * 100) ?>%"></i></span>
                <span class="diag-son"><?= (int)$r['soni'] ?> ta · <?= (int)$r['odamlar'] ?> kishi</span>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
        <section>
          <h2>Oxirgi obunachilar</h2>
          <ul class="oddiy-royxat">
            <?php foreach ($obunachilar as $o): ?><li><?= e($o['email']) ?> <small><?= e(substr($o['yaratilgan'], 0, 10)) ?></small></li><?php endforeach; ?>
          </ul>
        </section>
      </div>

      <h2>Oxirgi 5 ta buyurtma</h2>
      <table>
        <thead><tr><th>#</th><th>Mijoz</th><th>Joy</th><th>Sana</th><th>Narx</th><th>Holat</th></tr></thead>
        <tbody>
          <?php foreach ($oxirgi as $b): ?>
            <tr><td><?= (int)$b['id'] ?></td><td><?= e($b['ism']) ?></td><td><?= e($b['joy_nomi']) ?></td><td><?= e($b['sana']) ?></td><td><?= som((int)$b['narx']) ?></td><td><span class="holat holat-<?= e($b['holat']) ?>"><?= e(holat_nomi($b['holat'])) ?></span></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p><a class="pdf-tugma" href="buyurtmalar.php">Barcha buyurtmalarni boshqarish →</a></p>
    </main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
