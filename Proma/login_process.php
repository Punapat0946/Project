<?php
// เริ่มต้น Session เพื่อใช้ในการเก็บข้อมูลผู้ใช้
session_start();

// ข้อมูลการเชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "customer_id"; // อ้างอิงถึงฐานข้อมูล customer_id

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตรวจสอบว่ามีการส่งข้อมูลจากฟอร์มมาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $username_input = $_POST['username'];
    $password_input = $_POST['password'];

    // เตรียมคำสั่ง SQL เพื่อค้นหาผู้ใช้จาก CustomerName
    $stmt = $conn->prepare("SELECT CustomerName, Password FROM Customers WHERE CustomerName = ?");
    $stmt->bind_param("s", $username_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // ถ้าเจอผู้ใช้
        $row = $result->fetch_assoc();
        $hashedPassword = $row['Password'];

        // ตรวจสอบรหัสผ่านที่ผู้ใช้กรอกเข้ามากับรหัสผ่านที่เข้ารหัสในฐานข้อมูล
        if (password_verify($password_input, $hashedPassword)) {
            // ถ้า Password ถูกต้อง
            // บันทึก CustomerName ลงใน Session
            $_SESSION['CustomerName'] = $row['CustomerName'];
            
            echo "<script>alert('ยินดีต้อนรับ!'); window.location.href='restaurant.php';</script>";
        } else {
            // ถ้า Password ไม่ถูกต้อง
            echo "<script>alert('กรุณาใส่รหัสผ่านใหม่อีกครั้ง'); window.location.href='login.html';</script>";
        }
    } else {
        // ถ้าไม่พบชื่อผู้ใช้
        echo "<script>alert('ไม่พบชื่อผู้ใช้ในระบบ'); window.location.href='login.html';</script>";
    }

    $stmt->close();
}

$conn->close();
?>