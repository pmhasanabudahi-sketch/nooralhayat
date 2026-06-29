<?php $pageTitle = 'تحديث البيانات'; include 'includes/header.php'; ?>

<div class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3" style="background:transparent;padding:0;">
        <li class="breadcrumb-item"><a href="index.php" style="color:rgba(255,255,255,0.7);text-decoration:none;">الرئيسية</a></li>
        <li class="breadcrumb-item active" style="color:#fff;">تحديث البيانات</li>
      </ol>
    </nav>
    <h1><i class="bi bi-pencil-square me-2"></i>تحديث بيانات المستفيدة</h1>
    <p>أدخلي رقم هويتك والرمز السري لتحديث بياناتك أو الاستفسار عن ملفك</p>
  </div>
</div>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <!-- Step 1: Verify -->
      <div id="verifyStep">
        <div class="form-wizard-wrap p-5">
          <div class="text-center mb-4">
            <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--primary),var(--teal));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.8rem;color:#fff;">
              <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h3 class="fw-bold" style="color:var(--primary);">التحقق من الهوية</h3>
            <p class="text-muted">أدخلي رقم هويتك والرمز السري المكون من 4 أرقام</p>
          </div>
          <div id="verifyMsg"></div>
          <div class="row g-3">
            <div class="col-12">
              <div class="form-field">
                <label class="field-label">رقم الهوية <span class="required">*</span></label>
                <input type="text" id="v_id" class="field-input" placeholder="أدخل رقم الهوية الوطنية" required>
              </div>
            </div>
            <div class="col-12">
              <div class="form-field">
                <label class="field-label">الرمز السري (4 أرقام) <span class="required">*</span></label>
                <div style="position:relative;">
                  <input type="password" id="v_pin" class="field-input" placeholder="أدخل الرمز السري" maxlength="4" pattern="\d{4}" required style="letter-spacing:0.5rem;font-size:1.3rem;padding-left:50px;">
                  <button type="button" onclick="togglePinVis()" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-light);cursor:pointer;font-size:1.1rem;">
                    <i class="bi bi-eye" id="pinEyeIcon"></i>
                  </button>
                </div>
                <div class="field-hint">الرمز الذي حصلتِ عليه عند التسجيل</div>
              </div>
            </div>
            <div class="col-12">
              <button onclick="verifyIdentity()" class="btn-wizard-next w-100" style="justify-content:center;padding:14px;">
                <i class="bi bi-unlock-fill"></i> تحقق والدخول
              </button>
            </div>
            <div class="col-12 text-center">
              <a href="forgot_pin.php" class="news-link" style="font-size:0.92rem;">
                <i class="bi bi-question-circle"></i> نسيتِ الرمز السري؟
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Step 2: Update Form (hidden) -->
      <div id="updateStep" style="display:none;">
        <div class="form-wizard-wrap">
          <div style="background:linear-gradient(135deg,var(--teal),var(--primary));padding:20px 30px;color:#fff;">
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-person-check-fill" style="font-size:1.8rem;"></i>
              <div>
                <div style="font-size:0.82rem;opacity:0.8;">مرحباً بكِ</div>
                <div id="welcomeName" style="font-size:1.15rem;font-weight:800;"></div>
              </div>
            </div>
          </div>
          <div class="wizard-body">
            <div id="updateMsg"></div>
            <div class="wizard-section-title"><i class="bi bi-pencil-fill"></i> تحديث البيانات</div>
            <div class="row g-3" id="updateFields"></div>
          </div>
          <div class="wizard-actions">
            <button onclick="document.getElementById('updateStep').style.display='none';document.getElementById('verifyStep').style.display='';" class="btn-wizard-prev">
              <i class="bi bi-arrow-right"></i> تسجيل خروج
            </button>
            <button onclick="saveUpdate()" class="btn-wizard-submit">
              <i class="bi bi-save-fill"></i> حفظ التعديلات
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
let currentRecord = null;

function togglePinVis() {
  const inp = document.getElementById('v_pin');
  const icon = document.getElementById('pinEyeIcon');
  if (inp.type === 'password') { inp.type = 'text'; icon.className = 'bi bi-eye-slash'; }
  else { inp.type = 'password'; icon.className = 'bi bi-eye'; }
}

