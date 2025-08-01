<?php
// ข้อมูลการเชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "customer_id"; // ชื่อฐานข้อมูลตามที่คุณต้องการ

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตรวจสอบว่ามีการส่งข้อมูลจากฟอร์มมาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $customerName = $_POST['customerName'];
    $phoneNumber = $_POST['phoneNumber'];
    $password_input = $_POST['password'];
    $confirmPassword_input = $_POST['confirmPassword'];

    // ตรวจสอบว่ารหัสผ่านและยืนยันรหัสผ่านตรงกันหรือไม่
    if ($password_input !== $confirmPassword_input) {
        echo "<script>alert('รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน กรุณาลองอีกครั้ง'); window.location.href='register.html';</script>";
        exit; // หยุดการทำงาน
    }

    // การเข้ารหัสรหัสผ่าน (Password Hashing) เพื่อความปลอดภัย
    $hashedPassword = password_hash($password_input, PASSWORD_DEFAULT);

    // เตรียมคำสั่ง SQL เพื่อบันทึกข้อมูล
    // ตรวจสอบให้แน่ใจว่าตาราง Customers มีคอลัมน์ CustomerName, PhoneNumber และ Password
    $stmt = $conn->prepare("INSERT INTO Customers (CustomerName, PhoneNumber, Password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $customerName, $phoneNumber, $hashedPassword);

    // รันคำสั่ง SQL
    if ($stmt->execute()) {
        // ถ้าสำเร็จ
        echo "<script>alert('สมัครสมาชิกเรียบร้อยแล้ว!'); window.location.href='login.html';</script>";
    } else {
        // ถ้าเกิดข้อผิดพลาด
        echo "<script>alert('เกิดข้อผิดพลาดในการสมัครสมาชิก: " . $stmt->error . "'); window.location.href='register.html';</script>";
    }

    $stmt->close();
}

$conn->close();
?>
