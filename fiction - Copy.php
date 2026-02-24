<?php
include 'config.php';


// Pagination settings
$limit = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Total books count
$totalSql = "SELECT COUNT(*) as total FROM booktb";
$totalResult = $conn->query($totalSql);
$totalRow = $totalResult->fetch_assoc();
$totalBooks = $totalRow['total'];
$totalPages = ceil($totalBooks / $limit);

// Fetch Fiction books with pagination
$sql = "SELECT * FROM booktb ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fiction Books - E-commerce</title>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{background:#f5f5f5;color:#333;}
header{background:#232f3e;color:#fff;padding:20px;text-align:center;font-size:28px;font-weight:bold;}
.container{max-width:1200px;margin:40px auto;padding:0 20px;}
.products-row{display:flex;flex-wrap:wrap;gap:25px;justify-content:flex-start;}
.product{background:#fff;border-radius:10px;box-shadow:0 3px 10px rgba(0,0,0,0.1);width:260px;overflow:hidden;transition:.3s;}
.product:hover{transform:translateY(-5px);box-shadow:0 12px 20px rgba(0,0,0,0.2);}
.product img{width:100%;height:200px;object-fit:contain;}
.product-body{padding:15px;text-align:center;}
.product-body h3{font-size:16px;margin-bottom:5px;}
.product-body p.author{font-size:13px;color:#555;margin-bottom:8px;}
.stars{color:#ffa41c;font-size:14px;margin-bottom:6px;}
.price-box{margin-bottom:8px;}
.price-box .old{color:#777;text-decoration:line-through;margin-right:5px;font-size:14px;}
.price-box .new{font-weight:bold;color:#b12704;font-size:16px;}
.discount{background:#ff8f00;color:#fff;font-size:12px;padding:2px 6px;border-radius:4px;}
.btn-group{display:flex;gap:10px;margin-top:10px;}
.btn{flex:1;padding:8px;font-size:14px;font-weight:bold;border-radius:6px;text-decoration:none;text-align:center;transition:.3s;cursor:pointer;}
.btn-buy{background:#ffa41c;color:#111;}
.btn-buy:hover{background:#ff8f00;}
/* Pagination */
.pagination{display:flex;justify-content:center;margin-top:30px;gap:8px;flex-wrap:wrap;}
.pagination a{padding:8px 12px;background:#fff;color:#333;border-radius:6px;text-decoration:none;box-shadow:0 2px 6px rgba(0,0,0,0.1);transition:.3s;}
.pagination a.active{background:#232f3e;color:#fff;}
.pagination a:hover{background:#ffa41c;color:#111;}
/* Modal */
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);justify-content:center;align-items:center;z-index:1000;}
.modal-content{background:#fff;border-radius:10px;padding:20px;width:400px;max-width:90%;box-shadow:0 4px 15px rgba(0,0,0,0.3);position:relative;}
.modal-content h2{text-align:center;margin-bottom:15px;}
.modal-content label{display:block;margin:8px 0 4px;}
.modal-content input, .modal-content textarea{width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;margin-bottom:10px;}
.modal-content .actions{display:flex;gap:10px;justify-content:flex-end;}
.close-btn{position:absolute;top:10px;right:15px;font-size:20px;cursor:pointer;}
</style>
</head>
<body>

<header style="display:flex; align-items:center; justify-content:space-between; 
               padding:12px 18px; background:#b6a6a6ff; border-bottom:1px solid #b6a6a6ff; 
               font-family:Arial, sans-serif; font-size:18px; font-weight:bold;">
  <a href="index.php" style="text-decoration:none; color:#fff; display:flex; align-items:center;">
    <span style="font-size:20px; margin-right:8px;">&#8592;</span> Back
  </a>
  <span style="flex-grow:1; text-align:center; color:#fff;">📚 All Books</span>
</header>

<div class="container">
  <div class="products-row">
    <?php if($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="product">
          <img src="d/<?php echo htmlspecialchars($row['photoname']); ?>" alt="<?php echo htmlspecialchars($row['book_name']); ?>">
          <div class="product-body">
            <h3><?php echo htmlspecialchars($row['book_name']); ?></h3>
            <p class="author">by <?php echo htmlspecialchars($row['author_name']); ?></p>
            <div class="stars"><?php echo htmlspecialchars($row['description']); ?></div>
            <div class="price-box">
              <span class="old">₹<?php echo number_format($row['price']+100,2); ?></span>
              <span class="new">₹<?php echo number_format($row['price'],2); ?></span>
              <span class="discount">10% OFF</span>
            </div>
            <span style="color:green">In Stock: <?php echo htmlspecialchars($row['stock']); ?></span>
            <div class="btn-group">
               <?php if($row['stock'] > 0): ?>
                <button class="btn btn-buy"
                          onclick="openModal('<?php echo $row['id']; ?>',
                         '<?php echo htmlspecialchars($row['book_name']); ?>',
                         '<?php echo $row['price']; ?>',
                         '<?php echo $row['stock']; ?>')">
      Buy Now
    </button>
  <?php else: ?>
    <button class="btn btn-buy" disabled style="background:#ccc; color:#666; cursor:not-allowed;">
      Out of Stock
    </button>
  <?php endif; ?>
</div>

          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No books available.</p>
    <?php endif; ?>
  </div>

  <!-- Pagination -->
  <div class="pagination">
    <?php if($page > 1): ?>
      <a href="?page=<?php echo $page-1; ?>">&laquo; Prev</a>
    <?php endif; ?>
    <?php for($i=1; $i<=$totalPages; $i++): ?>
      <a href="?page=<?php echo $i; ?>" class="<?php echo $i==$page?'active':''; ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
    <?php if($page < $totalPages): ?>
      <a href="?page=<?php echo $page+1; ?>">Next &raquo;</a>
    <?php endif; ?>
  </div>
</div>

<!-- Modal -->
<div id="buyModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" onclick="closeModal()">&times;</span>
    <h2 id="modalBookName"></h2>
    <form id="buyForm">
      <input type="hidden" id="bookId">
      <input type="hidden" id="bookPrice">
      <label>Your Name</label>
      <input type="text" id="username" required>
      <label>Email</label>
      <input type="email" id="email" required>
      <label>Phone</label>
      <input type="text" id="phone" required>
      <label>Address</label>
      <textarea id="address" required></textarea>
      <label>Quantity</label>
      <input type="number" id="quantity" min="1" value="1">
      <p>Total: ₹<span id="totalAmount"></span></p>
      <div class="actions">
        <button type="button" onclick="startPayment()">Pay Now</button>
      </div>
    </form>
  </div>
</div>

<footer style="background:#232f3e;color:#fff;text-align:center;padding:20px;margin-top:50px;font-size:14px;">
  &copy; <?php echo date("Y"); ?> Baghajatin Jogoprova Foundation. All rights reserved.
</footer>

<script>
let currentStock = 0;

function openModal(id, name, price, stock){
  document.getElementById("bookId").value = id;
  document.getElementById("bookPrice").value = price;
  document.getElementById("modalBookName").innerText = name;
  document.getElementById("quantity").max = stock;
  document.getElementById("totalAmount").innerText = price;
  currentStock = stock;
  document.getElementById("buyModal").style.display = "flex";
}

function closeModal(){
  document.getElementById("buyModal").style.display = "none";
}

document.getElementById("quantity").addEventListener("input", function(){
  let qty = parseInt(this.value);
  if(qty > currentStock){ qty = currentStock; this.value = qty; }
  if(qty < 1){ qty = 1; this.value = qty; }
  let price = parseFloat(document.getElementById("bookPrice").value);
  document.getElementById("totalAmount").innerText = (qty * price).toFixed(2);
});

function startPayment() {

  let bookId = document.getElementById("bookId").value;
  let qty = document.getElementById("quantity").value;

  // 1️⃣ Create order
  fetch("create_order.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "book_id=" + bookId + "&quantity=" + qty
  })
  .then(res => res.json())
  .then(data => {

      let razorpayOptions = {
          "key": "rzp_live_RhWW4GQNJFvd7U",
          "amount": data.amount,
          "currency": "INR",
          "order_id": data.order_id,
          "name": "Baghajatin Jogoprova Foundation",
          "handler": function (response) {

              // 2️⃣ Verify payment on server
              fetch("verify_payment.php", {
                  method: "POST",
                  headers: { "Content-Type": "application/x-www-form-urlencoded" },
                  body:
                  "razorpay_payment_id=" + response.razorpay_payment_id +
                  "&razorpay_order_id=" + response.razorpay_order_id +
                  "&razorpay_signature=" + response.razorpay_signature +
                  "&book_id=" + bookId +
                  "&quantity=" + qty +
                  "&username=" + encodeURIComponent(document.getElementById("username").value) +
                  "&email=" + encodeURIComponent(document.getElementById("email").value) +
                  "&phone=" + encodeURIComponent(document.getElementById("phone").value) +
                  "&address=" + encodeURIComponent(document.getElementById("address").value)
              })
              .then(r => r.text())
              .then(ans => {
                  alert(ans);
                  closeModal();
                  window.location.href = "index.php";
              });
          }
         
      };

      let rzp1 = new Razorpay(razorpayOptions);
      rzp1.open();
  });
}
</script>


</body>
</html>
