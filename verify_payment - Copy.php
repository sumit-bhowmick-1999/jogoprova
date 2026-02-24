<?php
require('vendor/autoload.php');
include 'config.php';

use Razorpay\Api\Api;

$api = new Api("rzp_live_RhWW4GQNJFvd7U", "uBxQu88xEgWs1vl4rPow5B65");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $payment_id = $_POST['razorpay_payment_id'];
    $order_id   = $_POST['razorpay_order_id'];
    $signature  = $_POST['razorpay_signature'];

    $book_id = (int)$_POST['book_id'];
    $qty     = (int)$_POST['quantity'];

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $address  = $_POST['address'];

    // 1️⃣ Verify Signature
    $attributes = [
        'razorpay_order_id' => $order_id,
        'razorpay_payment_id' => $payment_id,
        'razorpay_signature' => $signature
    ];

    try {
        $api->utility->verifyPaymentSignature($attributes);
        $status = "success";
    } catch (Exception $e) {
        $status = "failed";
        echo "Payment Verification Failed!";
        exit;
    }

    // 2️⃣ Fetch final amount from DB
    $row = $conn->query("SELECT price, stock FROM booktb WHERE id=$book_id")->fetch_assoc();
    $finalAmount = $row['price'] * $qty;

    if ($row['stock'] < $qty) {
        echo "Stock Not Available";
        exit;
    }

    // 3️⃣ Reduce stock safely
    $conn->query("UPDATE booktb SET stock = stock - $qty WHERE id=$book_id");

    // 4️⃣ Insert payment details
    $stmt = $conn->prepare("
        INSERT INTO payments 
        (razorpay_payment_id, razorpay_order_id, razorpay_signature, 
        book_id, amount, status, username, email, phone, address, quantity)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("sssidsssssi",
        $payment_id, $order_id, $signature,
        $book_id, $finalAmount, $status,
        $username, $email, $phone, $address, $qty
    );

    if ($stmt->execute()) {
        echo "Payment Success & Stored!";
    } else {
        echo "Database Error!";
    }
}
?>
