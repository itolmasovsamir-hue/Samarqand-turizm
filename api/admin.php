<?php
/**
 * AJAX #8: Admin amallari -> JSON
 *   GET  amal=statistika            - jonli statistika (har 15 soniyada yangilanadi)
 *   POST amal=holat                 - buyurtma holatini o'zgartirish (UPDATE)
 *   POST amal=buyurtma_ochir        - buyurtmani o'chirish (DELETE)
 *   POST amal=sharh_ochir           - sharhni o'chirish (DELETE)
 *   POST amal=rol                   - foydalanuvchi rolini o'zgartirish (UPDATE)
 *   POST amal=foydalanuvchi_ochir   - foydalanuvchini o'chirish (DELETE)
 */
require_once dirname(__DIR__) . '/includes/sorovlar.php';

$admin = joriy_foydalanuvchi();
if (!$admin || $admin['rol'] !== 'admin') json_javob(['ok' => false, 'xabar' => 'Faqat administrator uchun.'], 403);

$amal = $_SERVER['REQUEST_METHOD'] === 'GET' ? get('amal') : post('amal');

if ($amal === 'statistika') {
    json_javob(['ok' => true, 'stat' => umumiy_statistika(), 'joylar' => joylar_statistikasi(), 'vaqt' => date('H:i:s')]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_tekshir()) json_javob(['ok' => false, 'xabar' => 'CSRF token noto\'g\'ri.'], 403);
$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
$pdo = db();

switch ($amal) {
    case 'holat':
        $holat = post('holat');
        if (!in_array($holat, HOLATLAR, true)) json_javob(['ok' => false, 'xabar' => 'Noto\'g\'ri holat.'], 422);
        $st = $pdo->prepare('UPDATE buyurtmalar SET holat = ? WHERE id = ?');
        $st->execute([$holat, $id]);
        json_javob(['ok' => true, 'xabar' => "Buyurtma #$id holati: " . holat_nomi($holat)]);

    case 'buyurtma_ochir':
        $st = $pdo->prepare('DELETE FROM buyurtmalar WHERE id = ?');
        $st->execute([$id]);
        json_javob(['ok' => $st->rowCount() > 0, 'xabar' => $st->rowCount() ? "Buyurtma #$id o'chirildi." : 'Topilmadi.']);

    case 'sharh_ochir':
        $st = $pdo->prepare('DELETE FROM sharhlar WHERE id = ?');
        $st->execute([$id]);
        json_javob(['ok' => $st->rowCount() > 0, 'xabar' => $st->rowCount() ? "Sharh #$id o'chirildi." : 'Topilmadi.']);

    case 'rol':
        $rol = post('rol');
        if (!in_array($rol, ['user', 'admin'], true)) json_javob(['ok' => false, 'xabar' => 'Noto\'g\'ri rol.'], 422);
        if ($id === (int)$admin['id']) json_javob(['ok' => false, 'xabar' => 'O\'z rolingizni o\'zgartira olmaysiz.'], 422);
        $pdo->prepare('UPDATE foydalanuvchilar SET rol = ? WHERE id = ?')->execute([$rol, $id]);
        json_javob(['ok' => true, 'xabar' => "Foydalanuvchi #$id roli: $rol"]);

    case 'foydalanuvchi_ochir':
        if ($id === (int)$admin['id']) json_javob(['ok' => false, 'xabar' => 'O\'zingizni o\'chira olmaysiz.'], 422);
        $pdo->prepare('UPDATE buyurtmalar SET foydalanuvchi_id = NULL WHERE foydalanuvchi_id = ?')->execute([$id]);
        $st = $pdo->prepare('DELETE FROM foydalanuvchilar WHERE id = ?');
        $st->execute([$id]);
        json_javob(['ok' => $st->rowCount() > 0, 'xabar' => $st->rowCount() ? "Foydalanuvchi #$id o'chirildi." : 'Topilmadi.']);
}
json_javob(['ok' => false, 'xabar' => 'Noma\'lum amal.'], 400);
