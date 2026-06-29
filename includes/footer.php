<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
?>
<!-- Footer -->
<footer class="site-footer">
  <div class="footer-top">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4 col-md-6">
          <div class="d-flex align-items-center gap-3 mb-4">
            <img src="assets/img/1780072091521_LOGO1.jpg" alt="نور الحياة" style="width:65px;height:65px;object-fit:contain;border-radius:50%;background:#fff;padding:5px;">
            <div>
              <div class="footer-brand-ar">جمعية نور الحياة</div>
              <div class="footer-brand-en">Hayat Nuru Derneği</div>
            </div>
          </div>
          <p class="footer-desc">مؤسسة عالمية تستهدف المرأة والطفل في مناطق الصراع، نعمل على تمكينهم وتأهيلهم وتقديم الخدمات الإنسانية والتنموية.</p>
          <div class="footer-slogan">نمنح النور.. لنحيي الأمل</div>
        </div>
        
        <div class="col-lg-2 col-md-6">
          <h6 class="footer-title">روابط سريعة</h6>
          <ul class="footer-links">
            <li><a href="index.php"><i class="bi bi-chevron-left"></i> الرئيسية</a></li>
            <li><a href="works.php"><i class="bi bi-chevron-left"></i> أعمالنا</a></li>
            <li><a href="campaigns.php"><i class="bi bi-chevron-left"></i> الحملات</a></li>

            <li><a href="news.php"><i class="bi bi-chevron-left"></i> الأخبار</a></li>
            <li><a href="contact.php"><i class="bi bi-chevron-left"></i> تواصل معنا</a></li>
            <li><a href="register.php"><i class="bi bi-chevron-left"></i> تسجيل مستفيدة</a></li>
            <li><a href="update.php"><i class="bi bi-chevron-left"></i> تحديث بيانات المستفيدة</a></li>
          </ul>
        </div>
        
        <div class="col-lg-3 col-md-6">
          <h6 class="footer-title">تواصل معنا</h6>
          <ul class="footer-contact-list">
            <li><i class="bi bi-geo-alt-fill"></i><span>Hürriyet Mah. Dumlupınar Cad. No:6 Kat:6, Bahçelievler, Istanbul, Turkey</span></li>
            <li><i class="bi bi-telephone-fill"></i><a href="tel:+905456768991">+90 545 676 89 91</a></li>
            <li><i class="bi bi-envelope-fill"></i><a href="mailto:info@alnoororg.org">info@alnoororg.org</a></li>
            <li><i class="fab fa-whatsapp"></i><a href="https://wa.me/905456768991" target="_blank">تواصل عبر واتساب</a></li>
          </ul>
        </div>
        
        <div class="col-lg-3 col-md-6">
          <h6 class="footer-title">تبرع الآن</h6>
          <p class="footer-desc mb-3">مساهمتك تصنع فرقاً حقيقياً في حياة المحتاجين</p>
          <a href="donate.php" class="btn-footer-cta mb-3">
            <i class="bi bi-heart-fill"></i> تبرع الآن
          </a>
          <div class="social-icons-footer mt-3">
            <a href="https://www.facebook.com/Hayatnurudernegi" target="_blank" class="social-icon-footer facebook"><i class="fab fa-facebook-f"></i><span>Facebook</span></a>
            <a href="#" class="social-icon-footer instagram"><i class="fab fa-instagram"></i><span>Instagram</span></a>
            <a href="https://wa.me/905456768991" target="_blank" class="social-icon-footer whatsapp"><i class="fab fa-whatsapp"></i><span>WhatsApp</span></a>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="footer-bottom">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> جميع الحقوق محفوظة — <?php echo SITE_NAME; ?> | <?php echo SITE_NAME_EN; ?></p>
        <p class="mb-0 small opacity-75">نمنح النور.. لنحيي الأمل <i class="bi bi-heart-fill text-danger"></i></p>
      </div>
    </div>
  </div>
</footer>

<!-- زر واتساب عائم -->
<a href="https://wa.me/905456768991" target="_blank" class="whatsapp-float" title="تواصل عبر واتساب">
  <i class="fab fa-whatsapp"></i>
</a>

<!-- زر التبرع العائم -->
<a href="donate.php" class="donate-float" title="تبرع الآن">
  <i class="bi bi-heart-fill"></i>
</a>

<!-- زر العودة للأعلى -->
<button class="back-to-top" id="backToTop" aria-label="العودة للأعلى">
  <i class="bi bi-chevron-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
