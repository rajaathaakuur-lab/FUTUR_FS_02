-- Mini CRM — Client Lead Management System
-- Import via phpMyAdmin or: mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS mini_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_crm;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS leads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(40) DEFAULT NULL,
    source VARCHAR(80) DEFAULT 'Website Contact Form',
    status ENUM('new', 'contacted', 'converted') NOT NULL DEFAULT 'new',
    message TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at),
    INDEX idx_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lead_id INT UNSIGNED NOT NULL,
    content TEXT NOT NULL,
    created_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notes_lead FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE,
    CONSTRAINT fk_notes_user FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_lead (lead_id)
) ENGINE=InnoDB;

-- Default admin: username=admin  password=admin123
INSERT INTO users (username, email, password_hash) VALUES
('admin', 'admin@minicrm.local', '$2y$10$r20Nb6se2HpIfwmOPepOHu/f2X4.GjYfnEEI5oSsbZu.pf92V8znu')
ON DUPLICATE KEY UPDATE username = username;

-- Sample leads for demo (optional)
INSERT INTO leads (name, email, phone, source, status, message, created_at) VALUES
('Aisha Rahman', 'aisha@example.com', '+91 98765 43210', 'Website Contact Form', 'new', 'Interested in a website redesign for our boutique.', NOW() - INTERVAL 2 HOUR),
('Rahul Mehta', 'rahul.mehta@startup.io', '+91 91234 56789', 'LinkedIn', 'contacted', 'Looking for a CRM integration quote.', NOW() - INTERVAL 1 DAY),
('Priya Desai', 'priya@agency.co', NULL, 'Referral', 'converted', 'Signed on for monthly retainer.', NOW() - INTERVAL 5 DAY),
('James Okonkwo', 'james.o@techhub.com', '+1 555 0102', 'Website Contact Form', 'new', 'Need help with lead capture forms.', NOW() - INTERVAL 30 MINUTE),
('Sofia Alvarez', 'sofia@brandstudio.com', NULL, 'Instagram', 'contacted', 'Follow-up scheduled for next week.', NOW() - INTERVAL 3 DAY);
