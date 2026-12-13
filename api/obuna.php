<?php
/** AJAX #4: Yangiliklarga obuna bo'lish (POST) -> JSON */
require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_javob(['ok' => false, 'xabar' => 'Faqat POST so\'rov.'], 405);
if (!csrf_tekshir()) json_javob(['ok' => false, 'xabar' => 'Xavfsizlik tokeni noto\'g\'ri. Sahifani yangilang.'], 403);

$email = mb_strtolower(post('email'));
if ($m = v_email($email)) json_javob(['ok' => false, 'xabar' => $m], 422);

$st = db()->prepare('SELECT 1 FROM obunachilar WHERE email = ?');
$st->execute([$email]);
if ($st->fetchColumn()) json_javob(['ok' => false, 'xabar' => 'Bu pochta allaqachon obuna bo\'lgan.'], 409);

db()->prepare('INSERT INTO obunachilar (email, yaratilgan) VALUES (?, ?)')->execute([$email, date('Y-m-d H:i:s')]);
$soni = (int)db()->query('SELECT COUNT(*) FROM obunachilar')->fetchColumn();
json_javob(['ok' => true, 'xabar' => "Rahmat! Siz $soni-obunachimiz bo'ldingiz."]);
