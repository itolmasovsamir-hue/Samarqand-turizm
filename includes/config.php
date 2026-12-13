<?php
/**
 * Samarqand turizm veb tizimi - sozlamalar fayli.
 *
 * Lokal kompyuterda tizim SQLite bilan ishlaydi (hech narsa o'rnatish shart emas).
 * Hostingda (InfinityFree) MySQL ishlatiladi: config.local.php faylida
 * haqiqiy ma'lumotlar yoziladi (bu fayl GitHub'ga yuklanmaydi).
 */

// Haqiqiy parollar shu faylda saqlanadi (GitHub'ga yuklanmaydi, .gitignore)
if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

defined('DB_DRIVER') || define('DB_DRIVER', getenv('DB_DRIVER') ?: 'sqlite'); // 'mysql' yoki 'sqlite'
defined('DB_HOST')   || define('DB_HOST', 'localhost');
defined('DB_NAME')   || define('DB_NAME', 'samarqand_turizm');
defined('DB_USER')   || define('DB_USER', 'root');
defined('DB_PASS')   || define('DB_PASS', '');
defined('SQLITE_PATH') || define('SQLITE_PATH', dirname(__DIR__) . '/data/samarqand.sqlite');

define('SAYT_NOMI', 'Samarqand turizm');
define('GID_NARXI', 150000);          // gid xizmati narxi (so'm)
define('GURUH_CHEGIRMA', 10);         // 6 va undan ko'p kishiga chegirma (%)
define('ESLAB_QOLISH_KUN', 30);       // "Meni eslab qol" kukisi muddati (kun)

date_default_timezone_set('Asia/Tashkent');
