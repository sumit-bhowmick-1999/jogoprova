<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Organic - Grocery Store HTML Website Template</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/vendor.css">
    <link rel="stylesheet" type="text/css" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&family=Open+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <!-- Make sure to include Font Awesome CDN once in your <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>

    .scrolling-wrapper {
      display: flex;
      overflow-x: auto;
      padding: 20px 10px;
      gap: 15px;
      scrollbar-width: thin;
    }
    .scrolling-wrapper::-webkit-scrollbar {
      height: 8px;
    }
    .scrolling-wrapper::-webkit-scrollbar-thumb {
      background: #d1dbf7ff;
      border-radius: 10px;
    }
    .book-card {
      flex: 0 0 auto;
      width: 250px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      background: #dde5f5ff;
      transition: transform 0.2s;
    }
    .book-card:hover {
      transform: translateY(-5px);
    }
    .book-card img {
      width: 100%;
      height: 200px;
      object-fit: contain;
    }
    .card-body { padding: 15px; }
    .category-badge {
      background: #6c63ff;
      color: white;
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 12px;
      text-decoration: none;
    }
  </style>

  </head>
  <body>

    <div class="preloader-wrapper">
      <div class="preloader">
      </div>
    </div>

    <header>
      <div class="container-fluid">
        <div class="row py-3 border-bottom">
          
          <div class="col-sm-4 col-lg-2 text-center text-sm-start d-flex gap-3 justify-content-center justify-content-md-start">
            <div class="d-flex align-items-center my-3 my-sm-0">
              <a href="index.php">
                <img src="images/mine/snb.jpg" style="width: 50%; height: 50%; " alt="logo" class="img-fluid">
              </a>
            </div>
          </div>
          
          <div class="col-sm-6 offset-sm-2 offset-md-0 col-lg-4">
            <div class="search-bar row bg-light p-2 rounded-4">            
              <div class="col-11 col-md-7">
              </div>
              <div class="col-1">
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <ul class="navbar-nav list-unstyled d-flex flex-row gap-3 gap-lg-5 justify-content-center flex-wrap align-items-center mb-0 fw-bold text-uppercase text-dark">
              <li class="nav-item active">
                <a href="index.php" class="nav-link">Home</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle pe-3" role="button" id="pages" data-bs-toggle="dropdown" aria-expanded="false">Pages</a>
                <ul class="dropdown-menu border-0 p-3 rounded-0 shadow" aria-labelledby="pages">
                  <li><a href="about.html" class="dropdown-item">About Us </a></li>            
                  <li><a href="blog.php" class="dropdown-item">Blog </a></li>         
                  <li><a href="view_order.php" class="dropdown-item">My Order </a></li>
                  <li><a href="contact.html" class="dropdown-item">Reach us </a></li>
                </ul>
              </li>
            </ul>
          </div>
          
          <div class="col-sm-8 col-lg-2 d-flex gap-5 align-items-center justify-content-center justify-content-sm-end">
            <ul class="d-flex justify-content-end list-unstyled m-0">
              <li>
                <a href="#" class="p-2 mx-1">
                  <svg width="24" height="24"><use xlink:href="#user"></use></svg>
                </a>
              </li>
              <li>
                <a href="#" class="p-2 mx-1">
                  <svg width="24" height="24"><use xlink:href="#wishlist"></use></svg>
                </a>
              </li>
              <li>
                <a href="#" class="p-2 mx-1" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" aria-controls="offcanvasCart">
                  <svg width="24" height="24"><use xlink:href="#shopping-bag"></use></svg>
                </a>
              </li>
            </ul>
          </div>

        </div>
      </div>
    </header>



    
    <section style="background-image: url('images/mine/banner-cover.jpg');background-repeat: no-repeat;background-size: cover;">
      <div class="container-lg">
        <div class="row">
          <div class="col-lg-6 pt-5 mt-5">
            <h2 class="display-1 ls-1"><span class="fw-bold text-primary">Order</span> Books at your <span class="fw-bold">Doorsteps</span></h2>
            <p style="font-size: 15px;" class="fs-4">+91 8981004151 / +91 9123640564</p>
                        <p class="fs-4">surnandanbharati2011@gmail.com</p>
            <div class="d-flex gap-3">
              <a href="#" class="btn btn-primary text-uppercase fs-6 rounded-pill px-4 py-3 mt-3">Start Shopping</a>
              <a href="#" class="btn btn-dark text-uppercase fs-6 rounded-pill px-4 py-3 mt-3">Join Now</a>
            </div>
            <div class="row my-5">
              <div class="col">
                <div class="row text-dark">
                
                  <div class="col"><p class="text-uppercase lh-sm mb-0">
                    <a href="https://facebook.com" target="_blank"
                     style="margin:10px; font-size:30px; color:#1877F2; text-decoration:none;">
                     <i class="fab fa-facebook"></i> </a>
                  </p></div>
                </div>
              </div>
              <div class="col">
                <div class="row text-dark">
                 <div class="col"><p class="text-uppercase lh-sm mb-0">
                    <a href="https://instagram.com" target="_blank" style="margin:10px; font-size:30px; color:#E4405F; text-decoration:none;">
  <i class="fab fa-instagram"></i>
