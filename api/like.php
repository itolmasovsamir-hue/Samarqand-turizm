<?php
/** AJAX #2: Joyni yoqtirish / yoqtirishni bekor qilish (POST) -> JSON */
require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_javob(['ok' => false, 'xabar' => 'Faqat POST so\'rov.'], 405);
if (!csrf_tekshir()) json_javob(['ok' => false, 'xabar' => 'CSRF token noto\'g\'ri.'], 403);

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
if (!$id) json_javob(['ok' => false, 'xabar' => 'Noto\'g\'ri joy.'], 422);

$st = db()->prepare('SELECT layklar FROM joylar WHERE id = ?');
$st->execute([$id]);
if ($st->fetchColumn() === false) json_javob(['ok' => false, 'xabar' => 'Joy topilmadi.'], 404);

// Har bir sessiyada bitta joyga bir marta layk: qayta bosilsa bekor qilinadi
$_SESSION['layklar'] = $_SESSION['layklar'] ?? [];
$yoqdi = !in_array($id, $_SESSION['layklar'], true);
if ($yoqdi) {
    db()->prepare('UPDATE joylar SET layklar = layklar + 1 WHERE id = ?')->execute([$id]);
    $_SESSION['layklar'][] = $id;
} else {
    db()->prepare('UPDATE joylar SET layklar = CASE WHEN layklar > 0 THEN layklar - 1 ELSE 0 END WHERE id = ?')->execute([$id]);
    $_SESSION['layklar'] = array_values(array_diff($_SESSION['layklar'], [$id]));
}
$st->execute([$id]);
json_javob(['ok' => true, 'yoqdi' => $yoqdi, 'layklar' => (int)$st->fetchColumn()]);
