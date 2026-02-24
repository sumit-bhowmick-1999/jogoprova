<?php include 'session_check.php'; ?>
<?php
include 'config.php'; // database connection

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_name   = $conn->real_escape_string($_POST['book_name']);
    $author_name = $conn->real_escape_string($_POST['author_name']);
    $price       = (float)$_POST['price'];
    $description = $conn->real_escape_string($_POST['description']);
    $stock       = (int)$_POST['stock'];

    // Handle image upload
    $photo = "";
    if (!empty($_FILES['photoname']['name'])) {
        $target_dir = "d/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $photo = time() . basename($_FILES["photoname"]["name"]);
        $target_file = $target_dir . $photo;
        move_uploaded_file($_FILES["photoname"]["tmp_name"], $target_file);
    }

    // Insert into DB
    $sql = "INSERT INTO booktb (book_name, author_name, price, photoname, description, stock) 
            VALUES ('$book_name', '$author_name', '$price', '$photo', '$description', '$stock')";
    
   if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Book inserted successfully!'); window.location.href='insert.php';</script>";
} else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
}

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .form-box { max-width: 500px; background: #fff; padding: 20px; margin: auto; border-radius: 8px; box-shadow: 0px 0px 10px #aaa; }
        input, textarea, select { width: 75%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #218838; }
        .msg { margin: 10px 0; font-weight: bold; }
    </style>
</head>
<body>
      <a href="manage_books.php" 
   style="display:inline-block; padding:10px 20px; background:#007BFF; color:#fff; text-decoration:none; 
          border-radius:6px; font-family:Arial, sans-serif; font-size:14px; font-weight:bold; 
          box-shadow:0 3px 6px rgba(0,0,0,0.2); transition:0.3s;">
  ⬅ Back 
</a>
    <div class="form-box">
        <h2>Add New Book</h2>
        <?php if ($message) echo "<p class='msg'>$message</p>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <label>Book Name</label> <br>
            <input type="text" name="book_name" required> <br>

            <label>Author Name</label> <br>
            <input type="text" name="author_name" required> <br>

            <label>Price</label> <br>
            <input type="number" step="0.01" name="price" required> <br>

            <label>Stock</label> <br>
            <input type="number" name="stock"  required> <br>

            <label>Description</label> <br>
            <textarea name="description"></textarea> <br>

            <label>Book Image</label> <br>
            <input type="file" name="photoname" accept="image/*" required>  <br>

            <button type="submit">Save Book</button>
        </form>
    </div>
</body>
</html>
