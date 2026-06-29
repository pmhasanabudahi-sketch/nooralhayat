<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="جمعية نور الحياة - مؤسسة إنسانية عالمية تستهدف المرأة والطفل في مناطق الصراع">
<meta name="keywords" content="نور الحياة, Hayat Nuru, غزة, إغاثة, مساعدات إنسانية">
<meta property="og:title" content="<?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : ''; echo SITE_NAME; ?>">
<meta property="og:description" content="نمنح النور.. لنحيي الأمل">
<title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : ''; echo SITE_NAME; ?></title>

<!-- Bootstrap 5 RTL -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- شريط معلومات علوي -->
<div class="top-bar">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div class="d-flex gap-3 align-items-center">
        <a href="tel:<?php echo SITE_PHONE; ?>" class="top-link">
          <i class="bi bi-telephone-fill"></i> <?php echo SITE_PHONE; ?>
        </a>
        <a href="mailto:<?php echo SITE_EMAIL; ?>" class="top-link">
          <i class="bi bi-envelope-fill"></i> <?php echo SITE_EMAIL; ?>
        </a>
      </div>
      <div class="d-flex gap-2 align-items-center">
        <a href="<?php echo SITE_FACEBOOK; ?>" target="_blank" class="top-social"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="top-social"><i class="fab fa-instagram"></i></a>
        <a href="#" class="top-social"><i class="fab fa-x-twitter"></i></a>
        <a href="https://wa.me/905456768991" target="_blank" class="top-social"><i class="fab fa-whatsapp"></i></a>
        <!-- Language Switcher -->
        <div class="lang-switcher d-flex gap-1 align-items-center ms-2">
          <a href="index.php" class="lang-btn active" title="العربية">AR</a>
          <a href="index-en.php" class="lang-btn" title="English">EN</a>
          <a href="index-tr.php" class="lang-btn" title="Türkçe">TR</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- شريط التنبيه -->
<div class="alert-bar">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <span><i class="bi bi-megaphone-fill me-2"></i> حملة عيد الأضحى 2026 — ساهم معنا في إدخال الفرحة لأهلنا في غزة</span>
      <a href="donate.php" class="alert-cta">تبرع الآن <i class="bi bi-arrow-left"></i></a>
    </div>
  </div>
</div>

<!-- الشريط العلوي -->
<nav class="navbar navbar-expand-lg sticky-top" id="mainNav">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <img src="assets/img/1780072091521_LOGO1.jpg" alt="<?php echo SITE_NAME; ?>" class="nav-logo">
      <div class="d-none d-md-block">
        <div class="nav-brand-ar"><?php echo SITE_NAME; ?></div>
        <div class="nav-brand-en"><?php echo SITE_NAME_EN; ?></div>
      </div>
    </a>
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="القائمة">
      <i class="bi bi-list fs-3" style="color:#c96b8a;"></i>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item"><a class="nav-link <?php echo (!isset($pageTitle) || $pageTitle==='الرئيسية') ? 'active' : ''; ?>" href="index.php">الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (isset($pageTitle) && $pageTitle==='أعمالنا') ? 'active' : ''; ?>" href="works.php">أعمالنا</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (isset($pageTitle) && $pageTitle==='الحملات') ? 'active' : ''; ?>" href="campaigns.php">الحملات</a></li>

        <li class="nav-item"><a class="nav-link <?php echo (isset($pageTitle) && $pageTitle==='الأخبار') ? 'active' : ''; ?>" href="news.php">الأخبار</a></li>
        <li class="nav-item"><a class="nav-link <?php echo (isset($pageTitle) && $pageTitle==='تواصل معنا') ? 'active' : ''; ?>" href="contact.php">تواصل معنا</a></li>
      </ul>
      <div class="d-flex gap-2 align-items-center">
        <a href="donate.php" class="btn-donate">
          <i class="bi bi-heart-fill"></i> تبرع الآن
        </a>
        <a href="register.php" class="btn-outline-update">
          <i class="bi bi-person-plus-fill"></i> تسجيل
        </a>
        <a href="update.php" class="btn-update-data" title="تحديث بيانات المستفيدة">
          <i class="bi bi-pencil-square"></i> تحديث البيانات
        </a>
      </div>
    </div>
  </div>
</nav>
