<?php

include 'components/connect.php';

session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
}
;

?>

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
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Mali:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&display=swap');

      * {
         font-family: 'Mali';
      }

      /* สไตล์สำหรับส่วนขั้นตอน */
      .steps2,
      .steps {
         text-align: center;
         padding: 50px 20px;
         background-color: #fff;
      }



      /* คอนเทนเนอร์ของกล่อง */
      .steps2 .box-container {
         display: flex;
         justify-content: center;
         flex-wrap: wrap;
         gap: 10px;
         max-width: 1200px;
         margin: auto;
      }

      .steps .box-container {
         display: flex;
         justify-content: center;
         flex-wrap: wrap;
         gap: 10px;
         max-width: 1200px;
         margin: auto;
      }

      /* กล่องแต่ละอัน */
      .steps2 .box {
         background: #fff;
         border: 2px solid #000;
         border-radius: 10px;
         padding: 20px;
         text-align: center;
         width: 280px;
         box-shadow: 4px 4px 0 #000;
         transition: transform 0.3s ease;
      }

      .steps .box {
         background: #fff;
         border: 2px solid #000;
         border-radius: 5px;
         padding: 5px;
         text-align: center;
         width: 280px;
         box-shadow: 4px 4px 0 #000;
         transition: transform 0.3s ease;
      }

      /* เอฟเฟกต์ hover */
      .steps .box:hover {
         transform: translateY(-5px);
      }

      .steps2 .box:hover {
         transform: translateY(-5px);
      }

      /* รูปภาพ */
      .box img {
         width: 100px;
         height: 100px;
         object-fit: contain;
         margin-bottom: 15px;
      }

      /* หัวข้อแต่ละกล่อง */
      .box h3 {
         font-size: 20px;
         font-weight: bold;
         margin-bottom: 10px;
      }

      /* ข้อความ */
      .box p {
         font-size: 14px;
         color: #666;
         line-height: 1.6;
      }

      .about .row .content pre {
         padding: 1rem 0;
         line-height: 2;
         font-size: 1.6rem;
         color: var(--light-color);
      }

      .reviews .slide pre {
         padding: 1.5rem 0;
         line-height: 2;
         font-size: 1.6rem;
         color: var(--light-color);
      }
   </style>
   <!-- icon -->
   <link rel="shortcut icon" href="images/LOGO.png" type="image/x-icon">
</head>

<body>

   <!-- header section starts  -->
   <?php include 'components/user_header.php'; ?>
   <!-- header section ends -->

   <div class="heading">
      <h3>about us</h3>
      <p><a href="home.php">home</a> <span> / about</span></p>
   </div>

   <!-- about section starts  -->

   <section class="about">

      <div class="row">

         <div class="image">
            <img src="images/about-img.svg" alt="">
         </div>

         <div class="content">
            <h3>why choose us?</h3>
            <p>ที่ BellyGood เราภูมิใจนำเสนอประสบการณ์การรับประทานอาหารที่ยอดเยี่ยมมากกว่าการมีแค่อาหารอร่อย
               นี่คือเหตุผลที่ลูกค้าของเรากลับมาเสมอ:</p>
            <pre>🍽 วัตถุดิบคุณภาพสูง 👨‍🍳 เชฟมืออาชีพ 🏡 บรรยากาศอบอุ่นและน่าอยู่
            ⏳ บริการรวดเร็วและเป็นมิตร ⭐ รีวิวจากลูกค้ายอดเยี่ยม
            </pre>
            <a href="menu.php" class="btn">our menu</a>
         </div>

      </div>

   </section>

   <!-- about section ends -->

   <!-- reviews section starts  -->

   <section class="reviews">

      <h1 class="title">Dev's Member</h1>

      <div class="swiper reviews-slider">

         <div class="swiper-wrapper">

            <div class="swiper-slide slide">
               <img src="images/boss.jpg" alt="">
               <h3>คุณานนต์ พยัคฆ์น้อย</h3>
               <p></p>
               <div class="stars">
                  <h4>66310691</h4>
               </div>
               <pre>ชั้นปีที่ 2 
