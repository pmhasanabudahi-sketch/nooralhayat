<?php
require_once '../includes/db.php';
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login.php'); exit;
}

// ============ Handle AJAX / POST Actions ============
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $action = $_POST['action'] ?? '';

    // ---------- NEWS CRUD ----------
    if ($action === 'add_news') {
        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $image   = '';
        if (!empty($_FILES['image']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                $fname = 'news_' . time() . '_' . rand(1000,9999) . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../assets/img/' . $fname);
                $image = $fname;
            }
        }
        if ($title && $content) {
            $pdo->prepare("INSERT INTO news (title,content,image) VALUES (?,?,?)")->execute([$title,$content,$image ?: null]);
            echo json_encode(['ok'=>true]);
        } else {
            echo json_encode(['ok'=>false,'msg'=>'العنوان والمحتوى مطلوبان']);
        }
        exit;
    }
    if ($action === 'delete_news') {
        $id = intval($_POST['id']);
        $pdo->prepare("DELETE FROM news WHERE id=?")->execute([$id]);
        echo json_encode(['ok'=>true]); exit;
    }

    // ---------- CAMPAIGNS CRUD ----------
    if ($action === 'add_campaign') {
        $title  = trim($_POST['title'] ?? '');
        $desc   = trim($_POST['description'] ?? '');
        $status = in_array($_POST['status'],['active','archived','completed']) ? $_POST['status'] : 'active';
        $image  = '';
        if (!empty($_FILES['image']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                $fname = 'campaign_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../assets/img/' . $fname);
                $image = $fname;
            }
        }
        if ($title) {
            $pdo->prepare("INSERT INTO campaigns (title,description,image,status) VALUES (?,?,?,?)")
                ->execute([$title,$desc,$image ?: null,$status]);
            echo json_encode(['ok'=>true]);
        } else {
            echo json_encode(['ok'=>false,'msg'=>'عنوان الحملة مطلوب']);
        }
        exit;
    }
    if ($action === 'update_campaign_status') {
        $id     = intval($_POST['id']);
        $status = in_array($_POST['status'],['active','archived','completed']) ? $_POST['status'] : 'archived';
        $pdo->prepare("UPDATE campaigns SET status=? WHERE id=?")->execute([$status,$id]);
        echo json_encode(['ok'=>true]); exit;
    }
    if ($action === 'delete_campaign') {
        $pdo->prepare("DELETE FROM campaigns WHERE id=?")->execute([intval($_POST['id'])]);
        echo json_encode(['ok'=>true]); exit;
    }

    // ---------- WORKS IMAGES CRUD ----------
    if ($action === 'add_work') {
        $title    = trim($_POST['title'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $category = in_array($_POST['category'],['aid','clothes','children','field']) ? $_POST['category'] : 'aid';
        $filename = '';
        if (!empty($_FILES['image']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                $safeName = preg_replace('/[^a-z0-9\-_]/','', strtolower(str_replace(' ','-',$title)));
                $fname = 'gallery/work_' . time() . '_' . $safeName . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../assets/img/' . $fname);
                $filename = $fname;
            }
        }
        if ($title && $filename) {
            $pdo->prepare("INSERT INTO works_images (filename,title,subtitle,category) VALUES (?,?,?,?)")
                ->execute([$filename,$title,$subtitle,$category]);
            echo json_encode(['ok'=>true]);
        } else {
            echo json_encode(['ok'=>false,'msg'=>'العنوان والصورة مطلوبان']);
        }
        exit;
    }
    if ($action === 'delete_work') {
        $pdo->prepare("DELETE FROM works_images WHERE id=?")->execute([intval($_POST['id'])]);
        echo json_encode(['ok'=>true]); exit;
    }

    echo json_encode(['ok'=>false,'msg'=>'action unknown']); exit;
}

// ============ Load data for display ============
$totalBen    = $pdo->query("SELECT COUNT(*) FROM beneficiaries")->fetchColumn();
$todayBen    = $pdo->query("SELECT COUNT(*) FROM beneficiaries WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$totalNews   = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
try { $totalCampaigns = $pdo->query("SELECT COUNT(*) FROM campaigns WHERE status='active'")->fetchColumn(); } catch(Exception $e){ $totalCampaigns=0; }

$newsList     = $pdo->query("SELECT * FROM news ORDER BY published_at DESC")->fetchAll();
try { $campaigns = $pdo->query("SELECT * FROM campaigns ORDER BY FIELD(status,'active','archived','completed'), created_at DESC")->fetchAll(); } catch(Exception $e){ $campaigns=[]; }
try { $works     = $pdo->query("SELECT * FROM works_images WHERE is_active=1 ORDER BY category, sort_order")->fetchAll(); } catch(Exception $e){ $works=[]; }

$catLabels = ['aid'=>'إغاثة','clothes'=>'كسوة','children'=>'أطفال','field'=>'تمكين'];
$statusLabels = ['active'=>'نشطة','archived'=>'مؤرشفة','completed'=>'مكتملة'];
$statusColors = ['active'=>'#198754','archived'=>'#6c757d','completed'=>'#0d6efd'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة التحكم — <?= SITE_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { font-family:'Tajawal',sans-serif; background:#f4f7fb; }
.sidebar { width:240px; background:linear-gradient(180deg,#1a4a72,#2a6496); min-height:100vh; position:fixed; top:0; right:0; z-index:100; padding:0; }
.sidebar-logo { padding:24px 20px; border-bottom:1px solid rgba(255,255,255,0.1); text-align:center; }
.sidebar-logo img { width:55px; height:55px; border-radius:50%; object-fit:contain; background:#fff; padding:4px; }
.sidebar-logo .brand { color:#fff; font-weight:800; font-size:0.95rem; margin-top:8px; }
.sidebar-nav { padding:16px 0; }
.sidebar-link { display:flex; align-items:center; gap:10px; padding:11px 20px; color:rgba(255,255,255,0.7); text-decoration:none; font-size:0.9rem; transition:all .2s; cursor:pointer; border:none; background:none; width:100%; }
.sidebar-link:hover, .sidebar-link.active { background:rgba(255,255,255,0.12); color:#fff; padding-right:26px; }
.sidebar-link i { width:20px; text-align:center; }
.main-content { margin-right:240px; padding:28px; }
.top-header { background:#fff; border-radius:14px; padding:16px 24px; display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; box-shadow:0 2px 12px rgba(42,100,150,0.08); }
.stat-box { background:#fff; border-radius:14px; padding:22px; box-shadow:0 2px 12px rgba(42,100,150,0.08); }
.stat-box .num { font-size:2.2rem; font-weight:900; line-height:1; }
.stat-box .lbl { font-size:0.83rem; color:#7a8899; margin-top:4px; }
.card-section { background:#fff; border-radius:14px; padding:24px; box-shadow:0 2px 12px rgba(42,100,150,0.08); margin-bottom:24px; }
.card-section h6 { color:#1a4a72; font-weight:800; margin-bottom:1.2rem; font-size:1rem; }
.section-tab { display:none; }
.section-tab.active { display:block; }
.btn-add { background:linear-gradient(135deg,#2a6496,#3a9d8f); color:#fff; border:none; border-radius:10px; padding:9px 20px; font-family:'Tajawal',sans-serif; font-weight:600; font-size:0.88rem; cursor:pointer; display:inline-flex; align-items:center; gap:6px; }
.btn-add:hover { opacity:0.9; }
.btn-del { background:rgba(220,53,69,0.1); color:#dc3545; border:1px solid rgba(220,53,69,0.3); border-radius:8px; padding:5px 12px; font-size:0.8rem; cursor:pointer; font-family:'Tajawal',sans-serif; }
.item-row { border:1px solid #eef0f4; border-radius:10px; padding:14px 16px; margin-bottom:10px; display:flex; align-items:center; gap:14px; }
.item-row img { width:70px; height:55px; object-fit:cover; border-radius:8px; flex-shrink:0; }
.item-row .item-info { flex:1; }
.item-row .item-info strong { display:block; font-size:0.92rem; color:#1a4a72; }
.item-row .item-info small { color:#7a8899; font-size:0.78rem; }
.badge-cat { font-size:0.72rem; padding:3px 10px; border-radius:20px; font-weight:700; display:inline-block; }
.badge-cat.aid      { background:#d1ecf1; color:#0c5460; }
.badge-cat.clothes  { background:#fce4ec; color:#880e4f; }
.badge-cat.children { background:#e8f5e9; color:#1b5e20; }
.badge-cat.field    { background:#fff3e0; color:#e65100; }
.badge-status-active   { background:#d4edda; color:#155724; border-radius:20px; padding:3px 12px; font-size:0.75rem; font-weight:700; }
.badge-status-archived { background:#e2e3e5; color:#383d41; border-radius:20px; padding:3px 12px; font-size:0.75rem; font-weight:700; }
.badge-status-completed { background:#cce5ff; color:#004085; border-radius:20px; padding:3px 12px; font-size:0.75rem; font-weight:700; }
.form-control, .form-select { font-family:'Tajawal',sans-serif; }
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:1050; align-items:center; justify-content:center; padding:20px; }
.modal-overlay.open { display:flex; }
.modal-box { background:#fff; border-radius:18px; width:100%; max-width:540px; max-height:88vh; overflow:auto; padding:32px; position:relative; }
.modal-box h5 { font-weight:800; color:#1a4a72; margin-bottom:1.5rem; }
.btn-logout { background:rgba(201,107,138,0.1); color:#c96b8a; border:1.5px solid rgba(201,107,138,0.3); border-radius:10px; padding:8px 18px; font-family:'Tajawal',sans-serif; font-size:0.88rem; text-decoration:none; font-weight:600; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-logo">
    <img src="../assets/img/1780072091521_LOGO1.jpg" onerror="this.style.display='none'" alt="">
    <div class="brand">جمعية نور الحياة</div>
  </div>
  <div class="sidebar-nav">
    <button class="sidebar-link active" onclick="showTab('tab-overview')"><i class="bi bi-speedometer2"></i> لوحة التحكم</button>
    <button class="sidebar-link" onclick="showTab('tab-news')"><i class="bi bi-newspaper"></i> الأخبار</button>
    <button class="sidebar-link" onclick="showTab('tab-campaigns')"><i class="bi bi-megaphone-fill"></i> الحملات</button>
    <button class="sidebar-link" onclick="showTab('tab-works')"><i class="bi bi-images"></i> صور الأعمال</button>
    <a href="../index.php" target="_blank" class="sidebar-link"><i class="bi bi-globe"></i> عرض الموقع</a>
    <a href="logout.php" class="sidebar-link" style="color:rgba(255,100,100,0.8);margin-top:auto;"><i class="bi bi-box-arrow-left"></i> تسجيل الخروج</a>
  </div>
</div>

<!-- Main -->
<div class="main-content">
  <div class="top-header">
    <div>
      <h5 style="color:#1a4a72;font-weight:800;margin:0;">لوحة الإدارة</h5>
      <small style="color:#7a8899;"><?= date('l، d/m/Y') ?></small>
    </div>
    <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-left"></i> خروج</a>
  </div>

  <!-- ======= OVERVIEW ======= -->
  <div id="tab-overview" class="section-tab active">
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="stat-box">
          <div class="num" style="color:#2a6496;"><?= number_format($totalBen) ?></div>
          <div class="lbl">إجمالي المستفيدات</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-box">
          <div class="num" style="color:#3a9d8f;"><?= $todayBen ?></div>
          <div class="lbl">تسجيلات اليوم</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-box">
          <div class="num" style="color:#c96b8a;"><?= $totalNews ?></div>
          <div class="lbl">أخبار منشورة</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-box">
          <div class="num" style="color:#e8b84b;"><?= $totalCampaigns ?></div>
          <div class="lbl">حملات نشطة</div>
        </div>
      </div>
    </div>
    <div class="card-section">
      <h6><i class="bi bi-info-circle me-1"></i> دليل سريع للإدارة</h6>
      <div class="row g-3">
        <div class="col-md-4">
          <div style="border:1.5px dashed #d0d7e2;border-radius:12px;padding:18px;text-align:center;">
            <i class="bi bi-newspaper" style="font-size:2rem;color:#2a6496;"></i>
            <p style="margin:10px 0 6px;font-weight:700;">الأخبار</p>
            <small style="color:#7a8899;">أضف وحذف وأدر المقالات مباشرة من هنا</small><br>
            <button class="btn-add mt-2" style="font-size:0.8rem;" onclick="showTab('tab-news')">الذهاب للأخبار</button>
          </div>
        </div>
        <div class="col-md-4">
          <div style="border:1.5px dashed #d0d7e2;border-radius:12px;padding:18px;text-align:center;">
            <i class="bi bi-megaphone-fill" style="font-size:2rem;color:#c96b8a;"></i>
            <p style="margin:10px 0 6px;font-weight:700;">الحملات</p>
            <small style="color:#7a8899;">فعّل أو أرشف الحملات وأضف جديدة في ثوانٍ</small><br>
            <button class="btn-add mt-2" style="font-size:0.8rem;" onclick="showTab('tab-campaigns')">إدارة الحملات</button>
          </div>
        </div>
        <div class="col-md-4">
          <div style="border:1.5px dashed #d0d7e2;border-radius:12px;padding:18px;text-align:center;">
            <i class="bi bi-images" style="font-size:2rem;color:#3a9d8f;"></i>
            <p style="margin:10px 0 6px;font-weight:700;">صور الأعمال</p>
            <small style="color:#7a8899;">ارفع صوراً جديدة وصنّفها تحت القسم الصحيح</small><br>
            <button class="btn-add mt-2" style="font-size:0.8rem;" onclick="showTab('tab-works')">إدارة الصور</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ======= NEWS ======= -->
  <div id="tab-news" class="section-tab">
    <div class="card-section">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0"><i class="bi bi-newspaper me-1"></i> إدارة الأخبار</h6>
        <button class="btn-add" onclick="document.getElementById('modal-add-news').classList.add('open')">
          <i class="bi bi-plus-lg"></i> إضافة خبر
        </button>
      </div>
      <?php if(empty($newsList)): ?>
      <div class="text-center py-4 text-muted">لا توجد أخبار بعد</div>
      <?php else: foreach($newsList as $n): ?>
      <div class="item-row">
        <?php if(!empty($n['image'])): ?>
          <img src="../assets/img/<?= htmlspecialchars($n['image']) ?>" onerror="this.style.display='none'">
        <?php else: ?>
          <div style="width:70px;height:55px;background:linear-gradient(135deg,#2a6496,#3a9d8f);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-newspaper" style="color:rgba(255,255,255,0.6);"></i>
          </div>
        <?php endif; ?>
        <div class="item-info">
          <strong><?= htmlspecialchars($n['title']) ?></strong>
          <small><?= date('d/m/Y', strtotime($n['published_at'])) ?> — <?= mb_substr(htmlspecialchars($n['content']),0,60) ?>...</small>
        </div>
        <button class="btn-del" onclick="deleteItem('news',<?= $n['id'] ?>,this)">حذف</button>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>

  <!-- ======= CAMPAIGNS ======= -->
  <div id="tab-campaigns" class="section-tab">
    <div class="card-section">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0"><i class="bi bi-megaphone-fill me-1"></i> إدارة الحملات</h6>
        <button class="btn-add" onclick="document.getElementById('modal-add-campaign').classList.add('open')">
          <i class="bi bi-plus-lg"></i> إضافة حملة
        </button>
      </div>
      <?php if(empty($campaigns)): ?>
      <div class="text-center py-4 text-muted">لا توجد حملات بعد</div>
      <?php else: foreach($campaigns as $c): ?>
      <div class="item-row">
        <?php if(!empty($c['image'])): ?>
          <img src="../assets/img/<?= htmlspecialchars($c['image']) ?>" onerror="this.style.display='none'">
        <?php else: ?>
          <div style="width:70px;height:55px;background:linear-gradient(135deg,#c96b8a,#a54d6b);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-megaphone" style="color:rgba(255,255,255,0.6);"></i>
          </div>
        <?php endif; ?>
        <div class="item-info">
          <strong><?= htmlspecialchars($c['title']) ?></strong>
          <small>
            <span class="badge-status-<?= $c['status'] ?>"><?= $statusLabels[$c['status']] ?></span>
            <?= date('d/m/Y', strtotime($c['created_at'])) ?>
          </small>
        </div>
        <div class="d-flex gap-1 flex-wrap">
          <?php if($c['status'] !== 'active'): ?>
          <button class="btn-add" style="font-size:0.75rem;padding:5px 10px;background:linear-gradient(135deg,#198754,#156941);" onclick="setCampaignStatus(<?= $c['id'] ?>,'active',this)">تفعيل</button>
          <?php endif; ?>
          <?php if($c['status'] !== 'archived'): ?>
          <button class="btn-add" style="font-size:0.75rem;padding:5px 10px;background:linear-gradient(135deg,#6c757d,#495057);" onclick="setCampaignStatus(<?= $c['id'] ?>,'archived',this)">أرشفة</button>
          <?php endif; ?>
          <button class="btn-del" onclick="deleteItem('campaign',<?= $c['id'] ?>,this)">حذف</button>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>

  <!-- ======= WORKS IMAGES ======= -->
  <div id="tab-works" class="section-tab">
    <div class="card-section">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0"><i class="bi bi-images me-1"></i> صور قسم أعمالنا</h6>
        <button class="btn-add" onclick="document.getElementById('modal-add-work').classList.add('open')">
          <i class="bi bi-plus-lg"></i> رفع صورة
        </button>
      </div>
      <?php if(empty($works)): ?>
      <div class="text-center py-4 text-muted">لا توجد صور — ابدأ برفع الصور الجديدة</div>
      <?php else: foreach($works as $w): ?>
      <div class="item-row">
        <img src="../assets/img/<?= htmlspecialchars($w['filename']) ?>" onerror="this.style.display='none'">
        <div class="item-info">
          <strong><?= htmlspecialchars($w['title']) ?></strong>
          <small>
            <span class="badge-cat <?= $w['category'] ?>"><?= $catLabels[$w['category']] ?></span>
            <?php if(!empty($w['subtitle'])): ?> — <?= htmlspecialchars($w['subtitle']) ?><?php endif; ?>
          </small>
        </div>
        <button class="btn-del" onclick="deleteItem('work',<?= $w['id'] ?>,this)">حذف</button>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>

<!-- ======= MODAL: Add News ======= -->
<div id="modal-add-news" class="modal-overlay" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal-box">
    <h5><i class="bi bi-newspaper me-2"></i>إضافة خبر جديد</h5>
    <form id="form-add-news" enctype="multipart/form-data">
      <input type="hidden" name="action" value="add_news">
      <div class="mb-3">
        <label class="form-label fw-600">عنوان الخبر <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-600">المحتوى <span class="text-danger">*</span></label>
        <textarea name="content" class="form-control" rows="5" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label fw-600">صورة (اختياري)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <button type="submit" class="btn-add w-100 justify-content-center"><i class="bi bi-check-lg"></i> نشر الخبر</button>
    </form>
  </div>
</div>

<!-- ======= MODAL: Add Campaign ======= -->
<div id="modal-add-campaign" class="modal-overlay" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal-box">
    <h5><i class="bi bi-megaphone-fill me-2"></i>إضافة حملة جديدة</h5>
    <form id="form-add-campaign" enctype="multipart/form-data">
      <input type="hidden" name="action" value="add_campaign">
      <div class="mb-3">
        <label class="form-label fw-600">عنوان الحملة <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-600">وصف الحملة</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label fw-600">الحالة</label>
        <select name="status" class="form-select">
          <option value="active">نشطة (تظهر على الموقع)</option>
          <option value="archived">مؤرشفة (مخفية)</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label fw-600">صورة الحملة</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <button type="submit" class="btn-add w-100 justify-content-center"><i class="bi bi-check-lg"></i> إضافة الحملة</button>
    </form>
  </div>
</div>

<!-- ======= MODAL: Add Work Image ======= -->
<div id="modal-add-work" class="modal-overlay" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal-box">
    <h5><i class="bi bi-images me-2"></i>رفع صورة لقسم أعمالنا</h5>
    <form id="form-add-work" enctype="multipart/form-data">
      <input type="hidden" name="action" value="add_work">
      <div class="mb-3">
        <label class="form-label fw-600">عنوان الصورة <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" required placeholder="مثال: توزيع كسوة العيد">
      </div>
      <div class="mb-3">
        <label class="form-label fw-600">تصنيف المشروع <span class="text-danger">*</span></label>
        <select name="category" class="form-select" required>
          <option value="aid">الإغاثة الغذائية والمائية</option>
          <option value="clothes">الملابس والكسوة</option>
          <option value="children">دعم الأطفال</option>
          <option value="field">التمكين والمرأة</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label fw-600">تفاصيل إضافية (اختياري)</label>
        <input type="text" name="subtitle" class="form-control" placeholder="مثال: مارس 2025">
      </div>
      <div class="mb-3">
        <label class="form-label fw-600">الصورة <span class="text-danger">*</span></label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
      </div>
      <button type="submit" class="btn-add w-100 justify-content-center"><i class="bi bi-cloud-upload"></i> رفع الصورة</button>
    </form>
  </div>
</div>

<script>
// Tab navigation
function showTab(id) {
  document.querySelectorAll('.section-tab').forEach(t => t.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
}

// Generic delete
function deleteItem(type, id, btn) {
  if (!confirm('هل أنت متأكد من الحذف؟')) return;
  const fd = new FormData();
  fd.append('action', type === 'news' ? 'delete_news' : type === 'campaign' ? 'delete_campaign' : 'delete_work');
  fd.append('id', id);
  fetch('dashboard.php', { method:'POST', body:fd })
    .then(r => r.json())
    .then(d => { if(d.ok) btn.closest('.item-row').remove(); else alert(d.msg||'خطأ'); });
}

// Campaign status toggle
function setCampaignStatus(id, status, btn) {
  const fd = new FormData();
  fd.append('action','update_campaign_status');
  fd.append('id', id);
  fd.append('status', status);
  fetch('dashboard.php', { method:'POST', body:fd })
    .then(r => r.json())
    .then(d => { if(d.ok) location.reload(); else alert(d.msg||'خطأ'); });
}

// Generic form submit
function bindForm(formId, modalId) {
  document.getElementById(formId).addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type=submit]');
    btn.disabled = true; btn.textContent = '...جاري الحفظ';
    fetch('dashboard.php', { method:'POST', body:new FormData(this) })
      .then(r => r.json())
      .then(d => {
        if(d.ok) { document.getElementById(modalId).classList.remove('open'); location.reload(); }
        else { alert(d.msg||'خطأ في الحفظ'); btn.disabled=false; btn.textContent='حفظ'; }
      });
  });
}
bindForm('form-add-news',     'modal-add-news');
bindForm('form-add-campaign', 'modal-add-campaign');
bindForm('form-add-work',     'modal-add-work');
</script>
</body>
</html>
