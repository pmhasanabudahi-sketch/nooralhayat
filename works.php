<?php
$pageTitle = 'أعمالنا';
include 'includes/header.php';

// Load images directly from folder
$worksDir = __DIR__ . '/assets/img/works/';
$images = [];
if (is_dir($worksDir)) {
    foreach (glob($worksDir . '*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $file) {
        $images[] = basename($file);
    }
}
?>

<!-- Page Header -->
<div class="page-hero">
  <div class="container">
    <div class="page-hero-content">
      <h1><i class="bi bi-briefcase-fill"></i> أعمالنا</h1>
      <p>مشاريعنا الإنسانية والإغاثية الميدانية على أرض الواقع</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
          <li class="breadcrumb-item active">أعمالنا</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<section style="padding:80px 0;background:#fff;">
  <div class="container">
    <div class="row g-4">
      <?php if(!empty($images)): foreach($images as $img): ?>
      <div class="col-md-6 col-lg-4 animate-on-scroll">
        <div class="works-gallery-card">
          <img src="assets/img/works/<?= htmlspecialchars($img) ?>" alt=""
               style="width:100%;height:260px;object-fit:cover;border-radius:12px;"
               onerror="this.closest('.col-md-6').style.display='none'">
        </div>
      </div>
      <?php endforeach;
      else: ?>
      <div class="col-12 text-center py-5 text-muted">
        <i class="bi bi-briefcase" style="font-size:3rem;opacity:0.3;display:block;margin-bottom:1rem;"></i>
        لا توجد صور حالياً
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
