<?php
/**
 * Traitement du formulaire de don : redirige vers le prestataire de paiement choisi.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/payments.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/faire-un-don.php');
}
csrf_require();

$amount = (float) post('amount');
$donorName = post('donor_name');
$donorEmail = post('donor_email');
$method = post('payment_method');

if ($amount < 500 || $donorName === '' || !filter_var($donorEmail, FILTER_VALIDATE_EMAIL) || $method === '') {
    set_flash('error', "Merci de renseigner un montant valide, votre nom, votre e-mail et un moyen de paiement.");
    redirect('/faire-un-don.php');
}

try {
    $redirectUrl = init_payment($method, $amount, $donorName, $donorEmail);
    redirect($redirectUrl);
} catch (Throwable $e) {
    set_flash('error', "Ce moyen de paiement n'est pas encore disponible. Merci de réessayer plus tard ou de nous contacter directement.");
    redirect('/faire-un-don.php');
}
