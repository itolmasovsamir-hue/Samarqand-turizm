<?php
/**
 * Ma'lumotlar bazasiga ulanish (PDO) va jadvallarni yaratish.
 * PDO + tayyorlangan so'rovlar (prepared statements) SQL injection'dan himoya qiladi.
 */
require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // haqiqiy prepared statement
    ];
    if (DB_DRIVER === 'sqlite') {
        $yangi = !file_exists(SQLITE_PATH);
        if (!is_dir(dirname(SQLITE_PATH))) {
            mkdir(dirname(SQLITE_PATH), 0775, true);
        }
        $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, $opts);
        $pdo->exec('PRAGMA foreign_keys = ON');
        if ($yangi) {
            bazani_yaratish($pdo);
        }
    } else {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
        try {
            $pdo->query('SELECT 1 FROM joylar LIMIT 1');
        } catch (PDOException $e) {
            bazani_yaratish($pdo, 'mysql');
        }
    }
    return $pdo;
}

/** Jadvallar tuzilmasi (MySQL va SQLite uchun) */
function jadvallar_sql(string $driver): array
{
    $id  = $driver === 'mysql' ? 'INT AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $end = $driver === 'mysql' ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
    return [
        "CREATE TABLE IF NOT EXISTS foydalanuvchilar (
            id $id,
            ism VARCHAR(60) NOT NULL,
            email VARCHAR(120) NOT NULL UNIQUE,
            telefon VARCHAR(20) DEFAULT NULL,
            parol_hash VARCHAR(255) NOT NULL,
            rol VARCHAR(10) NOT NULL DEFAULT 'user',
            eslab_token VARCHAR(64) DEFAULT NULL,
            yaratilgan DATETIME NOT NULL
        )$end",
        "CREATE TABLE IF NOT EXISTS joylar (
            id $id,
            nomi VARCHAR(100) NOT NULL,
            tavsif TEXT NOT NULL,
            kategoriya VARCHAR(20) NOT NULL,
            rasm VARCHAR(100) NOT NULL,
            ish_vaqti VARCHAR(30) NOT NULL,
            narx INT NOT NULL DEFAULT 0,
            layklar INT NOT NULL DEFAULT 0
        )$end",
        "CREATE TABLE IF NOT EXISTS buyurtmalar (
            id $id,
            foydalanuvchi_id INT DEFAULT NULL,
            joy_id INT NOT NULL,
            ism VARCHAR(60) NOT NULL,
            email VARCHAR(120) NOT NULL,
            telefon VARCHAR(20) NOT NULL,
            sana DATE NOT NULL,
            odamlar INT NOT NULL DEFAULT 1,
            tur VARCHAR(10) NOT NULL DEFAULT 'yakka',
            gid INT NOT NULL DEFAULT 0,
            xabar TEXT,
            narx INT NOT NULL DEFAULT 0,
            holat VARCHAR(20) NOT NULL DEFAULT 'yangi',
            yaratilgan DATETIME NOT NULL,
            FOREIGN KEY (joy_id) REFERENCES joylar(id) ON DELETE CASCADE
        )$end",
        "CREATE TABLE IF NOT EXISTS sharhlar (
            id $id,
            joy_id INT NOT NULL,
            foydalanuvchi_id INT NOT NULL,
            matn TEXT NOT NULL,
            baho INT NOT NULL DEFAULT 5,
            yaratilgan DATETIME NOT NULL,
            FOREIGN KEY (joy_id) REFERENCES joylar(id) ON DELETE CASCADE,
            FOREIGN KEY (foydalanuvchi_id) REFERENCES foydalanuvchilar(id) ON DELETE CASCADE
        )$end",
        "CREATE TABLE IF NOT EXISTS obunachilar (
            id $id,
            email VARCHAR(120) NOT NULL UNIQUE,
            yaratilgan DATETIME NOT NULL
        )$end",
    ];
}

