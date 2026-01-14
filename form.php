<?php
require_once 'config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $carTypes = $_POST['car_types'] ?? [];

    // Validation
    if (empty($name) || empty($phone) || empty($email) || empty($address) || empty($carTypes)) {
        $message = 'Please fill in all fields and select at least one car type.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        // Convert car types array to string
        $carTypesString = implode(', ', $carTypes);
        
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO form_submissions (name, phone, email, address, car_types) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $phone, $email, $address, $carTypesString);

        if ($stmt->execute()) {
            $message = 'Thank you! Your form has been submitted successfully.';
            $messageType = 'success';
            // Clear form data
            $name = $phone = $email = $address = '';
            $carTypes = [];
        } else {
            $message = 'Error submitting form. Please try again.';
            $messageType = 'error';
            echo "Error: ".$stmt->error;
        }
        $stmt->close();
    }
}

// Fetch header content for navigation
$headerQuery = "SELECT * FROM header_content ORDER BY id DESC LIMIT 1";
$headerResult = $conn->query($headerQuery);
$header = $headerResult->fetch_assoc();
$menuItems = json_decode($header['menu_items'] ?? '[]', true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Selection Form - CarsDekho</title>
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
                        <li><a href="index.php"><?php echo htmlspecialchars($item); ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="form.php">Car Selection Form</a></li>
                    <li><a href="admin.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="form-container">
        <h1>Car Selection Form</h1>
        
        <?php if ($message): ?>
            <div class="<?php echo $messageType === 'success' ? 'success-message' : 'error-message'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Name *</label>
                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($name ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" required value="<?php echo htmlspecialchars($phone ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email Id *</label>
                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="address">Address *</label>
                <textarea id="address" name="address" rows="4" required><?php echo htmlspecialchars($address ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label>Select Car Types * (You can select multiple)</label>
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="car_types[]" value="Hatchback" <?php echo (isset($carTypes) && in_array('Hatchback', $carTypes)) ? 'checked' : ''; ?>>
                        Hatchback
                    </label>
                    <label>
                        <input type="checkbox" name="car_types[]" value="Sedan" <?php echo (isset($carTypes) && in_array('Sedan', $carTypes)) ? 'checked' : ''; ?>>
                        Sedan
                    </label>
                    <label>
                        <input type="checkbox" name="car_types[]" value="SUV" <?php echo (isset($carTypes) && in_array('SUV', $carTypes)) ? 'checked' : ''; ?>>
                        SUV
                    </label>
                </div>
            </div>

            <button type="submit" class="btn">Submit</button>
        </form>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About CarsDekho</h3>
                <p>Your trusted partner in finding the perfect car.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="form.php">Car Selection Form</a></li>
                    <li><a href="admin.php">Admin Panel</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 CarsDekho. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>

