const express = require('express');
const bodyParser = require('body-parser');
const mysql = require('mysql2');
const app = express();
const port = 3000;

// ตั้งค่าการเชื่อมต่อฐานข้อมูล
const db = mysql.createConnection({
    host: 'localhost',      // หรือ IP ของเซิร์ฟเวอร์ฐานข้อมูล
    user: 'your_username',  // ชื่อผู้ใช้งาน SQL
    password: 'your_password', // รหัสผ่าน SQL
    database: 'your_database_name' // ชื่อฐานข้อมูล
});

db.connect(err => {
    if (err) {
        console.error('Error connecting to the database:', err);
        return;
    }
    console.log('Connected to MySQL database!');
});

app.use(bodyParser.json());

// สร้าง API Endpoint สำหรับการสมัครสมาชิก
app.post('/register', (req, res) => {
    const { customerName, phoneNumber } = req.body;

    if (!customerName || !phoneNumber) {
        return res.status(400).json({ success: false, message: 'กรุณากรอกข้อมูลให้ครบ' });
    }

    // คำสั่ง SQL สำหรับบันทึกข้อมูล
    const sql = 'INSERT INTO Customers (CustomerName, PhoneNumber) VALUES (?, ?)';
    db.query(sql, [customerName, phoneNumber], (err, result) => {
        if (err) {
            console.error('Error inserting data:', err);
            return res.status(500).json({ success: false, message: 'เกิดข้อผิดพลาดในการบันทึกข้อมูล' });
        }
        console.log('New customer registered:', result.insertId);
        res.json({ success: true, message: 'สมัครสมาชิกสำเร็จ!' });
    });
});

app.listen(port, () => {
    console.log(`Server is running at http://localhost:${port}`);
});