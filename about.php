<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading">
   <h3>about us</h3>
   <p> <a href="home.php">home</a> / about </p>
</div>

<section class="about">

   <div class="flex">
 
      <div class="image">
         <img src="images/tentangg.jpeg" width="200px" height="550px" alt="">
      </div>

      <div class="content">
         <h3>Kenapa Memilih Kami?</h3>
         <p>100% Produk Asli – Semua produk dijamin asli dan aman, langsung dari merek resmi.?</p>
         <p>Belanja Mudah – Proses cepat, pembayaran fleksibel, dan website yang ramah pengguna.</p>
         <p>Layanan Terbaik – Tim responsif siap membantu dan memberikan panduan produk.</p>
         <p>Inspirasi Kecantikan – Tips, tutorial, dan rekomendasi ahli untuk tampil percaya diri.</p>
         <p>Beautys,  solusi kecantikan terpercaya Anda!</p>
         <a href="contact.php" class="btn">contact us</a>
      </div>

   </div>

</section>

<section class="reviews">

   <h1 class="title">Review Pembeli</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/Review1.jpeg" alt="">
         <p>Setelah pemakaian rutin selama dua minggu, kulit saya terlihat lebih cerah, lembap, dan bekas jerawat mulai memudar. Benar-benar worth it!.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Fatimah</h3>
      </div>

      <div class="box">
         <img src="images/Review2.jpeg" alt="">
         <p>Beautys Aplikasinya sangat user-friendly! Navigasinya sederhana, jadi saya bisa dengan mudah menemukan produk yang saya cari.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Siti</h3>
      </div>

      <div class="box">
         <img src="images/Review3.jpeg" alt="">
         <p>Pilihan produknya sangat beragam, dari skincare hingga makeup, semuanya tersedia di satu tempat. Praktis banget!.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Caca</h3>
      </div>

   </div>

</section>

<section class="Brands">

   <h1 class="title">Temukan Brand favoritmu Beastie</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/skintific.png" width="200px" height="200px" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Skintific</h3>
      </div>

      <div class="box">
         <img src="images/you.png" width="200px" height="200px" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>YOU</h3>
      </div>

      <div class="box">
         <img src="images/wardah-logo.png" width="200px" height="200px" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Wardah</h3>
      </div>

      <div class="box">
         <img src="images/vaseline_new_logo.png" width="200px" height="200px" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Vaseline</h3>
      </div>

      <div class="box">
         <img src="images/g2g.jpeg" width="200px" height="200px" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>glad2glow</h3>
      </div>

      <div class="box">
         <img src="images/make-over.jpeg" width="200px" height="200px" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Make Over</h3>
      </div>

   </div>

</section>







<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>