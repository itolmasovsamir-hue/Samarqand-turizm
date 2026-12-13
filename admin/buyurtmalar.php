<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: buyurtmalar';
$adminSahifa = 'buyurtmalar';
$holat = get('holat');
$q = mb_substr(get('q'), 0, 60);
$sar = get('saralash') ?: 'yangi';
$buyurtmalar = buyurtmalar_admin($holat, $q, $sar);
require dirname(__DIR__) . '/includes/header.php';
?>
    <main class="admin-main">
      <?php require __DIR__ . '/_menyu.php'; ?>
      <h1>Buyurtmalarni boshqarish</h1>
      <!-- Turli so'rovlar: holat bo'yicha filtr (WHERE), qidiruv (LIKE), saralash (ORDER BY) -->
      <form method="get" class="filtr-panel admin-filtr">
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Ism, pochta yoki telefon..." />
        <select name="holat">
          <option value="">Barcha holatlar</option>
          <?php foreach (HOLATLAR as $h): ?><option value="<?= $h ?>"<?= $holat === $h ? ' selected' : '' ?>><?= holat_nomi($h) ?></option><?php endforeach; ?>
        </select>
        <select name="saralash">
          <option value="yangi"<?= $sar === 'yangi' ? ' selected' : '' ?>>Avval yangilari</option>
          <option value="sana"<?= $sar === 'sana' ? ' selected' : '' ?>>Sayohat sanasi bo'yicha</option>
          <option value="narx"<?= $sar === 'narx' ? ' selected' : '' ?>>Narx (kamayish)</option>
        </select>
        <button type="submit">Filtrlash</button>
        <a href="buyurtmalar.php" class="kichik-tugma">Tozalash</a>
      </form>
      <p class="natija-soni">Topildi: <b id="adminBuyurtmaSoni"><?= count($buyurtmalar) ?></b> ta buyurtma</p>
      <div class="jadval-orash">
        <table>
          <thead><tr><th>#</th><th>Mijoz</th><th>Aloqa</th><th>Joy</th><th>Sana</th><th>Odam</th><th>Narx</th><th>Holat (AJAX)</th><th>Amallar</th></tr></thead>
          <tbody>
            <?php foreach ($buyurtmalar as $b): ?>
              <tr id="b-<?= (int)$b['id'] ?>">
                <td><?= (int)$b['id'] ?></td>
                <td><?= e($b['ism']) ?><?= $b['gid'] ? ' <span class="belgi">gid</span>' : '' ?></td>
                <td><small><?= e($b['email']) ?><br><?= e($b['telefon']) ?></small></td>
                <td><?= e($b['joy_nomi']) ?></td>
                <td><?= e($b['sana']) ?></td>
                <td><?= (int)$b['odamlar'] ?></td>
                <td><?= som((int)$b['narx']) ?></td>
                <td>
                  <select class="holat-tanlash holat-<?= e($b['holat']) ?>" data-id="<?= (int)$b['id'] ?>">
                    <?php foreach (HOLATLAR as $h): ?><option value="<?= $h ?>"<?= $b['holat'] === $h ? ' selected' : '' ?>><?= holat_nomi($h) ?></option><?php endforeach; ?>
                  </select>
                </td>
                <td class="amallar">
                  <a class="kichik-tugma" href="buyurtma_tahrir.php?id=<?= (int)$b['id'] ?>">✏</a>
                  <button type="button" class="kichik-tugma qizil ochir-tugma" data-amal="buyurtma_ochir" data-id="<?= (int)$b['id'] ?>" data-nomi="buyurtma #<?= (int)$b['id'] ?>">🗑</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
