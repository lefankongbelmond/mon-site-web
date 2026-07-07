<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/mailer.php';

$content = araild_content();
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();

    $name = post('name');
    $email = post('email');
    $phone = post('phone');
    $subject = post('subject');
    $message = post('message');

    if ($name === '') $errors[] = "Le nom est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Adresse e-mail invalide.";
    if ($message === '') $errors[] = "Le message ne peut pas être vide.";

    if (!$errors) {
        $pdo = getDB();
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (:name, :email, :phone, :subject, :message)");
        $stmt->execute(['name' => $name, 'email' => $email, 'phone' => $phone, 'subject' => $subject, 'message' => $message]);

        $body = "<h3>Nouveau message depuis le site ARAILD</h3>"
              . "<p><strong>Nom :</strong> " . e($name) . "</p>"
              . "<p><strong>E-mail :</strong> " . e($email) . "</p>"
              . "<p><strong>Téléphone :</strong> " . e($phone) . "</p>"
              . "<p><strong>Sujet :</strong> " . e($subject) . "</p>"
              . "<p><strong>Message :</strong><br>" . nl2br(e($message)) . "</p>";
        send_mail(MAIL_TO, 'Nouveau message de contact — ' . ($subject !== '' ? $subject : 'Site web'), $body, $email, $name);

        $success = true;
    }
}

$pageTitle = "Contact — ARAILD";
$metaDescription = "Contactez ARAILD : téléphone, WhatsApp, e-mail, adresse du siège et de nos antennes régionales au Cameroun.";
$activeMenu = 'contact';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/contact-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Contact</li></ul>
        <h1>Contactez-nous</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Une question, un partenariat, une opportunité ? Notre équipe vous répond rapidement.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid" style="grid-template-columns:1fr 1.3fr;gap:56px;align-items:flex-start">
            <div data-aos="fade-right">
                <div class="card" style="margin-bottom:20px">
                    <div class="icon-badge"><i class="fa-solid fa-location-dot"></i></div>
                    <h3 style="font-size:1.05rem">Siège social</h3>
                    <p style="color:var(--gray-600);margin:0"><?= e($content['contacts']['siege']['adresse']) ?><br><?= e($content['contacts']['siege']['bp']) ?></p>
                </div>
                <div class="card" style="margin-bottom:20px">
                    <div class="icon-badge"><i class="fa-solid fa-phone"></i></div>
                    <h3 style="font-size:1.05rem">Téléphone</h3>
                    <p style="margin:0"><a href="tel:<?= ORG_PHONE_LINK ?>"><?= ORG_PHONE ?></a></p>
                </div>
                <div class="card" style="margin-bottom:20px">
                    <div class="icon-badge"><i class="fa-brands fa-whatsapp"></i></div>
                    <h3 style="font-size:1.05rem">WhatsApp</h3>
                    <p style="margin:0"><a href="https://wa.me/<?= ORG_WHATSAPP ?>" target="_blank" rel="noopener">Discuter avec nous</a></p>
                </div>
                <div class="card">
                    <div class="icon-badge"><i class="fa-solid fa-envelope"></i></div>
                    <h3 style="font-size:1.05rem">E-mail</h3>
                    <p style="margin:0"><a href="mailto:<?= ORG_EMAIL ?>"><?= ORG_EMAIL ?></a><br><a href="mailto:<?= ORG_EMAIL_SECONDARY ?>"><?= ORG_EMAIL_SECONDARY ?></a></p>
                </div>
            </div>

            <div class="card" data-aos="fade-left" style="padding:40px">
                <h3>Envoyez-nous un message</h3>
                <?php if ($success): ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Votre message a bien été envoyé. Merci de nous avoir contactés, nous reviendrons vers vous rapidement.</div>
                <?php else: ?>
                <?php if ($errors): ?>
                <div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>
                <form method="POST" data-validate>
                    <?= csrf_field() ?>
                    <div class="form-row">
                        <div class="form-group"><label for="name">Nom complet *</label><input class="form-control" type="text" id="name" name="name" required value="<?= e(post('name')) ?>"></div>
                        <div class="form-group"><label for="email">E-mail *</label><input class="form-control" type="email" id="email" name="email" required value="<?= e(post('email')) ?>"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label for="phone">Téléphone</label><input class="form-control" type="tel" id="phone" name="phone" value="<?= e(post('phone')) ?>"></div>
                        <div class="form-group"><label for="subject">Sujet</label><input class="form-control" type="text" id="subject" name="subject" value="<?= e(post('subject')) ?>"></div>
                    </div>
                    <div class="form-group"><label for="message">Message *</label><textarea class="form-control" id="message" name="message" required><?= e(post('message')) ?></textarea></div>
                    <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-paper-plane"></i> Envoyer le message</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow">Nos antennes</p>
            <h2>ARAILD près de chez vous</h2>
        </div>
        <div class="grid grid-3">
            <?php foreach ($content['contacts']['antennes'] as $i => $antenne): ?>
            <div class="card" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="icon-badge"><i class="fa-solid fa-map-pin"></i></div>
                <h3 style="font-size:1.1rem">Antenne de <?= e($antenne['ville']) ?></h3>
                <p style="color:var(--gray-600);margin-bottom:6px"><?= e($antenne['adresse']) ?></p>
                <p style="margin:0"><a href="tel:<?= e(str_replace(' ', '', $antenne['tel'])) ?>"><i class="fa-solid fa-phone"></i> <?= e($antenne['tel']) ?></a></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="tight">
    <div class="container">
        <div class="card" style="padding:0;overflow:hidden;border-radius:var(--radius)" data-aos="fade-up">
            <iframe title="Localisation ARAILD - Bafoussam, Cameroun" src="https://www.google.com/maps?q=Bafoussam,Cameroun&output=embed" width="100%" height="420" style="border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
