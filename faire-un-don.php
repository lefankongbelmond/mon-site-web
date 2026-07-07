<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';

$pageTitle = "Faire un Don — ARAILD";
$metaDescription = "Soutenez les actions de ARAILD par un don via Orange Money, MTN Mobile Money, carte bancaire ou PayPal.";
$activeMenu = 'don';
$amounts = [5000, 10000, 25000, 50000, 100000];
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.9),rgba(14,143,87,.85)),url('/assets/images/donate-bg.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Faire un Don</li></ul>
        <h1>Faire un Don</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Votre générosité permet à ARAILD de renforcer l'autonomie, la santé, la résilience écologique et la gouvernance participative des communautés locales.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid" style="grid-template-columns:1fr 1.2fr;gap:56px;align-items:flex-start">
            <div data-aos="fade-right">
                <p class="eyebrow">Pourquoi donner ?</p>
                <h2>Chaque don a un impact direct sur le terrain</h2>
                <p style="color:var(--gray-600);font-size:1.05rem">Grâce à votre soutien, ARAILD peut organiser des causeries éducatives, financer des consultations de santé gratuites, former des membres de communautés et accompagner des initiatives économiques locales durables.</p>
                <div class="grid grid-2" style="gap:16px;margin-top:24px">
                    <?php foreach (araild_content()['impact'] as $stat): ?>
                    <div class="card" style="padding:20px">
                        <strong style="font-family:var(--font-heading);font-size:1.4rem;color:var(--green)"><?= (int) $stat['valeur'] ?>+</strong>
                        <p style="margin:4px 0 0;font-size:.85rem;color:var(--gray-600)"><?= e($stat['label']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="card" style="margin-top:24px;background:var(--blue-light);border:none">
                    <i class="fa-solid fa-shield-halved" style="color:var(--blue);font-size:1.4rem"></i>
                    <p style="margin:10px 0 0;font-size:.92rem;color:var(--gray-800)">100% des dons sont utilisés pour financer nos programmes de terrain et notre fonctionnement associatif, dans une logique de transparence totale envers nos donateurs.</p>
                </div>
            </div>

            <div class="card" data-aos="fade-left" style="padding:40px">
                <h3 style="margin-bottom:6px">Choisissez un montant</h3>
                <p class="form-note" style="margin-bottom:20px">Montant en Francs CFA (XAF)</p>

                <form method="POST" action="/api/donate-init.php" id="donateForm" data-validate>
                    <?= csrf_field() ?>
                    <div class="grid grid-3" style="gap:12px;margin-bottom:16px">
                        <?php foreach ($amounts as $amt): ?>
                        <label class="btn btn-outline-dark btn-sm" style="cursor:pointer">
                            <input type="radio" name="amount_preset" value="<?= $amt ?>" style="margin-right:6px"><?= number_format($amt, 0, ',', ' ') ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="form-group">
                        <label for="amount">Ou montant libre (XAF) *</label>
                        <input class="form-control" type="number" min="500" step="100" id="amount" name="amount" required placeholder="Ex : 15000">
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label for="donor_name">Nom complet *</label><input class="form-control" type="text" id="donor_name" name="donor_name" required></div>
                        <div class="form-group"><label for="donor_email">E-mail *</label><input class="form-control" type="email" id="donor_email" name="donor_email" required></div>
                    </div>

                    <div class="form-group">
                        <label>Moyen de paiement *</label>
                        <div class="grid grid-2" style="gap:12px">
                            <label class="card" style="padding:16px;display:flex;align-items:center;gap:12px;cursor:pointer">
                                <input type="radio" name="payment_method" value="orange_money" required>
                                <i class="fa-solid fa-mobile-screen" style="color:#FF6600"></i> Orange Money
                            </label>
                            <label class="card" style="padding:16px;display:flex;align-items:center;gap:12px;cursor:pointer">
                                <input type="radio" name="payment_method" value="mtn_momo">
                                <i class="fa-solid fa-mobile-screen" style="color:#FFCC00"></i> MTN Mobile Money
                            </label>
                            <label class="card" style="padding:16px;display:flex;align-items:center;gap:12px;cursor:pointer">
                                <input type="radio" name="payment_method" value="card">
                                <i class="fa-regular fa-credit-card" style="color:var(--blue)"></i> Carte bancaire
                            </label>
                            <label class="card" style="padding:16px;display:flex;align-items:center;gap:12px;cursor:pointer">
                                <input type="radio" name="payment_method" value="paypal">
                                <i class="fa-brands fa-paypal" style="color:#003087"></i> PayPal
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-donate btn-block btn-lg"><i class="fa-solid fa-heart"></i> Procéder au don</button>
                    <p class="form-note text-center" style="margin-top:14px">Paiement sécurisé. En cliquant sur « Procéder au don », vous serez redirigé vers la plateforme de paiement sélectionnée.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('input[name="amount_preset"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        document.getElementById('amount').value = this.value;
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
