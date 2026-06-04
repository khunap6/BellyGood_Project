<?php

include 'components/connect.php';

session_start();
if(!isset($_SESSION['user_id'])){
   echo "<script>
      alert('กรุณาเข้าสู่ระบบก่อน!');
      window.location.href = 'home.php';
   </script>";
   exit(); // หยุดการทำงานของโค้ด
}else{
   $user_id = $_SESSION['user_id'];
};

// ดึงข้อมูลโต๊ะที่ว่างจากฐานข้อมูล
$select_tables = $conn->prepare("SELECT * FROM tables WHERE status = 'available'");
$select_tables->execute();
$tables = $select_tables->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['book_table'])) {
   $name = $_POST['name'];
   $phone = $_POST['phone'];
   $date = $_POST['date'];
   $time = $_POST['time'];
   $guests = $_POST['guests'];
   $table_id = $_POST['table_id'];

   // บันทึกลงฐานข้อมูล
   $insert_booking = $conn->prepare("INSERT INTO table_booking (user_id, name, phone, date, time, guests, table_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
   $insert_booking->execute([$user_id, $name, $phone, $date, $time, $guests, $table_id]);

   // อัปเดตสถานะโต๊ะเป็น 'booked'
   $update_table = $conn->prepare("UPDATE tables SET status = 'booked' WHERE id = ?");
   $update_table->execute([$table_id]);

   // คำนวณเวลาที่ควรมาถึง (5 นาทีก่อนเวลา)
   $arrival_time = date("H:i", strtotime($time . " -5 minutes"));


   if (isset($receipt)) {
      echo $receipt;
   }
   $message = "Table booked successfully!";
}

if (isset($_POST['cancel_table'])) {
   $booking_id = $_POST['cancel_booking'];

   // ดึงข้อมูลโต๊ะที่ถูกจอง
   $get_booking = $conn->prepare("SELECT * FROM table_booking WHERE id = ?");
   $get_booking->execute([$booking_id]);
   $booking_data = $get_booking->fetch(PDO::FETCH_ASSOC);
   $table_id = $booking_data['table_id'];

   // ลบการจอง
   $delete_booking = $conn->prepare("DELETE FROM table_booking WHERE id = ?");
   $delete_booking->execute([$booking_id]);

   // อัปเดตสถานะโต๊ะให้กลับมาเป็น 'available'
   $update_table = $conn->prepare("UPDATE tables SET status = 'available' WHERE id = ?");
   $update_table->execute([$table_id]);

   // แจ้งเตือนแอดมิน
   $insert_message = $conn->prepare("INSERT INTO messages (user_id, message) VALUES (?, ?)");
   $insert_message->execute([$user_id, 'ลูกค้าขอยกเลิกการจองโต๊ะหมายเลข ' . $table_id]);

   header("Location: table.php"); // รีเฟรชหน้า
   exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Table Booking</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Mali:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&display=swap');

      * {
         font-family: 'Mali';
      }

      .table-booking {
         display: flex;
         justify-content: center;
         align-items: center;
         height: 80vh;
      }

      .table-booking form {
         background: #fff;
         padding: 20px;
         border-radius: 10px;
         box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
         text-align: center;
         max-width: 400px;
         width: 100%;
      }

      .table-booking .box {
         width: 100%;
         margin: 10px 0;
         padding: 10px;
         border: 1px solid #ccc;
         border-radius: 5px;
      }

      .table-booking .btn {
         background: #ff6600;
         color: #fff;
         border: none;
         padding: 10px;
         cursor: pointer;
         width: 100%;
         border-radius: 5px;
      }

      .table-booking .btn:hover {
         background: #e65c00;
      }

      .message {
         text-align: center;
         margin-top: 10px;
         color: green;
      }

      .table-status {
         width: 80%;
         margin: 30px auto;
         text-align: center;
         max-width: 600px;
      }

      .table-status h2 {
         color: #ff6600;
         margin-bottom: 10px;
      }

      table {
         width: 100%;
         border-collapse: collapse;
         font-size: 15px;
      }

      th,
      td {
         padding: 10px;
         border: 1px solid #ddd;
         text-align: center;
      }

      th {
         background-color: #ff6600;
         color: white;
      }

      .available {
         background-color: #d4edda;
         /* สีเขียวอ่อน */
      }

      .booked {
         background-color: #f8d7da;
         /* สีแดงอ่อน */
      }

      .receipt {
         background: #fff;
         padding: 15px;
         border-radius: 10px;
         box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
         text-align: center;
         max-width: 400px;
         width: 100%;
         margin: 20px auto;
         border: 2px solid #ff6600;
         font-size: large;
      }
   </style>
   <!-- icon -->
   <link rel="shortcut icon" href="images/LOGO.png" type="image/x-icon">
</head>

<body>

   <?php include 'components/user_header.php'; ?>

   <section class="table-booking">
      <form action="" method="post">
         <h1 class="title">Book a Table</h1>
         <input type="text" name="name" required placeholder="Your Name" class="box">
         <input type="text" name="phone" required placeholder="Your Phone" class="box">
         <input type="date" name="date" required class="box">
         <input type="time" name="time" required class="box">
         <select name="table_id" required class="box">
            <option value="">Select Table</option>
            <?php foreach ($tables as $table) { ?>
               <option value="<?= $table['id']; ?>">Table <?= $table['id']; ?> (Seats: <?= $table['seats']; ?>)</option>
            <?php } ?>
         </select>
         <input type="text" name="guests" required min="1" max="20" placeholder="Number of Guests" class="box">
         <input type="submit" name="book_table" value="Book Now" class="btn">
      </form>
      <section class="table-status">
         <h2 class="title">📋 สถานะโต๊ะ</h2>
         <table>
            <tr>
               <th>หมายเลขโต๊ะ</th>
               <th>จำนวนที่นั่ง</th>
               <th>สถานะ</th>
            </tr>
            <?php
            $select_tables = $conn->prepare("SELECT * FROM tables"); // จำกัดที่ 5 โต๊ะ
            $select_tables->execute();
            $tables = $select_tables->fetchAll(PDO::FETCH_ASSOC);
            foreach ($tables as $table) {
               $status_class = ($table['status'] == 'available') ? 'available' : 'booked';
               echo "
         <tr class='$status_class'>
            <td>โต๊ะ {$table['id']}</td>
            <td>{$table['seats']} ที่นั่ง</td>
            <td>{$table['status']}</td>
         </tr>";
            }
            ?>
         </table>
      </section>
   </section>
   <?php
   // ตรวจสอบว่าผู้ใช้มีการจองหรือไม่
   $check_booking = $conn->prepare("SELECT * FROM table_booking WHERE user_id = ? ORDER BY id DESC LIMIT 1");
   $check_booking->execute([$user_id]);
   $booking = $check_booking->fetch(PDO::FETCH_ASSOC);

   if ($booking) {
      $table_id = $booking['table_id'];
      $arrival_time = date("H:i", strtotime($booking['time'] . " -5 minutes"));
      ?>
      <div class='receipt'>
         <h2>🧾 ใบเสร็จการจอง</h2>
         <p><strong>ชื่อ:</strong> <?= $booking['name']; ?></p>
         <p><strong>เบอร์โทร:</strong> <?= $booking['phone']; ?></p>
         <p><strong>วันที่:</strong> <?= $booking['date']; ?></p>
         <p><strong>เวลาที่จอง:</strong> <?= $booking['time']; ?></p>
         <p><strong>เวลาที่ควรมาถึง:</strong> <?= $arrival_time; ?></p>
         <p><strong>จำนวนคน:</strong> <?= $booking['guests']; ?></p>
         <p><strong>หมายเลขโต๊ะ:</strong> <?= $table_id; ?></p>
         <p style='color:green;'><strong>✔ การจองสำเร็จ!</strong></p>
         <form action="" method="post">
            <input type="hidden" name="cancel_booking" value="<?= $booking['id']; ?>">
            <button type="submit" name="cancel_table" class="btn" style="background:red;">ยกเลิกการจอง</button>
         </form>
      </div>
   <?php } ?>

   <?php include 'components/footer.php'; ?>

   <script src="js/script.js"></script>
</body>

</html>