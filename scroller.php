<?php 
include 'session_check.php';
include 'config.php'; // Database connection

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Check if a file was uploaded
    if (!empty($_FILES['photoname']['name'])) {
        $target_dir = "d/"; // Folder where images will be stored
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Create a unique filename to avoid overwriting
        $photo = time() . '_' . basename($_FILES["photoname"]["name"]);
        $target_file = $target_dir . $photo;

        // Validate and move uploaded file
        if (move_uploaded_file($_FILES["photoname"]["tmp_name"], $target_file)) {
            // Insert into DB
            $stmt = $conn->prepare("INSERT INTO scrolltb (photoname) VALUES (?)");
            $stmt->bind_param("s", $photo);

            if ($stmt->execute()) {
                echo "<script>alert('Image uploaded successfully!'); window.location.href='scroller.php';</script>";
            } else {
                echo "<script>alert('Database error: " . $conn->error . "');</script>";
            }

            $stmt->close();
        } else {
            echo "<script>alert('Error uploading image. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Please select an image to upload.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Image</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .form-box {
            max-width: 500px;
            background: #fff;
            padding: 25px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0px 0px 10px #aaa;
        }
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
        }
        button {
            background: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }
        button:hover {
            background: #218838;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007BFF;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
            transition: 0.3s;
        }
        .back-btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <a href="manage_scroller.php" class="back-btn">⬅ Back</a>
    <div class="form-box">
        <h2>Add New Image</h2>
        <form method="POST" enctype="multipart/form-data">
            <label for="photoname">Select Image:</label><br>
            <input type="file" name="photoname" id="photoname" accept="image/*" required><br>
            <button type="submit">Save Image</button>
        </form>
    </div>
</body>
</html>
