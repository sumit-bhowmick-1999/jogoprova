<?php
require 'config.php';

// Razorpay signature check
$webhookSecret = "YOUR_WEBHOOK_SECRET";

$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'];

if (hash_hmac('sha256', $payload, $webhookSecret) !== $signature) {
    http_response_code(400);
    echo "Invalid Signature";
    exit;
}

$data = json_decode($payload, true);
$event = $data['event'];

if ($event == "payment.captured") {

    $paymentId = $data["payload"]["payment"]["entity"]["id"];
    $amount = $data["payload"]["payment"]["entity"]["amount"] / 100;
    $email = $data["payload"]["payment"]["entity"]["email"];

    // 1. Insert donation record
    $stmt = $conn->prepare("INSERT INTO donations(payment_id, email, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $paymentId, $email, $amount);
    $stmt->execute();

    // 2. Send email using PHPMailer
    require 'sendMail.php';
    sendDonationMail($email, $amount, $paymentId);
}

http_response_code(200);
echo "Webhook Processed";
?>