</a>
                  </p></div>
                </div>
              </div>
              <div class="col">
                <div class="row text-dark">
                 <div class="col"><p class="text-uppercase lh-sm mb-0">
                    <a href="https://youtube.com" target="_blank" style="margin:10px; font-size:30px; color:#FF0000; text-decoration:none;">
  <i class="fab fa-youtube"></i>
</a>
                  </p></div>
                </div>
              </div>
              <div class="col">
                <div class="row text-dark">
                 <div class="col"><p class="text-uppercase lh-sm mb-0">
                    <a href="mailto:someone@gmail.com" target="_blank" style="margin:10px; font-size:30px; color:#D44638; text-decoration:none;">
  <i class="fas fa-envelope"></i>
</a>
                  </p></div>
                </div>
              </div>
              <div class="col">
                <div class="row text-dark">
                   <div class="col"><p class="text-uppercase lh-sm mb-0">
                    <a href="https://wa.me/1234567890" target="_blank" style="margin:10px; font-size:30px; color:#25D366; text-decoration:none;">
  <i class="fab fa-whatsapp"></i>
</a>
                  </p></div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row row-cols-1 row-cols-sm-3 row-cols-lg-3 g-0 justify-content-center">
          <div class="col">
            <div class="card border-0 bg-primary rounded-0 p-4 text-light">
              <div class="row">
                <div class="col-md-3 text-center">
                  <svg width="60" height="60"><use xlink:href="#fresh"></use></svg>
                </div>
                <div class="col-md-9">
                  <div class="card-body p-0">
                    <h5 class="text-light">Fresh from store</h5>
                    <p class="card-text">📚 Latest arrivals – discover trending titles and new releases every week.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card border-0 bg-secondary rounded-0 p-4 text-light">
              <div class="row">
                <div class="col-md-3 text-center">
                  <svg width="60" height="60"><use xlink:href="#organic"></use></svg>
                </div>
                <div class="col-md-9">
                  <div class="card-body p-0">
                    <h5 class="text-light">Exclusive Discounts</h5>
                    <p class="card-text">💰 Special offers and seasonal deals on bestsellers and classics.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card border-0 bg-danger rounded-0 p-4 text-light">
              <div class="row">
                <div class="col-md-3 text-center">
                  <svg width="60" height="60"><use xlink:href="#delivery"></use></svg>
                </div>
                <div class="col-md-9">
                  <div class="card-body p-0">
                    <h5 class="text-light">Fast & Secure Delivery</h5>
                    <p class="card-text">🚚 Get your favorite books delivered safely to your doorstep.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      
      </div>
    </section>

    <section class="py-5 overflow-hidden">
      <div class="container-lg">
        <div class="row">
          <div class="col-md-12">

            <div class="section-header d-flex flex-wrap justify-content-between mb-5">
              <h2 class="section-title">Category</h2>

              <div class="d-flex align-items-center">
                
                <div class="swiper-buttons">
                  <button class="swiper-prev category-carousel-prev btn btn-yellow">❮</button>
                  <button class="swiper-next category-carousel-next btn btn-yellow">❯</button>
                </div>
              </div>
            </div>
            
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">

            <div class="category-carousel swiper">
              <div class="swiper-wrapper">
                <a href="fiction.php" class="nav-link swiper-slide text-center">
                  <img src="images/book/1.png" style="width: 60%; height: 50%;"  alt="Category Thumbnail">
                  <h4 class="fs-6 mt-3 fw-normal category-title">Fiction</h4>
                </a>
                <a href="non-fiction.php" class="nav-link swiper-slide text-center">
                  <img src="images/book/2.png" style="width: 60%; height: 50%;" alt="Category Thumbnail">
                  <h4 class="fs-6 mt-3 fw-normal category-title">Non-Fiction</h4>
                </a>
                <a href="child.php" class="nav-link swiper-slide text-center">
                  <img src="images/book/3.png" style="width: 60%; height: 50%;" alt="Category Thumbnail">
                  <h4 class="fs-6 mt-3 fw-normal category-title">Children’s Books</h4>
                </a>
                <a href="academic.php" class="nav-link swiper-slide text-center">
                  <img src="images/book/4.png" style="width: 60%; height: 50%;" alt="Category Thumbnail">
                  <h4 class="fs-6 mt-3 fw-normal category-title">Academic & Reference</h4>
                </a>
                <a href="bio.php" class="nav-link swiper-slide text-center">
                  <img src="images/book/5.png" style="width: 60%; height: 50%;"alt="Category Thumbnail">
                  <h4 class="fs-6 mt-3 fw-normal category-title">Biographies</h4>
                </a>
                <a href="comic.php" class="nav-link swiper-slide text-center">
                  <img src="images/book/6.png" style="width: 60%; height: 50%;" alt="Category Thumbnail">
                  <h4 class="fs-6 mt-3 fw-normal category-title">Comics & Graphic Novels</h4>
                </a>
                
                
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <section class="py-3">
      <div class="container-lg">
        <div class="row">
          <div class="col-md-12">

            <div class="banner-blocks">
            
              <div class="banner-ad d-flex align-items-center large bg-info block-1" style="background: url('images/body/ebook1.jpg') no-repeat; background-size: cover;">
                <div class="banner-content p-5">
                  <div class="content-wrapper "  >
                    <h3 class="banner-title" style="color: #000000;" >Items on SALE</h3>
                    <p style="color: #000000;" >Discounts up to 30%</p>
                    <a href="#" class="btn-link" style="color: #000000;" >Shop Now</a>
                  </div>
                </div>
              </div>
              
              <div class="banner-ad bg-success-subtle block-2" style="background:url('images/body/ebook2.jpg') no-repeat;background-size: cover">
                <div class="banner-content align-items-center p-5">
                  <div class="content-wrapper text-light">
                    <h3 class="banner-title text-light">Combo offers</h3>
                    <p>Discounts up to 50%</p>
                    <a href="#" class="btn-link text-white">Shop Now</a>
                  </div>
                </div>
              </div>

              <div class="banner-ad bg-danger block-3" style="background:url('images/body/ebook3.jpg') no-repeat;background-size: cover">
                <div class="banner-content align-items-center p-5">
                  <div class="content-wrapper text-light">
                    <h3 class="banner-title text-light">Discount Coupons</h3>
                    <p>Discounts up to 40%</p>
                    <a href="#" class="btn-link text-white">Shop Now</a>
                  </div>
                </div>
              </div>

            </div>
          
          </div>
        </div>
      </div>
    </section>





    <section id="featured-products" class="products-carousel">
      <div class="container-lg overflow-hidden py-5">
        <div class="row">
          <div class="col-md-12">
            <div class="section-header d-flex flex-wrap justify-content-between my-4">           
              <h2 class="section-title">Featured Books</h2>

              <?php
