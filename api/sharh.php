<?php
/** AJAX #3: Sharhlar - ro'yxat (GET) va yangi sharh qo'shish (POST) -> JSON */
require_once dirname(__DIR__) . '/includes/sorovlar.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $joyId = filter_var($_GET['joy_id'] ?? '', FILTER_VALIDATE_INT);
    if (!$joyId) json_javob(['ok' => false, 'xabar' => 'Joy ko\'rsatilmagan.'], 422);
    json_javob(['ok' => true, 'sharhlar' => sharhlar_ol($joyId)]);
}

$u = joriy_foydalanuvchi();
if (!$u) json_javob(['ok' => false, 'xabar' => 'Sharh qoldirish uchun tizimga kiring.'], 401);
if (!csrf_tekshir()) json_javob(['ok' => false, 'xabar' => 'CSRF token noto\'g\'ri.'], 403);

$joyId = filter_var($_POST['joy_id'] ?? '', FILTER_VALIDATE_INT);
$baho  = filter_var($_POST['baho'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
$matn  = post('matn');

$xatolar = [];
if (!$joyId || !joy_ol($joyId)) $xatolar[] = 'Joy topilmadi.';
if ($baho === false) $xatolar[] = 'Baho 1 dan 5 gacha bo\'lishi kerak.';
if (mb_strlen($matn) < 5) $xatolar[] = 'Sharh kamida 5 ta belgidan iborat bo\'lishi kerak.';
if (mb_strlen($matn) > 500) $xatolar[] = 'Sharh 500 belgidan oshmasligi kerak.';
if ($xatolar) json_javob(['ok' => false, 'xabar' => implode(' ', $xatolar)], 422);

$vaqt = date('Y-m-d H:i:s');
db()->prepare('INSERT INTO sharhlar (joy_id, foydalanuvchi_id, matn, baho, yaratilgan) VALUES (?,?,?,?,?)')
    ->execute([$joyId, $u['id'], $matn, $baho, $vaqt]);

json_javob([
    'ok'    => true,
    'xabar' => 'Sharhingiz qo\'shildi. Rahmat!',
    'sharh' => ['id' => (int)db()->lastInsertId(), 'ism' => $u['ism'], 'matn' => $matn, 'baho' => $baho, 'yaratilgan' => substr($vaqt, 0, 16)],
]);
