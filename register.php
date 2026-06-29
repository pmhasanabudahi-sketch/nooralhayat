<?php $pageTitle = 'تسجيل مستفيدة جديدة'; include 'includes/header.php'; ?>

<!-- Page Hero -->
<div class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3" style="background:transparent;padding:0;">
        <li class="breadcrumb-item"><a href="index.php" style="color:rgba(255,255,255,0.7);text-decoration:none;">الرئيسية</a></li>
        <li class="breadcrumb-item active" style="color:#fff;">تسجيل مستفيدة جديدة</li>
      </ol>
    </nav>
    <h1><i class="bi bi-person-plus-fill me-2"></i>تسجيل مستفيدة جديدة</h1>
    <p>يرجى تعبئة جميع الحقول المطلوبة بدقة — سيتم تزويدك برمز سري لمتابعة ملفك</p>
  </div>
</div>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-xl-10" id="wizardTop">

      <!-- Success State (hidden initially) -->
      <div id="successState" style="display:none;">
        <div class="form-wizard-wrap p-5 text-center">
          <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--teal),var(--primary));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-size:2.2rem;color:#fff;">
            <i class="bi bi-check-lg"></i>
          </div>
          <h3 class="fw-bold mb-2" style="color:var(--primary);">تم التسجيل بنجاح!</h3>
          <p class="text-muted mb-4">تم تسجيل بياناتك بنجاح. احتفظي بالرمز السري التالي لمتابعة ملفك وتحديث بياناتك.</p>
          <div class="pin-display mx-auto" style="max-width:400px;">
            <p class="mb-1" style="color:rgba(255,255,255,0.8);font-size:0.9rem;">رمزك السري</p>
            <div class="pin-code" id="displayPin">----</div>
            <div class="pin-instruction">
              <i class="bi bi-exclamation-triangle-fill me-1"></i>
              <strong>احتفظي بهذا الرمز في مكان آمن.</strong> ستحتاجينه مع رقم هويتك لتحديث بياناتك أو الاستفسار عن ملفك. لن يُعرض مرة أخرى.
            </div>
          </div>
          <div class="mt-4 d-flex gap-3 justify-content-center flex-wrap">
            <button onclick="window.print()" class="btn-wizard-next">
              <i class="bi bi-printer-fill"></i> طباعة الرمز
            </button>
            <a href="index.php" class="btn-wizard-prev" style="text-decoration:none;">
              <i class="bi bi-house-fill"></i> العودة للرئيسية
            </a>
          </div>
        </div>
      </div>

      <!-- Wizard Form -->
      <div id="wizardForm">
        <div class="form-wizard-wrap">

          <!-- Steps Header -->
          <div class="wizard-steps">
            <div class="d-flex align-items-center">
              <div class="wizard-step active" id="wstep-1">
                <div class="step-num">1</div>
                <div class="step-label d-none d-sm-block">البيانات الشخصية</div>
              </div>
              <div class="wizard-connector" id="wconn-1"></div>
              <div class="wizard-step" id="wstep-2">
                <div class="step-num">2</div>
                <div class="step-label d-none d-sm-block">معلومات السكن</div>
              </div>
              <div class="wizard-connector" id="wconn-2"></div>
              <div class="wizard-step" id="wstep-3">
                <div class="step-num">3</div>
                <div class="step-label d-none d-sm-block">المستندات والمراجعة</div>
              </div>
            </div>
          </div>

          <!-- Panel 1: البيانات الشخصية -->
          <div class="wizard-body" id="panel-1">
            <div class="wizard-section-title">
              <i class="bi bi-person-fill"></i> المعلومات الأساسية
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">الاسم الرباعي <span class="required">*</span></label>
                  <input type="text" id="full_name" class="field-input" required placeholder="الاسم الأول والأب والجد واللقب">
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">رقم الهوية <span class="required">*</span></label>
                  <input type="text" id="id_number" class="field-input" required placeholder="أدخل رقم الهوية الوطنية">
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">تاريخ الميلاد <span class="required">*</span></label>
                  <input type="date" id="birthdate" class="field-input" required>
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">الحالة الاجتماعية <span class="required">*</span></label>
                  <select id="marital_status" class="field-select" required>
                    <option value="">اختر الحالة الاجتماعية</option>
                    <option>أرملة (زوجة شهيد)</option>
                    <option>زوجة أسير</option>
                    <option>زوجة جريح</option>
                    <option>زوجة مفقود</option>
                    <option>مطلقة</option>
                  </select>
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">الوضع التعليمي للأم <span class="required">*</span></label>
                  <select id="education" class="field-select" required>
                    <option value="">اختر المستوى التعليمي</option>
                    <option>ابتدائي</option>
                    <option>إعدادي</option>
                    <option>ثانوي</option>
                    <option>جامعي</option>
                  </select>
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">عدد أفراد الأسرة <span class="required">*</span></label>
                  <input type="number" id="family_members" class="field-input" required min="1" max="30" placeholder="أدخل عدد أفراد الأسرة">
                  <div class="field-error"></div>
                </div>
              </div>

              <div class="col-12"><hr style="border-color:var(--border-color);margin:8px 0;"></div>

              <!-- Phone -->
              <div class="col-md-4">
                <div class="form-field">
                  <label class="field-label">رمز الدولة <span class="required">*</span></label>
                  <select id="country_code" class="field-select" required>
                    <option value="+970">🇵🇸 +970</option>
                    <option value="+972">+972</option>
                    <option value="+966">🇸🇦 +966</option>
                    <option value="+971">🇦🇪 +971</option>
                    <option value="+962">🇯🇴 +962</option>
                    <option value="+20">🇪🇬 +20</option>
                    <option value="+90">🇹🇷 +90</option>
                  </select>
                </div>
              </div>
              <div class="col-md-8">
                <div class="form-field">
                  <label class="field-label">رقم الجوال <span class="required">*</span></label>
                  <input type="tel" id="phone" class="field-input" required placeholder="أدخل رقم الجوال">
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">رقم جوال بديل</label>
                  <input type="tel" id="phone2" class="field-input" placeholder="رقم بديل (اختياري)">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">رقم الواتساب</label>
                  <input type="tel" id="whatsapp" class="field-input" placeholder="رقم واتساب">
                </div>
              </div>

              <div class="col-12">
                <div class="wizard-section-title mt-2"><i class="bi bi-person-lines-fill"></i> معلومات الزوج</div>
              </div>
              <div class="col-md-4">
                <div class="form-field">
                  <label class="field-label">اسم الزوج</label>
                  <input type="text" id="husband_name" class="field-input" placeholder="اسم الزوج الكامل">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-field">
                  <label class="field-label">رقم هوية الزوج</label>
                  <input type="text" id="husband_id" class="field-input" placeholder="رقم هوية الزوج">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-field">
                  <label class="field-label">تاريخ الوفاة أو الفقد</label>
                  <input type="date" id="death_date" class="field-input">
                </div>
              </div>
            </div>
          </div>

          <!-- Panel 2: معلومات السكن -->
          <div class="wizard-body" id="panel-2" style="display:none;">
            <div class="wizard-section-title"><i class="bi bi-house-fill"></i> معلومات السكن الحالي</div>
            <div class="row g-3">
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">المدينة <span class="required">*</span></label>
                  <select id="city" class="field-select" required>
                    <option value="">اختر المدينة</option>
                    <option>غزة</option>
                    <option>رفح</option>
                    <option>خان يونس</option>
                    <option>دير البلح</option>
                    <option>بيت لاهيا</option>
                    <option>جباليا</option>
                    <option>بيت حانون</option>
                  </select>
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">الحي <span class="required">*</span></label>
                  <input type="text" id="neighborhood" class="field-input" required placeholder="اسم الحي">
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">أقرب معلم <span class="required">*</span></label>
                  <input type="text" id="landmark" class="field-input" required placeholder="مسجد، مدرسة، محطة...">
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">اسم المخيم <span style="color:var(--text-light);font-size:0.8rem;">(اختياري)</span></label>
                  <input type="text" id="camp" class="field-input" placeholder="اسم المخيم إن وجد">
                </div>
              </div>
              <div class="col-12">
                <div class="form-field">
                  <label class="field-label">عنوان السكن الحالي <span class="required">*</span></label>
                  <input type="text" id="address" class="field-input" required placeholder="العنوان التفصيلي للسكن الحالي">
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">طبيعة السكن الحالي <span class="required">*</span></label>
                  <select id="housing_type" class="field-select" required>
                    <option value="">اختر طبيعة السكن</option>
                    <option>خيمة</option>
                    <option>منزل</option>
                    <option>مدرسة</option>
                    <option>بناية حكومية</option>
                    <option>بناية خاصة</option>
                  </select>
                  <div class="field-error"></div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">الاحتياجات الأساسية</label>
                  <select id="needs" class="field-select">
                    <option value="">اختر الاحتياج الأهم</option>
                    <option>غذاء</option>
                    <option>دواء ورعاية طبية</option>
                    <option>ملابس</option>
                    <option>مسكن</option>
                    <option>دعم نفسي</option>
                    <option>دعم اقتصادي</option>
                    <option>تعليم</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <div class="form-field">
                  <label class="field-label">ملاحظات إضافية</label>
                  <textarea id="notes" class="field-input" rows="3" placeholder="أي معلومات إضافية تودّين مشاركتها..."></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- Panel 3: المستندات والمراجعة -->
          <div class="wizard-body" id="panel-3" style="display:none;">
            <div class="wizard-section-title"><i class="bi bi-file-earmark-check-fill"></i> المستندات المطلوبة</div>
            <div class="row g-4 mb-4">
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">صورة الهوية <span class="required">*</span></label>
                  <div class="upload-zone" id="zone-id">
                    <input type="file" id="id_photo" accept="image/*,.pdf">
                    <div class="upload-icon"><i class="bi bi-person-badge"></i></div>
                    <p>انقر لرفع صورة الهوية</p>
                    <small>PDF, JPG, PNG — الحد 2MB (يُضغط تلقائياً)</small>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-field">
                  <label class="field-label">شهادة الوفاة / التقرير الطبي <span class="required">*</span></label>
                  <div class="upload-zone" id="zone-cert">
                    <input type="file" id="cert_photo" accept="image/*,.pdf">
                    <div class="upload-icon"><i class="bi bi-file-earmark-medical"></i></div>
                    <p>انقر لرفع شهادة الوفاة</p>
                    <small>PDF, JPG, PNG — الحد 2MB (يُضغط تلقائياً)</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Review Summary -->
            <div class="wizard-section-title mt-2"><i class="bi bi-eye-fill"></i> مراجعة البيانات</div>
            <div id="reviewSummary" class="row g-3"></div>

            <div class="msg-alert msg-warning mt-4">
              <i class="bi bi-info-circle-fill"></i>
              يُرجى مراجعة جميع البيانات قبل الإرسال. بعد التسجيل ستتلقين رمزاً سرياً من 4 أرقام لتحديث بياناتك مستقبلاً.
            </div>
          </div>

          <!-- Actions -->
          <div class="wizard-actions">
            <button class="btn-wizard-prev" id="btnPrev" style="display:none;" onclick="Wizard.prev()">
              <i class="bi bi-chevron-right"></i> السابق
            </button>
            <div class="text-muted small d-none d-md-block">الخطوة <span id="stepIndicator">1</span> من 3</div>
            <div>
              <button class="btn-wizard-next" id="btnNext" onclick="Wizard.next()">
                التالي <i class="bi bi-chevron-left"></i>
              </button>
              <button class="btn-wizard-submit" id="btnSubmit" style="display:none;" onclick="submitForm()">
                <i class="bi bi-send-fill"></i> إرسال التسجيل
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Init wizard
document.addEventListener('DOMContentLoaded', () => {
  Wizard.init();

  // Override Wizard.next to build review on step 3
  const _origNext = Wizard.next.bind(Wizard);
  Wizard.next = function() {
    _origNext();
    updateIndicator();
    const p3 = document.getElementById('panel-3');
    if (p3 && p3.style.display === 'block') buildReview();
  };
});

