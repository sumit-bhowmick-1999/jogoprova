<?php 
require 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Baghajatin Jogoprova Foundation</title>
  
  <!-- Swiper CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
<!-- Your CSS -->
<link rel="stylesheet" href="css/carousel.css">


  
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">
  
<link href="css/about.css" rel="stylesheet">
<link href="css/founder.css" rel="stylesheet">
<!-- Linking all 4 CSS files -->
  <link rel="stylesheet" href="css/advertisement.css">
  <link rel="stylesheet" href="css/photos.css">
  <link rel="stylesheet" href="css/videos.css">
  <link rel="stylesheet" href="css/contact.css">

  <link rel="stylesheet" href="css/pdf_gallery.css">


<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Poppins', sans-serif;
  }

  header {
    position: sticky;
    top: 0;
    width: 100%;
    background: linear-gradient(135deg, #111111, #2b1055, #7597de);
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
    z-index: 999;
    box-shadow: 0 4px 10px rgba(0,0,0,0.5);
  }

  /* Left & Right logos */
  .logo {
    height: 100px;
    width: auto;
  }

  /* Text next to left logo */
  .header-text {
    display: flex;
    flex-direction: column;
    margin-left: 15px; /* space after left logo */
    flex-grow: 1; /* take available space */
  }

.header-text h1 {
  font-size: clamp(50px, 10vw, 100px);
  font-weight: 600;
  font-family: 'Pristina', cursive, serif;
}


  /* Responsive */
  @media(max-width: 768px){
    header {
      flex-direction: column;
      align-items: center;
      padding: 10px;
      text-align: center;
    }

    .header-text {
      margin-left: 0;
      margin-top: 10px;
    }

    .logo {
      height: 40px;
    }
  }

</style>

</head>
<body>

 <!-- Sticky Header + Navbar Wrapper -->
<div style="position:sticky; top:0; left:0; width:100%; z-index:999;  background: linear-gradient(135deg, #d6d3d3, #cececf, #c6c8ce);">

  <!-- Header -->
  <header  style="background:linear-gradient(135deg, #0b0b0b, #1a0938, #3b0a64); color:gold; " >
  <!-- Left Logo -->
  <img src="images/book/boi.png" alt="Left Logo" class="logo">

  <!-- Center Text -->
  <div class="header-text">
    <h1>Baghajatin Jogoprova Foundation</h1>
  </div>

</header>

  <!-- Navbar -->
  <nav style="width:100%; background:linear-gradient(90deg, #0a2340, #1e3a6e); display:flex; flex-wrap:wrap; 
   justify-content:center; gap:25px; box-shadow:0 4px 20px rgba(0,0,0,0.3);">


    <a href="#about" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">ABOUT US</a>

    <a href="#journal" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">OUR JOURNALS</a>

    <a href="#order" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">ORDER BOOK</a>

    <a href="#publish" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">PUBLISH YOUR BOOK</a>

<!--
 <a href="#latest-blog" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">OUR FUNCTIONS</a>
-->

    <a href="#photos" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">PHOTOS</a>

       
    <a href="#videos" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">VIDEOS</a>

    <a href="#support" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">SUPPORTS US</a>

    <a href="#contact" style="color:white; text-decoration:none; font-weight:600; font-size:clamp(14px,2vw,18px); transition:all 0.3s; border-bottom:2px solid transparent;"
       onmouseover="this.style.borderBottom='2px solid gold'; this.style.color='gold';"
       onmouseout="this.style.borderBottom='2px solid transparent'; this.style.color='white';">CONTACT US</a>
  </nav>

</div>



 <!-- Book Gallery Section -->
<section style="width:100%; background:linear-gradient(135deg, #0a0a0a, #1a0938, #3b0a64); color:white; text-align:center; padding:1% 1%; font-family:'Poppins',sans-serif;
 box-shadow:0 -4px 20px rgba(0,0,0,0.6); border-top:3px solid gold; overflow:hidden;">

 <?php
include 'config.php';

// Fetch images from database
$sql = "SELECT * FROM scrolltb ORDER BY id DESC";
$result = $conn->query($sql);
?>


<div style="display: flex; text-align:center; " > <img src="images/book/pen.png" alt="Left Logo" class="logo" style="width:8%; height:8%; " > 
<p style="font-size: clamp(12px, 1.5vw, 18px);
    margin-top: 4px; 
     font-family: 'segoe print', cursive, serif; " > Your name on book cover is our pledger  </p>  </div>


<div class="scrolling-container" style="position:relative; width:100%; overflow:hidden; margin-top:40px;">

  <div class="scrolling-wrapper" style="display:flex; gap:30px; animation:scroll-left 45s linear infinite; width:max-content;">
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $imgPath = "d/" . htmlspecialchars($row['photoname']);
            echo '
            <a href="#" 
              style="display:inline-block; flex-shrink:0; border:2px solid gold; border-radius:20px; overflow:hidden; 
                     box-shadow:0 0 25px rgba(255,215,0,0.5); transition:transform 0.4s; background:#111;" 
              onmouseover="this.style.transform=\'scale(1.1) rotate(2deg)\';" 
              onmouseout="this.style.transform=\'scale(1)\';">
              <img src="'.$imgPath.'" alt="Image" style="width:300px; height:225px; object-fit:contain;">
            </a>';
        }
    } else {
        echo "<p style='color:white; font-size:18px;'>No images found.</p>";
    }
    ?>
  </div>
</div>

