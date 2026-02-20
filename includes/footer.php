<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content fade-up">
            <h2>Prêt à Transformer votre Entreprise ?</h2>
            <p>Contactez-nous dès aujourd'hui pour discuter de vos besoins et découvrir comment nous pouvons vous accompagner vers le succès.</p>
            <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/contact.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-paper-plane"></i> Nous Contacter
                </a>
                <a href="tel:<?= sanitize($settings['site_phone'] ?? '') ?>" class="btn btn-secondary btn-lg">
                    <i class="fas fa-phone"></i> Appelez-nous
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- About -->
            <div class="footer-about">
                <div class="footer-brand">
                    <span class="brand-icon" style="width:36px;height:36px;background:linear-gradient(135deg,#6c63ff,#00d2ff);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:0.9rem;color:#fff;">
                        <i class="fas fa-bolt"></i>
                    </span>
                    <?= sanitize($settings['site_name'] ?? 'Kibondo') ?>
                </div>
                <p><?= sanitize($settings['site_description'] ?? 'Votre partenaire commercial de confiance.') ?></p>
                <div class="footer-social">
                    <a href="<?= sanitize($settings['site_facebook'] ?? '#') ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= sanitize($settings['site_twitter'] ?? '#') ?>" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="<?= sanitize($settings['site_instagram'] ?? '#') ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?= sanitize($settings['site_linkedin'] ?? '#') ?>" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4>Liens Rapides</h4>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>/"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                    <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i> Services</a></li>
                    <li><a href="<?= BASE_URL ?>/articles.php"><i class="fas fa-chevron-right"></i> Articles</a></li>
                    <li><a href="<?= BASE_URL ?>/about.php"><i class="fas fa-chevron-right"></i> À Propos</a></li>
                    <li><a href="<?= BASE_URL ?>/contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h4>Nos Services</h4>
                <ul class="footer-links">
                    <?php
                    $footerServices = $pdo->query("SELECT title, slug FROM services WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 5")->fetchAll();
                    foreach ($footerServices as $fs):
                    ?>
                    <li><a href="<?= BASE_URL ?>/services.php"><i class="fas fa-chevron-right"></i> <?= sanitize($fs['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4>Contact</h4>
                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <p><?= sanitize($settings['site_address'] ?? 'Bujumbura, Burundi') ?></p>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-phone"></i>
                    <p><?= sanitize($settings['site_phone'] ?? '+257 79 000 000') ?></p>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>
                    <p><?= sanitize($settings['site_email'] ?? 'contact@kibondo.com') ?></p>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= sanitize($settings['site_name'] ?? 'Kibondo') ?>. Tous droits réservés.</p>
            <p>
                <a href="<?= BASE_URL ?>/about.php">Politique de confidentialité</a>
            </p>
        </div>
    </div>
</footer>

<!-- JavaScript -->
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
