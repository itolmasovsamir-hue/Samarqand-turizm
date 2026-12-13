<?php
/**
 * Umumiy funksiyalar: sessiya, xavfsizlik (XSS, CSRF), validatsiya, autentifikatsiya.
 */
require_once __DIR__ . '/db.php';

/* ===================== SESSIYA ===================== */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,      // JavaScript kukini o'qiy olmaydi (XSS'dan himoya)
        'samesite' => 'Lax',     // CSRF xavfini kamaytiradi
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                      || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
    ]);
    session_name('SAMARQAND_SID');
    session_start();
}

/* ===================== XSS HIMOYASI ===================== */
/** Chiqarishdan oldin har qanday matnni HTML-xavfsiz holatga keltiradi */
function e($qiymat): string
{
    return htmlspecialchars((string)$qiymat, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Formadan kelgan matnni tozalash: bo'sh joylar, HTML teglar va boshqaruv belgilarini olib tashlash */
function tozala($qiymat): string
{
    $qiymat = is_string($qiymat) ? $qiymat : '';
    $qiymat = strip_tags($qiymat);
    $qiymat = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $qiymat);
    return trim($qiymat);
}

/** POST/GET dan tozalangan qiymat olish */
function post(string $kalit): string
{
    return tozala($_POST[$kalit] ?? '');
}
function get(string $kalit): string
{
    return tozala($_GET[$kalit] ?? '');
}

/* ===================== CSRF HIMOYASI ===================== */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_input(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_tekshir(): bool
{
    $token = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($token) && hash_equals(csrf_token(), $token);
}

/* ===================== VALIDATSIYA ===================== */
function v_ism(string $s): ?string
{
    if ($s === '') return 'Ism kiritilishi shart.';
    if (mb_strlen($s) < 2 || mb_strlen($s) > 60) return "Ism 2 dan 60 tagacha belgidan iborat bo'lishi kerak.";
    if (!preg_match("/^[\p{L}\s'`ʻʼ\-]+$/u", $s)) return "Ismda faqat harflar, bo'sh joy va apostrof bo'lishi mumkin.";
    return null;
}
function v_email(string $s): ?string
{
    if ($s === '') return 'Elektron pochta kiritilishi shart.';
    if (mb_strlen($s) > 120 || !filter_var($s, FILTER_VALIDATE_EMAIL)) return "Elektron pochta noto'g'ri formatda.";
    return null;
}
function v_telefon(string $s): ?string
{
    $t = preg_replace('/[\s\-()]/', '', $s);
    if ($t === '') return 'Telefon raqami kiritilishi shart.';
    if (!preg_match('/^\+998\d{9}$/', $t)) return "Telefon +998 XX XXX XX XX formatida bo'lishi kerak.";
    return null;
}
function telefon_format(string $s): string
{
    return preg_replace('/[\s\-()]/', '', $s);
}
function v_parol(string $s): ?string
{
    if (strlen($s) < 8) return "Parol kamida 8 ta belgidan iborat bo'lishi kerak.";
    if (!preg_match('/[A-Za-z]/', $s) || !preg_match('/\d/', $s)) return "Parolda kamida bitta harf va bitta raqam bo'lishi kerak.";
    return null;
}
function v_sana(string $s): ?string
{
    $d = DateTime::createFromFormat('Y-m-d', $s);
    if (!$d || $d->format('Y-m-d') !== $s) return "Sana noto'g'ri kiritilgan.";
    $bugun = new DateTime('today');
    if ($d < $bugun) return "O'tib ketgan sanani tanlab bo'lmaydi.";
    if ($d > (clone $bugun)->modify('+1 year')) return "Sana bir yildan uzoq bo'lmasligi kerak.";
    return null;
}
function v_son($s, int $min, int $max, string $nomi): ?string
{
    if (filter_var($s, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]) === false) {
        return "$nomi $min dan $max gacha butun son bo'lishi kerak.";
    }
    return null;
}

/* ===================== NARX HISOBLASH ===================== */
function narx_hisobla(int $joyNarx, int $odamlar, bool $gid): int
{
    $jami = $joyNarx * $odamlar;
    if ($odamlar >= 6) {
        $jami = (int)round($jami * (100 - GURUH_CHEGIRMA) / 100);
    }
    if ($gid) {
        $jami += GID_NARXI;
    }
    return $jami;
}
function som(int $n): string
{
    return number_format($n, 0, '.', ' ') . " so'm";
}

/* ===================== AUTENTIFIKATSIYA ===================== */
function joriy_foydalanuvchi(): ?array
{
    static $user = false;
    if ($user !== false) return $user;
    $user = null;
    if (!empty($_SESSION['user_id'])) {
        $st = db()->prepare('SELECT id, ism, email, telefon, rol, yaratilgan FROM foydalanuvchilar WHERE id = ?');
        $st->execute([$_SESSION['user_id']]);
        $user = $st->fetch() ?: null;
    } elseif (!empty($_COOKIE['eslab'])) {
        // "Meni eslab qol" kukisi orqali avtomatik kirish
        $qism = explode(':', $_COOKIE['eslab'], 2);
        if (count($qism) === 2 && ctype_digit($qism[0])) {
            $st = db()->prepare('SELECT id, ism, email, telefon, rol, yaratilgan, eslab_token FROM foydalanuvchilar WHERE id = ?');
            $st->execute([(int)$qism[0]]);
            $u = $st->fetch();
            if ($u && $u['eslab_token'] && hash_equals($u['eslab_token'], hash('sha256', $qism[1]))) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$u['id'];
                unset($u['eslab_token']);
                $user = $u;
            } else {
                setcookie('eslab', '', time() - 3600, '/');
            }
        }
    }
    return $user;
}