<style>
@keyframes scroll-left {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
</style>

</section>



<!-- About Us Section -->
<section id="about" style="width:100%; background:linear-gradient(135deg, #0b0b0b, #1a0938, #3b0a64); color:white; font-family:'Poppins',sans-serif; padding:10px 1%; border-top:3px solid gold; box-shadow:inset 0 0 30px rgba(255,215,0,0.2);">

  <div style="max-width:98%; margin:auto; background:rgba(255,255,255,0.05); border-radius:20px; padding:10px 10px; box-shadow:0 0 40px rgba(255,215,0,0.3); backdrop-filter:blur(10px); border:1px solid rgba(255,215,0,0.3);">

    <h2 style="font-size:clamp(24px,3vw,40px); text-transform:uppercase; letter-spacing:2px; text-align:center; color:gold; margin-bottom:40px; text-shadow:0 0 20px rgba(255,215,0,0.8);">
      About Us
    </h2>

    <!-- First visible paragraph -->
    <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
      <strong style="color:gold;">Our Activities:</strong> Baghajatin Jogoprova Foundation is a non-government organization registered as a society under Society Registration Act 1961 bearing the number <span style="color:#ffd700;">S0023516</span> and also having <strong>80G</strong> and <strong>12A certification</strong> from Income Tax Department, Government of India. Our operation provides support with an All India Music, Dance, Yoga, Painting, Recitation, Drama, Crafts, Beautician, Embroidery, Carnatic Music, Western Music and Dance Examination Board and Research Institute <strong style="color:#ffd700;">Surnandan Bharati.</strong>
    </p>

    <!-- Hidden content -->
    <div id="moreText" style="display:none; transition:all 0.5s ease-in-out;">

      <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
        <strong style="color:gold;">Our Publication Units:</strong> We publish registered quarterly journal <em>Ra Patrika (Bengali)</em> with Reg No. <strong>34913/79</strong> and ISSN No. <strong>ISSN2456-3242</strong>, coloured <em>Surnandan (English)</em> with Reg No. <strong>WBENG/20006/20262</strong> and ISSN No. <strong>ISSN2456-382X</strong> regularly from Baghajatin Jogoprova Foundation, a unit of Surnandan Bharati. Books on art & culture are published regularly with official ISBN numbers.
      </p>

      <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
        <strong style="color:gold;">Activities in Previous Years:</strong> Our foundation is dedicated to spreading the message of unity and integrity. This is a purely non-commercial institute involved in social work. Every year, we organize blood donation camps and community health drives. Our last blood donation and free eye checkup camp was held on <strong>25th June 2023</strong> near our main office, attended by members including <strong>Ritish Ranjan Chakraborty (All India Secretary), Santunu Mishra,</strong> and <strong>Anirban Das.</strong> Over 100 people participated, with 43 voluntary donors. The foundation also extended financial aid of ₹10,000 to the family of late tabla artist <strong>Sukanta Chakraborty</strong> from Tripura, through Surnandan Bharati’s Tripura unit. We also organize literary conferences and cultural programs throughout the year.
      </p>

      <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
        We have maintained an office in <strong>South Kolkata</strong> for the past 30 years at <strong>D-24/2, Rabindrapally, Kolkata-700086.</strong> Although we do not yet possess our own institutional premises, we have been collaborating with various art galleries and institutes to continue our mission. However, acquiring a permanent, well-located cultural space remains one of our future aspirations.
      </p>

    </div>

    <div style="text-align:center; margin-top:40px;">
      <button id="readMoreBtn" 
        style="background:gold; color:black; font-weight:700; border:none; border-radius:30px; padding:12px 30px; font-size:clamp(14px,2vw,18px); cursor:pointer; box-shadow:0 0 20px rgba(255,215,0,0.6); transition:all 0.3s;"
        onmouseover="this.style.background='white'; this.style.color='black'; this.style.boxShadow='0 0 30px gold';" 
        onmouseout="this.style.background='gold'; this.style.color='black'; this.style.boxShadow='0 0 20px rgba(255,215,0,0.6)';">
        Read More
      </button>
    </div>

  </div>
</section>


<!-- JS for toggle -->
<script>
  const btn = document.getElementById("readMoreBtn");
  const moreText = document.getElementById("moreText");

  btn.addEventListener("click", function() {
    if (moreText.style.display === "none" || moreText.style.display === "") {
      moreText.style.display = "block";
      btn.textContent = "Show Less";
    } else {
      moreText.style.display = "none";
      btn.textContent = "Read More";
      window.scrollTo({ top: document.getElementById("about").offsetTop, behavior: 'smooth' });
    }
  });
</script>



<!-- Founder & Secretary Section --> 
<section id="leadership" style="width:100%; background:linear-gradient(135deg, #0b0b0b, #1a0938, #3b0a64); color:white; font-family:'Poppins',sans-serif;
 padding:50px 8%; border-top:3px solid gold; box-shadow:inset 0 0 30px rgba(255,215,0,0.2);">

  <div style="max-width:1200px; margin:auto;">

    <h2 style="font-size:clamp(24px,3vw,40px); text-transform:uppercase; letter-spacing:2px; color:gold; margin-bottom:60px; text-align:center; text-shadow:0 0 20px rgba(255,215,0,0.8);">
      Our Leadership
    </h2>

    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:center; gap:50px;">

      <!-- Left: Image + Name + Title -->
      <div style="flex:1 1 250px; text-align:center; min-width:250px;">
        <img src="images/book/founder.jpeg" alt="Founder" 
             style="width:150px; height:150px; border-radius:50%; border:3px solid gold; box-shadow:0 0 30px rgba(255,215,0,0.7); margin-bottom:20px; object-fit:cover;">
        
        <h3 style="font-size:clamp(18px,2.5vw,26px); margin:10px 0; color:white; text-shadow:0 0 10px gold;">
          Mr. Ritish Ranjan Chakraborty
        </h3>
        <p style="color:gold; font-weight:600; margin-bottom:10px; font-size:clamp(14px,2vw,18px); letter-spacing:1px;">
          Founder & Secretary
        </p>
      </div>

      <!-- Right: Description -->
      <div style="flex:2 1 500px; min-width:300px;">

        <!-- First visible paragraph -->
        <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
          Ritish Ranjan Chakraborty, born on 2nd January 1950 in Nabadwip, West Bengal, is a visionary cultural personality, academician, journalist and
          the Founder Secretary of Surnandan Bharati and International-level cultural organization. At present he is the All India president of Surnandan
          Bharati, He is also the director of Baghajatin Jogoprova foundation. A post-graduate in Mathematics with a Ph.D. in Indigenous Art, he has carried
          out deep research in acoustics, tune, and aesthetics. After completing his studies from Saraswat Mandir, Nabadwip Vidyasagar College,
          Dinabandhu Andrews College, and Calcutta University, he served the nation as a Staff Officer in the Bank of India and later contributed 
          as an examiner at Rabindra Bharati University. He is also Sahapratiritwik of Satsang Deoghar, Jharkhand. 
        </p>

        <!-- Hidden content -->
        <div id="moreTexts" style="display:none; transition:all 0.5s ease-in-out;">
          <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
          Mr. Chakraborty is also known for his prolific contributions to journalism, having worked as cultural editor for dailies like Satyajug and Rajpath, and as News Editor at MX5 Channel, where he also directed programs like Barnamala and Nandanik. He has edited journals such as Surnandan, Ra Patrika, Satwata Barta, and contributed to the ‘Dharma Karma’ page of Dainik Jugasankha. As the founder and key force behind Surnandan Bharati, he has nurtured a platform that spans across all Indian states and extends to international connections. Established in 1994 and registered under the West Bengal Societies Registration Act, Surnandan Bharati is an ISO 9001:2015 certified All India Examination Board for Music, Dance, Yoga, Painting, Drama, Recitation, Beautician, Embroidery, Carnatic and Western Music.
          </p>

          <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
           The institution has empowered thousands of students across India, particularly in Tripura, Assam, Meghalaya, Jharkhand, Bihar, Andhra Pradesh, Karnataka, Kerala, Delhi, Odisha, Gujrat, Chhattisgarh and West Bengal. The curriculum of Surnandan Bharati includes Hindustani Classical, Bhajan, Folk, Modern, Rabindra Sangeet, Nazrul Sangeet, Western music, Kathak, Bharat Natyam, Odissi, Manipuri, Rabindra Nritya, Folk and Western dances, and a wide array of instruments like Sitar, Sarod, Violin, Tabla and Keyboard. The organization also offers creative training in painting, doll-making, fabric art, and beautician courses. Inspired by the philosophy of Ustad Allauddin Khan and other maestros, the institution fosters a spirit of love, cultural integration, and aesthetic excellence. Surnandan Bharati is registered under 12AA, 80G, and FCRA, with a Darpan ID of WB/2012/0052994. Ritish is a member of the International Music and Dance Council affiliated with UNESCO, Paris. He is also the president-kolkata city public servant protection under human rights council of India. He is the Editor of registered at ISSN approved bengali journal RA patrika and english journal surnandan.
          </p>

          <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
Mr. Chakraborty has received national and international recognition, including the Rajiv Gandhi Saanskritik Samman, Lifetime Achievement Awards, Albert Einstein Honour Award, and has been featured in the Magic Book of Records, Syandan Patrika, The Statesman, and several cultural bulletins. As a poet, lyricist, composer, lecturer, and cultural mentor, he has published numerous articles, delivered scholarly lectures across India and authored several books that bridge the classical and the contemporary. His dedication to art, music and social awareness continues to uplift the nation’s cultural fabric with passion, knowledge and boundless creativity.
          </p>
        </div>

        <div style="text-align:center; margin-top:40px;">
          <button id="readMoreBtns" 
            style="background:gold; color:black; font-weight:700; border:none; border-radius:30px; padding:12px 30px; font-size:clamp(14px,2vw,18px); cursor:pointer; box-shadow:0 0 20px rgba(255,215,0,0.6); transition:all 0.3s;"
            onmouseover="this.style.background='white'; this.style.color='black'; this.style.boxShadow='0 0 30px gold';" 
            onmouseout="this.style.background='gold'; this.style.color='black'; this.style.boxShadow='0 0 20px rgba(255,215,0,0.6)';">
            Read More
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ JS for toggle -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const btn = document.getElementById("readMoreBtns");
  const moreText = document.getElementById("moreTexts");

  btn.addEventListener("click", function() {
    const isHidden = moreText.style.display === "none" || moreText.style.display === "";

    if (isHidden) {
      moreText.style.display = "block";
      btn.textContent = "Show Less";
    } else {
      moreText.style.display = "none";
      btn.textContent = "Read More";

      // Optional: scroll back smoothly to the top of this section
      document.getElementById("leadership").scrollIntoView({ behavior: "smooth" });
    }
  });
});
</script>





