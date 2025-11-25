<?php

include 'components/connect.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

include 'components/add_cart.php';

$pid = isset($_GET['pid']) ? $_GET['pid'] : 0;

// Ảnh theo pid
$images = [
   1 => "cafeden.jpg",
   2 => "cafesua.jpg",
   3 => "tradao.jpg",
   4 => "sinhtobo.jpg"
];
$image = $images[$pid] ?? "default.jpg";

// Lấy sản phẩm
$select_products = $conn->prepare("SELECT * FROM products WHERE id = ?");
$select_products->execute([$pid]);
$fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Quick View</title>
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/shopee.css">
</head>

<body>

<?php include 'components/user_header.php'; ?>

<section class="quick-view">

   <h1 class="title">Xem nhanh</h1>

   <?php if ($fetch_products): ?>

   <form action="" method="post" class="qv-box">

      <div class="qv-img">
         <img src="upload_img/<?= $image ?>" alt="">
      </div>

      <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
      <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
      <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
      <input type="hidden" name="image" value="<?= $image ?>">

      <div class="qv-info">

         <div class="qv-name"><?= $fetch_products['name']; ?></div>

         <div class="qv-price">
            <span class="currency">$</span><?= $fetch_products['price']; ?>
         </div>

         <div class="qv-qty-row">

            <span>Số lượng</span>

            <div class="qty-box">
               
               <input type="number" name="qty" class="qty-input" value="1" min="1" max="99">
              

         </div>

         <button type="submit" name="add_to_cart" class="qv-addcart-btn">
            Thêm Vào Giỏ Hàng
         </button>

      </div>

   </form>

   <?php else: ?>
      <p class="empty">Không có sản phẩm!</p>
   <?php endif; ?>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/qv.js"></script>

</body>
</html>
