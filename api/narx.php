<?php
/** AJAX #6: Sayohat narxini serverda hisoblash (GET) -> JSON */
require_once dirname(__DIR__) . '/includes/functions.php';

$joyId   = filter_var($_GET['joy_id'] ?? '', FILTER_VALIDATE_INT);
$odamlar = filter_var($_GET['odamlar'] ?? '1', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
$gid     = !empty($_GET['gid']) && $_GET['gid'] !== '0';

if (!$joyId) json_javob(['ok' => false, 'xabar' => 'Joyni tanlang.'], 422);
if ($odamlar === false) json_javob(['ok' => false, 'xabar' => 'Odamlar soni 1-50 oralig\'ida bo\'lsin.'], 422);

$st = db()->prepare('SELECT nomi, narx FROM joylar WHERE id = ?');
$st->execute([$joyId]);
$joy = $st->fetch();
if (!$joy) json_javob(['ok' => false, 'xabar' => 'Joy topilmadi.'], 404);

$narx = narx_hisobla((int)$joy['narx'], $odamlar, $gid);
$tafsilot = som((int)$joy['narx']) . " × $odamlar kishi";
if ($odamlar >= 6) $tafsilot .= ' − ' . GURUH_CHEGIRMA . '% chegirma';
if ($gid) $tafsilot .= ' + gid ' . som(GID_NARXI);

json_javob(['ok' => true, 'joy' => $joy['nomi'], 'narx' => $narx, 'matn' => som($narx), 'tafsilot' => $tafsilot]);
