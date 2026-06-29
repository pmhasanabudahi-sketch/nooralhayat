# جمعية نور الحياة — Hayat Nuru Derneği
## دليل التثبيت والإعداد

---

### متطلبات الخادم
- PHP 7.4+ أو 8.x
- MySQL 5.7+ أو MariaDB 10.3+
- Apache مع mod_rewrite

---

### خطوات التثبيت

**1. رفع الملفات**
ارفع جميع الملفات إلى مجلد الموقع على الخادم (مثلاً `public_html/`)

**2. إنشاء قاعدة البيانات**
- أنشئ قاعدة بيانات جديدة باسم `noor_alhayat`
- استورد الملف `database.sql` في phpMyAdmin أو عبر الأوامر:
  ```bash
  mysql -u username -p noor_alhayat < database.sql
  ```

**3. ضبط إعدادات الاتصال**
افتح ملف `includes/config.php` وعدّل:
```php
define('DB_HOST', 'localhost');      // عنوان قاعدة البيانات
define('DB_NAME', 'noor_alhayat');  // اسم قاعدة البيانات
define('DB_USER', 'your_user');     // اسم مستخدم MySQL
define('DB_PASS', 'your_pass');     // كلمة مرور MySQL
define('ADMIN_PASS', password_hash('YOUR_NEW_PASSWORD', PASSWORD_BCRYPT)); // كلمة مرور لوحة التحكم
```

**4. صلاحيات المجلد**
```bash
chmod 755 assets/uploads/
chmod 644 assets/uploads/.htaccess
```

---

### هيكل الملفات

```
├── index.php              # الصفحة الرئيسية
├── register.php           # تسجيل مستفيدة جديدة
├── submit_register.php    # معالج تسجيل المستفيدة (Backend)
├── update.php             # تحديث بيانات المستفيدة
├── update_handler.php     # معالج التحديث والتحقق (Backend)
├── forgot_pin.php         # استرداد الرمز السري
├── news.php               # صفحة الأخبار
├── database.sql           # قاعدة البيانات
├── includes/
│   ├── config.php         # إعدادات الموقع
│   ├── db.php             # اتصال قاعدة البيانات
│   ├── header.php         # رأس الصفحة
│   └── footer.php         # تذييل الصفحة
├── assets/
│   ├── css/style.css      # التصميم الرئيسي
│   ├── js/main.js         # JavaScript الرئيسي
│   ├── img/               # الصور (ضع الصور هنا)
│   └── uploads/           # مرفقات المستفيدات (يُنشأ تلقائياً)
└── admin/
    ├── login.php          # دخول لوحة التحكم
    ├── dashboard.php      # لوحة التحكم
    └── logout.php         # تسجيل الخروج
```

---

### لوحة التحكم
- الرابط: `yoursite.com/admin/login.php`
- اسم المستخدم الافتراضي: `admin`
- كلمة المرور الافتراضية: `NoorAdmin@2026`
- ⚠️ **غيّر كلمة المرور فوراً في config.php**

---

### نظام المستفيدات

**تسجيل جديد:**
- الزائرة تملأ استمارة من 3 خطوات
- يُنشأ تلقائياً رمز سري من 4 أرقام
- يُعرض الرمز مرة واحدة فقط عند التسجيل

**تحديث البيانات:**
- تحتاج رقم الهوية + الرمز السري

**نسيت الرمز:**
- التحقق برقم الهوية + الهاتف + الاسم الأول + اسم الجد
- يُنشأ رمز جديد ويُعرض فوراً

---

### التواصل والدعم
- الهاتف: +90 545 676 89 91
- البريد: info@alnoororg.org
- فيسبوك: HayatNuruDernegi
