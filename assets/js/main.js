/* =============================================
   جمعية نور الحياة - JavaScript الرئيسي
   ============================================= */

document.addEventListener('DOMContentLoaded', function () {

  // ---- Navbar scroll ----
  const nav = document.getElementById('mainNav');
  if (nav) {
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 60);
    });
  }

  // ---- Back to top ----
  const btn = document.getElementById('backToTop');
  if (btn) {
    window.addEventListener('scroll', () => {
      btn.classList.toggle('visible', window.scrollY > 300);
    });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  // ---- Animate on scroll ----
  const obs = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 80);
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.animate-on-scroll').forEach(el => obs.observe(el));

  // ---- Counter animation ----
  const counters = document.querySelectorAll('.stat-num[data-count]');
  const cObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        animateCounter(e.target);
        cObs.unobserve(e.target);
      }
    });
  }, { threshold: 0.5 });
  counters.forEach(c => cObs.observe(c));

  function animateCounter(el) {
    const target = parseInt(el.dataset.count);
    const suffix = el.dataset.suffix || '';
    const duration = 1800;
    const step = target / (duration / 16);
    let current = 0;
    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      el.textContent = Math.floor(current).toLocaleString('ar') + suffix;
    }, 16);
  }

  // ---- Upload zone drag & drop ----
  document.querySelectorAll('.upload-zone').forEach(zone => {
    const input = zone.querySelector('input[type=file]');
    zone.addEventListener('click', () => input && input.click());
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
    zone.addEventListener('drop', e => {
      e.preventDefault();
      zone.classList.remove('drag-over');
      if (input && e.dataTransfer.files.length) {
        input.files = e.dataTransfer.files;
        handleFileSelect(input, zone);
      }
    });
    if (input) input.addEventListener('change', () => handleFileSelect(input, zone));
  });

  function handleFileSelect(input, zone) {
    if (!input.files.length) return;
    const file = input.files[0];
    // Compress image before upload using canvas
    if (file.type.startsWith('image/')) {
      compressImage(file, 800, 0.75, (blob) => {
        // Replace file in input with compressed version
        const dt = new DataTransfer();
        dt.items.add(new File([blob], file.name, { type: file.type }));
        input.files = dt.files;
        showFilePreview(zone, file.name, URL.createObjectURL(blob), formatBytes(blob.size));
      });
    } else {
      showFilePreview(zone, file.name, null, formatBytes(file.size));
    }
  }

  function compressImage(file, maxWidth, quality, callback) {
    const reader = new FileReader();
    reader.onload = (e) => {
      const img = new Image();
      img.onload = () => {
        const canvas = document.createElement('canvas');
        let w = img.width, h = img.height;
        if (w > maxWidth) { h = Math.round(h * maxWidth / w); w = maxWidth; }
        canvas.width = w;
        canvas.height = h;
        canvas.getContext('2d').drawImage(img, 0, 0, w, h);
        canvas.toBlob(callback, file.type, quality);
      };
      img.src = e.target.result;
    };
    reader.readAsDataURL(file);
  }

  function showFilePreview(zone, name, src, size) {
    let preview = zone.nextElementSibling;
    if (!preview || !preview.classList.contains('upload-preview')) {
      preview = document.createElement('div');
      preview.className = 'upload-preview';
      zone.insertAdjacentElement('afterend', preview);
    }
    preview.innerHTML = src
      ? `<img src="${src}" alt="preview"><div><strong style="font-size:.85rem">${name}</strong><br><small style="color:var(--text-light)">${size}</small></div>`
      : `<i class="bi bi-file-earmark-text" style="font-size:2rem;color:var(--primary)"></i><div><strong style="font-size:.85rem">${name}</strong><br><small style="color:var(--text-light)">${size}</small></div>`;
  }

  function formatBytes(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  }

  // ---- Form validation helpers ----
  window.validateField = function (input) {
    const field = input.closest('.form-field') || input.parentElement;
    const error = field ? field.querySelector('.field-error') : null;
    let valid = true;
    let msg = '';
    if (input.required && !input.value.trim()) {
      valid = false; msg = 'هذا الحقل مطلوب';
    } else if (input.type === 'tel' && input.value && !/^\d{7,15}$/.test(input.value.replace(/\s/g, ''))) {
      valid = false; msg = 'أدخل رقم هاتف صحيح';
    } else if (input.type === 'email' && input.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
      valid = false; msg = 'البريد الإلكتروني غير صحيح';
    }
    input.classList.toggle('is-error', !valid);
    if (error) { error.textContent = msg; error.style.display = valid ? 'none' : 'block'; }
    return valid;
  };

  document.querySelectorAll('.field-input, .field-select, .field-textarea').forEach(el => {
    el.addEventListener('blur', () => window.validateField(el));
    el.addEventListener('input', () => {
      if (el.classList.contains('is-error')) window.validateField(el);
    });
  });

});

// ---- Wizard controller ----
window.Wizard = (function () {
  let current = 1;
  const total = 3;

  function show(step) {
    // Hide all panels
    for (let i = 1; i <= total; i++) {
      const p = document.getElementById('panel-' + i);
      if (p) p.style.display = (i === step) ? 'block' : 'none';
    }

    // Update step indicators
    document.querySelectorAll('.wizard-step').forEach((s, i) => {
      s.classList.remove('active', 'done');
      if (i + 1 === step) s.classList.add('active');
      else if (i + 1 < step) s.classList.add('done');
    });
    document.querySelectorAll('.wizard-connector').forEach((c, i) => {
      c.classList.toggle('done', i + 1 < step);
    });

    // Toggle buttons
    const btnPrev   = document.getElementById('btnPrev');
    const btnNext   = document.getElementById('btnNext');
    const btnSubmit = document.getElementById('btnSubmit');
    if (btnPrev)   btnPrev.style.display   = step === 1     ? 'none' : 'inline-flex';
    if (btnNext)   btnNext.style.display   = step === total ? 'none' : 'inline-flex';
    if (btnSubmit) btnSubmit.style.display = step === total ? 'inline-flex' : 'none';

    // Scroll to top of wizard
    const top = document.getElementById('wizardTop');
    if (top) window.scrollTo({ top: top.offsetTop - 80, behavior: 'smooth' });
  }

  function validateStep(step) {
    const panel = document.getElementById('panel-' + step);
    if (!panel) return true;
    const fields = panel.querySelectorAll('.field-input[required], .field-select[required]');
    let ok = true;
    fields.forEach(f => { if (!window.validateField(f)) ok = false; });
    if (!ok) {
      // Scroll to first error
      const firstErr = panel.querySelector('.field-input.is-error, .field-select.is-error');
      if (firstErr) firstErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    return ok;
  }

  return {
    init()  { current = 1; show(1); },
    next()  { if (validateStep(current) && current < total) { current++; show(current); } },
    prev()  { if (current > 1) { current--; show(current); } },
    go(n)   { current = n; show(n); },
    getCurrent() { return current; }
  };
})();
