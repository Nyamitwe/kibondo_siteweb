-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 20, 2026 at 07:05 PM
-- Server version: 10.4.13-MariaDB
-- PHP Version: 7.4.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kibondo_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `role` enum('superadmin','editor') NOT NULL DEFAULT 'editor',
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `role`, `password`, `avatar`, `created_at`) VALUES
(1, 'Admin', 'ericndayizeye2@gmail.com', 'superadmin', '$2y$10$O/AjTubrKa5d9X9cqOhwO.3ZkGLEOiVeaV.90tHCgXJFxSA0ua./S', NULL, '2026-02-19 18:15:46');

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(270) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT 0,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `category_id`, `admin_id`, `title`, `slug`, `excerpt`, `content`, `image`, `is_published`, `views`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 'Kibondo lance ses nouveaux services digitaux', 'kibondo-lance-nouveaux-services-digitaux', 'Découvrez notre nouvelle gamme de services digitaux conçus pour transformer votre entreprise.', '<p>Nous sommes ravis d\'annoncer le lancement de notre nouvelle gamme de services digitaux. Ces services ont été conçus pour répondre aux besoins croissants de digitalisation des entreprises.</p><p>Notre équipe d\'experts a travaillé pendant plusieurs mois pour développer des solutions innovantes qui vous aideront à :</p><ul><li>Automatiser vos processus métier</li><li>Améliorer votre présence en ligne</li><li>Optimiser votre relation client</li><li>Analyser vos données pour de meilleures décisions</li></ul><p>N\'hésitez pas à nous contacter pour en savoir plus sur ces nouveaux services.</p>', NULL, 1, 2, '2026-02-19 18:15:47', '2026-02-20 13:51:27'),
(2, 6, 1, '5 Stratégies pour Développer votre Business', '5-strategies-developper-business', 'Les meilleures stratégies pour accélérer la croissance de votre entreprise en 2026.', '<p>Dans un environnement commercial en constante évolution, il est essentiel d\'adopter les bonnes stratégies pour rester compétitif. Voici nos 5 recommandations :</p><h3>1. Investir dans le Digital</h3><p>La transformation digitale n\'est plus une option. Investissez dans les outils numériques pour optimiser vos opérations.</p><h3>2. Diversifier vos Offres</h3><p>Ne mettez pas tous vos œufs dans le même panier. Explorez de nouveaux marchés et produits.</p><h3>3. Fidéliser vos Clients</h3><p>Un client fidèle coûte 5 fois moins cher qu\'un nouveau client. Mettez en place un programme de fidélisation.</p><h3>4. Former vos Équipes</h3><p>Investissez dans la formation continue de vos collaborateurs pour maintenir un avantage compétitif.</p><h3>5. Innover Constamment</h3><p>L\'innovation est le moteur de la croissance. Encouragez la créativité au sein de votre organisation.</p>', NULL, 1, 0, '2026-02-19 18:15:47', '2026-02-19 18:15:47'),
(3, 7, 1, 'L\'Innovation au Cœur de Notre Stratégie', 'innovation-coeur-strategie', 'Comment l\'innovation guide chaque décision chez Kibondo.', '<p>Chez Kibondo, l\'innovation n\'est pas un simple mot à la mode. C\'est le fondement de notre approche commerciale et la raison pour laquelle nos clients nous font confiance.</p><p>Nous investissons continuellement dans la recherche et le développement pour proposer des solutions toujours plus performantes et adaptées aux besoins du marché.</p><p>Notre laboratoire d\'innovation travaille sur plusieurs projets passionnants que nous aurons le plaisir de vous présenter dans les mois à venir.</p>', NULL, 1, 0, '2026-02-19 18:15:47', '2026-02-19 18:15:47'),
(4, 5, 1, 'TEST ARICLE', 'test-aricle', 'GGGGGGGGGGGGGGGGG GGGGGGGGGGG GGGGGGGGGGG GG', 'HHHHHHHHHHHHHHHH HHHHHHHHHHH HHHHHHHHHHHHH HHHHHHHHHHHHH HHHHHHHHHHHHHHH', 'articles/699855f9b6960_1771591161.png', 1, 1, '2026-02-20 12:39:21', '2026-02-20 12:50:44');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `type` enum('service','article') NOT NULL DEFAULT 'service',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `type`, `created_at`) VALUES
(1, 'Consulting', 'consulting', 'service', '2026-02-19 18:15:47'),
(2, 'Marketing', 'marketing', 'service', '2026-02-19 18:15:47'),
(3, 'Technologie', 'technologie', 'service', '2026-02-19 18:15:47'),
(4, 'Commerce', 'commerce', 'service', '2026-02-19 18:15:47'),
(5, 'Actualités', 'actualites', 'article', '2026-02-19 18:15:47'),
(6, 'Conseils', 'conseils', 'article', '2026-02-19 18:15:47'),
(7, 'Innovation', 'innovation', 'article', '2026-02-19 18:15:47');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `is_active`, `sort_order`, `created_at`) VALUES
(1, 'Quels sont vos délais de réponse ?', 'Nous répondons à toutes les demandes dans un délai de 24 à 48 heures ouvrables.', 1, 1, '2026-02-20 12:55:15'),
(2, 'Comment puis-je obtenir un devis ?', 'Remplissez le formulaire de contact ci-dessus ou appelez-nous directement. Nous vous fournirons un devis personnalisé sous 48h.', 1, 2, '2026-02-20 12:55:15'),
(3, 'Proposez-vous des services à l\'international ?', 'Oui, nous accompagnons des clients à travers l\'Afrique et au-delà grâce à notre service Import & Export.', 1, 3, '2026-02-20 12:55:15'),
(4, 'Quels modes de paiement acceptez-vous ?', 'Nous acceptons les virements bancaires, Mobile Money et les paiements en espèces pour les clients locaux.', 1, 4, '2026-02-20 12:55:15');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`, `created_at`) VALUES
(8, 'ericndayizeye2@gmail.com', 'd54382aaed0f408b978e0e2108576357908658d0bab0536ec9434aeb8da9dfee', '2026-02-20 20:00:26', '2026-02-20 18:00:26');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `perm_key` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `price_label` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(100) DEFAULT 'fa-cogs',
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `category_id`, `title`, `slug`, `description`, `price`, `price_label`, `image`, `icon`, `is_featured`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Conseil Stratégique', 'conseil-strategique', 'Nous vous accompagnons dans la définition de votre stratégie commerciale pour atteindre vos objectifs de croissance. Notre équipe d\'experts analyse votre marché et propose des solutions sur mesure.', '150000.00', 'À partir de', NULL, 'fa-chess-king', 1, 1, 1, '2026-02-19 18:15:47', '2026-02-19 18:15:47'),
(2, 2, 'Marketing Digital', 'marketing-digital', 'Boostez votre présence en ligne avec nos solutions de marketing digital complètes : SEO, réseaux sociaux, publicité en ligne et création de contenu engageant.', '200000.00', 'À partir de', NULL, 'fa-bullhorn', 1, 1, 2, '2026-02-19 18:15:47', '2026-02-19 18:15:47'),
(3, 3, 'Solutions IT', 'solutions-it', 'Développement de logiciels, applications web et mobiles, infrastructure cloud et support technique pour moderniser votre entreprise.', '500000.00', 'À partir de', NULL, 'fa-laptop-code', 1, 1, 3, '2026-02-19 18:15:47', '2026-02-19 18:15:47'),
(4, 4, 'Import & Export', 'import-export', 'Service complet d\'import-export avec gestion logistique, dédouanement et livraison. Nous connectons votre entreprise aux marchés internationaux.', '300000.00', 'Sur devis', NULL, 'fa-globe', 1, 1, 4, '2026-02-19 18:15:47', '2026-02-19 18:15:47'),
(5, 1, 'Formation Professionnelle', 'formation-professionnelle', 'Programmes de formation sur mesure pour développer les compétences de vos équipes : leadership, vente, gestion de projet et nouvelles technologies.', '100000.00', 'Par session', NULL, 'fa-graduation-cap', 0, 1, 5, '2026-02-19 18:15:47', '2026-02-19 18:15:47'),
(6, 2, 'Branding & Identité', 'branding-identite', 'Création et refonte de votre identité visuelle : logo, charte graphique, packaging et supports de communication.', '250000.00', 'À partir de', NULL, 'fa-palette', 0, 1, 6, '2026-02-19 18:15:47', '2026-02-19 18:15:47');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'site_name', 'BURYOHE'),
(2, 'site_description', 'Votre partenaire commercial de confiance'),
(3, 'site_email', 'ericndayizeye2@gmail.com'),
(4, 'site_phone', '+257 79 000 000'),
(5, 'site_address', 'Bujumbura, Burundi'),
(6, 'site_facebook', '#'),
(7, 'site_twitter', '#'),
(8, 'site_instagram', '#'),
(9, 'site_linkedin', '#'),
(10, 'site_whatsapp', '+25779000000'),
(11, 'hero_title', 'Solutions Commerciales Innovantes'),
(12, 'hero_subtitle', 'Nous offrons des services de qualité supérieure pour propulser votre entreprise vers le succès.'),
(13, 'about_text', 'Kibondo est une entreprise commerciale de premier plan, spécialisée dans la fourniture de solutions innovantes et de services de qualité. Avec une équipe passionnée et expérimentée, nous nous engageons à offrir à nos clients une expérience exceptionnelle.');

-- --------------------------------------------------------

--
-- Table structure for table `slides`
--

CREATE TABLE `slides` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_perm` (`admin_id`,`perm_key`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `slides`
--
ALTER TABLE `slides`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `slides`
--
ALTER TABLE `slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `articles_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `permissions`
--
ALTER TABLE `permissions`
  ADD CONSTRAINT `permissions_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