function kirish_qil(array $u, bool $eslab = false): void
{
    session_regenerate_id(true); // sessiya fiksatsiyasi hujumidan himoya
    $_SESSION['user_id'] = (int)$u['id'];
    $_SESSION['kirgan_vaqt'] = date('Y-m-d H:i:s');
    if ($eslab) {
        $token = bin2hex(random_bytes(32));
        db()->prepare('UPDATE foydalanuvchilar SET eslab_token = ? WHERE id = ?')
            ->execute([hash('sha256', $token), $u['id']]);
        setcookie('eslab', $u['id'] . ':' . $token, [
            'expires'  => time() + 86400 * ESLAB_QOLISH_KUN,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

function chiqish_qil(): void
{
    if (!empty($_SESSION['user_id'])) {
        db()->prepare('UPDATE foydalanuvchilar SET eslab_token = NULL WHERE id = ?')->execute([$_SESSION['user_id']]);
    }
    setcookie('eslab', '', time() - 3600, '/');
    $_SESSION = [];
    session_destroy();
}

function admin_mi(): bool
{
    $u = joriy_foydalanuvchi();
    return $u && $u['rol'] === 'admin';
}

function login_talab(string $root = ''): array
{
    $u = joriy_foydalanuvchi();
    if (!$u) {
        flash('Bu sahifani ko\'rish uchun tizimga kiring.', 'xato');
        header('Location: ' . $root . 'login.php?qaytish=' . urlencode(basename($_SERVER['REQUEST_URI'] ?? '')));
        exit;
    }
    return $u;
}

function admin_talab(): array
{
    $u = joriy_foydalanuvchi();
    if (!$u || $u['rol'] !== 'admin') {
        flash('Admin paneliga kirish uchun administrator sifatida avtorizatsiyadan o\'ting.', 'xato');
        header('Location: login.php');
        exit;
    }
    return $u;
}

/* ===================== YORDAMCHI ===================== */
function flash(?string $xabar = null, string $tur = 'ok')
{
    if ($xabar !== null) {
        $_SESSION['flash'][] = ['xabar' => $xabar, 'tur' => $tur];
        return null;
    }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function json_javob(array $data, int $kod = 200): void
{
    http_response_code($kod);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function yonaltir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function joylar_royxati(): array
{
    return db()->query('SELECT id, nomi, narx FROM joylar ORDER BY nomi')->fetchAll();
}

function holat_nomi(string $h): string
{
    return [
        'yangi' => 'Yangi',
        'tasdiqlangan' => 'Tasdiqlangan',
        'bekor' => 'Bekor qilingan',
        'yakunlangan' => 'Yakunlangan',
    ][$h] ?? $h;
}
const HOLATLAR = ['yangi', 'tasdiqlangan', 'bekor', 'yakunlangan'];
const KATEGORIYALAR = ['tarixiy' => 'Tarixiy obidalar', 'ilmiy' => 'Ilmiy-madaniy', 'bozor' => 'Bozor va savdo'];

// Xavfsizlik sarlavhalari
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
