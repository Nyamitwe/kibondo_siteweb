-- =============================================
-- Base de données: kibondo_db
-- Site Web Commercial Kibondo
-- =============================================

CREATE DATABASE IF NOT EXISTS kibondo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kibondo_db;

-- Table des administrateurs
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('superadmin', 'editor') NOT NULL DEFAULT 'editor',
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des permissions par admin
CREATE TABLE IF NOT EXISTS permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    perm_key VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_perm (admin_id, perm_key),
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    type ENUM('service', 'article') NOT NULL DEFAULT 'service',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT DEFAULT NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    price DECIMAL(12,2) DEFAULT NULL,
    price_label VARCHAR(100) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    icon VARCHAR(100) DEFAULT 'fa-cogs',
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table des articles
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT DEFAULT NULL,
    admin_id INT DEFAULT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(270) NOT NULL UNIQUE,
    excerpt TEXT DEFAULT NULL,
    content LONGTEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    is_published TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table des messages de contact
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des paramètres du site
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT DEFAULT NULL
) ENGINE=InnoDB;

-- Table des réinitialisations de mot de passe
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_token (token),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- =============================================
-- Données par défaut
-- =============================================

-- Admin par défaut (mot de passe: admin123)
INSERT INTO admins (username, email, password, role) VALUES
('Admin', 'admin@kibondo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin');

-- Paramètres par défaut
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Kibondo'),
('site_description', 'Votre partenaire commercial de confiance'),
('site_email', 'contact@kibondo.com'),
('site_phone', '+257 79 000 000'),
('site_address', 'Bujumbura, Burundi'),
('site_facebook', '#'),
('site_twitter', '#'),
('site_instagram', '#'),
('site_linkedin', '#'),
('site_whatsapp', '+25779000000'),
('hero_title', 'Solutions Commerciales Innovantes'),
('hero_subtitle', 'Nous offrons des services de qualité supérieure pour propulser votre entreprise vers le succès.'),
('about_text', 'Kibondo est une entreprise commerciale de premier plan, spécialisée dans la fourniture de solutions innovantes et de services de qualité. Avec une équipe passionnée et expérimentée, nous nous engageons à offrir à nos clients une expérience exceptionnelle.');

-- Catégories par défaut
INSERT INTO categories (name, slug, type) VALUES
('Consulting', 'consulting', 'service'),
('Marketing', 'marketing', 'service'),
('Technologie', 'technologie', 'service'),
('Commerce', 'commerce', 'service'),
('Actualités', 'actualites', 'article'),
('Conseils', 'conseils', 'article'),
('Innovation', 'innovation', 'article');

-- Services d'exemple
INSERT INTO services (category_id, title, slug, description, price, price_label, icon, is_featured, sort_order) VALUES
(1, 'Conseil Stratégique', 'conseil-strategique', 'Nous vous accompagnons dans la définition de votre stratégie commerciale pour atteindre vos objectifs de croissance. Notre équipe d''experts analyse votre marché et propose des solutions sur mesure.', 150000, 'À partir de', 'fa-chess-king', 1, 1),
(2, 'Marketing Digital', 'marketing-digital', 'Boostez votre présence en ligne avec nos solutions de marketing digital complètes : SEO, réseaux sociaux, publicité en ligne et création de contenu engageant.', 200000, 'À partir de', 'fa-bullhorn', 1, 2),
(3, 'Solutions IT', 'solutions-it', 'Développement de logiciels, applications web et mobiles, infrastructure cloud et support technique pour moderniser votre entreprise.', 500000, 'À partir de', 'fa-laptop-code', 1, 3),
(4, 'Import & Export', 'import-export', 'Service complet d''import-export avec gestion logistique, dédouanement et livraison. Nous connectons votre entreprise aux marchés internationaux.', 300000, 'Sur devis', 'fa-globe', 1, 4),
(1, 'Formation Professionnelle', 'formation-professionnelle', 'Programmes de formation sur mesure pour développer les compétences de vos équipes : leadership, vente, gestion de projet et nouvelles technologies.', 100000, 'Par session', 'fa-graduation-cap', 0, 5),
(2, 'Branding & Identité', 'branding-identite', 'Création et refonte de votre identité visuelle : logo, charte graphique, packaging et supports de communication.', 250000, 'À partir de', 'fa-palette', 0, 6);

-- Articles d'exemple
INSERT INTO articles (category_id, admin_id, title, slug, excerpt, content, is_published) VALUES
(5, 1, 'Kibondo lance ses nouveaux services digitaux', 'kibondo-lance-nouveaux-services-digitaux', 'Découvrez notre nouvelle gamme de services digitaux conçus pour transformer votre entreprise.', '<p>Nous sommes ravis d''annoncer le lancement de notre nouvelle gamme de services digitaux. Ces services ont été conçus pour répondre aux besoins croissants de digitalisation des entreprises.</p><p>Notre équipe d''experts a travaillé pendant plusieurs mois pour développer des solutions innovantes qui vous aideront à :</p><ul><li>Automatiser vos processus métier</li><li>Améliorer votre présence en ligne</li><li>Optimiser votre relation client</li><li>Analyser vos données pour de meilleures décisions</li></ul><p>N''hésitez pas à nous contacter pour en savoir plus sur ces nouveaux services.</p>', 1),
(6, 1, '5 Stratégies pour Développer votre Business', '5-strategies-developper-business', 'Les meilleures stratégies pour accélérer la croissance de votre entreprise en 2026.', '<p>Dans un environnement commercial en constante évolution, il est essentiel d''adopter les bonnes stratégies pour rester compétitif. Voici nos 5 recommandations :</p><h3>1. Investir dans le Digital</h3><p>La transformation digitale n''est plus une option. Investissez dans les outils numériques pour optimiser vos opérations.</p><h3>2. Diversifier vos Offres</h3><p>Ne mettez pas tous vos œufs dans le même panier. Explorez de nouveaux marchés et produits.</p><h3>3. Fidéliser vos Clients</h3><p>Un client fidèle coûte 5 fois moins cher qu''un nouveau client. Mettez en place un programme de fidélisation.</p><h3>4. Former vos Équipes</h3><p>Investissez dans la formation continue de vos collaborateurs pour maintenir un avantage compétitif.</p><h3>5. Innover Constamment</h3><p>L''innovation est le moteur de la croissance. Encouragez la créativité au sein de votre organisation.</p>', 1),
(7, 1, 'L''Innovation au Cœur de Notre Stratégie', 'innovation-coeur-strategie', 'Comment l''innovation guide chaque décision chez Kibondo.', '<p>Chez Kibondo, l''innovation n''est pas un simple mot à la mode. C''est le fondement de notre approche commerciale et la raison pour laquelle nos clients nous font confiance.</p><p>Nous investissons continuellement dans la recherche et le développement pour proposer des solutions toujours plus performantes et adaptées aux besoins du marché.</p><p>Notre laboratoire d''innovation travaille sur plusieurs projets passionnants que nous aurons le plaisir de vous présenter dans les mois à venir.</p>', 1);
