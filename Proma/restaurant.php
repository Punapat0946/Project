<?php
// Start Session to retrieve logged-in user data
session_start();

// Check if user data exists in Session
// If no user data in Session (e.g., not logged in)
// Redirect to the login page to force login
if (!isset($_SESSION['CustomerName'])) {
    header('Location: login.html');
    exit; // Stop script execution
}

// Retrieve username from Session
$loggedInUser = $_SESSION['CustomerName'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ครัวมะลิวัลย์</title>
    <link rel="stylesheet" href="restaurant.css">
    <!-- Connect Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600;700&display=swap">
</head>
<body>

    <div class="main-wrapper">
        <!-- Left sidebar menu -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>ครัวมะลิวัลย์</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <!-- Links for various buttons -->
                    <li><a href="order_food.html"><i class="fas fa-shopping-basket"></i> สั่งอาหาร</a></li>
                    <li><a href="table_booking.html"><i class="fas fa-utensils"></i> จองโต๊ะ</a></li>
                    <li><a href="menu.html"><i class="fas fa-book-open"></i> เมนูอาหาร</a></li>
                    <li><a href="track_order.html"><i class="fas fa-truck"></i> ติดตามคำสั่งซื้อ</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main content area -->
        <main class="main-content">
            <!-- Top Bar (User Info + Logout) -->
            <div class="top-bar">
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($loggedInUser); ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> ออกจากระบบ
                </a>
            </div>

            <header class="main-content-header">
                <h1>ยินดีต้อนรับสู่ครัวมะลิวัลย์!</h1>
                <p>เลือกบริการที่ต้องการจากเมนูด้านข้าง</p>
            </header>
            
            <!-- Image Carousel Section -->
            <section class="image-carousel-section">
                <div class="carousel-container">
                    <div class="carousel-slide">
                        <img src="pigsalt.jpg" alt="หมูกรอบคั่วเกลือ">
                    </div>
                    <div class="carousel-slide">
                        <img src="shrimppad.jpg" alt="กุ้งผัดผงกะหรี่">
                    </div>
                    <div class="carousel-slide">
                        <img src="chicken.jpg" alt="ข้าวไก่เทอริยากิ">
                    </div>
                    <div class="carousel-slide">
                        <img src="kanggreen.jpg" alt="แกงเขียวหวานเนื้อ">
                    </div>
                    <!-- Removed prev-btn and next-btn -->
                </div>
            </section>

            <section class="info-section">
                <div class="info-card">
                    <h3>บริการของเรา</h3>
                    <p>ที่นี่คือหน้าหลักสำหรับการจัดการคำสั่งซื้อ การจองโต๊ะ และบริการอื่นๆ ของคุณ</p>
                    <p>หากมีข้อสงสัยหรือต้องการความช่วยเหลือเพิ่มเติม กรุณาติดต่อเรา</p>
                </div>
            </section>
        </main>
    </div>

    <script>
        // JavaScript for Image Carousel
        const slides = document.querySelectorAll('.carousel-slide');
        let currentSlide = 0;

        // Function to display slide
        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.style.display = 'none'; // Hide all slides
            });
            slides[index].style.display = 'block'; // Display current slide
        }

        // Function for next slide (for automatic transition)
        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        // Start displaying the first slide
        showSlide(currentSlide);

        // Set interval for automatic slide change (every 5 seconds)
        setInterval(nextSlide, 5000);
    </script>

</body>
</html>
