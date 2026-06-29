<?php
$pageTitle = 'الأخبار والأنشطة';
include 'includes/header.php';
require 'includes/db.php';

try {
    $news = $pdo->query("SELECT * FROM news ORDER BY published_at DESC")->fetchAll();
} catch (Exception $e) {
    $news = [];
}
?>

<!-- Page Hero -->
<div class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3" style="background:transparent;padding:0;">
        <li class="breadcrumb-item"><a href="index.php" style="color:rgba(255,255,255,0.7);text-decoration:none;">الرئيسية</a></li>
        <li class="breadcrumb-item active" style="color:#fff;">الأخبار</li>
      </ol>
    </nav>
    <h1><i class="bi bi-newspaper me-2"></i>الأخبار والأنشطة</h1>
    <p>آخر أخبار وأنشطة جمعية نور الحياة الإنسانية ميدانياً</p>
  </div>
</div>

<div class="container py-5">
  <div class="row g-4">
    <?php if ($news): foreach ($news as $n): ?>
    <div class="col-lg-4 col-md-6 animate-on-scroll">
      <div class="news-card h-100">
        <?php if (!empty($n['image'])): ?>
          <img src="assets/img/<?= htmlspecialchars($n['image']) ?>" alt="<?= htmlspecialchars($n['title']) ?>">
        <?php else: ?>
          <div style="height:190px;background:linear-gradient(135deg,var(--primary),var(--teal));display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-newspaper" style="font-size:3.5rem;color:rgba(255,255,255,0.35);"></i>
          </div>
        <?php endif; ?>
        <div class="news-body d-flex flex-column" style="flex:1;">
          <div class="news-date mb-1"><i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y', strtotime($n['published_at'])) ?></div>
          <h5 class="news-title"><?= htmlspecialchars($n['title']) ?></h5>
          <p class="news-excerpt" style="flex:1;"><?= nl2br(htmlspecialchars(mb_substr($n['content'], 0, 140))) ?>...</p>
          <a href="#" class="news-link mt-2" onclick="openNews(<?= $n['id'] ?>, event)">
            اقرأ المزيد <i class="bi bi-arrow-left"></i>
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; else: ?>
    <div class="col-12 text-center py-5 text-muted animate-on-scroll">
      <i class="bi bi-newspaper" style="font-size:3rem;opacity:0.3;display:block;margin-bottom:1rem;"></i>
      لا توجد أخبار حالياً
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal for full news -->
<div id="newsModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:9999;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#fff;border-radius:20px;max-width:680px;width:100%;max-height:85vh;overflow:auto;padding:36px;position:relative;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
    <button onclick="closeNews()" style="position:absolute;top:16px;left:16px;background:none;border:none;font-size:1.4rem;color:#7a8899;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
    <div id="newsModalContent"></div>
  </div>
</div>

<?php
$newsData = [];
foreach ($news as $n) {
    $newsData[$n['id']] = ['title' => $n['title'], 'content' => $n['content'], 'date' => date('d/m/Y', strtotime($n['published_at'])), 'image' => $n['image'] ?? ''];
}
?>
<script>
const newsData = <?= json_encode($newsData, JSON_UNESCAPED_UNICODE) ?>;

function openNews(id, e) {
  e.preventDefault();
  const n = newsData[id];
  if (!n) return;
  let html = '';
  if (n.image) html += `<img src="assets/img/${n.image}" style="width:100%;border-radius:12px;margin-bottom:1.2rem;object-fit:cover;max-height:280px;">`;
  html += `<div style="font-size:0.82rem;color:#7a8899;margin-bottom:8px;"><i class="bi bi-calendar3 me-1"></i>${n.date}</div>`;
  html += `<h3 style="font-weight:800;color:var(--primary);margin-bottom:1rem;">${n.title}</h3>`;
  html += `<p style="color:var(--text-mid);line-height:1.85;font-size:0.97rem;">${n.content.replace(/\n/g,'<br>')}</p>`;
  document.getElementById('newsModalContent').innerHTML = html;
  document.getElementById('newsModal').style.display = 'flex';
  document.body.style.overflow = 'hidden';
}
function closeNews() {
  document.getElementById('newsModal').style.display = 'none';
  document.body.style.overflow = '';
}
document.getElementById('newsModal').addEventListener('click', function(e) {
  if (e.target === this) closeNews();
});
</script>

<?php include 'includes/footer.php'; ?>
