<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/mailer.php';

$pageTitle = 'Contact';
$errors = [];
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name)) $errors[] = 'Le nom est requis.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Un email valide est requis.';
    if (empty($subject)) $errors[] = 'Le sujet est requis.';
    if (empty($message)) $errors[] = 'Le message est requis.';

    if (empty($errors)) {
        // Enregistrer en base
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $subject, $message]);

        $siteName  = getSetting('site_name', 'Kibondo');
        $siteEmail = getSetting('site_email', 'contact@kibondo.com');

        // ── 1. Notification à l'admin ───────────────────────────────────────
        $adminContent = '
            <h2>📩 Nouveau message de contact</h2>
            <p>Un nouveau message a été reçu sur le site <strong>' . htmlspecialchars($siteName) . '</strong>.</p>
            <table>
                <tr><th>Champ</th><th>Valeur</th></tr>
                <tr><td><strong>Nom</strong></td><td>' . htmlspecialchars($name) . '</td></tr>
                <tr><td><strong>Email</strong></td><td>' . htmlspecialchars($email) . '</td></tr>
                <tr><td><strong>Téléphone</strong></td><td>' . (empty($phone) ? '<em>Non renseigné</em>' : htmlspecialchars($phone)) . '</td></tr>
                <tr><td><strong>Sujet</strong></td><td>' . htmlspecialchars($subject) . '</td></tr>
                <tr><td><strong>Message</strong></td><td>' . nl2br(htmlspecialchars($message)) . '</td></tr>
            </table>
            <div class="alert-box">
                <strong>Action requise :</strong> Connectez-vous à l\'administration pour répondre à ce message.
            </div>';

        send_mail(
            [$siteEmail],
            "Nouveau message de contact – $siteName",
            $adminContent
        );

        // ── 2. Confirmation au client ────────────────────────────────────────
        $clientContent = '
            <h2>✅ Message bien reçu !</h2>
            <p>Bonjour <strong>' . htmlspecialchars($name) . '</strong>,</p>
            <p>Nous avons bien reçu votre message concernant : <strong>' . htmlspecialchars($subject) . '</strong></p>
            <div class="alert-box success">
                Notre équipe vous répondra dans les meilleurs délais, généralement sous <strong>24 à 48 heures</strong>.
            </div>
            <p>Si votre demande est urgente, n\'hésitez pas à nous appeler directement.</p>
            <p>Merci de nous avoir contactés !</p>';

        send_mail(
            [$email],
            "Nous avons reçu votre message – $siteName",
            $clientContent
        );

        setFlash('success', 'Votre message a été envoyé avec succès ! Nous vous répondrons rapidement.');
        redirect(BASE_URL . '/contact.php');
    }
}

// Charger les FAQs actives
$faqs = $pdo->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>


<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/">Accueil</a>
            <span class="separator">/</span>
            <span class="current">Contact</span>
        </div>
        <h1>Contactez-Nous</h1>
        <p>Nous sommes à votre écoute pour répondre à toutes vos questions</p>
    </div>
</div>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info fade-up">
                <h2>Parlons de Votre Projet</h2>
                <p>N'hésitez pas à nous contacter pour toute question, demande de devis ou information complémentaire sur nos services.</p>

                <div class="contact-item">
                    <div class="contact-item-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h4>Adresse</h4>
                        <p><?= sanitize($settings['site_address'] ?? 'Bujumbura, Burundi') ?></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h4>Téléphone</h4>
                        <p><?= sanitize($settings['site_phone'] ?? '+257 79 000 000') ?></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h4>Email</h4>
                        <p><?= sanitize($settings['site_email'] ?? 'contact@kibondo.com') ?></p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <h4>WhatsApp</h4>
                        <p><?= sanitize($settings['site_whatsapp'] ?? '+257 79 000 000') ?></p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-wrapper fade-up">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= implode('<br>', $errors) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nom Complet *</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Votre nom" value="<?= sanitize($_POST['name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="votre@email.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="+257 XX XXX XXX" value="<?= sanitize($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="subject">Sujet *</label>
                            <input type="text" id="subject" name="subject" class="form-control" placeholder="Sujet du message" value="<?= sanitize($_POST['subject'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" class="form-control" placeholder="Votre message..." required><?= sanitize($_POST['message'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
                        <i class="fas fa-paper-plane"></i> Envoyer le Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($faqs)): ?>
<!-- =============================================
     Section FAQ — Accordéon Premium
     ============================================= -->
<section class="section faq-section">
    <div class="container">

        <div class="section-header fade-up">
            <span class="section-badge">
                <i class="fas fa-question-circle"></i> FAQ
            </span>
            <h2>Questions Fréquentes</h2>
            <p>Retrouvez rapidement les réponses à vos questions les plus courantes.</p>
        </div>

        <div class="faq-wrapper fade-up">
            <?php foreach ($faqs as $i => $faq): ?>
            <div class="faq-item" style="animation-delay:<?= $i * 0.07 ?>s;">
                <button class="faq-question" onclick="toggleFaq(this)" aria-expanded="false">
                    <div class="faq-question-inner">
                        <span class="faq-num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                        <span class="faq-text"><?= sanitize($faq['question']) ?></span>
                    </div>
                    <span class="faq-toggle-icon">
                        <i class="fas fa-plus"></i>
                    </span>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <?= nl2br(sanitize($faq['answer'])) ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="faq-cta fade-up">
            <div class="faq-cta-card">
                <div class="faq-cta-icon"><i class="fas fa-headset"></i></div>
                <div>
                    <h4>Vous ne trouvez pas votre réponse ?</h4>
                    <p>Notre équipe est disponible pour vous aider personnellement.</p>
                </div>
                <a href="#" onclick="document.querySelector('.contact-form-wrapper').scrollIntoView({behavior:'smooth'});return false;"
                   class="btn btn-primary">
                    <i class="fas fa-envelope"></i> Nous écrire
                </a>
            </div>
        </div>

    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>


