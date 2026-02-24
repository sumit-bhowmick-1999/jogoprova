<?php
require('vendor/autoload.php');
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
include 'config.php';

use Razorpay\Api\Api;
 use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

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
        book_id,  username, email, phone, address, quantity, amount, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

        $stmt->bind_param("sssissssids",
        $payment_id, $order_id, $signature,
        $book_id, $username, $email, $phone, $address, $qty, $finalAmount, $status
    );


 // ==============================
    // SEND EMAIL NOTIFICATION
    // ==============================
if ($stmt->execute()) {

    $mail = new PHPMailer(true);

    try {
        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sumitwebdev2025@gmail.com';
        $mail->Password   = 'bnbgedwgivdarcol';   
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // RECEIVER – ADMIN
        $mail->setFrom('sumitwebdev2025@gmail.com', 'Jogoprova Foundation Order Alert!');
        $mail->addAddress('surnandanbharati2011@gmail.com');

        // RECEIVER – CUSTOMER
        $mail->addAddress($email);

        // EMAIL CONTENT
        $mail->isHTML(true);
        $mail->Subject = "Payment Successful - New Book Order received";
        $mail->Body    = "
            <h2>🎉 Thank You! for using our services.....</h2>
            <p><b>Payment ID:</b> $payment_id</p>
            <p><b>Order ID:</b> $order_id</p>
            <p><b>Client Name:</b> $username</p>
            <p><b>Paid Amount:</b> ₹$finalAmount</p>
            <br>
            <p>We will contact you soon regarding delivery.</p>
        ";

        $mail->send();
        echo "Payment Success & Stored!";
    } 
    catch (Exception $e) {
        echo "Payment Saved but Email Failed: {$mail->ErrorInfo}";
    }

} else {
    echo "Database Error!";
}



}
?>
