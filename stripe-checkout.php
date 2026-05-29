<?php
/**
 * Stripe Checkout — creates a hosted checkout session and redirects.
 * Requires STRIPE_ENABLED = true and valid keys in config.php.
 */
require_once 'config.php';
requireLogin();

if (!STRIPE_ENABLED) {
    flash('error', 'Stripe payments are not configured yet. Contact the site admin.');
    redirect(APP_URL . '/dashboard.php');
}

$user = currentUser();

// Build checkout session via Stripe API (no SDK — raw curl)
$payload = http_build_query([
    'mode'                  => 'subscription',
    'line_items[0][price]'  => STRIPE_PRICE_ID,
    'line_items[0][quantity]' => 1,
    'success_url'           => APP_URL . '/stripe-success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url'            => APP_URL . '/dashboard.php',
    'customer_email'        => $user['email'],
    'metadata[user_id]'     => $user['id'],
]);

$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_USERPWD        => STRIPE_SECRET_KEY . ':',
    CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$session = json_decode($response, true);

if ($httpCode === 200 && !empty($session['url'])) {
    header('Location: ' . $session['url']);
    exit;
}

error_log('Stripe checkout error: ' . $response);
flash('error', 'Could not start checkout. Please try again later.');
redirect(APP_URL . '/dashboard.php');