include 'config.php';

$sql = "SELECT * FROM booktb ORDER BY id DESC LIMIT 6";
$result = $conn->query($sql);
?>
 
<div class="container mt-4">
  <div class="scrolling-wrapper">
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="book-card">
        <img src="d/<?= htmlspecialchars($row['photoname']) ?>" 
     alt="<?= htmlspecialchars($row['book_name']) ?>" 
     style="object-fit:contain;">

        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($row['book_name']) ?></h5>
          <p class="text-muted mb-1">by <?= htmlspecialchars($row['author_name']) ?></p>
          <p class="fw-bold text-success mb-2">₹<?= number_format($row['price'],2) ?></p>
          <a href="#" class="category-badge">
            <?= htmlspecialchars($row['book_category']) ?>
          </a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

            </div>     
          </div>
        </div>
          </div>
        </div>
      </div>
    </section>


    <section>
      <div class="container-lg">

        <div class="bg-secondary text-light py-5 my-5" style="background: url('images/banner-newsletter.jpg') no-repeat; background-size: cover;">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-md-5 p-3">
                <div class="section-header">
                  <h2 class="section-title display-5 text-light">Get 25% Discount on your first purchase</h2>
                </div>
                <p>Just Sign Up & Register it now to become member.</p>
              </div>
              <div class="col-md-5 p-3">
                <form>
                  <div class="mb-3">
                    <label for="name" class="form-label d-none">Name</label>
                    <input type="text"
                      class="form-control form-control-md rounded-0" name="name" id="name" placeholder="Name">
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label d-none">Email</label>
                    <input type="email" class="form-control form-control-md rounded-0" name="email" id="email" placeholder="Email Address">
                  </div>
                  <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark btn-md rounded-0">Submit</button>
                  </div>
                </form>
                
              </div>
              
            </div>
            
          </div>
        </div>
        
      </div>
    </section>

   

    

    <section id="latest-blog" class="pb-4">
      <div class="container-lg">
        <div class="row">
          <div class="section-header d-flex align-items-center justify-content-between my-4">
            <h2 class="section-title">Our Recent Blog</h2>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <article class="post-item card border-0 shadow-sm p-3">
              <div class="image-holder zoom-effect">
                <a href="#">
                  <img src="images/body/ebook4.jpg" alt="post" class="card-img-top">
                </a>
              </div>
              <div class="card-body">
               
                <div class="post-header">
                  <h3 class="post-title">
                    <a href="#" class="text-decoration-none">Top 10 casual look ideas to dress up your kids</a>
                  </h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam. A in arcu, hendrerit neque dolor morbi...</p>
                </div>
              </div>
            </article>
          </div>
          <div class="col-md-4">
            <article class="post-item card border-0 shadow-sm p-3">
              <div class="image-holder zoom-effect">
                <a href="#">
                  <img src="images/body/ebook5.jpg" alt="post" class="card-img-top">
                </a>
              </div>
              <div class="card-body">
               
                <div class="post-header">
                  <h3 class="post-title">
                    <a href="#" class="text-decoration-none">Latest trends of wearing street wears supremely</a>
                  </h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam. A in arcu, hendrerit neque dolor morbi...</p>
                </div>
              </div>
            </article>
          </div>
          <div class="col-md-4">
            <article class="post-item card border-0 shadow-sm p-3">
              <div class="image-holder zoom-effect">
                <a href="#">
                  <img src="images/body/ebook6.jpg" alt="post" class="card-img-top">
                </a>
              </div>
              <div class="card-body">
               
                <div class="post-header">
                  <h3 class="post-title">
                    <a href="#" class="text-decoration-none">10 Different Types of comfortable clothes ideas for women</a>
                  </h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam. A in arcu, hendrerit neque dolor morbi...</p>
                </div>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section class="pb-4 my-4">
      <div class="container-lg">

        <div class="bg-warning pt-5 rounded-5">
          <div class="container">
            <div class="row justify-content-center align-items-center">
              <div class="col-md-4">
                <h2 class="mt-5">Download Our E-commerce App</h2>
                <p>Online Orders made easy, fast and reliable</p>
                <div class="d-flex gap-2 flex-wrap mb-5">
                  <a href="#" title="App store"><img src="images/img-app-store.png" alt="app-store"></a>
                  <a href="#" title="Google Play"><img src="images/img-google-play.png" alt="google-play"></a>
                </div>
              </div>
              <div class="col-md-5">
                <img src="images/banner-onlineapp.png" alt="phone" class="img-fluid">
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </section>


    <section class="py-5">
      <div class="container-lg">
        <div class="row row-cols-1 row-cols-sm-3 row-cols-lg-5">
          <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
              <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#package"></use></svg>
              </div>
              <div class="card-body p-0">
                <h5>Free delivery</h5>
                <p class="card-text">Enjoy doorstep delivery at no extra cost on all orders above ₹499.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
              <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#secure"></use></svg>
              </div>
              <div class="card-body p-0">
                <h5>100% secure payment</h5>
                <p class="card-text">Pay safely with trusted gateways; your data is always protected.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
              <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#quality"></use></svg>
              </div>
              <div class="card-body p-0">
                <h5>Quality guarantee</h5>
                <p class="card-text">Original, brand-new books; no pirated or second-hand copies.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
              <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#savings"></use></svg>
              </div>
              <div class="card-body p-0">
                <h5>guaranteed savings</h5>
                <p class="card-text">Save more with exclusive discounts and bundle offers.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
              <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#offers"></use></svg>
              </div>
              <div class="card-body p-0">
                <h5>Daily offers</h5>
                <p class="card-text">Grab new deals and special offers every day.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="py-5">
      <div class="container-lg">
        <div class="row">

          <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="footer-menu">
              <img src="images/mine/snb.jpg" width="240" height="240" alt="logo">
              <div class="social-links mt-3">
                <ul class="d-flex list-unstyled gap-2">
                  <li>
                    <a href="#" class="btn btn-outline-light">
                      <svg width="16" height="16"><use xlink:href="#facebook"></use></svg>
                    </a>
                  </li>
                  <li>
                    <a href="#" class="btn btn-outline-light">
                      <svg width="16" height="16"><use xlink:href="#twitter"></use></svg>
                    </a>
                  </li>
                  <li>
                    <a href="#" class="btn btn-outline-light">
                      <svg width="16" height="16"><use xlink:href="#youtube"></use></svg>
                    </a>
                  </li>
                  <li>
                    <a href="#" class="btn btn-outline-light">
                      <svg width="16" height="16"><use xlink:href="#instagram"></use></svg>
                    </a>
                  </li>
                
                </ul>
              </div>
            </div>
          </div>

          <div class="col-md-2 col-sm-6">
            
          </div>
          <div class="col-md-2 col-sm-6">
            <div class="footer-menu">
              <h5 class="widget-title">Quick Links</h5>
              <ul class="menu-list list-unstyled">
                <li class="menu-item">
                  <a href="#" class="nav-link">Offers</a>
                </li>
                <li class="menu-item">
                  <a href="#" class="nav-link">Discount Coupons</a>
                </li>
               
                <li class="menu-item">
                  <a href="#" class="nav-link">Track Order</a>
                </li>
                
                 <li class="menu-item">
                  <a href="#" class="nav-link">FAQ</a>
                </li>
               
                <li class="menu-item">
                  <a href="#" class="nav-link">Privacy Policy</a>
                </li>
                <li class="menu-item">
                  <a href="#" class="nav-link">Returns & Refunds</a>
                </li>
               
                <li class="menu-item">
                  <a href="#" class="nav-link">Delivery Information</a>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-md-2 col-sm-6">
           
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="footer-menu">
              <h5 class="widget-title">Subscribe Us</h5>
              <p>Subscribe to our newsletter to get updates about our grand offers.</p>
              <form class="d-flex mt-3 gap-0" action="index.html">
                <input class="form-control rounded-start rounded-0 bg-light" type="email" placeholder="Email Address" aria-label="Email Address">
                <button class="btn btn-dark rounded-end rounded-0" type="submit">Subscribe</button>
              </form>
            </div>
          </div>
          
        </div>
      </div>
    </footer>
    <div id="footer-bottom">
      <div class="container-lg">
        <div class="row">
          <div class="col-md-6 copyright">
            <p>© 2025 Baghajatin Jogoprova Foundation. All rights reserved.</p>
          </div>
         
        </div>
      </div>
    </div>
    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    <script src="js/plugins.js"></script>
    <script src="js/script.js"></script>
  </body>
</html>