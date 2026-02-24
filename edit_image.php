<?php 
include 'session_check.php';
include 'config.php'; // DB connection

// ---------- Validate & Fetch Image ----------
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<h3 style='color:red; text-align:center; margin-top:40px;'>Invalid image ID.</h3>");
}
$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM scrolltb WHERE id=$id");
if (!$result || $result->num_rows === 0) {
    die("<h3 style='color:red; text-align:center; margin-top:40px;'>Image not found!</h3>");
}
$image = $result->fetch_assoc();

// ---------- Handle Update ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $photo = $image['photoname']; // keep old image by default

    // If a new file is uploaded
    if (!empty($_FILES['photoname']['name'])) {
        $target_dir = "d/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Sanitize and rename new file
        $photo = time() . '_' . preg_replace("/[^A-Za-z0-9\.\-_]/", "", basename($_FILES["photoname"]["name"]));
        $target_file = $target_dir . $photo;

        // Upload new image
        if (move_uploaded_file($_FILES["photoname"]["tmp_name"], $target_file)) {
            // Delete old image if it exists
            if (!empty($image['photoname']) && file_exists("d/" . $image['photoname'])) {
                unlink("d/" . $image['photoname']);
            }
        } else {
            echo "<script>alert('Failed to upload new image!');</script>";
        }
    }

    // Update DB
    $stmt = $conn->prepare("UPDATE scrolltb SET photoname=? WHERE id=?");
    $stmt->bind_param("si", $photo, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Image updated successfully!'); window.location.href='manage_scroller.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating image: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Scroller Image</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: #f4f6f9; 
            font-family: 'Segoe UI', sans-serif; 
        }
        .form-box { 
            max-width: 600px; 
            margin: 50px auto; 
            background: #fff; 
            padding: 25px; 
            border-radius: 10px; 
            box-shadow: 0 6px 15px rgba(0,0,0,0.1); 
        }
        .form-box h2 { 
            margin-bottom: 20px; 
            color: #333; 
        }
        .preview-img { 
            width: 150px; 
            height: 100px; 
            object-fit: contain; 
            border: 1px solid #ccc; 
            border-radius: 8px; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.2); 
        }
        .back-btn {
            display:inline-block; 
            padding:10px 20px; 
            background:#007BFF; 
            color:#fff; 
            text-decoration:none; 
            border-radius:6px; 
            font-weight:bold; 
            box-shadow:0 3px 6px rgba(0,0,0,0.2); 
            transition:0.3s;
        }
        .back-btn:hover { background:#0056b3; }
    </style>
</head>
<body>

<div class="container">
    <a href="manage_scroller.php" class="back-btn mt-3">⬅ Back</a>

    <div class="form-box">
        <h2>Edit Image</h2>
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3 text-center">
                <label class="form-label fw-bold">Current Image</label><br>
                <img src="d/<?= htmlspecialchars($image['photoname']) ?>" class="preview-img mb-3"><br>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload New Image (optional)</label>
                <input type="file" name="photoname" class="form-control" accept="image/*">
                <small class="text-muted">Leave blank to keep the old image.</small>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-success px-4">Update</button>
                <a href="manage_scroller.php" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
