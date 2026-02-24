<?php
include 'config.php';

// Fetch PDFs
$pdfs = $conn->query("SELECT * FROM journaltb ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📚 PDF Gallery</title>
<link rel="stylesheet" href="css/pdf_gallery.css">
</head>



<body>

<section class="pdf-gallery-section">
    <h2 class="gallery-title">📚 Journals & Publications</h2>

    <div class="scroll-container">
        <div class="scroll-content">
            <?php if($pdfs->num_rows > 0): ?>
                <?php while($row = $pdfs->fetch_assoc()): ?>
                    <div class="pdf-card">
                        <div class="pdf-name"><?= htmlspecialchars($row['pdf_description'] ?: $row['pdf_name']) ?></div>
                        <embed src="uploads_pdf/<?= urlencode($row['pdf_name']) ?>" type="application/pdf" class="pdf-embed">
                        <button class="btn-view" onclick="window.open('uploads_pdf/<?= urlencode($row['pdf_name']) ?>','_blank')">Open in New Tab</button>
                    </div>
                <?php endwhile; ?>

                <?php /* Duplicate content for seamless infinite scroll */ ?>
              
            
            
                <?php else: ?>
                <p class="no-pdfs">No PDFs uploaded yet.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

</body>
</html>
