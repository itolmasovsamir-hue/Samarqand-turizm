<?php
/**
 * Buyurtma formasini qabul qilish, tozalash va validatsiya qilish (umumiy funksiya).
 * aloqa.php, buyurtma_tahrir.php va admin/buyurtma_tahrir.php da ishlatiladi.
 */
require_once __DIR__ . '/functions.php';

/**
 * @return array [$xatolar, $toza] - $xatolar: maydon => xabar, $toza: bazaga yoziladigan qiymatlar
 */
function buyurtma_tekshir(array $kirish): array
{
    // 1) Qabul qilish va tozalash
    $toza = [
        'ism'     => tozala($kirish['ism'] ?? ''),
        'email'   => mb_strtolower(tozala($kirish['email'] ?? '')),
        'telefon' => telefon_format(tozala($kirish['telefon'] ?? '')),
        'joy_id'  => tozala($kirish['joy_id'] ?? ''),
        'sana'    => tozala($kirish['sana'] ?? ''),
        'odamlar' => tozala($kirish['odamlar'] ?? '1'),
        'tur'     => tozala($kirish['tur'] ?? 'yakka'),
        'gid'     => !empty($kirish['gid']) ? 1 : 0,
        'xabar'   => mb_substr(tozala($kirish['xabar'] ?? ''), 0, 1000),
    ];

    // 2) Validatsiya
    $x = [];
    if ($m = v_ism($toza['ism'])) $x['ism'] = $m;
    if ($m = v_email($toza['email'])) $x['email'] = $m;
    if ($m = v_telefon($toza['telefon'])) $x['telefon'] = $m;
    if ($m = v_sana($toza['sana'])) $x['sana'] = $m;
    if ($m = v_son($toza['odamlar'], 1, 50, 'Odamlar soni')) $x['odamlar'] = $m;
    if (!in_array($toza['tur'], ['yakka', 'guruh'], true)) $x['tur'] = "Qatnashchilar turi noto'g'ri.";
    if (mb_strlen($toza['xabar']) > 500) $x['xabar'] = "Xabar 500 belgidan oshmasligi kerak.";

    $joy = null;
    if (filter_var($toza['joy_id'], FILTER_VALIDATE_INT)) {
        $st = db()->prepare('SELECT id, narx FROM joylar WHERE id = ?');
        $st->execute([(int)$toza['joy_id']]);
        $joy = $st->fetch();
    }
    if (!$joy) $x['joy_id'] = 'Joyni tanlang.';
    if (!isset($x['odamlar']) && $toza['tur'] === 'guruh' && (int)$toza['odamlar'] < 2) {
        $x['odamlar'] = "Guruh uchun kamida 2 kishi bo'lishi kerak.";
    }

    if (!$x) {
        $toza['joy_id']  = (int)$joy['id'];
        $toza['odamlar'] = (int)$toza['odamlar'];
        $toza['narx']    = narx_hisobla((int)$joy['narx'], $toza['odamlar'], (bool)$toza['gid']);
    }
    return [$x, $toza];
}

/** Forma maydoni ostida xatoni chiqarish */
function xato(array $xatolar, string $maydon): string
{
    return isset($xatolar[$maydon]) ? '<small class="xato-matn">' . e($xatolar[$maydon]) . '</small>' : '';
}
