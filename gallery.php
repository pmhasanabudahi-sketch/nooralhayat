<?php $pageTitle = 'معرض الصور'; include 'includes/header.php'; ?>

<div class="page-hero">
  <div class="container">
    <div class="page-hero-content">
      <h1><i class="bi bi-images"></i> معرض الصور</h1>
      <p>توثيق حي لأعمالنا الإنسانية على أرض الواقع</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center">
          <li class="breadcrumb-item"><a href="index.php">الرئيسية</a></li>
          <li class="breadcrumb-item active">معرض الصور</li>
        </ol>
      </nav>
    </div>
  </div>
</div>

<section style="padding:80px 0;background:#fff;">
  <div class="container">

    <div class="works-filter text-center mb-5 animate-on-scroll">
      <button class="works-filter-btn active" data-filter="all">الكل</button>
      <button class="works-filter-btn" data-filter="aid">إغاثة ومياه</button>
      <button class="works-filter-btn" data-filter="clothes">ملابس وكسوة</button>
      <button class="works-filter-btn" data-filter="children">دعم الأطفال</button>
      <button class="works-filter-btn" data-filter="field">تمكين المرأة</button>
      <button class="works-filter-btn" data-filter="latest">الأحدث</button>
    </div>

    <div class="gallery-grid" id="galleryGrid">
      <?php
      $photos = [
        // ===== الإغاثة الغذائية - صور المشاريع الجديدة =====
        ['file'=>'food-packages-project.jpg',          'title'=>'مشروع الطرود الغذائية',              'date'=>'2025',        'cat'=>'aid'],
        ['file'=>'water-distribution-north-gaza.jpg',  'title'=>'توزيع المياه في شمال غزة',           'date'=>'2025',        'cat'=>'aid'],
        ['file'=>'water-project-execution.jpg',        'title'=>'تنفيذ مشروع سقيا الماء',             'date'=>'2025',        'cat'=>'aid'],
        ['file'=>'safe-drinking-water-distribution.jpg','title'=>'توزيع مياه صالحة للشرب',            'date'=>'2025',        'cat'=>'aid'],
        ['file'=>'fresh-water-displaced-camps.jpg',    'title'=>'مياه عذبة لمخيمات النازحين',         'date'=>'2025',        'cat'=>'aid'],
        ['file'=>'water-supply-north-gaza.jpg',        'title'=>'سقيا الماء لشمال قطاع غزة',          'date'=>'2025',        'cat'=>'aid'],
        ['file'=>'water-filling-north-gaza.jpg',       'title'=>'سقيا الماء لأهلنا في شمال غزة',     'date'=>'2025',        'cat'=>'aid'],
        ['file'=>'displaced-water-filling.jpg',        'title'=>'النازحون يملؤون مياه الشرب',         'date'=>'2025',        'cat'=>'aid'],
        ['file'=>'shelter-tarps-project.jpg',          'title'=>'مشروع شوادر الإيواء الطارئ',         'date'=>'2025',        'cat'=>'aid'],

        // ===== أحدث أعمال ميدانية - يونيو 2025 =====
        ['file'=>'507719986_122140653620661428_1580554859465945021_n.jpg', 'title'=>'توزيع مساعدات ميدانية',         'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'508505517_122140653626661428_8978538222536351715_n.jpg', 'title'=>'توزيع طرود غذائية',             'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'508812970_122140653638661428_76277230861155589_n.jpg',   'title'=>'إغاثة غذائية ميدانية',          'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'509286980_122140653632661428_2267930776924899480_n.jpg', 'title'=>'توزيع المستلزمات الأساسية',     'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'509376311_122140653614661428_1535057335075702379_n.jpg', 'title'=>'دعم الأسر المتضررة',            'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'509422644_122140653608661428_7008294686071160023_n.jpg', 'title'=>'مساعدات إغاثية عاجلة',          'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'509423595_122140653644661428_3987593396941959640_n.jpg', 'title'=>'إغاثة شاملة للأسر',             'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'509761807_122140653440661428_7891761903475064387_n.jpg', 'title'=>'توزيع جماعي للمساعدات',         'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'505496381_122139563654661428_7074226280849024872_n.jpg', 'title'=>'توزيع سلال غذائية متكاملة',     'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'505837171_122139563924661428_1620451559882953252_n.jpg', 'title'=>'مساعدات للأسر المحتاجة',        'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'506442897_122139563612661428_7706205992710201612_n.jpg', 'title'=>'خدمة إنسانية ميدانية مباشرة',   'date'=>'يونيو 2025', 'cat'=>'aid latest'],
        ['file'=>'504267924_122141593388661428_3934294912003711299_n.jpg', 'title'=>'توزيع مساعدات غذائية',          'date'=>'يونيو 2025', 'cat'=>'aid latest'],

        // ===== مايو 2025 - إغاثة غذائية =====
        ['file'=>'489928432_122136420272661428_4992841021280019983_n.jpg', 'title'=>'توزيع سلال غذائية - غزة',      'date'=>'مايو 2025',  'cat'=>'aid'],
        ['file'=>'493539615_122136420410661428_72987834838894329_n.jpg',   'title'=>'إغاثة غذائية في غزة',          'date'=>'مايو 2025',  'cat'=>'aid'],
        ['file'=>'494137628_122136420302661428_3642038284011769982_n.jpg', 'title'=>'توزيع السلال الغذائية',         'date'=>'مايو 2025',  'cat'=>'aid'],
        ['file'=>'494638503_122136420356661428_8363144295580715676_n.jpg', 'title'=>'توزيع الطرود الغذائية',         'date'=>'مايو 2025',  'cat'=>'aid'],
        ['file'=>'499704767_122136420332661428_9094391053202471437_n.jpg', 'title'=>'السلال الغذائية الكبرى',        'date'=>'مايو 2025',  'cat'=>'aid'],
        ['file'=>'500651173_122136420416661428_8864256383676146315_n.jpg', 'title'=>'توزيع المواد الغذائية',         'date'=>'مايو 2025',  'cat'=>'aid'],

        // ===== إغاثة سابقة =====
        ['file'=>'488908156_122129732354661428_3362616711661618485_n.jpg', 'title'=>'جولة إغاثية ميدانية',           'date'=>'أبريل 2025', 'cat'=>'aid'],
        ['file'=>'481478888_122124046772661428_7294839356206853773_n.jpg', 'title'=>'مساعدات غذائية عاجلة',          'date'=>'فبراير 2025','cat'=>'aid'],
        ['file'=>'475753453_122121885830661428_2266916536943170202_n.jpg', 'title'=>'توزيع سلال رمضان الغذائية',    'date'=>'فبراير 2025','cat'=>'aid'],

        // ===== الملابس والكسوة - توزيع ملابس وكسوة فقط =====
        ['file'=>'eid-clothing-distribution.jpg',      'title'=>'توزيع كسوة العيد',                   'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'eid-adha-clothing.jpg',              'title'=>'كسوة عيد الأضحى',                    'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'eid-adha-clothing-2.jpg',            'title'=>'كسوة عيد الأضحى - توزيع',            'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'eid-clothing-project.jpg',           'title'=>'مشروع كسوة العيد',                   'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'children-choosing-eid-clothes.jpg',  'title'=>'الأطفال يختارون ملابس العيد',         'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'children-eid-clothing.jpg',          'title'=>'كسوة الأطفال لعيد الأضحى',           'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'children-eid-clothing-initiative.jpg','title'=>'مبادرة كسوة الأطفال للعيد',         'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'mothers-choosing-eid-clothes.jpg',   'title'=>'الأمهات يختارن ملابس العيد لأطفالهن','date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'clothing-packages-distribution.jpg', 'title'=>'توزيع حقائب الملابس والمستلزمات',    'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'women-children-bags-project.jpg',    'title'=>'مشروع حقائب النساء والأطفال',         'date'=>'2025',        'cat'=>'clothes'],
        ['file'=>'480964291_122126568848661428_2927787829845490511_n.jpg', 'title'=>'توزيع الملابس الشتوية',          'date'=>'مارس 2025',  'cat'=>'clothes'],
        ['file'=>'484036172_122126568854661428_6855342989561902589_n.jpg', 'title'=>'كسوة الشتاء للأسر',             'date'=>'مارس 2025',  'cat'=>'clothes'],
        ['file'=>'481332735_122125107662661428_3460323417009740609_n.jpg', 'title'=>'توزيع الكسوة الشتوية',          'date'=>'مارس 2025',  'cat'=>'clothes'],
        ['file'=>'478746759_122122329632661428_8473849008555130809_n.jpg', 'title'=>'توزيع ملابس الأطفال',            'date'=>'فبراير 2025','cat'=>'clothes'],
        ['file'=>'479912260_122122329626661428_3592283685504477867_n.jpg', 'title'=>'توزيع الألبسة للمحتاجين',       'date'=>'فبراير 2025','cat'=>'clothes'],
        ['file'=>'480459428_122122625228661428_2868151809667804498_n.jpg', 'title'=>'مستلزمات وملابس الشتاء',        'date'=>'فبراير 2025','cat'=>'clothes'],

        // ===== دعم الأطفال - أنشطة مباشرة وكفالات ودعم نفسي =====
        ['file'=>'children-psychological-support.jpg', 'title'=>'الدعم النفسي للأطفال',               'date'=>'2025',        'cat'=>'children'],
        ['file'=>'children-eid-joy-project.jpg',       'title'=>'فرحة عيد الأضحى للأطفال',            'date'=>'2025',        'cat'=>'children'],
        ['file'=>'472620729_122115791816661428_917701573749688845_n.jpg',  'title'=>'رعاية الأطفال المباشرة',         'date'=>'يناير 2025', 'cat'=>'children'],
        ['file'=>'472790543_122115631592661428_2664618898553509708_n.jpg', 'title'=>'برامج دعم الأطفال المتضررين',   'date'=>'يناير 2025', 'cat'=>'children'],
        ['file'=>'473080961_122116042970661428_6362058142488653406_n.jpg', 'title'=>'الدعم النفسي لأطفال غزة',      'date'=>'يناير 2025', 'cat'=>'children'],
        ['file'=>'473333563_122117068304661428_8844175237464367387_n.jpg', 'title'=>'أنشطة تعليمية وترفيهية للأطفال','date'=>'يناير 2025', 'cat'=>'children'],
        ['file'=>'483520939_122125704494661428_8680946489918376101_n.jpg', 'title'=>'أنشطة دعم الأطفال الميدانية',   'date'=>'مارس 2025',  'cat'=>'children'],
        ['file'=>'483607891_122125704488661428_901204709857853363_n.jpg',  'title'=>'كفالة الأطفال الأيتام',         'date'=>'مارس 2025',  'cat'=>'children'],
        ['file'=>'483701579_122125704530661428_8604418183908354005_n.jpg', 'title'=>'رعاية أطفال المخيمات',          'date'=>'مارس 2025',  'cat'=>'children'],
        ['file'=>'483833943_122125704536661428_5446944144855512596_n.jpg', 'title'=>'دعم نفسي لأطفال النازحين',      'date'=>'مارس 2025',  'cat'=>'children'],
        ['file'=>'484178058_122125704542661428_3720369956897294948_n.jpg', 'title'=>'فعاليات وأنشطة الأطفال',        'date'=>'مارس 2025',  'cat'=>'children'],

        // ===== تمكين المرأة =====
        ['file'=>'women-vocational-training.jpg',      'title'=>'برنامج التدريب التقني والمهني للنساء','date'=>'2025',        'cat'=>'field'],
        ['file'=>'small-business-support.jpg',         'title'=>'دعم مشاريع ريادة الأعمال الصغيرة',  'date'=>'2025',        'cat'=>'field'],
        ['file'=>'productive-families-support.jpg',    'title'=>'دعم الأسر المنتجة',                  'date'=>'2025',        'cat'=>'field'],
        ['file'=>'women-social-empowerment.jpg',       'title'=>'مبادرة تمكين المرأة اجتماعياً',      'date'=>'2025',        'cat'=>'field'],
        ['file'=>'economic-social-empowerment.jpg',    'title'=>'مشاريع التمكين الاقتصادي والاجتماعي','date'=>'2025',        'cat'=>'field'],
        ['file'=>'women-psychological-support.jpg',    'title'=>'مشروع الدعم النفسي للنساء',          'date'=>'2025',        'cat'=>'field'],
      ];

      foreach ($photos as $p):
        $cats = htmlspecialchars($p['cat']);
      ?>
      <div class="gallery-item <?= $cats ?>" data-cats="<?= $cats ?>">
        <div class="gallery-card">
          <img src="assets/img/gallery/<?= htmlspecialchars($p['file']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy">
          <div class="gallery-overlay">
            <div class="gallery-overlay-content">
              <h6><?= htmlspecialchars($p['title']) ?></h6>
              <small><i class="bi bi-calendar3"></i> <?= htmlspecialchars($p['date']) ?></small>
            </div>
            <button class="gallery-zoom-btn" onclick="openLightbox(this)"
              data-src="assets/img/gallery/<?= htmlspecialchars($p['file']) ?>"
              data-title="<?= htmlspecialchars($p['title']) ?> — <?= htmlspecialchars($p['date']) ?>">
              <i class="bi bi-zoom-in"></i>
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Lightbox -->
<div id="lightbox" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.92);z-index:9999;align-items:center;justify-content:center;flex-direction:column;">
  <button onclick="closeLightbox()" style="position:absolute;top:20px;left:20px;background:rgba(255,255,255,0.1);border:none;color:#fff;border-radius:50%;width:44px;height:44px;font-size:1.3rem;cursor:pointer;"><i class="bi bi-x-lg"></i></button>
  <img id="lightboxImg" src="" style="max-width:90vw;max-height:85vh;border-radius:12px;object-fit:contain;">
  <p id="lightboxTitle" style="color:#fff;margin-top:12px;font-size:1rem;opacity:0.85;"></p>
</div>

<script>
document.querySelectorAll('.works-filter-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.works-filter-btn').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    const filter = this.dataset.filter;
    document.querySelectorAll('.gallery-item').forEach(item => {
      const cats = item.dataset.cats || '';
      item.style.display = (filter === 'all' || cats.includes(filter)) ? '' : 'none';
    });
  });
});
function openLightbox(btn) {
  document.getElementById('lightboxImg').src = btn.dataset.src;
  document.getElementById('lightboxTitle').textContent = btn.dataset.title;
  document.getElementById('lightbox').style.display = 'flex';
}
function closeLightbox() {
  document.getElementById('lightbox').style.display = 'none';
}
document.getElementById('lightbox').addEventListener('click', function(e) {
  if (e.target === this) closeLightbox();
});
</script>

<?php include 'includes/footer.php'; ?>