/** Jadvallarni yaratish va boshlang'ich ma'lumotlarni qo'shish */
function bazani_yaratish(PDO $pdo, string $driver = DB_DRIVER): void
{
    foreach (jadvallar_sql($driver) as $sql) {
        $pdo->exec($sql);
    }
    if ((int)$pdo->query('SELECT COUNT(*) FROM foydalanuvchilar')->fetchColumn() > 0) {
        return; // allaqachon to'ldirilgan
    }
    $hozir = date('Y-m-d H:i:s');
    $u = $pdo->prepare('INSERT INTO foydalanuvchilar (ism, email, telefon, parol_hash, rol, yaratilgan) VALUES (?,?,?,?,?,?)');
    $u->execute(['Administrator', 'admin@samarqand.uz', '+998901234567', password_hash('Admin123', PASSWORD_DEFAULT), 'admin', $hozir]);
    $u->execute(['Samir Itolmasov', 'samir@example.uz', '+998931112233', password_hash('Samir123', PASSWORD_DEFAULT), 'user', $hozir]);

    $j = $pdo->prepare('INSERT INTO joylar (nomi, tavsif, kategoriya, rasm, ish_vaqti, narx, layklar) VALUES (?,?,?,?,?,?,?)');
    $joylar = [
        ['Registon maydoni', "Ulug'bek, Sherdor va Tillakori madrasalaridan iborat shahar yuragi.", 'tarixiy', 'registon.jpg', '08:00 - 20:00', 50000, 24],
        ['Gur-Amir maqbarasi', 'Amir Temur va uning avlodlari qabri joylashgan maqbara.', 'tarixiy', 'gur-amir.jpg', '08:00 - 19:00', 30000, 18],
        ['Shohi Zinda', "Ko'k koshinli maqbaralar ko'chasi.", 'tarixiy', 'shohi-zinda.jpg', '08:00 - 19:00', 30000, 15],
        ['Bibi-Xonim masjidi', 'Temur davrining eng katta masjidi.', 'tarixiy', 'bibi-xonim.jpg', '08:00 - 19:00', 30000, 11],
        ["Ulug'bek rasadxonasi", "XV asrda Mirzo Ulug'bek qurdirgan o'rta asr astronomiya markazi.", 'ilmiy', 'rasadxona.jpg', '09:00 - 18:00', 25000, 9],
        ['Siyob bozori', 'Shirinliklar, quruq mevalar va ziravorlar bozori.', 'bozor', 'siyob.jpg', '06:00 - 18:00', 0, 13],
    ];
    foreach ($joylar as $r) {
        $j->execute($r);
    }

    $b = $pdo->prepare('INSERT INTO buyurtmalar (foydalanuvchi_id, joy_id, ism, email, telefon, sana, odamlar, tur, gid, xabar, narx, holat, yaratilgan) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
    $b->execute([2, 1, 'Samir Itolmasov', 'samir@example.uz', '+998931112233', date('Y-m-d', strtotime('+5 day')), 2, 'yakka', 1, 'Kechki yoritish shousini ham ko\'rmoqchimiz.', 250000, 'tasdiqlangan', $hozir]);
    $b->execute([null, 2, 'Dilnoza Karimova', 'dilnoza@example.uz', '+998977654321', date('Y-m-d', strtotime('+9 day')), 6, 'guruh', 0, 'Talabalar guruhi.', 162000, 'yangi', $hozir]);
    $b->execute([null, 5, 'Aziz Rahimov', 'aziz@example.uz', '+998915556677', date('Y-m-d', strtotime('+3 day')), 1, 'yakka', 1, '', 175000, 'yangi', $hozir]);

    $s = $pdo->prepare('INSERT INTO sharhlar (joy_id, foydalanuvchi_id, matn, baho, yaratilgan) VALUES (?,?,?,?,?)');
    $s->execute([1, 2, 'Kechqurun Registon juda chiroyli yoritiladi, albatta boring!', 5, $hozir]);
    $s->execute([2, 2, "Gumbazning ichki bezaklari hayratlanarli.", 5, $hozir]);

    $pdo->prepare('INSERT INTO obunachilar (email, yaratilgan) VALUES (?,?)')->execute(['mehmon@example.uz', $hozir]);
}
