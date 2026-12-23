# استيراد قاعدة بيانات عطاء حائل

## الملف
- `ataa_hail.sql`

## عبر phpMyAdmin
1. افتح phpMyAdmin
2. Import
3. اختر الملف `database/ataa_hail.sql`
4. Go / تنفيذ

## عبر سطر الأوامر
```bash
mysql -u root < database/ataa_hail.sql
```

## إعدادات الموقع
في الملف `includes/config.php`:
- DB_HOST = 127.0.0.1
- DB_NAME = ataa_hail
- DB_USER = root
- DB_PASS = (فارغ في XAMPP افتراضياً)

## حسابات التجربة
- admin@ataa-hail.sa / Admin@123
- daleel@ataa-hail.sa / Daleel@123
- volunteer@ataa-hail.sa / Volunteer@123
