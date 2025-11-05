<?php
// ============= CONFIGURATION =============
$clientId      = "SU2509301310354621358867";        // from PhonePe dashboard
$clientVersion = "1";   // e.g., "1" or "2" depending on your setup
$clientSecret  = "0ec7b69c-e8c9-48df-8a05-74c17c89e1fe";    // from PhonePe dashboard


// Choose environment
$environment = "SANDBOX"; // or "PRODUCTION"

// Base URL depending on environment
if ($environment === "PRODUCTION") {
    $baseUrl = "https://api.phonepe.com/apis/pg";
} else {
    $baseUrl = "https://api-preprod.phonepe.com/apis/pg-sandbox";
}

// Endpoint path for V2 create payment
$endpointPath = "/checkout/v2/pay";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $merchantOrderId = trim($_POST['merchant_order_id']);
    $amountRupees     = floatval($_POST['amount']);
    $amountPaisa      = (int) ($amountRupees * 100); // convert ₹ to paisa
    $redirectUrl      = trim($_POST['redirect_url']); // where to send user after payment
    $message          = trim($_POST['message']);

    // Build payload according to V2 API
    $payload = [
        "merchantOrderId" => $merchantOrderId,
        "amount"          => $amountPaisa,
        "redirectUrl"     => $redirectUrl,
        "message"         => $message
        // optionally you can add metaInfo, paymentModeConfig etc as per docs
    ];

    $jsonPayload = json_encode($payload);

    // Construct full URL
    $apiUrl = $baseUrl . $endpointPath;

    // Prepare Authorization header (docs mention using clientId, clientSecret etc)
    // For PHP without the SDK, you’ll likely need to generate a bearer token OR sign request.
    // Here we do a simple Basic Auth (if supported) or custom header. Adjust as per latest docs.
    $headers = [
        "Content-Type: application/json",
        "X-CLIENT-ID: " . $clientId,
        "X-CLIENT-VERSION: " . $clientVersion,
        "X-CLIENT-SECRET: " . $clientSecret
    ];

    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $jsonPayload,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $resp = json_decode($response, true);
        if (isset($resp['redirectUrl'])) {
            // Redirect to PhonePe payment page
            header("Location: " . $resp['redirectUrl']);
            exit();
        } else {
            echo "<h3>Payment initiation failed</h3>";
            echo "<pre>" . htmlentities($response) . "</pre>";
        }
    } else {
        echo "<h3>HTTP Error: $httpCode</h3>";
        echo "<pre>" . htmlentities($response) . "</pre>";
    }

    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PhonePe V2 Payment Initiation</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
    </style>
</head>
<body>
    <h2>Initiate Payment via PhonePe (V2 Standard Checkout)</h2>
    <form method="post">
        <div class="form-group">
            <label for="merchant_order_id">Merchant Order ID</label>
            <input type="text" id="merchant_order_id" name="merchant_order_id" required/>
        </div>
        <div class="form-group">
            <label for="amount">Amount (₹)</label>
            <input type="number" id="amount" name="amount" step="0.01" required/>
        </div>
        <div class="form-group">
            <label for="redirect_url">Redirect URL (after payment)</label>
            <input type="url" id="redirect_url" name="redirect_url" required/>
        </div>
        <div class="form-group">
            <label for="message">Message (optional)</label>
            <textarea id="message" name="message"></textarea>
        </div>
        <button type="submit">Pay Now</button>
    </form>
</body>
</html>
