<?php $pageTitle = 'تواصل معنا'; include 'includes/header.php'; ?>

<div class="page-hero">
  <div class="container">
    <div class="page-hero-content">
      <h1><i class="bi bi-envelope-fill"></i> تواصل معنا</h1>
      <p>نحن هنا لمساعدتك في أي وقت</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
          <li class="breadcrumb-item active">تواصل معنا</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<section class="contact-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4 animate-on-scroll">
        <div class="contact-info-card">
          <h3>معلومات التواصل</h3>
          <p>تواصل معنا عبر أي من قنوات التواصل المتاحة</p>
          <div class="contact-info-item"><div class="contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div><div class="contact-info-text"><small>العنوان</small><span>Bahçelievler, Istanbul, Turkey</span></div></div>
          <div class="contact-info-item"><div class="contact-info-icon"><i class="bi bi-telephone-fill"></i></div><div class="contact-info-text"><small>الهاتف</small><a href="tel:+905456768991">+90 545 676 89 91</a></div></div>
          <div class="contact-info-item"><div class="contact-info-icon"><i class="bi bi-envelope-fill"></i></div><div class="contact-info-text"><small>البريد الإلكتروني</small><a href="mailto:info@alnoororg.org">info@alnoororg.org</a></div></div>
          <div class="contact-info-item"><div class="contact-info-icon"><i class="fab fa-facebook-f"></i></div><div class="contact-info-text"><small>فيسبوك</small><a href="https://www.facebook.com/Hayatnurudernegi" target="_blank">HayatNuruDernegi</a></div></div>
          <div class="contact-info-item"><div class="contact-info-icon"><i class="fab fa-whatsapp"></i></div><div class="contact-info-text"><small>واتساب</small><a href="https://wa.me/905456768991" target="_blank">تواصل مباشرة</a></div></div>
        </div>
      </div>
      <div class="col-lg-8 animate-on-scroll">
        <div class="contact-form-card">
          <h4 class="fw-bold mb-4" style="color:var(--primary);">أرسل لنا رسالة</h4>
          <div id="contactMsg"></div>
          <form id="contactForm">
            <div class="row g-3">
              <div class="col-md-6"><div class="form-group"><label class="form-label-custom">الاسم الكامل *</label><input type="text" name="name" class="form-control-custom" required placeholder="أدخل اسمك الكامل"></div></div>
              <div class="col-md-6"><div class="form-group"><label class="form-label-custom">رقم الهاتف *</label><input type="tel" name="phone" class="form-control-custom" required placeholder="+90 ..."></div></div>
              <div class="col-12"><div class="form-group"><label class="form-label-custom">البريد الإلكتروني</label><input type="email" name="email" class="form-control-custom" placeholder="example@email.com"></div></div>
              <div class="col-12"><div class="form-group"><label class="form-label-custom">الموضوع *</label><select name="subject" class="form-control-custom" required><option value="">-- اختر الموضوع --</option><option>استفسار عام</option><option>طلب مساعدة</option><option>التبرع والدعم</option><option>شراكات ومؤسسات</option><option>أخرى</option></select></div></div>
              <div class="col-12"><div class="form-group"><label class="form-label-custom">رسالتك *</label><textarea name="message" class="form-control-custom" rows="5" required placeholder="اكتب رسالتك هنا..."></textarea></div></div>
              <div class="col-12"><button type="submit" class="btn-submit-contact"><i class="bi bi-send-fill"></i> إرسال الرسالة</button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="mt-5 animate-on-scroll">
      <div style="border-radius:16px;overflow:hidden;box-shadow:var(--shadow-md);">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3010.5!2d28.8700!3d41.0050!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDHCsDAwJzE4LjAiTiAyOMKwNTInMTIuMCJF!5e0!3m2!1sar!2str!4v1234567890" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      </div>
    </div>
  </div>
</section>
<script>
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
  e.preventDefault();
  const btn = this.querySelector('button[type=submit]');
  const msgDiv = document.getElementById('contactMsg');
  btn.classList.add('btn-loading');
  setTimeout(() => {
    btn.classList.remove('btn-loading');
    msgDiv.innerHTML = '<div class="msg-alert msg-success"><i class="bi bi-check-circle-fill"></i> تم إرسال رسالتك بنجاح، سنتواصل معك قريباً.</div>';
    this.reset();
  }, 1500);
});
</script>
<?php include 'includes/footer.php'; ?>
