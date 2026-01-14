<?php
require_once 'config.php';

// Fetch header content
$headerQuery = "SELECT * FROM header_content ORDER BY id DESC LIMIT 1";
$headerResult = $conn->query($headerQuery);
$header = $headerResult->fetch_assoc();
$menuItems = json_decode($header['menu_items'] ?? '[]', true);

// Fetch active banners
$bannerQuery = "SELECT * FROM banners WHERE is_active = 1 ORDER BY display_order ASC LIMIT 1";
$bannerResult = $conn->query($bannerQuery);
$banner = $bannerResult->fetch_assoc();

// Fetch most searched cars
$mostSearchedQuery = "SELECT * FROM cars WHERE is_most_searched = 1 ORDER BY display_order ASC LIMIT 6";
$mostSearchedResult = $conn->query($mostSearchedQuery);
$mostSearchedCars = [];
while ($row = $mostSearchedResult->fetch_assoc()) {
    $mostSearchedCars[] = $row;
}

// Fetch latest cars
$latestQuery = "SELECT * FROM cars WHERE is_latest = 1 ORDER BY display_order ASC LIMIT 6";
$latestResult = $conn->query($latestQuery);
$latestCars = [];
while ($row = $latestResult->fetch_assoc()) {
    $latestCars[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarsDekho - Find Your Dream Car</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">
                <?php if ($header && $header['logo_url']): ?>
                    <img src="<?php echo htmlspecialchars($header['logo_url']); ?>" alt="CarsDekho Logo" style="height: 40px;">
                <?php else: ?>
                    CarsDekho
                <?php endif; ?>
            </a>
            <nav>
                <div class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</div>
                <ul id="mobileMenu">
                    <?php foreach ($menuItems as $item): ?>
                        <li><a href="#"><?php echo htmlspecialchars($item); ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="form.php">Car Selection Form</a></li>
                    <li><a href="admin.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Banner Section -->
    <?php if ($banner): ?>
    <section class="banner-section">
        <img src="<?php echo htmlspecialchars($banner['image_url']); ?>" alt="<?php echo htmlspecialchars($banner['title']); ?>" class="banner-slide" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
        <div style="display:none; width:100%; height:100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
        <div class="banner-content">
            <h1><?php echo htmlspecialchars($banner['title']); ?></h1>
            <p><?php echo htmlspecialchars($banner['description']); ?></p>
        </div>
    </section>
    <?php else: ?>
    <section class="banner-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="banner-content">
            <h1>Find Your Dream Car</h1>
            <p>Explore our wide range of cars</p>
        </div>
    </section>
    <?php endif; ?>

    <!-- Most Searched Cars Section -->
    <section class="container">
        <div class="section-header">
            <h2>Most Searched Cars</h2>
            <p>Popular choices among our customers</p>
        </div>
        <div class="cars-grid">
            <?php if (count($mostSearchedCars) > 0): ?>
                <?php foreach ($mostSearchedCars as $car): ?>
                    <div class="car-card">
                        <div class="car-image">
                            <?php if ($car['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($car['image_url']); ?>" alt="<?php echo htmlspecialchars($car['name']); ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.parentElement.innerHTML='Car Image'">
                            <?php else: ?>
                                Car Image
                            <?php endif; ?>
                        </div>
                        <div class="car-details">
                            <div class="car-name"><?php echo htmlspecialchars($car['name']); ?></div>
                            <div class="car-brand"><?php echo htmlspecialchars($car['brand']); ?></div>
                            <div class="car-price"><?php echo htmlspecialchars($car['price']); ?></div>
                            <span class="car-type"><?php echo htmlspecialchars($car['car_type']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; color: #666;">No cars available. Please add cars from admin panel.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Latest Cars Section -->
    <section class="container">
        <div class="section-header">
            <h2>Latest Cars</h2>
            <p>New arrivals in our collection</p>
        </div>
        <div class="cars-grid">
            <?php if (count($latestCars) > 0): ?>
                <?php foreach ($latestCars as $car): ?>
                    <div class="car-card">
                        <div class="car-image">
                            <?php if ($car['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($car['image_url']); ?>" alt="<?php echo htmlspecialchars($car['name']); ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.parentElement.innerHTML='Car Image'">
                            <?php else: ?>
                                Car Image
                            <?php endif; ?>
                        </div>
                        <div class="car-details">
                            <div class="car-name"><?php echo htmlspecialchars($car['name']); ?></div>
                            <div class="car-brand"><?php echo htmlspecialchars($car['brand']); ?></div>
                            <div class="car-price"><?php echo htmlspecialchars($car['price']); ?></div>
                            <span class="car-type"><?php echo htmlspecialchars($car['car_type']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; color: #666;">No cars available. Please add cars from admin panel.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About CarsDekho</h3>
                <p>Your trusted partner in finding the perfect car. We offer a wide range of new and used cars with the best deals.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="form.php">Car Selection Form</a></li>
                    <li><a href="admin.php">Admin Panel</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>Email: info@carsdekho.com</p>
                <p>Phone: +91 1234567890</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 CarsDekho. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>

