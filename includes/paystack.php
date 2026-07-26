<?php
/**
 * Paystack payment gateway helper.
 * Docs: https://paystack.com/docs/api/transaction/
 *
 * Keys are read from the `settings` table (managed by super admin at
 * /admin/settings.php) rather than hardcoded, so they can be updated
 * without touching code.
 */
require_once __DIR__ . '/settings_functions.php';

/**
 * Step 1 of payment: ask Paystack for a payment page URL.
 * Amount must be passed in kobo (Naira * 100) — Paystack requires this.
 *
 * @return array ['status' => bool, 'authorization_url' => string, 'reference' => string, 'message' => string]
 */
function paystackInitializeTransaction($pdo, $email, $amountNaira, $reference, $callbackUrl) {
    $secretKey = getSetting($pdo, 'paystack_secret_key');

    if (empty($secretKey)) {
        return ['status' => false, 'message' => 'Paystack secret key is not configured. Ask the super admin to set it in Site Settings.'];
    }

    $url = 'https://api.paystack.co/transaction/initialize';
    $fields = [
        'email'        => $email,
        'amount'       => (int) round($amountNaira * 100), // kobo
        'reference'    => $reference,
        'callback_url' => $callbackUrl,
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $secretKey",
        "Content-Type: application/json",
    ]);
    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        return ['status' => false, 'message' => 'Connection to Paystack failed: ' . $curlError];
    }

    $result = json_decode($response, true);

    if (!empty($result['status']) && $result['status'] === true) {
        return [
            'status'             => true,
            'authorization_url'  => $result['data']['authorization_url'],
            'reference'          => $result['data']['reference'],
            'message'            => $result['message'],
        ];
    }

    return ['status' => false, 'message' => $result['message'] ?? 'Unable to initialize payment.'];
}

/**
 * Step 2 of payment: after Paystack redirects the customer back,
 * verify the transaction actually succeeded before trusting it.
 * NEVER mark an order as paid without this server-side verification —
 * the redirect alone can be spoofed by the browser.
 *
 * @return array ['status' => bool, 'paid' => bool, 'amount_kobo' => int, 'message' => string]
 */
function paystackVerifyTransaction($pdo, $reference) {
    $secretKey = getSetting($pdo, 'paystack_secret_key');

    if (empty($secretKey)) {
        return ['status' => false, 'paid' => false, 'message' => 'Paystack secret key is not configured.'];
    }

    $url = "https://api.paystack.co/transaction/verify/" . rawurlencode($reference);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $secretKey",
    ]);
    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        return ['status' => false, 'paid' => false, 'message' => 'Connection to Paystack failed: ' . $curlError];
    }

    $result = json_decode($response, true);

    if (!empty($result['status']) && $result['status'] === true) {
        $paid = $result['data']['status'] === 'success';
        return [
            'status'      => true,
            'paid'        => $paid,
            'amount_kobo' => $result['data']['amount'],
            'message'     => $result['data']['gateway_response'] ?? '',
        ];
    }

    return ['status' => false, 'paid' => false, 'message' => $result['message'] ?? 'Unable to verify payment.'];
}

/**
 * Generate a unique order reference for Paystack (e.g. ORD_66a1b2c3d4e5f).
 */
function generatePaymentReference() {
    return 'ORD_' . bin2hex(random_bytes(8));
}