async function verifyIdentity() {
  const btn = event.target;
  const idNum = document.getElementById('v_id').value.trim();
  const pin = document.getElementById('v_pin').value.trim();
  const msgDiv = document.getElementById('verifyMsg');

  if (!idNum || !pin) {
    msgDiv.innerHTML = '<div class="msg-alert msg-error"><i class="bi bi-exclamation-circle-fill"></i> يرجى إدخال رقم الهوية والرمز السري.</div>';
    return;
  }

  btn.classList.add('btn-loading'); btn.disabled = true;

  try {
    const fd = new FormData();
    fd.append('action', 'verify'); fd.append('id_number', idNum); fd.append('pin', pin);
    const res = await fetch('update_handler.php', { method: 'POST', body: fd });
    const json = await res.json();

    if (json.success) {
      currentRecord = json.data;
      document.getElementById('verifyStep').style.display = 'none';
      document.getElementById('updateStep').style.display = '';
      document.getElementById('welcomeName').textContent = json.data.full_name;
      buildUpdateForm(json.data);
      msgDiv.innerHTML = '';
    } else {
      msgDiv.innerHTML = `<div class="msg-alert msg-error"><i class="bi bi-x-circle-fill"></i> ${json.message}</div>`;
    }
  } catch(e) {
    msgDiv.innerHTML = '<div class="msg-alert msg-error"><i class="bi bi-wifi-off"></i> تعذر الاتصال بالخادم.</div>';
  } finally {
    btn.classList.remove('btn-loading'); btn.disabled = false;
  }
}

function buildUpdateForm(data) {
  const fields = [
    { id:'u_phone', label:'رقم الجوال', val: data.phone, type:'tel' },
    { id:'u_phone2', label:'رقم بديل', val: data.phone2, type:'tel' },
    { id:'u_whatsapp', label:'رقم واتساب', val: data.whatsapp, type:'tel' },
    { id:'u_city', label:'المدينة', val: data.city, type:'select', opts:['غزة','رفح','خان يونس','دير البلح','بيت لاهيا','جباليا','بيت حانون'] },
    { id:'u_neighborhood', label:'الحي', val: data.neighborhood, type:'text' },
    { id:'u_landmark', label:'أقرب معلم', val: data.landmark, type:'text' },
    { id:'u_camp', label:'اسم المخيم', val: data.camp, type:'text' },
    { id:'u_address', label:'العنوان الكامل', val: data.address, type:'text' },
    { id:'u_housing_type', label:'طبيعة السكن', val: data.housing_type, type:'select', opts:['خيمة','منزل','مدرسة','بناية حكومية','بناية خاصة'] },
    { id:'u_needs', label:'الاحتياجات الأساسية', val: data.needs, type:'text' },
    { id:'u_notes', label:'ملاحظات', val: data.notes, type:'textarea' },
  ];

  let html = '';
  for (const f of fields) {
    const colClass = f.type === 'textarea' ? 'col-12' : 'col-md-6';
    if (f.type === 'select') {
      const opts = f.opts.map(o => `<option ${o === f.val ? 'selected' : ''}>${o}</option>`).join('');
      html += `<div class="${colClass}"><div class="form-field"><label class="field-label">${f.label}</label><select id="${f.id}" class="field-select"><option value="">-- اختر --</option>${opts}</select></div></div>`;
    } else if (f.type === 'textarea') {
      html += `<div class="${colClass}"><div class="form-field"><label class="field-label">${f.label}</label><textarea id="${f.id}" class="field-input" rows="3">${f.val || ''}</textarea></div></div>`;
    } else {
      html += `<div class="${colClass}"><div class="form-field"><label class="field-label">${f.label}</label><input type="${f.type}" id="${f.id}" class="field-input" value="${f.val || ''}"></div></div>`;
    }
  }
  document.getElementById('updateFields').innerHTML = html;
}

async function saveUpdate() {
  const btn = event.target;
  const msgDiv = document.getElementById('updateMsg');
  btn.classList.add('btn-loading'); btn.disabled = true;

  const fd = new FormData();
  fd.append('action', 'update');
  fd.append('id_number', currentRecord.id_number);
  ['phone','phone2','whatsapp','city','neighborhood','landmark','camp','address','housing_type','needs','notes'].forEach(k => {
    const el = document.getElementById('u_' + k);
    if (el) fd.append(k, el.value);
  });

  try {
    const res = await fetch('update_handler.php', { method: 'POST', body: fd });
    const json = await res.json();
    if (json.success) {
      msgDiv.innerHTML = '<div class="msg-alert msg-success"><i class="bi bi-check-circle-fill"></i> تم تحديث البيانات بنجاح!</div>';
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
