</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="/assets/images/logo.png" alt="Logo ARAILD">
                <p>Action pour la Recherche et l'Appui aux Initiatives Locales de Développement. ONG apolitique, laïque et à but non lucratif, engagée depuis 2018 pour des communautés autonomes et résilientes.</p>
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i> <?= ORG_ADDRESS ?> — <?= ORG_BP ?></li>
                    <li><i class="fa-solid fa-phone"></i> <a href="tel:<?= ORG_PHONE_LINK ?>"><?= ORG_PHONE ?></a></li>
                    <li><i class="fa-solid fa-envelope"></i> <a href="mailto:<?= ORG_EMAIL ?>"><?= ORG_EMAIL ?></a></li>
                    <li><i class="fa-brands fa-whatsapp"></i> <a href="https://wa.me/<?= ORG_WHATSAPP ?>" target="_blank" rel="noopener">Discuter sur WhatsApp</a></li>
                </ul>
            </div>

            <div>
                <h4>Liens rapides</h4>
                <ul class="footer-links">
                    <li><a href="/a-propos.php">Qui sommes-nous</a></li>
                    <li><a href="/programmes.php">Nos programmes</a></li>
                    <li><a href="/publications.php">Publications</a></li>
                    <li><a href="/actualites.php">Actualités</a></li>
                    <li><a href="/carrieres.php">Carrières</a></li>
                    <li><a href="/contact.php">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4>Newsletter</h4>
                <p style="font-size:.9rem;color:rgba(255,255,255,.65)">Recevez nos actualités et nos appels à volontariat directement par e-mail.</p>
                <form class="newsletter-form" action="/api/newsletter-subscribe.php" method="POST" data-validate>
                    <input type="email" name="email" placeholder="Votre e-mail" required aria-label="Adresse e-mail">
                    <button type="submit">S'abonner</button>
                </form>
            </div>

            <div>
                <h4>Réseaux sociaux</h4>
                <div class="social-icons">
                    <a href="<?= SOCIAL_FACEBOOK ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="<?= SOCIAL_LINKEDIN ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="<?= SOCIAL_INSTAGRAM ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="<?= SOCIAL_YOUTUBE ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
                <h4 style="margin-top:28px">Nos partenaires</h4>
                <p style="font-size:.9rem;color:rgba(255,255,255,.65)"><a href="/nos-partenaires.php">Voir tous nos partenaires →</a></p>
            </div>
        </div>

        <div class="footer-bottom">
            <span>Copyright © <?= date('Y') ?> ARAILD. Tous droits réservés.</span>
            <div class="footer-bottom-links">
                <a href="/mentions-legales.php">Mentions légales</a>
                <a href="/politique-confidentialite.php">Politique de confidentialité</a>
                <div class="footer-lang" aria-label="Changer de langue">
                    <a href="#" class="active">FR</a> | <a href="#">EN</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="/assets/js/main.js" defer></script>
</body>
</html>
