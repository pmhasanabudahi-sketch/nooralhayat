<?php $pageTitle = 'نسيت الرمز السري'; include 'includes/header.php'; ?>

<div class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3" style="background:transparent;padding:0;">
        <li class="breadcrumb-item"><a href="index.php" style="color:rgba(255,255,255,0.7);text-decoration:none;">الرئيسية</a></li>
        <li class="breadcrumb-item"><a href="update.php" style="color:rgba(255,255,255,0.7);text-decoration:none;">تحديث البيانات</a></li>
        <li class="breadcrumb-item active" style="color:#fff;">نسيت الرمز السري</li>
      </ol>
    </nav>
    <h1><i class="bi bi-key-fill me-2"></i>استرداد الرمز السري</h1>
    <p>أجيبي على أسئلة التحقق للحصول على رمز سري جديد</p>
  </div>
</div>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">

      <!-- Verify Step -->
      <div id="verifyStep">
        <div class="form-wizard-wrap p-5">
          <div class="text-center mb-4">
            <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--accent),var(--accent-dark));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.8rem;color:#fff;">
              <i class="bi bi-key-fill"></i>
            </div>
            <h3 class="fw-bold" style="color:var(--primary);">التحقق من هويتك</h3>
            <p class="text-muted">يرجى تعبئة البيانات التالية بدقة للحصول على رمز سري جديد</p>
          </div>

          <div id="forgotMsg"></div>

          <div class="row g-3">
            <div class="col-12">
              <div class="form-field">
                <label class="field-label">رقم الهوية <span class="required">*</span></label>
                <input type="text" id="f_id" class="field-input" placeholder="رقم الهوية الوطنية" required>
                <div class="field-hint">الرقم الذي استخدمتِه عند التسجيل</div>
              </div>
            </div>
            <div class="col-12">
              <div class="form-field">
                <label class="field-label">رقم الهاتف <span class="required">*</span></label>
                <input type="tel" id="f_phone" class="field-input" placeholder="رقم الجوال المسجّل" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-field">
                <label class="field-label">الاسم الأول <span class="required">*</span></label>
                <input type="text" id="f_first" class="field-input" placeholder="اسمك الأول" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-field">
                <label class="field-label">اسم الجد <span class="required">*</span></label>
                <input type="text" id="f_grandfather" class="field-input" placeholder="اسم جدك" required>
              </div>
            </div>
            <div class="col-12 mt-2">
              <button onclick="verifyForForgot()" class="btn-wizard-next w-100" style="justify-content:center;padding:14px;">
                <i class="bi bi-search"></i> تحقق والحصول على رمز جديد
              </button>
            </div>
            <div class="col-12 text-center">
              <a href="update.php" class="news-link">
                <i class="bi bi-arrow-right"></i> العودة لتسجيل الدخول
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- New PIN Step (hidden) -->
      <div id="newPinStep" style="display:none;">
        <div class="form-wizard-wrap p-5 text-center">
          <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--teal),var(--primary));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.8rem;color:#fff;">
            <i class="bi bi-check-circle-fill"></i>
          </div>
          <h3 class="fw-bold mb-1" style="color:var(--primary);">تم إنشاء رمز جديد!</h3>
          <p class="text-muted" id="welcomeNameForgot"></p>
          <div class="pin-display mx-auto mt-4" style="max-width:380px;">
            <p style="color:rgba(255,255,255,0.8);font-size:0.9rem;margin-bottom:8px;">رمزك السري الجديد</p>
            <div class="pin-code" id="newPinDisplay">----</div>
            <div class="pin-instruction mt-3">
              <i class="bi bi-exclamation-triangle-fill me-1"></i>
              احتفظي بهذا الرمز في مكان آمن. يمكنك الآن استخدامه مع رقم هويتك لتحديث بياناتك.
            </div>
          </div>
          <div class="d-flex gap-3 justify-content-center flex-wrap mt-4">
            <button onclick="window.print()" class="btn-wizard-next">
              <i class="bi bi-printer-fill"></i> طباعة الرمز
            </button>
            <a href="update.php" class="btn-wizard-prev" style="text-decoration:none;">
              <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
async function verifyForForgot() {
  const btn = event.target;
  const msgDiv = document.getElementById('forgotMsg');

  const idNum       = document.getElementById('f_id').value.trim();
  const phone       = document.getElementById('f_phone').value.trim();
  const firstName   = document.getElementById('f_first').value.trim();
  const grandfather = document.getElementById('f_grandfather').value.trim();

  if (!idNum || !phone || !firstName || !grandfather) {
    msgDiv.innerHTML = '<div class="msg-alert msg-error"><i class="bi bi-exclamation-circle-fill"></i> يرجى تعبئة جميع الحقول.</div>';
    return;
  }

  btn.classList.add('btn-loading'); btn.disabled = true;

  try {
    const fd = new FormData();
    fd.append('action', 'forgot_verify');
    fd.append('id_number', idNum);
    fd.append('phone', phone);
    fd.append('first_name', firstName);
    fd.append('grandfather', grandfather);

    const res = await fetch('update_handler.php', { method: 'POST', body: fd });
    const json = await res.json();

    if (json.success) {
      document.getElementById('verifyStep').style.display = 'none';
      document.getElementById('newPinStep').style.display = '';
      document.getElementById('newPinDisplay').textContent = json.new_pin;
      document.getElementById('welcomeNameForgot').textContent = 'مرحباً ' + json.name;
      msgDiv.innerHTML = '';
    } else {
      msgDiv.innerHTML = `<div class="msg-alert msg-error"><i class="bi bi-x-circle-fill"></i> ${json.message}</div>`;
    }
  } catch(e) {
    msgDiv.innerHTML = '<div class="msg-alert msg-error">تعذر الاتصال بالخادم.</div>';
  } finally {
    btn.classList.remove('btn-loading'); btn.disabled = false;
  }
}
</script>

<?php include 'includes/footer.php'; ?>
