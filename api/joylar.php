<?php
/** AJAX #1: Joylarni qidirish, filtrlash va saralash (GET) -> JSON */
require_once dirname(__DIR__) . '/includes/sorovlar.php';

$q   = mb_substr(get('q'), 0, 60);
$kat = get('kategoriya');
$sar = get('saralash') ?: 'mashhur';
$joylar = joylar_qidir($q, $kat, $sar);

json_javob([
    'ok'    => true,
    'soni'  => count($joylar),
    'html'  => implode('', array_map(fn($j) => joy_kartasi($j), $joylar)),
]);
