-- Samarqand turizm veb tizimi — MySQL ma'lumotlar bazasi sxemasi
-- InfinityFree / phpMyAdmin orqali import qilish uchun tayyor fayl.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS sharhlar;
DROP TABLE IF EXISTS buyurtmalar;
DROP TABLE IF EXISTS obunachilar;
DROP TABLE IF EXISTS joylar;
DROP TABLE IF EXISTS foydalanuvchilar;

CREATE TABLE foydalanuvchilar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ism VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  telefon VARCHAR(20) DEFAULT NULL,
  parol_hash VARCHAR(255) NOT NULL,
  rol VARCHAR(10) NOT NULL DEFAULT 'user',
  eslab_token VARCHAR(64) DEFAULT NULL,
  yaratilgan DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE joylar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomi VARCHAR(100) NOT NULL,
  tavsif TEXT NOT NULL,
  kategoriya VARCHAR(20) NOT NULL,
  rasm VARCHAR(100) NOT NULL,
  ish_vaqti VARCHAR(30) NOT NULL,
  narx INT NOT NULL DEFAULT 0,
  layklar INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE buyurtmalar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  foydalanuvchi_id INT DEFAULT NULL,
  joy_id INT NOT NULL,
  ism VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL,
  telefon VARCHAR(20) NOT NULL,
  sana DATE NOT NULL,
  odamlar INT NOT NULL DEFAULT 1,
  tur VARCHAR(10) NOT NULL DEFAULT 'yakka',
  gid TINYINT(1) NOT NULL DEFAULT 0,
  xabar TEXT,
  narx INT NOT NULL DEFAULT 0,
  holat VARCHAR(20) NOT NULL DEFAULT 'yangi',
  yaratilgan DATETIME NOT NULL,
  FOREIGN KEY (joy_id) REFERENCES joylar(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE sharhlar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  joy_id INT NOT NULL,
  foydalanuvchi_id INT NOT NULL,
  matn TEXT NOT NULL,
  baho TINYINT NOT NULL DEFAULT 5,
  yaratilgan DATETIME NOT NULL,
  FOREIGN KEY (joy_id) REFERENCES joylar(id) ON DELETE CASCADE,
  FOREIGN KEY (foydalanuvchi_id) REFERENCES foydalanuvchilar(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE obunachilar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(120) NOT NULL UNIQUE,
  yaratilgan DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- Boshlang'ich ma'lumotlar
-- Parollar: admin@samarqand.uz -> Admin123 | samir@example.uz -> Samir123
INSERT INTO foydalanuvchilar (ism, email, telefon, parol_hash, rol, yaratilgan) VALUES
('Administrator', 'admin@samarqand.uz', '+998901234567', '$2y$10$G.s8Ihxao2lc7SRQmx/gU.RtFLtGQxbFO54IjUhnTbu2F6jRfckVK', 'admin', NOW()),
('Samir Itolmasov', 'samir@example.uz', '+998931112233', '$2y$10$6jTR7UhFKyEK0EfPvtbg2u0vGQxWtkywjvCRar2sBLZkKMMxiouwO', 'user', NOW());

INSERT INTO joylar (nomi, tavsif, kategoriya, rasm, ish_vaqti, narx, layklar) VALUES
('Registon maydoni', 'Ulug''bek, Sherdor va Tillakori madrasalaridan iborat shahar yuragi.', 'tarixiy', 'registon.jpg', '08:00 - 20:00', 50000, 24),
('Gur-Amir maqbarasi', 'Amir Temur va uning avlodlari qabri joylashgan maqbara.', 'tarixiy', 'gur-amir.jpg', '08:00 - 19:00', 30000, 18),
('Shohi Zinda', 'Ko''k koshinli maqbaralar ko''chasi.', 'tarixiy', 'shohi-zinda.jpg', '08:00 - 19:00', 30000, 15),
('Bibi-Xonim masjidi', 'Temur davrining eng katta masjidi.', 'tarixiy', 'bibi-xonim.jpg', '08:00 - 19:00', 30000, 11),
('Ulug''bek rasadxonasi', 'XV asrda Mirzo Ulug''bek qurdirgan o''rta asr astronomiya markazi.', 'ilmiy', 'rasadxona.jpg', '09:00 - 18:00', 25000, 9),
('Siyob bozori', 'Shirinliklar, quruq mevalar va ziravorlar bozori.', 'bozor', 'siyob.jpg', '06:00 - 18:00', 0, 13);

INSERT INTO buyurtmalar (foydalanuvchi_id, joy_id, ism, email, telefon, sana, odamlar, tur, gid, xabar, narx, holat, yaratilgan) VALUES
(2, 1, 'Samir Itolmasov', 'samir@example.uz', '+998931112233', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 2, 'yakka', 1, 'Kechki yoritish shousini ham ko''rmoqchimiz.', 250000, 'tasdiqlangan', NOW()),
(NULL, 2, 'Dilnoza Karimova', 'dilnoza@example.uz', '+998977654321', DATE_ADD(CURDATE(), INTERVAL 9 DAY), 6, 'guruh', 0, 'Talabalar guruhi.', 162000, 'yangi', NOW()),
(NULL, 5, 'Aziz Rahimov', 'aziz@example.uz', '+998915556677', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 1, 'yakka', 1, '', 175000, 'yangi', NOW());

INSERT INTO sharhlar (joy_id, foydalanuvchi_id, matn, baho, yaratilgan) VALUES
(1, 2, 'Kechqurun Registon juda chiroyli yoritiladi, albatta boring!', 5, NOW()),
(2, 2, 'Gumbazning ichki bezaklari hayratlanarli.', 5, NOW());

INSERT INTO obunachilar (email, yaratilgan) VALUES ('mehmon@example.uz', NOW());
