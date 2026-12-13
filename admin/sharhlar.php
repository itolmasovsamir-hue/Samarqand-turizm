<?php
require_once dirname(__DIR__) . '/includes/sorovlar.php';
admin_talab();
$root = '../';
$sarlavha = 'Admin: sharhlar';
$adminSahifa = 'sharhlar';
// Uch jadvalni birlashtiruvchi JOIN so'rovi
$sharhlar = db()->query('SELECT s.id, s.matn, s.baho, s.yaratilgan, f.ism, j.nomi AS joy_nomi, j.id AS joy_id
                         FROM sharhlar s
                         JOIN foydalanuvchilar f ON f.id = s.foydalanuvchi_id
                         JOIN joylar j ON j.id = s.joy_id
                         ORDER BY s.id DESC')->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
    <main class="admin-main">
      <?php require __DIR__ . '/_menyu.php'; ?>
      <h1>Sharhlarni moderatsiya qilish</h1>
      <div class="jadval-orash">
        <table>
          <thead><tr><th>#</th><th>Joy</th><th>Muallif</th><th>Baho</th><th>Matn</th><th>Vaqt</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($sharhlar as $s): ?>
              <tr id="s-<?= (int)$s['id'] ?>">
                <td><?= (int)$s['id'] ?></td>
                <td><a href="../joy.php?id=<?= (int)$s['joy_id'] ?>"><?= e($s['joy_nomi']) ?></a></td>
                <td><?= e($s['ism']) ?></td>
                <td class="baho"><?= str_repeat('★', (int)$s['baho']) ?></td>
                <td><?= e($s['matn']) ?></td>
                <td><small><?= e(substr($s['yaratilgan'], 0, 16)) ?></small></td>
                <td><button type="button" class="kichik-tugma qizil ochir-tugma" data-amal="sharh_ochir" data-id="<?= (int)$s['id'] ?>" data-nomi="sharh #<?= (int)$s['id'] ?>">🗑</button></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$sharhlar): ?><tr><td colspan="7">Sharhlar yo'q.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </main>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