<?php
include 'config.php';

// Fetch PDFs
$pdfs = $conn->query("SELECT * FROM journaltb ORDER BY id DESC");
$pdf = $conn->query("SELECT * FROM patrikatb ORDER BY id DESC");

?>

<section id="journal" class="pdf-gallery-section" style="width:100%; background:linear-gradient(135deg, #0b0b0b, #1a0938, #3b0a64); color:white; font-family:'Poppins',sans-serif;
 padding:50px 8%; border-top:3px solid gold; box-shadow:inset 0 0 30px rgba(255,215,0,0.2);">
    <h2 class="gallery-title" style="font-size:200%" >Our Journals</h2>

    <!-- First Line -->
    <p class="gallery-desc" style="font-size:90%"  >
        <strong class="highlight"  >Surnandan</strong> (Estd. 2006) Reg. no- WBENG/2006/20262, Regd. English Journal- ISSN2456-382X
    </p>

    <div class="scroll-wrapper">
        <button class="scroll-btn left" onclick="scrollGallery('pdfScroll1', -1)">&#10094;</button>
        <div class="scroll-container" id="pdfScroll1">
            <div class="scroll-content">
                <?php if($pdfs->num_rows > 0): ?>
                    <?php while($row = $pdfs->fetch_assoc()): ?>
                        <div class="pdf-card" style="height:15%; width:25%;" >
                            <div class="pdf-name"><?= htmlspecialchars($row['pdf_description'] ?: $row['pdf_name']) ?></div>
                            <embed src="uploads_pdf/<?= urlencode($row['pdf_name']) ?>" type="application/pdf" class="pdf-embed">
                            <button class="btn-view" style="font-size:50%" onclick="window.open('uploads_pdf/<?= urlencode($row['pdf_name']) ?>','_blank')">View PDF</button>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="no-pdfs">No PDFs uploaded yet.</p>
                <?php endif; ?>
            </div>
        </div>
        <button class="scroll-btn right" onclick="scrollGallery('pdfScroll1', 1)">&#10095;</button>
    </div>

    <!-- Second Line -->
    <p class="gallery-desc" style="margin-top:40px; font-size:90%" >
        <strong class="highlight">Ra Patrika</strong>  (Estd. 1972) Reg. no- 34913/79, Regd. Bengali Journal- ISSN2456-3242
    </p>

    <div class="scroll-wrapper">
        <button class="scroll-btn left" onclick="scrollGallery('pdfScroll2', -1)">&#10094;</button>
        <div class="scroll-container" id="pdfScroll2">
            <div class="scroll-content">
                <?php if($pdf->num_rows > 0): ?>
                    <?php while($row = $pdf->fetch_assoc()): ?>
                        <div class="pdf-card" style="height:15%; width:25%;">
                            <div class="pdf-name"><?= htmlspecialchars($row['pdf_description'] ?: $row['pdf_name']) ?></div>
                            <embed src="uploads_pdf/<?= urlencode($row['pdf_name']) ?>" type="application/pdf" class="pdf-embed">
                            <button class="btn-view" style="font-size:50%" onclick="window.open('uploads_pdf/<?= urlencode($row['pdf_name']) ?>','_blank')">View PDF</button>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="no-pdf">No PDFs uploaded yet.</p>
                <?php endif; ?>
            </div>
        </div>
        <button class="scroll-btn right" onclick="scrollGallery('pdfScroll2', 1)">&#10095;</button>
    </div>
