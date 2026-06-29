<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // إذا كان الطلب يتوقع JSON (Ajax) أرجع JSON، وإلا أظهر صفحة خطأ
    $isAjax = (
        isset($_SERVER['HTTP_X_REQUESTED_WITH']) ||
        (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
        basename($_SERVER['SCRIPT_NAME']) === 'submit_register.php' ||
        basename($_SERVER['SCRIPT_NAME']) === 'update_handler.php'
    );

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'خطأ في الاتصال بقاعدة البيانات. تأكد من تثبيت قاعدة البيانات أولاً.',
            'detail'  => $e->getMessage()
        ]);
    } else {
        http_response_code(500);
        echo '<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8">
        <title>خطأ في قاعدة البيانات</title>
        <style>body{font-family:Tajawal,Arial,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#f4f7fb;}
        .box{background:#fff;border-radius:16px;padding:40px;text-align:center;max-width:500px;box-shadow:0 8px 30px rgba(0,0,0,.12);}
        h2{color:#c96b8a;} code{background:#f4f7fb;padding:4px 10px;border-radius:6px;font-size:.85rem;direction:ltr;display:block;margin:10px 0;}
        </style></head><body><div class="box">
        <h2>⚠️ خطأ في قاعدة البيانات</h2>
        <p>تأكد من تنفيذ الخطوات التالية:</p>
        <p>١. افتح <strong>phpMyAdmin</strong></p>
        <p>٢. أنشئ قاعدة بيانات باسم: <code>noor_alhayat</code></p>
        <p>٣. استورد ملف: <code>database.sql</code></p>
        <p>٤. تحقق من إعدادات <code>includes/config.php</code></p>
        <hr style="margin:20px 0;border-color:#eee;">
        <small style="color:#999;">' . htmlspecialchars($e->getMessage()) . '</small>
        </div></body></html>';
    }
    exit;
}
