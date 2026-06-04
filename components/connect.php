<?php

$db_name = 'mysql:host=localhost;dbname=food';
$user_name = 'root';
$user_password = '1234';

$conn = new PDO($db_name, $user_name, $user_password);

// Debugging: ตรวจสอบว่าเชื่อมต่อสำเร็จหรือไม่
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
}
?>