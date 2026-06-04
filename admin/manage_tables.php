<?php
include '../components/connect.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if (!isset($admin_id)) {
   header('location:admin_login.php');
}

// อัปเดตสถานะโต๊ะ
if (isset($_POST['update_status'])) {
    $table_id = $_POST['table_id'] ?? null;
    $new_status = $_POST['status'] ?? null;
 
    if ($table_id && in_array($new_status, ['available', 'booked'])) {
       $update_table = $conn->prepare("UPDATE `tables` SET status = ? WHERE id = ?");
       $update_table->execute([$new_status, $table_id]);
       $message = "Updated table status successfully!";
       header("Refresh:0"); // รีเฟรชหน้าเพื่ออัปเดตข้อมูล
    } else {
       $message = "Invalid table update request!";
    }
 }
 

// ลบการจอง
if (isset($_POST['delete_booking'])) {
    $booking_id = $_POST['booking_id'] ?? null;
    $table_id = $_POST['table_id'] ?? null;
 
    if ($booking_id && $table_id) {
       $conn->beginTransaction(); // ใช้ Transaction เพื่อความปลอดภัย
 
       // ลบข้อมูลจาก table_booking
       $delete_booking = $conn->prepare("DELETE FROM `table_booking` WHERE id = ?");
       $delete_booking->execute([$booking_id]);
 
       // อัปเดตสถานะโต๊ะให้เป็น available
       $update_table = $conn->prepare("UPDATE `tables` SET status = 'available' WHERE id = ?");
       $update_table->execute([$table_id]);
 
       $conn->commit();
       $message = "Deleted booking successfully!";
       header("Refresh:0"); // รีเฟรชหน้าเพื่อให้เห็นผล
    } else {
       $message = "Invalid delete request!";
    }
 }
 

// ดึงข้อมูลโต๊ะ
$select_tables = $conn->prepare("SELECT * FROM `tables`");
$select_tables->execute();
$tables = $select_tables->fetchAll(PDO::FETCH_ASSOC) ?: []; // ถ้าไม่มีข้อมูลให้กำหนดค่าเป็น []

// ดึงข้อมูลการจอง
$select_bookings = $conn->prepare("SELECT * FROM `table_booking` ORDER BY date DESC, time DESC");
$select_bookings->execute();
$bookings = $select_bookings->fetchAll(PDO::FETCH_ASSOC) ?: []; // ถ้าไม่มีข้อมูลให้กำหนดค่าเป็น []

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Tables</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">

   <style>
      .table-container {
         margin: 20px auto;
         max-width: 800px;
         text-align: center;
      }
      table {
         width: 100%;
         border-collapse: collapse;
         margin-top: 10px;
      }
      th, td {
         padding: 10px;
         border: 1px solid #ddd;
         text-align: center;
      }
      th {
         background: #ff6600;
         color: white;
      }
      .available {
         background: #d4edda;
      }
      .booked {
         background: #f8d7da;
      }
      .btn-update, .btn-delete {
         padding: 5px 10px;
         border: none;
         cursor: pointer;
         border-radius: 5px;
         color: white;
      }
      .btn-update {
         background: #007bff;
      }
      .btn-delete {
         background: #dc3545;
      }
   </style>
</head>
<body>

<?php include '../components/admin_header.php'; ?>
<?php if (isset($message)) { ?>
   <p style="color: green; font-weight: bold;"><?= $message; ?></p>
<?php } ?>

<section class="table-container">
   <h2>📋 จัดการโต๊ะ</h2>

   <?php if (isset($message)) { echo "<p style='color: green;'>$message</p>"; } ?>
      
   <table>
      <tr>
         <th>หมายเลขโต๊ะ</th>
         <th>จำนวนที่นั่ง</th>
         <th>สถานะ</th>
         <th>อัปเดตสถานะ</th>
      </tr>
      
      <?php foreach ($tables as $table) { ?>
         <tr class="<?= $table['status'] == 'available' ? 'available' : 'booked' ?>">
            <td>โต๊ะ <?= $table['id']; ?></td>
            <td><?= $table['seats']; ?> ที่นั่ง</td>
            <td><?= ucfirst($table['status']); ?></td>
            <td>
               <form method="post">
                  <input type="hidden" name="table_id" value="<?= $table['id']; ?>">
                  <select name="status">
                     <option value="available" <?= $table['status'] == 'available' ? 'selected' : ''; ?>>Available</option>
                     <option value="booked" <?= $table['status'] == 'booked' ? 'selected' : ''; ?>>Booked</option>
                  </select>
                  <button type="submit" name="update_status" class="btn-update">Update</button>
               </form>
            </td>
         </tr>
      <?php } ?>
   </table>
</section>

<section class="table-container">
   <h2>📌 รายการจองโต๊ะ</h2>
   <table>
      <tr>
         <th>ชื่อลูกค้า</th>
         <th>เบอร์โทร</th>
         <th>วันที่</th>
         <th>เวลา</th>
         <th>หมายเลขโต๊ะ</th>
         <th>จำนวนคน</th>
         <th>ลบการจอง</th>
      </tr>
      <?php foreach ($bookings as $booking) { ?>
         <tr>
            <td><?= $booking['name']; ?></td>
            <td><?= $booking['phone']; ?></td>
            <td><?= $booking['date']; ?></td>
            <td><?= $booking['time']; ?></td>
            <td>โต๊ะ <?= $booking['table_id']; ?></td>
            <td><?= $booking['guests']; ?></td>
            <td>
               <form method="post" onsubmit="return confirm('คุณต้องการลบการจองนี้หรือไม่?');">
                  <input type="hidden" name="booking_id" value="<?= $booking['id']; ?>">
                  <input type="hidden" name="table_id" value="<?= $booking['table_id']; ?>">
                  <button type="submit" name="delete_booking" class="btn-delete">Delete</button>
               </form>
            </td>
         </tr>
      <?php } ?>
   </table>
</section>

<script src="../js/admin_script.js"></script>

</body>
</html>
