<?php
// =============================================
// إعدادات قاعدة البيانات
// =============================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'noor_alhayat');
define('DB_USER', 'root');
define('DB_PASS', '');

// إعدادات لوحة التحكم
define('ADMIN_USER', 'admin');
define('ADMIN_PASS_PLAIN', 'NoorAdmin@2026'); // غيّرها بعد التثبيت

// إعدادات عامة
define('SITE_NAME', 'جمعية نور الحياة');
define('SITE_NAME_EN', 'Hayat Nuru Dernegi');
define('SITE_PHONE', '+90 545 676 89 91');
define('SITE_EMAIL', 'info@alnoororg.org');
define('SITE_FACEBOOK', 'https://www.facebook.com/Hayatnurudernegi');
define('SITE_ADDRESS', 'Hürriyet Mah. Dumlupınar Cad. No:6 Kat:6, Bahçelievler, Istanbul, Turkey');

define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('MAX_FILE_SIZE', 3 * 1024 * 1024);

// تشغيل الجلسة مرة واحدة فقط
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إخفاء الأخطاء عن المستخدم النهائي
ini_set('display_errors', 0);
error_reporting(E_ALL);
date_default_timezone_set('Asia/Gaza');
