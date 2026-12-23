<?php
declare(strict_types=1);

function install_ataa_hail(): void
{
    $root = new PDO('mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $root->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $root->exec('USE `' . DB_NAME . '`');

    $statements = [
        "CREATE TABLE IF NOT EXISTS associations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name_ar VARCHAR(200) NOT NULL,
            name_en VARCHAR(200) NOT NULL,
            slug VARCHAR(100) UNIQUE NOT NULL,
            description_ar TEXT,
            description_en TEXT,
            field_ar VARCHAR(150) NULL,
            field_en VARCHAR(150) NULL,
            address_ar VARCHAR(255) NULL,
            address_en VARCHAR(255) NULL,
            logo VARCHAR(255) NULL,
            email VARCHAR(150),
            phone VARCHAR(30),
            city VARCHAR(100) DEFAULT 'حائل',
            status ENUM('pending','active','rejected') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            email VARCHAR(150) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(30),
            role ENUM('volunteer','association','admin') NOT NULL DEFAULT 'volunteer',
            association_id INT NULL,
            permission VARCHAR(40) NULL,
            city VARCHAR(100) DEFAULT 'حائل',
            bio TEXT,
            status ENUM('active','pending','blocked') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (association_id) REFERENCES associations(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS opportunities (
            id INT AUTO_INCREMENT PRIMARY KEY,
            association_id INT NOT NULL,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            description_ar TEXT,
            description_en TEXT,
            goals_ar TEXT NULL,
            goals_en TEXT NULL,
            tasks_ar TEXT NULL,
            tasks_en TEXT NULL,
            requirements_ar TEXT NULL,
            requirements_en TEXT NULL,
            category VARCHAR(80) DEFAULT 'community',
            location VARCHAR(200) DEFAULT 'حائل',
            start_date DATE,
            end_date DATE,
            start_time TIME NULL,
            end_time TIME NULL,
            duration_ar VARCHAR(120) NULL,
            duration_en VARCHAR(120) NULL,
            apply_deadline DATE NULL,
            hours_required DECIMAL(6,1) DEFAULT 8,
            volunteers_needed INT DEFAULT 10,
            status ENUM('open','closed','completed') DEFAULT 'open',
            created_by INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (association_id) REFERENCES associations(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            opportunity_id INT NOT NULL,
            user_id INT NOT NULL,
            message TEXT,
            status ENUM('pending','accepted','rejected','completed') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_app (opportunity_id, user_id),
            FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            application_id INT NOT NULL,
            opportunity_id INT NOT NULL,
            user_id INT NOT NULL,
            attend_date DATE NOT NULL,
            hours DECIMAL(6,1) NOT NULL,
            notes VARCHAR(255),
            recorded_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS certificates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            opportunity_id INT NOT NULL,
            application_id INT NOT NULL,
            volunteer_name VARCHAR(150) NOT NULL,
            certificate_code VARCHAR(32) UNIQUE NOT NULL,
            hours DECIMAL(6,1) NOT NULL,
            issued_at DATE NOT NULL,
            issued_by INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL,
            subject VARCHAR(200),
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS favorites (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            opportunity_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_fav (user_id, opportunity_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    ];

    foreach ($statements as $sql) {
        $root->exec($sql);
    }

    $adminHash = password_hash('Admin@123', PASSWORD_DEFAULT);
    $daleelHash = password_hash('Daleel@123', PASSWORD_DEFAULT);
    $volHash = password_hash('Volunteer@123', PASSWORD_DEFAULT);
    $staffHash = password_hash('Staff@123', PASSWORD_DEFAULT);

    $root->exec("INSERT INTO associations (name_ar, name_en, slug, description_ar, description_en, field_ar, field_en, address_ar, address_en, logo, email, phone, city, status)
        VALUES
        ('جمعية دليل للعمل الحر', 'Daleel Association for Freelancing', 'daleel',
         'جمعية وطنية تدعم العمل الحر والمستقلين في منطقة حائل، وتتيح فرصاً تطوعية رقمية وتدريبية.',
         'A national association supporting freelancers in Hail through digital and training volunteer opportunities.',
         'تأهيل للعمل الحر والتدريب الرقمي', 'Freelance readiness & digital training',
         'حائل، المملكة العربية السعودية', 'Hail, Saudi Arabia',
         'associations/daleel.png', 'daleel@ataa-hail.sa', '0160000001', 'حائل', 'active'),
        ('جمعية إنسان', 'Ensan Association', 'ensan',
         'جمعية خيرية تقدم برامج مجتمعية ورعائية في منطقة حائل.',
         'A charity delivering community and care programs in Hail.',
         'العمل الخيري والرعاية المجتمعية', 'Charity and community care',
         'حائل، المملكة العربية السعودية', 'Hail, Saudi Arabia',
         NULL, 'ensan@ataa-hail.sa', '0160000002', 'حائل', 'active')");

    $insUser = $root->prepare('INSERT INTO users (name, email, password, phone, role, association_id, permission, city, status, bio)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $insUser->execute(['مدير المنصة', 'admin@ataa-hail.sa', $adminHash, '0500000001', 'admin', null, null, 'حائل', 'active', 'مدير منصة عطاء حائل']);
    $insUser->execute(['مدير جمعية دليل', 'daleel@ataa-hail.sa', $daleelHash, '0500000002', 'association', 1, 'manager', 'حائل', 'active', 'حساب جمعية دليل للعمل الحر']);
    $insUser->execute(['منسق الحضور', 'attendance@ataa-hail.sa', $staffHash, '0500000003', 'association', 1, 'attendance', 'حائل', 'active', 'مسؤول تسجيل الحضور في دليل']);
    $insUser->execute(['سارة العلي', 'volunteer@ataa-hail.sa', $volHash, '0500000004', 'volunteer', null, null, 'حائل', 'active', 'متطوعة مهتمة بالمحتوى الرقمي والتعليم']);

    $root->exec("INSERT INTO opportunities
        (association_id, title_ar, title_en, description_ar, description_en, goals_ar, goals_en, tasks_ar, tasks_en, requirements_ar, requirements_en, category, location, start_date, end_date, start_time, end_time, duration_ar, duration_en, apply_deadline, hours_required, volunteers_needed, status, created_by)
        VALUES
        (1, 'دورة أساسيات العمل الحر', 'Freelance Fundamentals Course',
         'دورة تطوعية لتدريب المستفيدين على أساسيات العمل الحر، إعداد الملف الشخصي، والتقديم على المشاريع. بعد إتمام الدورة يحصل المتطوع على شهادة باسمه.',
         'A volunteer course that trains beneficiaries on freelance basics, profiles, and applying to projects. Completing the course issues a named certificate.',
         'تمكين الشباب من أساسيات العمل الحر وبناء ملف مهني جاهز للسوق.',
         'Empower youth with freelance basics and a market-ready profile.',
         'المساعدة في التدريب، دعم المتدربين، وتنظيم الأنشطة العملية داخل القاعة.',
         'Assist training, support attendees, and organize classroom activities.',
         'الالتزام بالمواعيد، مهارات تواصل جيدة، ويفضل معرفة أساسية بالعمل الحر.',
         'Commitment to schedule, good communication, and preferably basic freelance knowledge.',
         'digital', 'حائل - مقر جمعية دليل', DATE_ADD(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 17 DAY), '16:00:00', '20:00:00', 'أسبوعان (12 ساعة)', 'Two weeks (12 hours)', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 12, 15, 'open', 2),
        (1, 'تنظيم ملتقى المستقلين بحائل', 'Hail Freelancers Meetup',
         'فرصة تطوعية لتنظيم ملتقى المستقلين: الاستقبال، التنسيق، وتوثيق الفعالية.',
         'A volunteer opportunity to organize the freelancers meetup: reception, coordination, and event documentation.',
         'إنجاح ملتقى المستقلين وتقديم تجربة منظمة للمشاركين.',
         'Deliver a well-organized freelancers meetup experience.',
         'استقبال الضيوف، تنظيم التسجيل، والتنسيق مع المتحدثين.',
         'Guest reception, registration, and speaker coordination.',
         'القدرة على العمل ضمن فريق والحضور المبكر يوم الفعالية.',
         'Teamwork skills and early attendance on the event day.',
         'events', 'حائل - قاعة المؤتمرات', DATE_ADD(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 11 DAY), '09:00:00', '17:00:00', 'يومان', 'Two days', DATE_ADD(CURDATE(), INTERVAL 8 DAY), 8, 20, 'open', 2),
        (1, 'إرشاد رقمي للمستقلين الجدد', 'Digital Mentoring for New Freelancers',
         'مرافقة المستقلين الجدد وتقديم ساعات إرشاد تطوعية عن بُعد.',
         'Mentor new freelancers and provide remote volunteer advisory hours.',
         'دعم المستقلين الجدد لتجاوز بداية مسارهم المهني.',
         'Support new freelancers at the start of their career path.',
         'جلسات إرشاد عن بُعد، مراجعة الملفات، والإجابة على الاستفسارات.',
         'Remote mentoring sessions, profile reviews, and Q&A support.',
         'خبرة مناسبة في مجال رقمي، اتصال إنترنت مستقر، والالتزام بالمواعيد.',
         'Relevant digital experience, stable internet, and schedule commitment.',
         'education', 'عن بُعد', DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 30 DAY), '18:00:00', '21:00:00', 'شهر مرن', 'Flexible month', DATE_ADD(CURDATE(), INTERVAL 20 DAY), 10, 8, 'open', 2),
        (2, 'حملة تشجير أحياء حائل', 'Hail Neighborhood Tree Planting',
         'مشاركة مجتمعية في زراعة الأشجار وتوعية السكان بأهمية الغطاء النباتي.',
         'A community campaign to plant trees and raise awareness about green cover.',
         'زيادة الغطاء النباتي وتعزيز الوعي البيئي في أحياء حائل.',
         'Increase green cover and environmental awareness in Hail neighborhoods.',
         'زراعة الأشجار، توزيع الشتلات، والمشاركة في التوعية الميدانية.',
         'Tree planting, seedling distribution, and field awareness.',
         'اللياقة المناسبة للعمل الميداني والالتزام بتعليمات السلامة.',
         'Fitness for field work and adherence to safety instructions.',
         'environment', 'أحياء حائل', DATE_ADD(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 8 DAY), '07:00:00', '12:00:00', 'يوم واحد', 'One day', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 6, 30, 'open', 1)");

    $root->exec("INSERT INTO applications (opportunity_id, user_id, message, status)
        VALUES (1, 4, 'أرغب في المشاركة كمدربة مساعدة في دورة العمل الحر.', 'completed')");
    $root->exec("INSERT INTO attendance (application_id, opportunity_id, user_id, attend_date, hours, notes, recorded_by)
        VALUES (1, 1, 4, CURDATE(), 12, 'إتمام دورة أساسيات العمل الحر', 2)");
    $root->exec("INSERT INTO certificates (user_id, opportunity_id, application_id, volunteer_name, certificate_code, hours, issued_at, issued_by)
        VALUES (4, 1, 1, 'سارة العلي', 'ATAH2026SA', 12, CURDATE(), 2)");
}
