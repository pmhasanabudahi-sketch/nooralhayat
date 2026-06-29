<?php
$pageTitle = 'الرئيسية';
if (!isset($pdo)) { require_once 'includes/db.php'; }
include 'includes/header.php';

// Fetch active campaigns from DB
try {
    $activeCampaigns = $pdo->query("SELECT * FROM campaigns WHERE status='active' ORDER BY created_at DESC LIMIT 2")->fetchAll();
} catch(Exception $e) { $activeCampaigns = []; }

// Fetch latest news
try {
    $latestNews = $pdo->query("SELECT * FROM news ORDER BY published_at DESC LIMIT 3")->fetchAll();
} catch(Exception $e) { $latestNews = []; }
?>

<!-- ==================== HERO ==================== -->
<section class="hero-section">
  <div class="hero-bg-pattern"></div>
  <div class="hero-shapes">
    <div class="hero-shape"></div>
    <div class="hero-shape"></div>
    <div class="hero-shape"></div>
  </div>
  <div class="container py-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 hero-content">
        <div class="hero-badge">
          <i class="bi bi-heart-fill"></i>
          نمنح النور.. لنحيي الأمل
        </div>
        <h1 class="hero-title">
          معاً نُضيء حياة<br>
          <span>المرأة والطفل</span><br>
          في مناطق الصراع
        </h1>
        <p class="hero-subtitle">
          جمعية نور الحياة — مؤسسة عالمية تعمل على تمكين المرأة والطفل وتقديم الخدمات الإنسانية والتنموية في مناطق الأزمات
        </p>
        <div class="hero-actions">
          <a href="donate.php" class="btn-hero-primary">
            <i class="bi bi-heart-fill"></i> تبرع الآن
          </a>
          <a href="works.php" class="btn-hero-secondary">
            <i class="bi bi-play-circle-fill"></i> أعمالنا
          </a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat-item">
            <span class="hero-stat-num">+5000</span>
            <span class="hero-stat-label">مستفيدة مسجّلة</span>
          </div>
          <div class="hero-stat-item">
            <span class="hero-stat-num">+12</span>
            <span class="hero-stat-label">دولة نشطة</span>
          </div>
          <div class="hero-stat-item">
            <span class="hero-stat-num">+200</span>
            <span class="hero-stat-label">مشروع منجز</span>
          </div>
          <div class="hero-stat-item">
            <span class="hero-stat-num">8+</span>
            <span class="hero-stat-label">سنوات خبرة</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-image-wrap">
          <div class="hero-image-card">
            <img src="assets/img/1780072091518_works1.jpg" alt="أعمال نور الحياة">
          </div>
          <div class="hero-image-badge">
            <div class="hero-image-badge-icon"><i class="bi bi-shield-check-fill"></i></div>
            <div class="hero-image-badge-text">
              <small>مؤسسة معتمدة</small>
              <strong>Hayat Nuru Derneği</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== QUICK STATS ==================== -->
<section class="stats-section">
  <div class="container">
    <div class="row g-4 text-center">
      <div class="col-6 col-lg-3">
        <div class="stat-card animate-on-scroll">
          <span class="stat-num" data-count="5000" data-suffix="+">0</span>
          <span class="stat-label">مستفيدة مسجّلة</span>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card animate-on-scroll">
          <span class="stat-num" data-count="12" data-suffix="+">0</span>
          <span class="stat-label">دولة نشطة</span>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card animate-on-scroll">
          <span class="stat-num" data-count="200" data-suffix="+">0</span>
          <span class="stat-label">مشروع منجز</span>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card animate-on-scroll">
          <span class="stat-num" data-count="8" data-suffix="+">0</span>
          <span class="stat-label">سنوات خبرة</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== ABOUT ==================== -->
