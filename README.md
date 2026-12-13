# Samarqand turizm — Dinamik va interaktiv veb tizim (3-mustaqil ish)

**Talaba:** Itolmasov Samir (ATT 304-guruh, SamDU)  
**Onlayn sayt:** https://samarqand-turizm.onrender.com  
**Texnologiyalar:** PHP 8+, PDO (MySQL / SQLite), HTML5, CSS3, JavaScript (ES6), AJAX (Fetch API)

## Amalga oshirilgan talablar
1. **Formadan ma'lumotlarni qabul qilish:** Buyurtma (`aloqa.php`), ro'yxatdan o'tish (`register.php`), kirish (`login.php`), sharh, obuna va admin formalari.
2. **SQL Injection va XSS himoyasi:** PDO prepared statements (`ATTR_EMULATE_PREPARES => false`), `htmlspecialchars()` (`e()`), `strip_tags()`, CSRF token, `HttpOnly` va `SameSite=Lax` sessiya kukilari.
3. **Validatsiya:** Server va mijoz tomonda ism, email, telefon (`+998...`), sana, son va parol tekshiruvi.
4. **Sessiya va kukilar:** Ro'yxatdan o'tish, login/parol (`password_hash`/`password_verify`), `SAMARQAND_SID` sessiyasi va 30 kunlik «Meni eslab qol» kukisi (`profil.php`, `logout.php`).
5. **Admin panel:** `/admin/` bo'limi (`admin_talab()` avtorizatsiyasi bilan): boshqaruv paneli, buyurtmalar, joylar, foydalanuvchilar, sharhlar.
6. **Bazaga qo'shish (INSERT):** Buyurtma, foydalanuvchi, joy, sharh va obunachi qo'shish.
7. **Turli SQL so'rovlar (SELECT):** `WHERE`, `LIKE`, `ORDER BY`, `JOIN`, `COUNT/SUM/AVG`, `GROUP BY`.
8. **Tahrirlash (UPDATE):** Joy va buyurtmalarni tahrirlash, holat va rollarni yangilash.
9. **O'chirish (DELETE):** Buyurtma, joy, sharh va foydalanuvchilarni o'chirish.
10. **JavaScript interaktivlik (6+ ta):** Tungi rejim (`localStorage`), Galereya Lightbox, taomlar jadvalini saralash/filtrlash, real-vaqt validatsiya va parol kuchi, yulduzcha reyting, statistika sanagichlari, burger menyu.
11. **AJAX asinxron jarayonlar (8 ta):** `api/joylar.php`, `api/like.php`, `api/sharh.php`, `api/obuna.php`, `api/email_tekshir.php`, `api/narx.php`, `api/buyurtma_bekor.php`, `api/admin.php`.

## Demo hisoblar
- **Administrator:** `admin@samarqand.uz` / `Admin123` (`admin/login.php`)
- **Foydalanuvchi:** `samir@example.uz` / `Samir123` (`login.php`)

## InfinityFree (bepul PHP + MySQL hosting) ga joylashtirish
1. [infinityfree.com](https://www.infinityfree.com) da bepul akkaunt va sayt yarating.
2. **MySQL Databases** bo'limida yangi baza yarating (Host, Database Name, Username, Password ni yozib oling).
3. **phpMyAdmin** ni ochib, `sql/database.sql` faylini **Import** qiling.
4. `includes/config.local.example.php` faylini `includes/config.local.php` deb nusxalang va o'z MySQL ma'lumotlaringizni yozing.
5. Barcha fayllarni (bundan mustasno `screenshots/`, `data/`, `.docx`) FTP yoki File Manager orqali `htdocs/` papkasiga yuklang.
   *(Eslatma: InfinityFree'da bitta fayl hajmi 10 MB dan oshmasligi kerak, shuning uchun 18 MB lik `video/video.mp4` ni yuklamasangiz ham sayt muammosiz ishlaydi.)*
