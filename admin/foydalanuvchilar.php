<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
$admin = admin_talab();
$root = '../';
$sarlavha = 'Admin: foydalanuvchilar';
$adminSahifa = 'foydalanuvchilar';
// LEFT JOIN + GROUP BY: har bir foydalanuvchining buyurtmalar soni va sharhlari
$royxat = db()->query('SELECT f.id, f.ism, f.email, f.telefon, f.rol, f.yaratilgan,
                              (SELECT COUNT(*) FROM buyurtmalar b WHERE b.foydalanuvchi_id = f.id) AS buyurtma_soni,
                              (SELECT COUNT(*) FROM sharhlar s WHERE s.foydalanuvchi_id = f.id) AS sharh_soni
                       FROM foydalanuvchilar f ORDER BY f.id')->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
    <main class="admin-main">
      <?php require __DIR__ . '/_menyu.php'; ?>
      <h1>Foydalanuvchilar</h1>
      <div class="jadval-orash">
        <table>
          <thead><tr><th>#</th><th>Ism</th><th>Pochta</th><th>Telefon</th><th>Ro'yxatdan o'tgan</th><th>Buyurtma</th><th>Sharh</th><th>Rol (AJAX)</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($royxat as $r): ?>
              <tr id="f-<?= (int)$r['id'] ?>">
                <td><?= (int)$r['id'] ?></td>
                <td><?= e($r['ism']) ?></td>
                <td><?= e($r['email']) ?></td>
                <td><?= e($r['telefon']) ?></td>
                <td><?= e(substr($r['yaratilgan'], 0, 10)) ?></td>
                <td><?= (int)$r['buyurtma_soni'] ?></td>
                <td><?= (int)$r['sharh_soni'] ?></td>
                <td>
                  <select class="rol-tanlash" data-id="<?= (int)$r['id'] ?>"<?= (int)$r['id'] === (int)$admin['id'] ? ' disabled' : '' ?>>
                    <option value="user"<?= $r['rol'] === 'user' ? ' selected' : '' ?>>user</option>
                    <option value="admin"<?= $r['rol'] === 'admin' ? ' selected' : '' ?>>admin</option>
                  </select>
                </td>
                <td><?php if ((int)$r['id'] !== (int)$admin['id']): ?><button type="button" class="kichik-tugma qizil ochir-tugma" data-amal="foydalanuvchi_ochir" data-id="<?= (int)$r['id'] ?>" data-nomi="<?= e($r['ism']) ?>">🗑</button><?php endif; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