<section id="about" class="about-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5 animate-on-scroll">
        <div class="position-relative">
          <img src="assets/img/gallery/470192532_122102622620661428_6330219713977573338_n.jpg" class="img-fluid rounded-3 shadow-lg" alt="عن المؤسسة" style="border-radius:20px!important;">
          <div style="position:absolute;bottom:-20px;right:-20px;background:linear-gradient(135deg,var(--accent),var(--accent-dark));color:#fff;border-radius:16px;padding:16px 22px;box-shadow:0 8px 25px rgba(201,107,138,0.4);">
            <div style="font-size:1.8rem;font-weight:900;line-height:1;">2017</div>
            <div style="font-size:0.82rem;opacity:0.9;">تأسست عام</div>
          </div>
        </div>
      </div>
      <div class="col-lg-7 animate-on-scroll">
        <div class="section-header">
          <div class="section-tag"><i class="bi bi-info-circle-fill"></i> من نحن</div>
          <h2 class="section-title">مؤسسة نور الحياة<br><span>للمرأة والطفل</span></h2>
          <div class="section-divider start"></div>
        </div>
        <div class="about-text">
          <p>مؤسسة نور الحياة هي مؤسسة <strong>عالمية</strong> تستهدف المرأة والطفل في مناطق الصراع بغرض تمكينها وتأهيلها وبناء قدراتها وتقديم الخدمات الإنسانية والتنموية لها.</p>
          <p>نعمل على تنسيق الجهود بين مؤسسات العمل الخيري والإنساني والمؤسسات التنموية والاقتصادية المهتمة بالمرأة والطفل.</p>
        </div>
        <div class="row g-3 mt-2">
          <div class="col-sm-6"><div class="value-card"><div class="value-icon pink"><i class="bi bi-person-heart"></i></div><div class="value-content"><h6>الإنسان أولاً</h6><p>نؤمن بكرامة كل إنسان بدون أي تمييز.</p></div></div></div>
          <div class="col-sm-6"><div class="value-card"><div class="value-icon blue"><i class="bi bi-shield-check-fill"></i></div><div class="value-content"><h6>الشفافية</h6><p>نلتزم بأعلى معايير الشفافية في جميع أعمالنا.</p></div></div></div>
          <div class="col-sm-6"><div class="value-card"><div class="value-icon teal"><i class="bi bi-award-fill"></i></div><div class="value-content"><h6>العدالة</h6><p>نسعى لتحقيق المساواة بين أفراد المجتمع.</p></div></div></div>
          <div class="col-sm-6"><div class="value-card"><div class="value-icon gold"><i class="bi bi-gem"></i></div><div class="value-content"><h6>التفاني</h6><p>فريقنا يعمل باحترافية لتحقيق أثر حقيقي.</p></div></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== QUICK SECTIONS CARDS ==================== -->
<section style="padding:70px 0;background:var(--bg-soft);">
  <div class="container">
    <div class="text-center section-header animate-on-scroll">
      <div class="section-tag"><i class="bi bi-grid-fill"></i> أقسام الموقع</div>
      <h2 class="section-title">تصفّح <span>أقسامنا</span></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4 mt-2">
      <div class="col-md-6 col-lg-3 animate-on-scroll">
        <a href="works.php" class="section-nav-card">
          <div class="section-nav-icon" style="background:linear-gradient(135deg,#2a6496,#3d7fbf);">
            <i class="bi bi-briefcase-fill"></i>
          </div>
          <h5>أعمالنا</h5>
          <p>مشاريعنا الإنسانية والإغاثية الميدانية</p>
          <span class="section-nav-arrow"><i class="bi bi-arrow-left-circle-fill"></i></span>
        </a>
      </div>
      <div class="col-md-6 col-lg-3 animate-on-scroll">
        <a href="campaigns.php" class="section-nav-card">
          <div class="section-nav-icon" style="background:linear-gradient(135deg,#c96b8a,#a54d6b);">
            <i class="bi bi-megaphone-fill"></i>
          </div>
          <h5>الحملات</h5>
          <p>حملات التبرع والمساعدات الجارية</p>
          <span class="section-nav-arrow"><i class="bi bi-arrow-left-circle-fill"></i></span>
        </a>
      </div>

      <div class="col-md-6 col-lg-3 animate-on-scroll">
        <a href="donate.php" class="section-nav-card">
          <div class="section-nav-icon" style="background:linear-gradient(135deg,#e8b84b,#c99a2e);">
            <i class="bi bi-heart-fill"></i>
          </div>
          <h5>تبرع الآن</h5>
          <p>طرق التبرع المتاحة من داخل وخارج البلدان</p>
          <span class="section-nav-arrow"><i class="bi bi-arrow-left-circle-fill"></i></span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ==================== LATEST WORKS PREVIEW ==================== -->
