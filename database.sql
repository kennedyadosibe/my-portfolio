CREATE DATABASE IF NOT EXISTS ken_portfolio
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ken_portfolio;

CREATE TABLE IF NOT EXISTS contact_messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contact_created_at (created_at),
    INDEX idx_contact_is_read (is_read)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    singleton_key TINYINT UNSIGNED NOT NULL DEFAULT 1,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    mfa_secret VARCHAR(64) NULL,
    last_login_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_admin_singleton (singleton_key)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_resets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id BIGINT UNSIGNED NOT NULL,
    selector_hash CHAR(64) NOT NULL UNIQUE,
    email_code_hash VARCHAR(255) NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    request_ip VARCHAR(45) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_password_resets_admin
        FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_password_resets_admin_created (admin_id, created_at),
    INDEX idx_password_resets_expiry (expires_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS site_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    project_type VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    summary TEXT NOT NULL,
    project_role VARCHAR(150) NULL,
    project_status VARCHAR(100) NULL,
    project_outcome TEXT NULL,
    project_url VARCHAR(500) NULL,
    technologies TEXT NOT NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_projects_published_order (is_published, sort_order)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    excerpt TEXT NOT NULL,
    content MEDIUMTEXT NOT NULL,
    image_path VARCHAR(255) NULL,
    image_alt VARCHAR(255) NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_reports_status_published (status, published_at)
) ENGINE=InnoDB;

INSERT INTO site_settings (setting_key, setting_value) VALUES
    ('hero_badge', 'Software built around real work'),
    ('hero_intro', 'I''m Kennedy Adosibe Awine, a Ghanaian software developer growing into cybersecurity analysis and cloud engineering.'),
    ('hero_headline_line1', 'Useful software starts'),
    ('hero_headline_line2', 'with a real problem.'),
    ('hero_copy', 'Through KentechX, I build practical web and Android tools while developing Cisco cybersecurity analyst skills and exploring cloud engineering. AI engineering is a direction I hope to explore next.'),
    ('about_title', 'Technology should fit the work, not complicate it.'),
    ('about_lead', 'KentechX is where I turn everyday problems into software people can understand and use.'),
    ('about_body_1', 'I start by learning how the work happens now: who is involved, what slows them down and what information needs to move. Then I shape the forms, dashboards, permissions and database around that real workflow.'),
    ('about_body_2', 'My Cisco-focused cybersecurity and networking studies help me look beyond the screen. I am growing toward cloud engineering, with an interest in how secure infrastructure, reliable applications and responsible AI can work together.'),
    ('journey_title', 'My path into technology.'),
    ('journey_intro', 'It started with computer hardware in Bolgatanga and grew into software, networks and a desire to build technology that makes a useful difference.'),
    ('journey_body_1', 'My journey in technology began at Bolgatanga Technical Institute, where I studied Computer Hardware and developed a strong interest in computers, networking and practical problem-solving. After completing BOTECH in 2024, I continued my education at Accra Technical University, where I am pursuing a BTech in Computer Science.'),
    ('journey_body_2', 'At ATU, I have expanded my knowledge in programming, web development, databases, networking, cloud computing and software development. I have also built practical projects, including web applications, Android systems, student management platforms and technology-based solutions for real problems.'),
    ('journey_body_3', 'I use modern tools, including artificial intelligence, to support research, development, debugging and productivity, while ensuring that I understand, test and improve the solutions I create.'),
    ('journey_body_4', 'I am building a career across software development, cybersecurity and cloud engineering. I am also interested in exploring AI engineering in the future, while continuing to create useful technology for Ghana and beyond.'),
    ('contact_title', 'What are you trying to improve?'),
    ('contact_copy', 'Tell me about the work, the bottleneck or the idea. I can help you think through a practical system that fits the people who will use it.'),
    ('contact_email', 'adosibeken@gmail.com'),
    ('github_url', 'https://github.com/kennedyadosibe'),
    ('linkedin_url', 'https://www.linkedin.com/in/kennedy-awine-adosibe-836164348'),
    ('cv_path', 'assets/documents/Kennedy-Adosibe-Awine-CV-Updated.pdf'),
    ('cv_original_name', 'Kennedy-Adosibe-Awine-CV-Updated.pdf'),
    ('cv_updated_at', '')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);

INSERT INTO projects (id, title, slug, project_type, category, summary, project_role, project_status, project_outcome, project_url, technologies, is_published, sort_order) VALUES
    (1, 'Ken', 'ken-android-voice-assistant', 'Android', 'android', 'Speaking to a phone should save time, not create mistakes. KEN lets users call contacts, open apps, set alarms, create reminders and control simple phone actions, while checking names before sensitive actions.', 'Android developer', 'Developed', 'Safer voice actions through contact-matching checks that prevent unintended calls.', NULL, '["Java 17","Android SDK","Speech APIs"]', 1, 1),
    (2, 'Daymark', 'daymark-student-planner', 'Web + Android', 'web android', 'Deadlines often feel like one large task. Daymark breaks assignments into smaller study sessions, places them before the due date and helps students see when their workload is becoming risky.', 'Full-stack and Android developer', 'Developed', 'Turns academic workload into prioritised schedules, reminders and early risk signals.', NULL, '["PHP","MySQL","Java","SQLite"]', 1, 2),
    (3, 'BOTECH Digital Campus', 'botech-digital-campus', 'Web Platform', 'web', 'School records become difficult when notices, marks and user accounts are scattered. BOTECH Digital Campus brings those workflows together so staff and students can find what they need more easily.', 'Full-stack developer', 'Developed', 'Centralises role-based academic, results and school-content workflows in one platform.', 'https://github.com/kennedyadosibe/bolgatanga-technical-institute-site', '["PHP","MariaDB","Bootstrap"]', 1, 3),
    (4, 'RichCare', 'richcare-hospital-system', 'Healthcare System', 'web', 'Patient care slows when appointments, records, laboratory results, prescriptions and billing live separately. RichCare connects those steps so hospital staff can work from the same patient journey.', 'Full-stack developer', 'Developed', 'Connects clinical and administrative workflows across hospital departments.', 'https://github.com/kennedyadosibe/RichCare-Hospital-Management-System', '["PHP","MySQL","JavaScript"]', 1, 4),
    (5, 'Trenchkid Foundation', 'trenchkid-foundation', 'Nonprofit Platform', 'web', 'TSF needed a digital home that could tell its story, receive verified donations and stay active without editing code. The platform brings outreach, giving and content management into one secure system.', 'Full-stack developer', 'Developed', 'Combines verified online donations with secure content and administrator controls.', 'https://github.com/kennedyadosibe/TSF-Trenchkid-Support-Foundation-App-', '["PHP","MySQL","Paystack API"]', 1, 5),
    (6, 'Handout Ordering', 'handout-ordering', 'Payment Platform', 'web', 'Buying printed handouts should not depend on paper lists and manual payment checks. This system gives students receipts and collection updates while helping administrators track orders and revenue.', 'Full-stack developer', 'Developed', 'Digitises ordering, payment receipts, collection tracking and administrative reporting.', 'https://github.com/kennedyadosibe/handout_payment_system', '["PHP","MySQL","JavaScript"]', 1, 6)
ON DUPLICATE KEY UPDATE id = VALUES(id);
