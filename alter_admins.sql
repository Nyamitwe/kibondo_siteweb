-- =============================================
-- Script de migration - Kibondo Admin
-- À importer dans phpMyAdmin (kibondo_db)
-- =============================================

USE kibondo_db;

-- 1. Ajouter la colonne role à la table admins (si elle n'existe pas)
ALTER TABLE admins
    ADD COLUMN IF NOT EXISTS role ENUM('superadmin', 'editor') NOT NULL DEFAULT 'editor';

-- 2. Passer l'admin existant en superadmin
UPDATE admins SET role = 'superadmin' WHERE email = 'admin@kibondo.com';

-- 3. Créer la table permissions (si elle n'existe pas)
CREATE TABLE IF NOT EXISTS permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    perm_key VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_perm (admin_id, perm_key),
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Créer la table slides (si elle n'existe pas)
CREATE TABLE IF NOT EXISTS slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    link VARCHAR(255) DEFAULT NULL,
    link_text VARCHAR(100) DEFAULT 'En savoir plus',
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Créer la table faqs (si elle n'existe pas)
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    category VARCHAR(100) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