function updateIndicator() {
  const active = document.querySelector('.wizard-step.active .step-num');
  if (active) document.getElementById('stepIndicator').textContent = active.textContent;
}

function buildReview() {
  const data = getFormData();
  const keys = {
    full_name: 'الاسم الرباعي', id_number: 'رقم الهوية', birthdate: 'تاريخ الميلاد',
    marital_status: 'الحالة الاجتماعية', education: 'المستوى التعليمي', family_members: 'عدد أفراد الأسرة',
    phone: 'رقم الجوال', city: 'المدينة', neighborhood: 'الحي', housing_type: 'طبيعة السكن', address: 'العنوان'
  };
  let html = '';
  for (const [k, label] of Object.entries(keys)) {
    if (data[k]) {
      html += `<div class="col-md-4"><div style="background:var(--bg-soft);border-radius:10px;padding:12px 16px;border:1px solid var(--border-color);">
        <small style="color:var(--text-light);font-size:0.77rem;">${label}</small>
        <div style="font-weight:600;color:var(--text-dark);font-size:0.9rem;">${data[k]}</div>
      </div></div>`;
    }
  }
  document.getElementById('reviewSummary').innerHTML = html;
}

function getFormData() {
  return {
    full_name: document.getElementById('full_name')?.value,
    id_number: document.getElementById('id_number')?.value,
    birthdate: document.getElementById('birthdate')?.value,
    marital_status: document.getElementById('marital_status')?.value,
    education: document.getElementById('education')?.value,
    family_members: document.getElementById('family_members')?.value,
    country_code: document.getElementById('country_code')?.value,
    phone: document.getElementById('phone')?.value,
    phone2: document.getElementById('phone2')?.value,
    whatsapp: document.getElementById('whatsapp')?.value,
    husband_name: document.getElementById('husband_name')?.value,
    husband_id: document.getElementById('husband_id')?.value,
    death_date: document.getElementById('death_date')?.value,
    city: document.getElementById('city')?.value,
    neighborhood: document.getElementById('neighborhood')?.value,
    landmark: document.getElementById('landmark')?.value,
    camp: document.getElementById('camp')?.value,
    address: document.getElementById('address')?.value,
    housing_type: document.getElementById('housing_type')?.value,
    needs: document.getElementById('needs')?.value,
    notes: document.getElementById('notes')?.value,
  };
}

