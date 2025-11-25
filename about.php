<!-- <?php

      include 'components/connect.php';

      session_start();

      if (isset($_SESSION['user_id'])) {
         $user_id = $_SESSION['user_id'];
      } else {
         $user_id = '';
      };

      ?> -->

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <!-- header section starts  -->
   <?php include 'components/user_header.php'; ?>
   <!-- header section ends -->

   <div class="heading">
      <h3> Về chúng tôi </h3>
      <p><a href="home.php">Trang chủ</a> <span> / Về</span></p>
   </div>

   <!-- Our Ower -->
   <section class="card">

      <img src="images/tuan.JPG " class="card-img" alt="...">

      <div class="doc">
         <h3 class="title">Ông chủ</h3>
         <br>
         <p> <b>Tuấn Hải Phòng</b></p>
         <p> Lông Bông, <br> Đại học Tài Nguyên và Môi Trường Hà Nội
            <br>
            <b>Nơi ở : </b> Cổng sau trườn Hunre <br> <b> Email: </b> tuanhp@gmail.com
         </p>
         <br>
         <br>
         <a href="https://www.facebook.com/nguyen.tuan.677452?locale=vi_VN" target="_blank" class="btn">Tìm hiểu thêm</a>
      </div>

   </section>

   <!-- Đội ngũ hỗ trợ -->


   <section class="team">

      <h1 class="title">Đội ngũ hỗ trợ </h1>

      <div class="swiper-wrapper">
         <div class="box">
            <img src="images/anh1.jpg" alt="">

            <h2>Nguyễn Văn Tú</h2>
            <h3>ID:24-02-2005</h3>
         </div>

         <div class="box">
            <img src="images/sifat.jpg" alt="">

            <h2>Đỗ Thị Thu</h2>
            <h3>ID: 15-02-2005</h3>
         </div>

         <div class="box">
            <img src="images/nijor.jpg" alt="">
            <h2>Nguyễn Trung Hiếu</h2>
            <h3>ID: 20-08-2005</h3>
         </div>

         <div class="box">
            <img src="images/Niloy.jpg" alt="">
            <h2>Nguyễn Văn Nam

            </h2>
            <h3>ID: 26-12-2005</h3>
         </div>
      </div>

   </section>

   <!-- about section starts  -->

   <section class="about">

      <div class="row">

         <div class="image">
            <img src="images/about-card.jpg" alt="">
         </div>

         <div class="content">
            <h3>Sứ mệnh của chúng tôi</h3>
            <p>Tại quán cà phê, sứ mệnh của chúng tôi là lan tỏa năng lượng tích cực.</p>
            <br>
            <br>
            <p> Chúng tôi đã sử dụng cà phê như một chất xúc tác để truyền cảm hứng cho cộng đồng, các mối quan hệ và những chuyến phiêu lưu. Chúng tôi luôn tâm huyết với chất lượng công việc và nâng tầm trải nghiệm cà phê. </p>
            <a href="menu.html" class="btn">Thực đơn của chúng tôi</a>
         </div>

      </div>

   </section>

   <!-- about section ends -->

   <!-- steps section starts  -->

   <section class="steps">

      <h1 class="title">Các bước đơn giản</h1>

      <div class="box-container">

         <div class="box">
            <img src="images/step-1.png" alt="">
            <h3>Chọn thứ tự</h3>
            <p> Chọn chỗ ngồi đơn giản ,nhanh chóng</p>
         </div>

         <div class="box">
            <img src="images/step-2.png" alt="">
            <h3>Giao hàng nhanh</h3>
            <p>Giao hàng hỏa tốc còn nguyên vị</p>
         </div>

         <div class="box">
            <img src="images/step-3.png" alt="">
            <h3>Món yêu thích</h3>
            <p>Đồ ngon top 1 cửa hàng</p>
         </div>

      </div>

   </section>

   <!-- steps section ends -->

   <!-- reviews section starts  -->

   <section class="reviews">

      <h1 class="title">Đánh giá của khách hàng</h1>

      <div class="swiper reviews-slider">

         <div class="swiper-wrapper">

            <div class="swiper-slide slide">
               <img src="images/pic-1.png" alt="">
               <p>Quán rộng rãi thoáng mát , đồ uống lên nhanh và rất ngon</p>
               <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
               </div>
               <h3>Nam</h3>
            </div>

            <div class="swiper-slide slide">
               <img src="images/pic-2.png" alt="">
               <p> Lần đầu đến quán mà có cảm giác rất relax, và như thả mình vào trong thiên nhiê<nav></nav></p>
               <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
               </div>
               <h3>Nữ</h3>
            </div>

            <div class="swiper-slide slide">
               <img src="images/pic-3.png" alt="">
               <p>Sản phẩm rất phù hợp với bạn gái mình, shop gói quà cẩn thận.
</p>
               <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
               </div>
               <h3>Anh 1</h3>
            </div>

            <div class="swiper-slide slide">
               <img src="images/pic-4.png" alt="">
               <p>Quy trình đặt hàng trên website hơi khó khăn nhưng bù lại sản phẩm rất chất lượng, rất đáng để mua nha.</p>
               <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
               </div>
               <h3>Anh 2</h3>
            </div>

            <div class="swiper-slide slide">
               <img src="images/pic-5.png" alt="">
               <p>Hình ảnh sản phẩm với mô tả rất chi tiết, sản phẩm ngoài đời đẹp hơn trong hình shop chụp.</p>
               <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
               </div>
               <h3>Anh 3</h3>
            </div>

            <div class="swiper-slide slide">
               <img src="images/pic-6.png" alt="">
               <p>Shop có nhiều chương trình ưu đãi, mình mua lúc sale rất rẻ luôn.</p>
               <div class="stars">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
               </div>
               <h3>Anh 4</h3>
            </div>

         </div>

         <div class="swiper-pagination"></div>

      </div>

   </section>

   <!-- reviews section ends -->



















   <!-- footer section starts  -->
   <?php include 'components/footer.php'; ?>
   <!-- footer section ends -->=






   <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

   <!-- custom js file link  -->
   <script src="js/script.js"></script>

   <script>
      var swiper = new Swiper(".reviews-slider", {
         loop: true,
         grabCursor: true,
         spaceBetween: 20,
         pagination: {
            el: ".swiper-pagination",
            clickable: true,
         },
         breakpoints: {
            0: {
               slidesPerView: 1,
            },
            700: {
               slidesPerView: 2,
            },
            1024: {
               slidesPerView: 3,
            },
         },
      });
   </script>

</body>

</html>