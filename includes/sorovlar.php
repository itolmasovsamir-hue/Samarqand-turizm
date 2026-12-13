<?php
/**
 * Ma'lumotlar bazasidan turli so'rovlar bilan ma'lumot chiqarish funksiyalari.
 * Barcha so'rovlar tayyorlangan (prepared) so'rovlar orqali bajariladi.
 */
require_once __DIR__ . '/functions.php';

/** Joylarni qidirish (LIKE), kategoriya bo'yicha filtrlash (WHERE) va saralash (ORDER BY) */
function joylar_qidir(string $q = '', string $kategoriya = '', string $saralash = 'mashhur'): array
{
    $sql = 'SELECT j.*, (SELECT COUNT(*) FROM sharhlar s WHERE s.joy_id = j.id) AS sharh_soni,
                   (SELECT AVG(baho) FROM sharhlar s WHERE s.joy_id = j.id) AS ortacha_baho
            FROM joylar j WHERE 1=1';
    $p = [];
    if ($q !== '') {
        $sql .= ' AND (j.nomi LIKE ? OR j.tavsif LIKE ?)';
        $p[] = '%' . $q . '%';
        $p[] = '%' . $q . '%';
    }
    if ($kategoriya !== '' && isset(KATEGORIYALAR[$kategoriya])) {
        $sql .= ' AND j.kategoriya = ?';
        $p[] = $kategoriya;
    }
    // Saralash ustuni oq ro'yxatdan olinadi (SQL injection bo'lmasligi uchun)
    $tartib = [
        'mashhur'  => 'j.layklar DESC',
        'arzon'    => 'j.narx ASC',
        'qimmat'   => 'j.narx DESC',
        'nomi'     => 'j.nomi ASC',
    ][$saralash] ?? 'j.layklar DESC';
    $sql .= " ORDER BY $tartib, j.id ASC";
    $st = db()->prepare($sql);
    $st->execute($p);
    return $st->fetchAll();
}

/** Bitta joy (WHERE id = ?) */
function joy_ol(int $id): ?array
{
    $st = db()->prepare('SELECT * FROM joylar WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

/** Joy sharhlari: JOIN orqali foydalanuvchi ismi bilan */
function sharhlar_ol(int $joyId): array
{
    $st = db()->prepare('SELECT s.id, s.matn, s.baho, s.yaratilgan, f.ism
                         FROM sharhlar s JOIN foydalanuvchilar f ON f.id = s.foydalanuvchi_id
                         WHERE s.joy_id = ? ORDER BY s.id DESC');
    $st->execute([$joyId]);
    return $st->fetchAll();
}

/** Foydalanuvchining buyurtmalari (JOIN) */
function foydalanuvchi_buyurtmalari(int $uid): array
{
    $st = db()->prepare('SELECT b.*, j.nomi AS joy_nomi FROM buyurtmalar b
                         JOIN joylar j ON j.id = b.joy_id
                         WHERE b.foydalanuvchi_id = ? ORDER BY b.sana ASC');
    $st->execute([$uid]);
    return $st->fetchAll();
}

/** Admin uchun buyurtmalar: holat bo'yicha filtr, qidiruv, saralash */
function buyurtmalar_admin(string $holat = '', string $q = '', string $saralash = 'yangi'): array
{
    $sql = 'SELECT b.*, j.nomi AS joy_nomi FROM buyurtmalar b JOIN joylar j ON j.id = b.joy_id WHERE 1=1';
    $p = [];
    if (in_array($holat, HOLATLAR, true)) {
        $sql .= ' AND b.holat = ?';
        $p[] = $holat;
    }
    if ($q !== '') {
        $sql .= ' AND (b.ism LIKE ? OR b.email LIKE ? OR b.telefon LIKE ?)';
        array_push($p, "%$q%", "%$q%", "%$q%");
    }
    $tartib = ['yangi' => 'b.id DESC', 'sana' => 'b.sana ASC', 'narx' => 'b.narx DESC'][$saralash] ?? 'b.id DESC';
    $st = db()->prepare("$sql ORDER BY $tartib");
    $st->execute($p);
    return $st->fetchAll();
}

/** Statistika: GROUP BY bilan joylar kesimida buyurtmalar va daromad */
function joylar_statistikasi(): array
{
    return db()->query("SELECT j.nomi, COUNT(b.id) AS soni, COALESCE(SUM(b.odamlar),0) AS odamlar,
                               COALESCE(SUM(b.narx),0) AS daromad
                        FROM joylar j LEFT JOIN buyurtmalar b ON b.joy_id = j.id AND b.holat <> 'bekor'
                        GROUP BY j.id, j.nomi ORDER BY soni DESC, j.nomi")->fetchAll();
}

function umumiy_statistika(): array
{
    $pdo = db();
    return [
        'foydalanuvchilar' => (int)$pdo->query('SELECT COUNT(*) FROM foydalanuvchilar')->fetchColumn(),
        'buyurtmalar'      => (int)$pdo->query('SELECT COUNT(*) FROM buyurtmalar')->fetchColumn(),
        'yangi'            => (int)$pdo->query("SELECT COUNT(*) FROM buyurtmalar WHERE holat = 'yangi'")->fetchColumn(),
        'daromad'          => (int)$pdo->query("SELECT COALESCE(SUM(narx),0) FROM buyurtmalar WHERE holat IN ('tasdiqlangan','yakunlangan')")->fetchColumn(),
        'sharhlar'         => (int)$pdo->query('SELECT COUNT(*) FROM sharhlar')->fetchColumn(),
        'obunachilar'      => (int)$pdo->query('SELECT COUNT(*) FROM obunachilar')->fetchColumn(),
    ];
}

/** Joy kartasi HTML (server tomonda ham, AJAX javobida ham bir xil ko'rinish) */
function joy_kartasi(array $j, string $root = ''): string
{
    $baho = $j['ortacha_baho'] !== null ? number_format((float)$j['ortacha_baho'], 1) : '—';
    $narx = (int)$j['narx'] > 0 ? som((int)$j['narx']) : 'Bepul';
    return '<article class="karta" id="joy-' . (int)$j['id'] . '">'
        . '<a href="' . $root . 'joy.php?id=' . (int)$j['id'] . '"><img src="' . $root . 'images/' . e($j['rasm']) . '" alt="' . e($j['nomi']) . '" loading="lazy" /></a>'
        . '<div><span class="belgi">' . e(KATEGORIYALAR[$j['kategoriya']] ?? $j['kategoriya']) . '</span>'
        . '<h3>' . e($j['nomi']) . '</h3><p>' . e($j['tavsif']) . '</p>'
        . '<p class="karta-info">🕑 ' . e($j['ish_vaqti']) . ' · 🎟 ' . e($narx) . ' · ⭐ ' . e($baho) . ' (' . (int)$j['sharh_soni'] . ')</p>'
        . '<div class="karta-amal"><button type="button" class="layk-tugma" data-id="' . (int)$j['id'] . '">❤ <span>' . (int)$j['layklar'] . '</span></button>'
        . '<a class="batafsil" href="' . $root . 'joy.php?id=' . (int)$j['id'] . '">Batafsil →</a></div></div></article>';
}
