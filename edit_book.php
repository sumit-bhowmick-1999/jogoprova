<?php include 'session_check.php'; ?>
<?php
include 'config.php'; // DB connection

// ---------- Get Book ----------
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid book ID");
}
$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM booktb WHERE id=$id");
if ($result->num_rows == 0) {
    die("Book not found!");
}
$book = $result->fetch_assoc();

// ---------- Update Book ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_name   = $conn->real_escape_string($_POST['book_name']);
    $author_name = $conn->real_escape_string($_POST['author_name']);
    $price       = (float)$_POST['price'];
    $description = $conn->real_escape_string($_POST['description']);
    $stock       = (int)$_POST['stock'];
    $category    = $conn->real_escape_string($_POST['book_category']);

    // Handle image update
    $photo = $book['photoname']; // keep old image by default
    if (!empty($_FILES['photoname']['name'])) {
        $target_dir = "d/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $photo = time() . basename($_FILES["photoname"]["name"]);
        $target_file = $target_dir . $photo;
        move_uploaded_file($_FILES["photoname"]["tmp_name"], $target_file);

        // delete old image if exists
        if (!empty($book['photoname']) && file_exists("d/".$book['photoname'])) {
            unlink("d/".$book['photoname']);
        }
    }

    $sql = "UPDATE booktb 
            SET book_name='$book_name', 
                author_name='$author_name', 
                book_category='$category',
                price='$price',
                description='$description',
                stock='$stock',
                photoname='$photo'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Book updated successfully!'); window.location.href='manage_books.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .form-box { max-width: 600px; margin: auto; margin-top: 40px; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
        .form-box h2 { margin-bottom: 20px; }
        .preview-img { width: 100px; height: 120px; object-fit: cover; border: 1px solid #ddd; border-radius: 6px; }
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
        <h2>Edit Book</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Book Name</label>
                <input type="text" name="book_name" class="form-control" value="<?= htmlspecialchars($book['book_name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Author Name</label>
                <input type="text" name="author_name" class="form-control" value="<?= htmlspecialchars($book['author_name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="book_category" class="form-select" required>
                    <?php 
                    $categories = ["Fiction","Non-Fiction","Child","Academic & Reference","Biographies","Comics & Graphic Novels"];
                    foreach($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= ($book['book_category']==$cat)?'selected':'' ?>>
                            <?= $cat ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= $book['price'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" value="<?= $book['stock'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($book['description']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <img src="d/<?= $book['photoname'] ?>" class="preview-img mb-2"><br>
                <input type="file" name="photoname" class="form-control" accept="image/*">
                <small class="text-muted">Leave blank to keep old image</small>
            </div>

            <button type="submit" class="btn btn-success">Update Book</button>
            <a href="manage_books.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
