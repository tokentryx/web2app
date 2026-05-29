<?php
/**
 * Stripe Webhook Handler
 * Set your webhook endpoint in Stripe Dashboard to:
 *   https://yourdomain.com/stripe-webhook.php
 *
 * Events to listen for:
 *   - checkout.session.completed
 *   - customer.subscription.deleted
 */

require_once 'config.php';

if (!STRIPE_ENABLED) {
    http_response_code(200);
    exit('Stripe not enabled.');
}

$payload   = file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

if (!$sigHeader) {
    http_response_code(400);
    exit('Missing signature header.');
}

// Verify webhook signature
$event = verifyStripeWebhook($payload, $sigHeader, STRIPE_WEBHOOK_SECRET);
if (!$event) {
    http_response_code(400);
    exit('Invalid signature.');
}

// Handle events
switch ($event['type']) {

    case 'checkout.session.completed':
        $session    = $event['data']['object'];
        $customerId = $session['customer'] ?? null;
        $email      = $session['customer_details']['email'] ?? null;

        if ($email) {
            $stmt = db()->prepare(
                'UPDATE users SET plan = ?, stripe_customer_id = ? WHERE email = ?'
            );
            $stmt->execute(['pro', $customerId, $email]);
        }
        break;

    case 'customer.subscription.deleted':
        $sub        = $event['data']['object'];
        $customerId = $sub['customer'] ?? null;

        if ($customerId) {
            $stmt = db()->prepare(
                'UPDATE users SET plan = ? WHERE stripe_customer_id = ?'
            );
            $stmt->execute(['free', $customerId]);
        }
        break;
}

http_response_code(200);
echo 'OK';

// ─── Minimal signature verification (no Stripe SDK needed) ────────────────────
function verifyStripeWebhook(string $payload, string $sigHeader, string $secret): ?array {
    $parts     = [];
    foreach (explode(',', $sigHeader) as $part) {
        [$k, $v] = explode('=', $part, 2) + ['', ''];
        $parts[$k] = $v;
    }

    $timestamp = $parts['t'] ?? null;
    $sig       = $parts['v1'] ?? null;

    if (!$timestamp || !$sig) return null;

    // Replay protection (5 min tolerance)
    if (abs(time() - (int)$timestamp) > 300) return null;

    $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);
    if (!hash_equals($expected, $sig)) return null;

    return json_decode($payload, true);
}
