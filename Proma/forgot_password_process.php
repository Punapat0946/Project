<?php
// ข้อมูลการเชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "customer_id"; // ชื่อฐานข้อมูล

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตรวจสอบว่ามีการส่งข้อมูลจากฟอร์มมาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $phoneNumber = $_POST['phoneNumber'];
    $newPassword = $_POST['newPassword'];

    // *** สำคัญ! การเข้ารหัสรหัสผ่าน (Password Hashing) ***
    // ไม่ควรเก็บรหัสผ่านเป็นข้อความธรรมดาในฐานข้อมูล
    // เราจะใช้ password_hash() เพื่อสร้างรหัสผ่านที่ปลอดภัย
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // เตรียมคำสั่ง SQL เพื่ออัปเดตข้อมูล
    // เราจะอัปเดตรหัสผ่านใหม่ให้กับลูกค้าที่มีเบอร์โทรศัพท์ตรงกัน
    $stmt = $conn->prepare("UPDATE Customers SET Password = ? WHERE PhoneNumber = ?");
    $stmt->bind_param("ss", $hashedPassword, $phoneNumber);

    // รันคำสั่ง SQL
    if ($stmt->execute()) {
        // ถ้าสำเร็จ
        if ($stmt->affected_rows > 0) {
            echo "<script>alert('เปลี่ยนรหัสผ่านเรียบร้อยแล้ว!'); window.location.href='login.html';</script>";
        } else {
            echo "<script>alert('ไม่พบเบอร์โทรศัพท์นี้ในระบบ'); window.location.href='forgot-password.html';</script>";
        }
    } else {
        // ถ้าเกิดข้อผิดพลาด
        echo "<script>alert('เกิดข้อผิดพลาดในการเปลี่ยนรหัสผ่าน: " . $stmt->error . "'); window.location.href='forgot-password.html';</script>";
    }

    $stmt->close();
}

$conn->close();
?>