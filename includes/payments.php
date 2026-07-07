<?php
/**
 * Intégrations de paiement pour la page "Faire un don"
 *
 * Chaque fonction retourne l'URL de redirection vers la plateforme de paiement.
 * Remplacez le contenu de chaque fonction par l'appel réel à l'API du prestataire
 * choisi, en utilisant vos identifiants marchands (à stocker dans config/config.php
 * ou des variables d'environnement, jamais en clair dans le dépôt Git).
 *
 * Montant transmis en Francs CFA (XAF), sauf PayPal (converti en devise internationale).
 */

/**
 * Orange Money — Web Payment API
 * Documentation : https://developer.orange.com/apis/om-webpay
 */
function init_orange_money_payment(float $amount, string $donorName, string $donorEmail): string
{
    // TODO : appeler l'API Orange Money Web Payment avec vos identifiants marchand.
    // Exemple : POST https://api.orange.com/orange-money-webpay/{cc}/v1/webpayment
    return SITE_URL . '/merci-don.php?method=orange_money&status=pending';
}

/**
 * MTN Mobile Money — Collection API
 * Documentation : https://momodeveloper.mtn.com
 */
function init_mtn_momo_payment(float $amount, string $donorName, string $donorEmail): string
{
    // TODO : appeler l'API MTN MoMo Collections (Request to Pay) avec votre clé d'abonnement.
    return SITE_URL . '/merci-don.php?method=mtn_momo&status=pending';
}

/**
 * Carte bancaire — via une passerelle type CinetPay / Stripe
 * Documentation : https://docs.cinetpay.com / https://stripe.com/docs
 */
function init_card_payment(float $amount, string $donorName, string $donorEmail): string
{
    // TODO : créer une session de paiement (Stripe Checkout Session, ou CinetPay payment link)
    // et retourner l'URL de paiement générée par le prestataire.
    return SITE_URL . '/merci-don.php?method=card&status=pending';
}

/**
 * PayPal — Checkout API
 * Documentation : https://developer.paypal.com/docs/checkout/
 */
function init_paypal_payment(float $amount, string $donorName, string $donorEmail): string
{
    // TODO : créer une commande PayPal via l'API Orders v2 et retourner le lien d'approbation.
    return SITE_URL . '/merci-don.php?method=paypal&status=pending';
}

/**
 * Point d'entrée unique : sélectionne le bon prestataire.
 */
function init_payment(string $method, float $amount, string $donorName, string $donorEmail): string
{
    switch ($method) {
        case 'orange_money':
            return init_orange_money_payment($amount, $donorName, $donorEmail);
        case 'mtn_momo':
            return init_mtn_momo_payment($amount, $donorName, $donorEmail);
        case 'card':
            return init_card_payment($amount, $donorName, $donorEmail);
        case 'paypal':
            return init_paypal_payment($amount, $donorName, $donorEmail);
        default:
            throw new InvalidArgumentException('Moyen de paiement inconnu.');
    }
}