</section>



<section id="order" style="width:100%; padding:80px 0; background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);">
  <div style="max-width:1300px; margin:auto; position:relative; padding:0 20px;">
    
    <h2 style="font-size:clamp(24px,3vw,40px); text-transform:uppercase; letter-spacing:2px; color:gold; margin-bottom:60px; text-align:center; text-shadow:0 0 20px rgba(255,215,0,0.8);">
      Explore Our Books
    </h2>

    <?php
    include 'config.php';
    $sql = "SELECT * FROM booktb ORDER BY id DESC";
    $result = $conn->query($sql);
    ?>

    <div class="scrolling-container">
      <div class="scrolling-wrapper">
        <?php if($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <div class="product-card">
              <div class="image-box">
                <br>
                <img src="d/<?php echo htmlspecialchars($row['photoname']); ?>" 
                     alt="<?php echo htmlspecialchars($row['book_name']); ?>">
              </div>
              <div class="product-body">
                <h3><?php echo htmlspecialchars($row['book_name']); ?></h3>
                <p class="author">by <?php echo htmlspecialchars($row['author_name']); ?></p>
                <strong style="color:blue; font-size:10px;" > Rupees: <?php echo htmlspecialchars($row['price']); ?>/-</strong>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p style="color:#fff; text-align:center;">No books available.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <br>

  <div style="text-align:center;" >
    <a href="fiction.php" 
   style="display:inline-block; padding:12px 28px; margin:10px; 
          background:linear-gradient(135deg,#ff8c00,#ff3c00); 
          color:#fff; font-weight:600; text-decoration:none; 
          border-radius:50px; font-size:16px; letter-spacing:0.5px; 
          box-shadow:0 4px 10px rgba(0,0,0,0.3); 
          transition:all 0.3s ease; text-transform:uppercase;"
   onmouseover="this.style.background='linear-gradient(135deg,#ffb347,#ff7e00)'; 
                this.style.transform='translateY(-3px)';" 
   onmouseout="this.style.background='linear-gradient(135deg,#ff8c00,#ff3c00)'; 
               this.style.transform='translateY(0)';">
   🚀 Order Now
</a>

<a href="view_order.php" 
   style="display:inline-block; padding:12px 28px; margin:10px; 
          background:linear-gradient(135deg,#0072ff,#00c6ff); 
          color:#fff; font-weight:600; text-decoration:none; 
          border-radius:50px; font-size:16px; letter-spacing:0.5px; 
          box-shadow:0 4px 10px rgba(0,0,0,0.3); 
          transition:all 0.3s ease; text-transform:uppercase;"
   onmouseover="this.style.background='linear-gradient(135deg,#4facfe,#00f2fe)'; 
                this.style.transform='translateY(-3px)';" 
   onmouseout="this.style.background='linear-gradient(135deg,#0072ff,#00c6ff)'; 
               this.style.transform='translateY(0)';">
   🔍 Find My Orders
</a>
        </div>

  <style>
    /* Smooth horizontal scroll animation */
    .scrolling-container {
      width: 100%;
      overflow: hidden;
      position: relative;
    }
    .scrolling-wrapper {
      display: flex;
      gap: 5px;
      width: max-content;
      animation: scroll-left 45s linear infinite;
    }

    @keyframes scroll-left {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    /* Book card */
    .product-card {
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      width: 200px;
      flex-shrink: 0;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .product-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .image-box {
      width: 100%;
      height: 200px;
      overflow: hidden;
    }
    .image-box img {
      width: 100%;
      height: 70%;
      object-fit: contain;
      transition: transform 0.5s;
    }
    .product-card:hover img {
      transform: scale(1.1);
    }

    .product-body {
      padding: 2px;
      text-align: center;
    }
    .product-body h3 {
      font-size: 12px;
      font-weight: 700;
      color: #222;
      margin-bottom: 2px;
    }
    .product-body .author {
      color: #555;
      font-size: 12px;
      margin-bottom: 4px;
    }
   

    .price-box {
      margin-bottom: 10px;
    }
    .price-box .old {
      text-decoration: line-through;
      color: #999;
      font-size: 14px;
      margin-right: 5px;
    }
    .price-box .new {
      color: #e63946;
      font-size: 12px;
      font-weight: bold;
    }

    

    @media (max-width:768px) {
      .scrolling-wrapper { gap: 15px; animation-duration: 60s; }
      .product-card { width: 200px; }
      .image-box { height: 240px; }
      h2 { font-size: 30px; }
    }
  </style>
</section>


<!-- publish Section -->
<section id="publish" style="width:100%; background:linear-gradient(135deg, #0b0b0b, #1a0938, #3b0a64); color:white; font-family:'Poppins',sans-serif; padding:10px 1%; border-top:3px solid gold; box-shadow:inset 0 0 30px rgba(255,215,0,0.2);">

  <div style="max-width:98%; margin:auto; background:rgba(255,255,255,0.05); border-radius:20px; padding:10px 10px; box-shadow:0 0 40px rgba(255,215,0,0.3); backdrop-filter:blur(10px); border:1px solid rgba(255,215,0,0.3);">

    <h2 style="font-size:clamp(24px,3vw,40px); text-transform:uppercase; letter-spacing:2px; text-align:center; color:gold; margin-bottom:40px; text-shadow:0 0 20px rgba(255,215,0,0.8);">
      Publish Your Book
    </h2>

    <!--   First visible paragraph -->
    <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">
     Dreaming to see your name on the cover page of a book, but unknown? Just roaming with the manuscript? Facing numerous
hazards? Now it's time to scale the sky. Baghajatin Jogoprova Foundation will fulfill your dream.   </p>
    <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">   <strong style="color:gold;">We want to give you -</strong>
Best quality, Competitive royalties, Affordable packages, International distributions, Professional experts for book designing,
Registered with the Registrar of publications, West Bengal.</p>
    <p style="font-size:clamp(14px,2vw,18px); line-height:1.8; color:#e0e0e0; text-align:justify; margin-bottom:25px;">   <strong style="color:gold;">Our services -</strong>
Manuscript editing, Cover design, Publish your book with ISBN from Baghajatin Jogoprova Foundation, Printing and distribution,
Publicity & Marketing, Book inauguration programme, Submiting of books to National Libraries of Kolkata, New Delhi, Mumbai and
Chennai
    </p>
  </div>
<div style="text-align:center" >
  <a href="publish.html" target="_blank" 
   style="display:inline-block; padding:12px 28px; margin:10px; 
          background:linear-gradient(135deg,#0072ff,#00c6ff); 
          color:#fff; font-weight:600; text-decoration:none; 
          border-radius:50px; font-size:16px; letter-spacing:0.5px; 
          box-shadow:0 4px 10px rgba(0,0,0,0.3); 
          transition:all 0.3s ease; text-transform:uppercase;"
   onmouseover="this.style.background='linear-gradient(135deg,#4facfe,#00f2fe)'; 
                this.style.transform='translateY(-3px)';" 
   onmouseout="this.style.background='linear-gradient(135deg,#0072ff,#00c6ff)'; 
               this.style.transform='translateY(0)';">
   SUBMIT DETAILS TO PUBLISH YOUR BOOK
</a>
  </div>
</section>


<!-- Advertisement Section -->
<section id="advertisement" 
         style="padding:80px 20px; text-align:center; background:radial-gradient(circle at top left,#1f1c2c,#928dab,#000); color:#fff;">
  <h2 style="font-size:40px; margin-bottom:25px; text-shadow:0 0 20px rgba(255,255,255,0.3); letter-spacing:1px;">Advertisement</h2>
  <p style="max-width:700px; margin:auto; font-size:20px; line-height:1.8; color:#e0e0e0; background:rgba(255,255,255,0.1); padding:25px; border-radius:20px; backdrop-filter:blur(8px); box-shadow:0 0 20px rgba(255,255,255,0.1);">
    Showcase your brand or latest offers here! Our platform reaches thousands of readers every week.  
    Contact <span style="color:#00ffe5; font-weight:600;">Baghajatin Jogoprova Foundation</span>  
    to advertise your cultural events, books, or community initiatives.
  </p>
</section>


  <!-- blog/ function section
   
  <section id="latest-blog" style="padding:80px 20px; background:linear-gradient(135deg,#0f2027,#203a43,#2c5364); color:white; font-family:'Poppins',sans-serif;">
  <div style="max-width:1200px; margin:auto;">
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:50px;">
      <h2 style="font-size:42px; font-weight:700; letter-spacing:1px; color:#00e5ff; text-shadow:0 0 25px rgba(0,229,255,0.4);">Our Functions</h2>
    </div>

    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:30px;">
      
      
      <article style="background:rgba(255,255,255,0.08); border-radius:20px; overflow:hidden; width:350px; box-shadow:0 0 30px rgba(0,229,255,0.1); transition:all 0.4s ease-in-out;">
        <div style="overflow:hidden; border-radius:20px 20px 0 0;">
          <a href="#">
            <img src="images/body/ebook4.jpg" alt="post" style="width:100%; height:230px; object-fit:cover; transition:transform 0.4s ease-in-out;">
          </a>
        </div>
        <div style="padding:25px;">
          <h3 style="font-size:22px; margin-bottom:12px; color:#fff;">
            <a href="#" style="text-decoration:none; color:#00e5ff;">Top 10 Casual Look Ideas to Dress Up Your Kids</a>
          </h3>
          <p style="font-size:16px; color:#ddd; line-height:1.7;">Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam...</p>
        </div>
      </article>

     
      <article style="background:rgba(255,255,255,0.08); border-radius:20px; overflow:hidden; width:350px; box-shadow:0 0 30px rgba(0,229,255,0.1); transition:all 0.4s ease-in-out;">
        <div style="overflow:hidden; border-radius:20px 20px 0 0;">
          <a href="#">
            <img src="images/body/ebook5.jpg" alt="post" style="width:100%; height:230px; object-fit:cover; transition:transform 0.4s ease-in-out;">
          </a>
        </div>
        <div style="padding:25px;">
          <h3 style="font-size:22px; margin-bottom:12px; color:#fff;">
            <a href="#" style="text-decoration:none; color:#00e5ff;">Latest Trends of Wearing Streetwears Supremely</a>
          </h3>
          <p style="font-size:16px; color:#ddd; line-height:1.7;">Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam...</p>
        </div>
      </article>

     
      <article style="background:rgba(255,255,255,0.08); border-radius:20px; overflow:hidden; width:350px; box-shadow:0 0 30px rgba(0,229,255,0.1); transition:all 0.4s ease-in-out;">
        <div style="overflow:hidden; border-radius:20px 20px 0 0;">
          <a href="#">
            <img src="images/body/ebook6.jpg" alt="post" style="width:100%; height:230px; object-fit:cover; transition:transform 0.4s ease-in-out;">
          </a>
        </div>
        <div style="padding:25px;">
          <h3 style="font-size:22px; margin-bottom:12px; color:#fff;">
            <a href="#" style="text-decoration:none; color:#00e5ff;">10 Comfortable Clothing Ideas for Women</a>
          </h3>
          <p style="font-size:16px; color:#ddd; line-height:1.7;">Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam...</p>
        </div>
      </article>

    </div>
  </div>

  <script>
    document.querySelectorAll('#latest-blog article').forEach(card => {
      const img = card.querySelector('img');
      card.addEventListener('mouseenter', () => {
        img.style.transform = 'scale(1.08)';
        card.style.transform = 'translateY(-10px)';
        card.style.boxShadow = '0 0 35px rgba(0,229,255,0.5)';
      });
      card.addEventListener('mouseleave', () => {
        img.style.transform = 'scale(1)';
        card.style.transform = 'translateY(0)';
        card.style.boxShadow = '0 0 30px rgba(0,229,255,0.1)';
      });
    });
  </script>
</section>
  -->


<!-- Photos Section -->
<section id="photos" style="padding:80px 20px; background:linear-gradient(135deg,#000428,#004e92); text-align:center; font-family:'Poppins',sans-serif; color:#fff;">
  
  <h2 style="font-size:42px; font-weight:700; margin-bottom:40px; letter-spacing:1px; text-shadow:0 0 25px rgba(0,255,255,0.5);">
    📸 Photos
  </h2>

  <div id="photo-gallery" style="display:flex; flex-wrap:wrap; justify-content:center; gap:25px; max-width:1200px; margin:auto;">
    
    <img src="d/1759915450_IMG_2537.jpg" alt="Sample Photo" style="width:280px; height:200px; border-radius:20px; object-fit:cover; box-shadow:0 0 25px rgba(0,255,255,0.2); transition:all 0.4s ease-in-out; cursor:pointer;">
    <img src="d/1759915457_IMG_2693.jpg" alt="Sample Photo" style="width:280px; height:200px; border-radius:20px; object-fit:cover; box-shadow:0 0 25px rgba(0,255,255,0.2); transition:all 0.4s ease-in-out; cursor:pointer;">
    <img src="d/1759915465_IMG_2728.jpg" alt="Sample Photo" style="width:280px; height:200px; border-radius:20px; object-fit:cover; box-shadow:0 0 25px rgba(0,255,255,0.2); transition:all 0.4s ease-in-out; cursor:pointer;">
     <img src="d/1759915472_IMG_2811.jpg" alt="Sample Photo" style="width:280px; height:200px; border-radius:20px; object-fit:cover; box-shadow:0 0 25px rgba(0,255,255,0.2); transition:all 0.4s ease-in-out; cursor:pointer;">
    
  </div>

  <br>

  <button id="loadMoreBtn" style="
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    color:white;
    padding:14px 40px;
    border:none;
    border-radius:40px;
    cursor:pointer;
    font-size:20px;
    font-weight:600;
    letter-spacing:1px;
    box-shadow:0 0 20px rgba(0,255,255,0.3);
    transition:all 0.3s ease-in-out;
    margin-top:40px;
  ">
    Load More
  </button>

  <script>
    // Hover zoom animation
    document.querySelectorAll('#photo-gallery img').forEach(img=>{
      img.addEventListener('mouseenter',()=>{
        img.style.transform='scale(1.08)';
        img.style.boxShadow='0 0 40px rgba(0,255,255,0.6)';
      });
      img.addEventListener('mouseleave',()=>{
        img.style.transform='scale(1)';
        img.style.boxShadow='0 0 25px rgba(0,255,255,0.2)';
      });
    });

    // Load More animation
    const btn=document.getElementById('loadMoreBtn');
    btn.addEventListener('mouseenter',()=>{
      btn.style.transform='scale(1.1)';
      btn.style.boxShadow='0 0 35px rgba(0,255,255,0.7)';
      btn.style.background='linear-gradient(90deg,#0072ff,#00c6ff)';
    });
    btn.addEventListener('mouseleave',()=>{
      btn.style.transform='scale(1)';
      btn.style.boxShadow='0 0 20px rgba(0,255,255,0.3)';
      btn.style.background='linear-gradient(90deg,#00c6ff,#0072ff)';
    });
  </script>
</section>


<!-- Videos Section -->
<section id="videos" style="padding:80px 20px; background:linear-gradient(135deg,#000000,#232526,#414345); text-align:center; font-family:'Poppins',sans-serif; color:#fff;">

  <h2 style="font-size:42px; font-weight:700; margin-bottom:40px; letter-spacing:1px; text-shadow:0 0 25px rgba(255,215,0,0.6);">
    🎬 Videos
  </h2>

  <div id="video-gallery" style="display:flex; flex-wrap:wrap; justify-content:center; gap:30px; max-width:1200px; margin:auto;">
<iframe 
  width="320" 
  height="200" 
  src="https://www.youtube.com/embed/3T_Wde9olkE" 
  title="YouTube video player"
  frameborder="0" 
  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
  allowfullscreen
  style="border-radius:20px; box-shadow:0 0 25px rgba(255,215,0,0.2); background:#111; transition:all 0.4s ease-in-out; cursor:pointer;">
</iframe>

<iframe 
  width="320" 
  height="200" 
  src="https://www.youtube.com/embed/Qbawyvz44T0" 
  title="YouTube video player"
  frameborder="0" 
  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
  allowfullscreen
  style="border-radius:20px; box-shadow:0 0 25px rgba(255,215,0,0.2); background:#111; transition:all 0.4s ease-in-out; cursor:pointer;">
</iframe>

<iframe 
  width="320" 
  height="200" 
  src="https://www.youtube.com/embed/Hq6p3YWbGfw" 
  title="YouTube video player"
  frameborder="0" 
  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
  allowfullscreen
  style="border-radius:20px; box-shadow:0 0 25px rgba(255,215,0,0.2); background:#111; transition:all 0.4s ease-in-out; cursor:pointer;">
</iframe>

<iframe 
  width="320" 
  height="200" 
  src="https://www.youtube.com/embed/IxnGu9atf0Q"
  title="YouTube video player"
  frameborder="0" 
  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
  allowfullscreen
  style="border-radius:20px; box-shadow:0 0 25px rgba(255,215,0,0.2); background:#111; transition:all 0.4s ease-in-out; cursor:pointer;">
</iframe>

  </div>

  <br>

  <button id="loadMoreVideos" style="
    background:linear-gradient(90deg,#ff512f,#f09819);
    color:white;
    padding:14px 40px;
    border:none;
    border-radius:40px;
    cursor:pointer;
    font-size:20px;
    font-weight:600;
    letter-spacing:1px;
    box-shadow:0 0 20px rgba(255,215,0,0.3);
    transition:all 0.3s ease-in-out;
    margin-top:40px;
  ">
    Load More
  </button>

  <script>
    // Hover animation for videos
    document.querySelectorAll('#video-gallery video').forEach(v=>{
      v.addEventListener('mouseenter',()=>{
        v.style.transform='scale(1.08)';
        v.style.boxShadow='0 0 40px rgba(255,215,0,0.7)';
      });
      v.addEventListener('mouseleave',()=>{
        v.style.transform='scale(1)';
        v.style.boxShadow='0 0 25px rgba(255,215,0,0.2)';
      });
    });

    // Button hover animation
    const btn=document.getElementById('loadMoreVideos');
    btn.addEventListener('mouseenter',()=>{
      btn.style.transform='scale(1.1)';
      btn.style.boxShadow='0 0 35px rgba(255,215,0,0.7)';
      btn.style.background='linear-gradient(90deg,#f09819,#ff512f)';
    });
    btn.addEventListener('mouseleave',()=>{
      btn.style.transform='scale(1)';
      btn.style.boxShadow='0 0 20px rgba(255,215,0,0.3)';
      btn.style.background='linear-gradient(90deg,#ff512f,#f09819)';
    });
  </script>

</section>


<!-- Contact Section -->
<section id="contact" style="
  padding:80px 20px;
  background:linear-gradient(135deg,#000000,#1f1c2c,#403b4a);
  text-align:center;
  font-family:'Poppins',sans-serif;
  color:white;
">
  <h2 style="
    font-size:42px;
    font-weight:700;
    margin-bottom:40px;
    letter-spacing:1px;
    text-shadow:0 0 25px rgba(255,215,0,0.7);
  ">
    Contact Us
  </h2>

   <h3 style="font-size:clamp(16px,2.5vw,22px); margin-bottom:10px; text-shadow:0 0 10px gold; letter-spacing:1px;">
    C/o - Surnandan Bharati, D-24/2, Rabindrapally, Kolkata-700086, India
  </h3>
  <h4 style="font-size:clamp(14px,2vw,18px); color:#ccc; margin-bottom:20px;">
    📞 9123640564 / 8981004151 | 📧 surnandanbharati2011@gmail.com | 📧 jogoprova.org/webmail | 🌐 www.surnandanbharati.org
  </h4>
  <br>
  <form style="
    max-width:600px;
    margin:auto;
    padding:40px;
    background:rgba(255,255,255,0.05);
    border-radius:20px;
    box-shadow:0 0 40px rgba(255,215,0,0.2);
    backdrop-filter:blur(10px);
    transition:all 0.4s ease-in-out;
  ">
    <input type="text" placeholder="Your Name" style="
      width:90%;
      padding:14px;
      margin:10px 0;
      border:none;
      border-radius:10px;
      background:rgba(255,255,255,0.1);
      color:white;
      font-size:16px;
      outline:none;
      transition:0.3s;
    " onfocus="this.style.boxShadow='0 0 10px rgba(255,215,0,0.8)';" onblur="this.style.boxShadow='none';"><br>

    <input type="email" placeholder="Your Email" style="
      width:90%;
      padding:14px;
      margin:10px 0;
      border:none;
      border-radius:10px;
      background:rgba(255,255,255,0.1);
      color:white;
      font-size:16px;
      outline:none;
      transition:0.3s;
    " onfocus="this.style.boxShadow='0 0 10px rgba(255,215,0,0.8)';" onblur="this.style.boxShadow='none';"><br>

    <textarea placeholder="Message" rows='5' style="
      width:90%;
      padding:14px;
      margin:10px 0;
      border:none;
      border-radius:10px;
      background:rgba(255,255,255,0.1);
      color:white;
      font-size:16px;
      outline:none;
      resize:none;
      transition:0.3s;
    " onfocus="this.style.boxShadow='0 0 10px rgba(255,215,0,0.8)';" onblur="this.style.boxShadow='none';"></textarea><br>

    <button type="submit" style="
      background:linear-gradient(90deg,#ff512f,#f09819);
      color:white;
      padding:14px 40px;
      border:none;
      border-radius:40px;
      cursor:pointer;
      font-size:20px;
      font-weight:600;
      letter-spacing:1px;
      box-shadow:0 0 25px rgba(255,215,0,0.4);
      transition:all 0.3s ease-in-out;
    " onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 0 40px rgba(255,215,0,0.7)'; this.style.background='linear-gradient(90deg,#f09819,#ff512f)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 0 25px rgba(255,215,0,0.4)'; this.style.background='linear-gradient(90deg,#ff512f,#f09819)';">
      Send Message
    </button>
  </form>
</section>


<script>
function scrollGallery(containerId, direction) {
    const container = document.getElementById(containerId);
    container.scrollBy({ left: direction * 300, behavior: 'smooth' });
}

// Auto-scroll each gallery
['pdfScroll1','pdfScroll2'].forEach(id => {
    const container = document.getElementById(id);
    let interval = setInterval(() => {
        container.scrollLeft += 1;
        if(container.scrollLeft + container.clientWidth >= container.scrollWidth){
            container.scrollLeft = 0;
        }
    }, 20);

    container.addEventListener('mouseenter', () => clearInterval(interval));
    container.addEventListener('mouseleave', () => {
        interval = setInterval(() => {
            container.scrollLeft += 1;
            if(container.scrollLeft + container.clientWidth >= container.scrollWidth){
                container.scrollLeft = 0;
            }
        }, 20);
    });
});
</script>


<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<!-- Your JS -->
<script src="js/carousel.js"></script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



<footer style="background:linear-gradient(135deg,#0b0b0b,#1a0938,#3b0a64);color:white;padding:40px 20px;text-align:center;font-family:'Poppins',sans-serif;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:20px;">


  <!-- Center: Quick Links -->
  <div style="flex:1;min-width:200px;text-align:center;">
    <h3 style="margin-bottom:10px;color:gold;font-size:18px;">Quick Links</h3>
    <a href="terms.html" style="color:white;text-decoration:none;display:block;margin:4px 0;transition:0.3s;">Terms & Condition</a>
    <a href="policy.html" style="color:white;text-decoration:none;display:block;margin:4px 0;transition:0.3s;">Privacy Policy</a>
    <a href="refund.html" style="color:white;text-decoration:none;display:block;margin:4px 0;transition:0.3s;">Order Shiping Policy </a>
    <a href="condition.html" style="color:white;text-decoration:none;display:block;margin:4px 0;transition:0.3s;">Refund Policy </a>
  </div>


  <!-- Bottom Line -->
  <div style="width:100%;text-align:center;margin-top:20px;border-top:1px solid rgba(255,215,0,0.3);padding-top:10px;font-size:13px;color:#ccc;">
    © 2025 <b style="color:gold;">Baghajatin Jogoprova Foundation</b>. All Rights Reserved.
  </div>
</footer>


</body>
</html>