คณะวิทยาศาสตร์ 
สาขาเทคโนโลยีสารสนเทศ</pre>
            </div>

            <div class="swiper-slide slide">
               <img src="images/flick.jpg" alt="">
               <h3>ชยุตพงศ์ พุ่มตุ๊บ</h3>
               <p></p>
               <div class="stars">
                  <h4>66311148</h4>
               </div>
               <pre>ชั้นปีที่ 2 
คณะวิทยาศาสตร์ 
สาขาเทคโนโลยีสารสนเทศ</pre>
            </div>

            <div class="swiper-slide slide">
               <img src="images/jeejar.jpg" alt="">
               <h3>ทรงวุฒิ ขวัญเมือง</h3>
               <p></p>
               <div class="stars">
                  <h4>66312060</h4>
               </div>
               <pre>ชั้นปีที่ 2 
คณะวิทยาศาสตร์ 
สาขาเทคโนโลยีสารสนเทศ</pre>
            </div>

            <div class="swiper-slide slide">
               <img src="images/tangmo.jpg" alt="">
               <h3>กัลยาณี รัศมีทอง</h3>
               <p></p>
               <div class="stars">
                  <h4>66310462</h4>
               </div>
               <pre>ชั้นปีที่ 2 
คณะวิทยาศาสตร์ 
สาขาเทคโนโลยีสารสนเทศ</pre>
            </div>

            <div class="swiper-slide slide">
               <img src="images/bright.jpg" alt="">
               <h3>ชนาภา อาจด่อน</h3>
               <p></p>
               <div class="stars">
                  <h4>66311070</h4>
               </div>
               <pre>ชั้นปีที่ 2 
คณะวิทยาศาสตร์ 
สาขาเทคโนโลยีสารสนเทศ</pre>
            </div>

         </div>

         <div class="swiper-pagination"></div>

      </div>

   </section>

   <!-- reviews section ends -->

   <!-- steps section starts  -->

   <section class="steps">

      <h1 class="title">Simple Order steps</h1>

      <div class="box-container">

         <div class="box">
            <img src="images/step-1.png" alt="">
            <h3>choose order</h3>
            <p>เลือกเมนูที่ต้องการจากรายการอาหาร</p>
         </div>

         <div class="box">
            <img src="images/step-2.png" alt="">
            <h3>fast delivery</h3>
            <p>กดสั่งอาหารและเลือกวิธีชำระเงิน</p>
         </div>

         <div class="box">
            <img src="images/step-3.png" alt="">
            <h3>enjoy food</h3>
            <p>รออาหารและอิ่มอร่อยกับมื้ออาหาร</p>
         </div>

      </div>

   </section>

   <!-- steps section ends -->

   <!-- steps section starts  -->

   <section class="steps2">

      <h1 class="title">Simple Dining at a Restaurant steps</h1>

      <div class="box-container">

         <div class="box">
            <img src="images/chair.png" alt="">
            <h3>Reservation or Walk-in</h3>
            <p>สำรองโต๊ะล่วงหน้าหรือแจ้งพนักงานเมื่อเดินทางมาถึง</p>
         </div>

         <div class="box">
            <img src="images/step-1.png" alt="">
            <h3>Choose Menu & Order</h3>
            <p>ดูเมนู เลือกอาหาร และแจ้งพนักงานหรือสั่งผ่านระบบของร้าน</p>
         </div>

         <div class="box">
            <img src="images/step-3.png" alt="">
            <h3>Enjoy Your Meal</h3>
            <p>รับประทานอาหาร สนุกกับบรรยากาศ</p>
         </div>

         <div class="box">
            <img src="images/bill.png" alt="">
            <h3>Bill & Paymentl</h3>
            <p>ขอเช็คบิล จ่ายเงิน และเดินทางกลับ</p>
         </div>

      </div>

   </section>

   <!-- steps section ends -->




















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