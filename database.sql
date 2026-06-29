-- =============================================
-- جمعية نور الحياة - قاعدة البيانات الكاملة
-- نسخة محدّثة: تدعم الحملات والأخبار والأعمال ديناميكياً
-- =============================================

CREATE DATABASE IF NOT EXISTS noor_alhayat
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE noor_alhayat;

-- =============================================
-- جدول المستفيدات
-- =============================================
CREATE TABLE IF NOT EXISTS beneficiaries (
    id              INT(11)       AUTO_INCREMENT PRIMARY KEY,
    full_name       VARCHAR(200)  NOT NULL,
    id_number       VARCHAR(50)   NOT NULL UNIQUE,
    birthdate       DATE          DEFAULT NULL,
    marital_status  VARCHAR(50)   DEFAULT NULL,
    education       VARCHAR(50)   DEFAULT NULL,
    family_members  INT(3)        DEFAULT 0,
    country_code    VARCHAR(10)   DEFAULT '+970',
    phone           VARCHAR(30)   NOT NULL,
    phone2          VARCHAR(30)   DEFAULT NULL,
    whatsapp        VARCHAR(30)   DEFAULT NULL,
    husband_name    VARCHAR(200)  DEFAULT NULL,
    husband_id      VARCHAR(50)   DEFAULT NULL,
    death_date      DATE          DEFAULT NULL,
    city            VARCHAR(100)  DEFAULT NULL,
    neighborhood    VARCHAR(100)  DEFAULT NULL,
    landmark        VARCHAR(200)  DEFAULT NULL,
    camp            VARCHAR(100)  DEFAULT NULL,
    address         TEXT          DEFAULT NULL,
    housing_type    VARCHAR(50)   DEFAULT NULL,
    needs           VARCHAR(100)  DEFAULT NULL,
    notes           TEXT          DEFAULT NULL,
    id_photo        VARCHAR(255)  DEFAULT NULL,
    cert_photo      VARCHAR(255)  DEFAULT NULL,
    pin_hash        VARCHAR(255)  NOT NULL,
    ip_address      VARCHAR(45)   DEFAULT NULL,
    created_at      DATETIME      DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME      DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_id_number (id_number),
    INDEX idx_city (city),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- جدول الأخبار
-- =============================================
CREATE TABLE IF NOT EXISTS news (
    id           INT(11)      AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(255) NOT NULL,
    content      TEXT         NOT NULL,
    image        VARCHAR(255) DEFAULT NULL,
    published_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_published (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO news (title, content, image) VALUES
('قافلة مساعدات إنسانية تصل غزة', 'تمكنت جمعية نور الحياة من إيصال قافلة مساعدات غذائية وطبية إلى قطاع غزة، شملت أكثر من 500 عائلة محتاجة، في إطار حملة الإغاثة المستمرة للمتضررين.', NULL),
('برنامج الرعاية الطبية للمستفيدات', 'أطلقت المؤسسة برنامجاً متكاملاً للرعاية الطبية يستهدف النساء والأطفال، يشمل الفحوصات الدورية وتوفير الدواء والمتابعة النفسية والاجتماعية.', NULL);

-- =============================================
-- جدول الحملات — ديناميكي قابل للتحكم من لوحة الإدارة
-- status: active | archived | completed
-- items: JSON مصفوفة [{"label":"...","price":"..."}]
-- =============================================
CREATE TABLE IF NOT EXISTS campaigns (
    id           INT(11)       AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(255)  NOT NULL,
    title_en     VARCHAR(255)  DEFAULT NULL,
    description  TEXT          DEFAULT NULL,
    description_en TEXT        DEFAULT NULL,
    image        VARCHAR(255)  DEFAULT NULL,
    items        JSON          DEFAULT NULL,
    status       ENUM('active','archived','completed') DEFAULT 'active',
    created_at   DATETIME      DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME      DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- نقل حملة العيد للأرشيف (منتهية)
INSERT IGNORE INTO campaigns (title, title_en, description, description_en, image, items, status) VALUES
(
  'حملة عيد الأضحى 2026 — مكتملة',
  'Eid Al-Adha 2026 Campaign — Completed',
  'ساهمتم معنا في إدخال فرحة عيد الأضحى لأهلنا في غزة. جزاكم الله خيراً.',
  'Thank you for helping us bring Eid happiness to Gaza families.',
  '1780072091516_donate.jpg',
  '[{"label":"الأضحية الحيّة - غزة","price":"$2,880"},{"label":"الأضحية المعلّبة - الهند","price":"$210"},{"label":"حلويات العيد / كيلو","price":"$13"},{"label":"كسوة العيد","price":"$62"},{"label":"توزيع عيدية للأطفال","price":"$30"}]',
  'archived'
),
(
  'حملة الطوارئ الإنسانية',
  'Humanitarian Emergency Campaign',
  'استجابة عاجلة لأهلنا في مناطق الأزمات بالمواد الغذائية والطبية الضرورية.',
  'Emergency response for our people in crisis zones with essential food and medical supplies.',
  'gallery/474876796_122123446982661428_3919929904289349467_n.jpg',
  NULL,
  'completed'
),
(
  'حملة رمضان 2025',
  'Ramadan 2025 Campaign',
  'توزيع سلل رمضانية وإفطارات جماعية لأكثر من 300 أسرة.',
  'Distribution of Ramadan food baskets and group iftars for over 300 families.',
  'gallery/475753453_122121885830661428_2266916536943170202_n.jpg',
  NULL,
  'completed'
),
(
  'حملة الشتاء 2025',
  'Winter 2025 Campaign',
  'توزيع مستلزمات الشتاء والملابس الدافئة للأسر المتضررة.',
  'Distribution of winter supplies and warm clothing for affected families.',
  'gallery/480706621_122124051956661428_8167778645384366818_n.jpg',
  NULL,
  'completed'
);

-- =============================================
-- جدول صور الأعمال — قابل للتحكم من لوحة الإدارة
-- category: aid | clothes | children | field
-- =============================================
CREATE TABLE IF NOT EXISTS works_images (
    id           INT(11)       AUTO_INCREMENT PRIMARY KEY,
    filename     VARCHAR(255)  NOT NULL,
    title        VARCHAR(255)  NOT NULL,
    subtitle     VARCHAR(255)  DEFAULT NULL,
    category     ENUM('aid','clothes','children','field') NOT NULL DEFAULT 'aid',
    sort_order   INT(5)        DEFAULT 0,
    is_active    TINYINT(1)    DEFAULT 1,
    created_at   DATETIME      DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدراج الصور المصنّفة بشكل صحيح بناءً على اسم الملف
INSERT IGNORE INTO works_images (filename, title, subtitle, category, sort_order) VALUES
-- الإغاثة الغذائية والمائية
('gallery/food-packages-project.jpg',           'مشروع الطرود الغذائية',            'إغاثة غذائية',        'aid', 1),
('gallery/water-distribution-north-gaza.jpg',   'توزيع المياه في شمال غزة',          'مشروع سقيا الماء',    'aid', 2),
('gallery/water-project-execution.jpg',         'تنفيذ مشروع سقيا الماء',            'مياه الشرب',          'aid', 3),
('gallery/safe-drinking-water-distribution.jpg','توزيع مياه صالحة للشرب',            'مشروع سقيا الماء',    'aid', 4),
('gallery/fresh-water-displaced-camps.jpg',     'توزيع مياه للنازحين',               'مخيمات النازحين',     'aid', 5),
('gallery/water-supply-north-gaza.jpg',         'سقيا الماء لشمال قطاع غزة',         'مشروع سقيا الماء',    'aid', 6),
('gallery/water-filling-north-gaza.jpg',        'سقيا الماء لأهلنا في شمال غزة',     'مشروع سقيا الماء',    'aid', 7),
('gallery/displaced-water-filling.jpg',         'النازحون يملؤون مياه الشرب',         'مخيمات النازحين',     'aid', 8),
('gallery/shelter-tarps-project.jpg',           'مشروع شوادر الإيواء',               'الإيواء الطارئ',      'aid', 9),
('gallery/489928432_122136420272661428_4992841021280019983_n.jpg', 'توزيع سلال غذائية - غزة', 'مايو 2025', 'aid', 10),
('gallery/499704767_122136420332661428_9094391053202471437_n.jpg', 'توزيع السلال الغذائية',   'مايو 2025', 'aid', 11),
('gallery/481478888_122124046772661428_7294839356206853773_n.jpg', 'مساعدات غذائية عاجلة',    'فبراير 2025','aid',12),
-- الملابس والكسوة
('gallery/eid-clothing-distribution.jpg',       'توزيع كسوة العيد',                  'مشروع كسوة العيد',    'clothes', 1),
('gallery/children-choosing-eid-clothes.jpg',   'الأطفال يختارون ملابس العيد',        'كسوة عيد الأضحى',    'clothes', 2),
('gallery/mothers-choosing-eid-clothes.jpg',    'الأمهات يختارن ملابس العيد',         'كسوة عيد الأضحى',    'clothes', 3),
('gallery/clothing-packages-distribution.jpg',  'توزيع حقائب ملابس ومستلزمات',       'كسوة شاملة',          'clothes', 4),
('gallery/women-children-bags-project.jpg',     'مشروع حقائب النساء والأطفال',        'الكسوة والمستلزمات',  'clothes', 5),
('gallery/eid-adha-clothing.jpg',               'كسوة عيد الأضحى',                   'توزيع ملابس العيد',   'clothes', 6),
('gallery/children-eid-clothing.jpg',           'كسوة الأطفال لعيد الأضحى',          'ملابس الأطفال',       'clothes', 7),
('gallery/480964291_122126568848661428_2927787829845490511_n.jpg', 'توزيع الملابس الشتوية', 'مارس 2025', 'clothes', 8),
('gallery/478746759_122122329632661428_8473849008555130809_n.jpg', 'توزيع ملابس الأطفال',  'فبراير 2025','clothes',9),
-- دعم الأطفال
('gallery/children-psychological-support.jpg',  'الدعم النفسي للأطفال',              'دعم نفسي وتعليمي',    'children', 1),
('gallery/children-eid-joy-project.jpg',        'فرحة عيد الأضحى للأطفال',           'أنشطة الأطفال',       'children', 2),
('gallery/472620729_122115791816661428_917701573749688845_n.jpg', 'رعاية الأطفال المباشرة',   'يناير 2025', 'children', 3),
('gallery/483520939_122125704494661428_8680946489918376101_n.jpg', 'أنشطة دعم الأطفال',       'مارس 2025',  'children', 4),
('gallery/483607891_122125704488661428_901204709857853363_n.jpg',  'كفالة الأطفال',            'مارس 2025',  'children', 5),
('gallery/473333563_122117068304661428_8844175237464367387_n.jpg', 'أنشطة تعليمية للأطفال',  'يناير 2025', 'children', 6),
-- التمكين والمرأة
('gallery/women-vocational-training.jpg',       'برنامج التدريب المهني للنساء',      'تمكين المرأة',         'field', 1),
('gallery/small-business-support.jpg',          'دعم ريادة الأعمال الصغيرة',         'التمكين الاقتصادي',   'field', 2),
('gallery/productive-families-support.jpg',     'دعم الأسر المنتجة',                 'التمكين الاجتماعي',   'field', 3),
('gallery/women-social-empowerment.jpg',        'مبادرة تمكين المرأة اجتماعياً',     'التمكين الاجتماعي',   'field', 4),
('gallery/economic-social-empowerment.jpg',     'مشاريع التمكين الاقتصادي والاجتماعي','التنمية المستدامة',   'field', 5),
('gallery/women-psychological-support.jpg',     'الدعم النفسي للنساء',               'الصحة النفسية',       'field', 6);

-- =============================================
-- جدول الرسائل (نموذج التواصل)
-- =============================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id         INT(11)      AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(150) NOT NULL,
    phone      VARCHAR(30)  NOT NULL,
    email      VARCHAR(150) DEFAULT NULL,
    subject    VARCHAR(200) DEFAULT NULL,
    message    TEXT         NOT NULL,
    ip_address VARCHAR(45)  DEFAULT NULL,
    is_read    TINYINT(1)   DEFAULT 0,
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
