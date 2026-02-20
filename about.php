<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'À Propos';

include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/">Accueil</a>
            <span class="separator">/</span>
            <span class="current">À Propos</span>
        </div>
        <h1>À Propos de Nous</h1>
        <p>Découvrez notre histoire, notre mission et nos valeurs</p>
    </div>
</div>

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image fade-up">
                <i class="fas fa-building"></i>
            </div>
            <div class="about-content fade-up">
                <span class="section-badge"><i class="fas fa-info-circle"></i> Notre Histoire</span>
                <h2>Qui est <?= sanitize($settings['site_name'] ?? 'Kibondo') ?> ?</h2>
                <p><?= sanitize($settings['about_text'] ?? 'Nous sommes une entreprise commerciale de premier plan, spécialisée dans la fourniture de solutions innovantes et de services de qualité.') ?></p>
                <p>Notre engagement envers l'excellence et la satisfaction client nous a permis de bâtir une réputation solide et de fidéliser une clientèle diversifiée à travers la région.</p>

                <div class="about-features">
                    <div class="about-feature">
                        <i class="fas fa-check"></i>
                        <span>Expertise Prouvée</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check"></i>
                        <span>Service Personnalisé</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check"></i>
                        <span>Prix Compétitifs</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check"></i>
                        <span>Support 24/7</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section section-gray">
    <div class="container">
        <div class="section-header fade-up">
            <span class="section-badge"><i class="fas fa-bullseye"></i> Mission & Vision</span>
            <h2>Ce Qui Nous Guide</h2>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:30px;">
            <div class="service-card fade-up">
                <div class="service-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3>Notre Mission</h3>
                <p>Fournir des solutions commerciales innovantes et un service de qualité supérieure pour aider nos clients à atteindre leurs objectifs de croissance et de développement.</p>
            </div>
            <div class="service-card fade-up" style="animation-delay:0.1s">
                <div class="service-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Notre Vision</h3>
                <p>Devenir le partenaire commercial de référence dans la région, reconnu pour notre excellence, notre innovation et notre impact positif sur les entreprises que nous accompagnons.</p>
            </div>
            <div class="service-card fade-up" style="animation-delay:0.2s">
                <div class="service-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Nos Valeurs</h3>
                <p>Intégrité, excellence, innovation et engagement client sont les piliers sur lesquels repose chacune de nos actions et décisions au quotidien.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:30px;text-align:center;">
            <div class="fade-up">
                <div style="font-size:3rem;font-weight:900;color:var(--primary);margin-bottom:8px;" data-count="150" data-suffix="+">0</div>
                <div style="font-size:0.92rem;color:var(--text-secondary);font-weight:600;">Clients Satisfaits</div>
            </div>
            <div class="fade-up" style="animation-delay:0.1s">
                <div style="font-size:3rem;font-weight:900;color:var(--primary);margin-bottom:8px;" data-count="200" data-suffix="+">0</div>
                <div style="font-size:0.92rem;color:var(--text-secondary);font-weight:600;">Projets Réalisés</div>
            </div>
            <div class="fade-up" style="animation-delay:0.2s">
                <div style="font-size:3rem;font-weight:900;color:var(--primary);margin-bottom:8px;" data-count="5" data-suffix=" ans">0</div>
                <div style="font-size:0.92rem;color:var(--text-secondary);font-weight:600;">D'Expérience</div>
            </div>
            <div class="fade-up" style="animation-delay:0.3s">
                <div style="font-size:3rem;font-weight:900;color:var(--primary);margin-bottom:8px;" data-count="20" data-suffix="">0</div>
                <div style="font-size:0.92rem;color:var(--text-secondary);font-weight:600;">Collaborateurs</div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
