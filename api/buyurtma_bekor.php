<?php
/** AJAX #7: Foydalanuvchi o'z buyurtmasini bekor qilishi (POST) -> JSON */
require_once dirname(__DIR__) . '/includes/functions.php';

$u = joriy_foydalanuvchi();
if (!$u) json_javob(['ok' => false, 'xabar' => 'Tizimga kiring.'], 401);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_tekshir()) json_javob(['ok' => false, 'xabar' => 'Ruxsat etilmagan so\'rov.'], 403);

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$st = db()->prepare("UPDATE buyurtmalar SET holat = 'bekor' WHERE id = ? AND foydalanuvchi_id = ? AND holat = 'yangi'");
$st->execute([$id ?: 0, $u['id']]);
if ($st->rowCount() === 0) json_javob(['ok' => false, 'xabar' => 'Buyurtmani bekor qilib bo\'lmadi.'], 404);
json_javob(['ok' => true, 'xabar' => "Buyurtma #$id bekor qilindi.", 'holat' => holat_nomi('bekor')]);