<section style="padding:80px 0;background:#fff;">
  <div class="container">
    <div class="text-center section-header animate-on-scroll">
      <div class="section-tag"><i class="bi bi-briefcase-fill"></i> آخر أعمالنا</div>
      <h2 class="section-title">من <span>ميدان العمل</span></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row g-4 mt-2 justify-content-center">
      <div class="col-md-4 animate-on-scroll">
        <div style="background:linear-gradient(135deg,var(--primary),#a54d6b);border-radius:16px;padding:40px 24px;text-align:center;color:#fff;box-shadow:0 8px 25px rgba(201,107,138,0.25);height:100%;">
          <div style="font-size:2.5rem;margin-bottom:16px;"><i class="bi bi-gift-fill"></i></div>
          <h5 style="font-weight:800;font-size:1.15rem;margin-bottom:8px;">تم توزيع كسوة العيد</h5>
          <p style="opacity:0.9;font-size:0.9rem;margin:0;">توزيع ملابس العيد على الأطفال والأسر المحتاجة في مناطق الأزمات</p>
        </div>
      </div>
      <div class="col-md-4 animate-on-scroll">
        <div style="background:linear-gradient(135deg,var(--teal),#2a7d72);border-radius:16px;padding:40px 24px;text-align:center;color:#fff;box-shadow:0 8px 25px rgba(58,157,143,0.25);height:100%;">
          <div style="font-size:2.5rem;margin-bottom:16px;"><i class="bi bi-moon-stars-fill"></i></div>
          <h5 style="font-weight:800;font-size:1.15rem;margin-bottom:8px;">لحوم الأضاحي</h5>
          <p style="opacity:0.9;font-size:0.9rem;margin:0;">توزيع لحوم الأضاحي على الأسر المستحقة في مناطق النزاع والتهجير</p>
        </div>
      </div>
      <div class="col-md-4 animate-on-scroll">
        <div style="background:linear-gradient(135deg,#2a6496,#3d7fbf);border-radius:16px;padding:40px 24px;text-align:center;color:#fff;box-shadow:0 8px 25px rgba(42,100,150,0.25);height:100%;">
          <div style="font-size:2.5rem;margin-bottom:16px;"><i class="bi bi-box-seam-fill"></i></div>
          <h5 style="font-weight:800;font-size:1.15rem;margin-bottom:8px;">توزيع طرود غذائية</h5>
          <p style="opacity:0.9;font-size:0.9rem;margin:0;">توزيع طرود غذائية متكاملة على الأسر النازحة والمحتاجة</p>
        </div>
      </div>
    </div>
    <div class="text-center mt-4 animate-on-scroll">
      <a href="works.php" class="btn-hero-primary" style="display:inline-flex;">
        <i class="bi bi-grid-fill"></i> عرض جميع الأعمال
      </a>
    </div>
  </div>
</section>



<!-- ==================== NEWS ==================== -->
<section style="padding:80px 0;background:#fff;">
  <div class="container">
    <div class="text-center section-header animate-on-scroll">
      <div class="section-tag"><i class="bi bi-newspaper"></i> الأخبار</div>
      <h2 class="section-title">آخر <span>الأخبار والأنشطة</span></h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <?php if (!empty($latestNews)): ?>
    <div class="row g-4 mt-1">
      <?php foreach ($latestNews as $n): ?>
      <div class="col-lg-4 col-md-6 animate-on-scroll">
        <div class="news-card">
          <?php if (!empty($n['image'])): ?>
            <img src="assets/img/<?= htmlspecialchars($n['image']) ?>" alt="">
          <?php else: ?>
            <div style="height:190px;background:linear-gradient(135deg,var(--primary),var(--teal));display:flex;align-items:center;justify-content:center;">
              <i class="bi bi-newspaper" style="font-size:3rem;color:rgba(255,255,255,0.35);"></i>
            </div>
          <?php endif; ?>
          <div class="news-body">
            <div class="news-date"><i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($n['published_at'])) ?></div>
            <h5 class="news-title"><?= htmlspecialchars($n['title']) ?></h5>
            <p class="news-excerpt"><?= mb_substr(htmlspecialchars($n['content']), 0, 110) ?>...</p>
            <a href="news.php" class="news-link">اقرأ المزيد <i class="bi bi-arrow-left"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-4 text-muted">لا توجد أخبار حالياً</div>
    <?php endif; ?>
    <div class="text-center mt-4 animate-on-scroll">
      <a href="news.php" class="btn-outline-update" style="display:inline-block;padding:11px 32px;">عرض جميع الأخبار <i class="bi bi-arrow-left ms-1"></i></a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
