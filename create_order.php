<?php
require('vendor/autoload.php');
include 'config.php';

use Razorpay\Api\Api;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $book_id = (int)$_POST['book_id'];
    $qty = (int)$_POST['quantity'];

    if ($qty < 1) {
        echo json_encode(["error" => "Invalid Quantity"]);
        exit;
    }

    $query = $conn->query("SELECT price, stock FROM booktb WHERE id = $book_id");
    
    if ($query->num_rows == 0) {
        echo json_encode(["error" => "Book not found"]);
        exit;
    }

    $row = $query->fetch_assoc();
    $price = $row['price'];
    $stock = $row['stock'];

    // 3️⃣ Check stock availability
    if ($stock < $qty) {
        echo json_encode(["error" => "Not enough stock"]);
        exit;
    }

    // 4️⃣ Amount in paisa
    $final_amount = $price * $qty * 100;

    // 5️⃣ Razorpay API (use your LIVE keys)
    $api = new Api("rzp_live_RhWW4GQNJFvd7U", "uBxQu88xEgWs1vl4rPow5B65");

    // 6️⃣ Create Razorpay order
    $order = $api->order->create([
        "receipt"         => "BOOK_" . time(),
        "amount"          => $final_amount,
        "currency"        => "INR",
        "payment_capture" => 1
    ]);

    // 7️⃣ Response back to frontend
    echo json_encode([
        "order_id" => $order['id'],
        "amount"   => $final_amount
    ]);

}
?>
