<?php
require_once __DIR__ . '/includes/sorovlar.php';
$u = login_talab();
$sarlavha = 'Shaxsiy kabinet';
$buyurtmalar = foydalanuvchi_buyurtmalari((int)$u['id']);
$jami = array_sum(array_map(fn($b) => $b['holat'] !== 'bekor' ? (int)$b['narx'] : 0, $buyurtmalar));
require __DIR__ . '/includes/header.php';
?>
    <main>
      <h1>Shaxsiy kabinet</h1>
      <div class="profil-kartasi">
        <div class="avatar"><?= e(mb_strtoupper(mb_substr($u['ism'], 0, 1))) ?></div>
        <div>
          <h2><?= e($u['ism']) ?></h2>
          <p>📧 <?= e($u['email']) ?> · 📞 <?= e($u['telefon'] ?? '—') ?> · Rol: <b><?= e($u['rol']) ?></b></p>
          <p class="sessiya-info">
            Sessiya ID: <code><?= e(substr(session_id(), 0, 10)) ?>…</code> ·
            Kirgan vaqt: <?= e($_SESSION['kirgan_vaqt'] ?? 'kuki orqali avtomatik') ?> ·
            "Meni eslab qol" kukisi: <b><?= isset($_COOKIE['eslab']) ? 'faol' : "yo'q" ?></b>
          </p>
        </div>
      </div>

      <h2>Mening buyurtmalarim</h2>
      <p>Jami: <b id="buyurtmaSoni"><?= count($buyurtmalar) ?></b> ta buyurtma, umumiy summa: <b><?= som($jami) ?></b></p>
      <?php if ($buyurtmalar): ?>
      <div class="jadval-orash">
        <table id="mening-buyurtmalarim">
          <thead><tr><th>#</th><th>Joy</th><th>Sana</th><th>Odam</th><th>Narx</th><th>Holat</th><th>Amallar</th></tr></thead>
          <tbody>
            <?php foreach ($buyurtmalar as $b): ?>
              <tr id="b-<?= (int)$b['id'] ?>">
                <td><?= (int)$b['id'] ?></td>
                <td><?= e($b['joy_nomi']) ?></td>
                <td><?= e($b['sana']) ?></td>
                <td><?= (int)$b['odamlar'] ?></td>
                <td><?= som((int)$b['narx']) ?></td>
                <td><span class="holat holat-<?= e($b['holat']) ?>"><?= e(holat_nomi($b['holat'])) ?></span></td>
                <td class="amallar">
                  <?php if ($b['holat'] === 'yangi'): ?>
                    <a class="kichik-tugma" href="buyurtma_tahrir.php?id=<?= (int)$b['id'] ?>">✏ Tahrirlash</a>
                    <!-- AJAX: buyurtmani bekor qilish (api/buyurtma_bekor.php) -->
                    <button type="button" class="kichik-tugma qizil bekor-tugma" data-id="<?= (int)$b['id'] ?>">✖ Bekor qilish</button>
                  <?php else: ?>—<?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <p class="bosh">Hali buyurtma yo'q. <a href="aloqa.php">Birinchi buyurtmani bering</a>.</p>
      <?php endif; ?>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
