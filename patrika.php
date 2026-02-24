<?php include 'session_check.php'; ?>
<?php
include 'config.php'; // database connection

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdf_description = $conn->real_escape_string($_POST['pdf_description']);

    $pdf_name = "";
    if (!empty($_FILES['pdf_file']['name'])) {
        $target_dir = "uploads_pdf/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $pdf_name = time() . "_" . basename($_FILES["pdf_file"]["name"]);
        $target_file = $target_dir . $pdf_name;

        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if ($file_type != "pdf") {
            echo "<script>alert('Only PDF files are allowed.');</script>";
        } else {
            if (move_uploaded_file($_FILES["pdf_file"]["tmp_name"], $target_file)) {
                $sql = "INSERT INTO patrikatb (pdf_name, pdf_description) 
                        VALUES ('$pdf_name', '$pdf_description')";

                if ($conn->query($sql) === TRUE) {
                    echo "<script>alert('PDF uploaded successfully!'); window.location.href='patrika.php';</script>";
                } else {
                    echo "<script>alert('Database Error: " . $conn->error . "');</script>";
                }
            } else {
                echo "<script>alert('Error uploading PDF file.');</script>";
            }
        }
    } else {
        echo "<script>alert('Please select a PDF file.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add PDF patrika</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .form-box { max-width: 500px; background: #fff; padding: 20px; margin: auto; border-radius: 8px; box-shadow: 0px 0px 10px #aaa; }
        input, textarea, select { width: 90%; padding: 10px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #218838; }
    </style>
</head>
<body>
    <a href="manage_patrika.php" 
       style="display:inline-block; padding:10px 20px; background:#007BFF; color:#fff; text-decoration:none; 
              border-radius:6px; font-family:Arial, sans-serif; font-size:14px; font-weight:bold; 
              box-shadow:0 3px 6px rgba(0,0,0,0.2); transition:0.3s;">
      ⬅ Back 
    </a>

    <div class="form-box">
        <h2>Add New PDF patrika</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>PDF Description</label><br>
            <input type="text" name="pdf_description" placeholder="Enter short description" required><br>

            <label>Select PDF File</label><br>
            <input type="file" name="pdf_file" accept="application/pdf" required><br>

            <button type="submit">Upload PDF</button>
        </form>
    </div>
</body>
</html>
