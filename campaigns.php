<?php
$pageTitle = 'الحملات';
require_once 'includes/db.php';
include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-hero">
  <div class="container">
    <div class="page-hero-content">
      <h1><i class="bi bi-megaphone-fill"></i> الحملات</h1>
      <p>حملاتنا الإنسانية لدعم المحتاجين</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
          <li class="breadcrumb-item active">الحملات</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<section style="padding:80px 0;background:#fff;">
  <div class="container">
    <div class="text-center py-5 animate-on-scroll">
      <i class="bi bi-megaphone" style="font-size:3.5rem;color:var(--primary);opacity:0.3;display:block;margin-bottom:1rem;"></i>
      <h5 style="color:var(--text-mid);">لا توجد حملات نشطة حالياً</h5>
      <p style="color:var(--text-light);">تابعونا للاطلاع على حملاتنا القادمة</p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
