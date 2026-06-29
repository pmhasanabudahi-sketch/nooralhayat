<?php
require_once '../includes/config.php';
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header('Location: dashboard.php');
    exit;
}
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');
    if ($u === ADMIN_USER && $p === ADMIN_PASS_PLAIN) {
        $_SESSION['admin'] = true;
        header('Location: dashboard.php');
        exit;
    }
    $err = 'اسم المستخدم أو كلمة المرور غير صحيحة';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة التحكم — <?= SITE_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { font-family:'Tajawal',sans-serif; background:linear-gradient(135deg,#1a4a72,#2a6496,#3a9d8f); min-height:100vh; display:flex; align-items:center; justify-content:center; }
.login-card { background:#fff; border-radius:20px; padding:48px 40px; width:100%; max-width:420px; box-shadow:0 20px 60px rgba(0,0,0,0.3); }
.login-logo { width:80px; height:80px; object-fit:contain; border-radius:50%; border:3px solid #e8f0f8; }
.btn-login { background:linear-gradient(135deg,#2a6496,#3a9d8f); color:#fff; border:none; border-radius:12px; padding:13px; font-size:1rem; font-weight:700; width:100%; cursor:pointer; transition:all .3s; }
.btn-login:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(42,100,150,0.4); }
.form-control { border-radius:10px; padding:11px 16px; border:1.5px solid #dde4ed; font-family:'Tajawal',sans-serif; }
.form-control:focus { border-color:#2a6496; box-shadow:0 0 0 3px rgba(42,100,150,0.1); }
</style>
</head>
<body>
<div class="login-card">
  <div class="text-center mb-4">
    <img src="../assets/img/1780072091521_LOGO1.jpg" class="login-logo mb-3" alt="نور الحياة" onerror="this.style.display='none'">
    <h4 style="color:#2a6496;font-weight:800;">لوحة التحكم</h4>
    <p style="color:#7a8899;font-size:0.88rem;">جمعية نور الحياة</p>
  </div>
  <?php if ($err): ?>
  <div class="alert alert-danger" style="border-radius:10px;font-size:0.9rem;"><?= $err ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label fw-bold" style="font-size:0.9rem;">اسم المستخدم</label>
      <input type="text" name="username" class="form-control" required autofocus>
    </div>
    <div class="mb-4">
      <label class="form-label fw-bold" style="font-size:0.9rem;">كلمة المرور</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn-login"><i class="bi bi-box-arrow-in-right me-2"></i>تسجيل الدخول</button>
  </form>
</div>
</body>
</html>
