<?php
session_start();

// ล้างข้อมูลใน Session ทั้งหมด
session_unset();

// ทำลาย Session
session_destroy();

// เปลี่ยนหน้ากลับไปที่หน้า Login
header('Location: login.html');
exit;
?>