function generatePin() {
  return String(Math.floor(1000 + Math.random() * 9000));
}

async function submitForm() {
  const btn = document.getElementById('btnSubmit');
  btn.classList.add('btn-loading');
  btn.disabled = true;

  const data = getFormData();
  const pin = generatePin();

  // Prepare FormData
  const fd = new FormData();
  Object.entries(data).forEach(([k, v]) => fd.append(k, v || ''));
  fd.append('pin', pin);

  const idFile = document.getElementById('id_photo')?.files[0];
  const certFile = document.getElementById('cert_photo')?.files[0];
  if (idFile) fd.append('id_photo', idFile);
  if (certFile) fd.append('cert_photo', certFile);

  try {
    const res = await fetch('submit_register.php', { method: 'POST', body: fd });
    const json = await res.json();
    if (json.success) {
      document.getElementById('wizardForm').style.display = 'none';
      document.getElementById('successState').style.display = 'block';
      document.getElementById('displayPin').textContent = pin;
    } else {
      alert(json.message || 'حدث خطأ، يرجى المحاولة مجدداً');
    }
  } catch(e) {
    alert('تعذر الاتصال بالخادم. يرجى التحقق من الاتصال والمحاولة مجدداً.');
  } finally {
    btn.classList.remove('btn-loading');
    btn.disabled = false;
  }
}
</script>

<?php include 'includes/footer.php'; ?>
