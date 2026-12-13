<?php
/** Admin panel ichki menyusi */
$adminMenyu = [
    'index'            => ['index.php', '📊 Boshqaruv paneli'],
    'buyurtmalar'      => ['buyurtmalar.php', '🧾 Buyurtmalar'],
    'joylar'           => ['joylar.php', '🏛 Joylar'],
    'foydalanuvchilar' => ['foydalanuvchilar.php', '👥 Foydalanuvchilar'],
    'sharhlar'         => ['sharhlar.php', '💬 Sharhlar'],
];
?>
<div class="admin-menyu">
  <span class="admin-belgi">ADMIN</span>
  <?php foreach ($adminMenyu as $k => [$href, $nomi]): ?>
    <a href="<?= $href ?>" class="<?= ($adminSahifa ?? '') === $k ? 'faol' : '' ?>"><?= $nomi ?></a>
  <?php endforeach; ?>
  <a href="../logout.php" class="chiqish">Chiqish</a>
</div>
