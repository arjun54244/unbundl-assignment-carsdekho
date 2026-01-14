<?php
require_once 'config.php';

// Fetch all data for admin panel
$headerQuery = "SELECT * FROM header_content ORDER BY id DESC LIMIT 1";
$headerResult = $conn->query($headerQuery);
$header = $headerResult->fetch_assoc();

$bannersQuery = "SELECT * FROM banners ORDER BY display_order ASC";
$bannersResult = $conn->query($bannersQuery);
$banners = [];
while ($row = $bannersResult->fetch_assoc()) {
    $banners[] = $row;
}

$carsQuery = "SELECT * FROM cars ORDER BY created_at DESC";
$carsResult = $conn->query($carsQuery);
$cars = [];
while ($row = $carsResult->fetch_assoc()) {
    $cars[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - CarsDekho</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Admin Panel</h1>
            <p>Manage your website content</p>
            <a href="index.php" style="color: #fff; text-decoration: underline;">← Back to Homepage</a>
        </div>

        <div class="admin-tabs">
            <button class="admin-tab active" onclick="showTab('header')">Header</button>
            <button class="admin-tab" onclick="showTab('banners')">Banners</button>
            <button class="admin-tab" onclick="showTab('cars')">Cars</button>
            <button class="admin-tab" onclick="showTab('submissions')">Form Submissions</button>
        </div>

        <!-- Header Tab -->
        <div id="header" class="admin-content active">
            <div class="admin-form">
                <h2>Update Header</h2>
                <form id="headerForm">
                    <div class="form-group">
                        <label>Logo URL</label>
                        <input type="text" id="logoUrl" value="<?php echo htmlspecialchars($header['logo_url'] ?? ''); ?>" placeholder="Enter logo image URL">
                    </div>
                    <div class="form-group">
                        <label>Menu Items (comma separated)</label>
                        <input type="text" id="menuItems" value="<?php echo htmlspecialchars(implode(', ', json_decode($header['menu_items'] ?? '[]', true))); ?>" placeholder="Home, New Cars, Used Cars, Compare">
                    </div>
                    <button type="submit" class="btn">Update Header</button>
                </form>
            </div>
        </div>

        <!-- Banners Tab -->
        <div id="banners" class="admin-content">
            <div class="admin-form">
                <h2>Add New Banner</h2>
                <form id="bannerForm">
                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" id="bannerTitle" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="bannerDescription" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Image URL</label>
                        <input type="text" id="bannerImageUrl" required>
                    </div>
                    <div class="form-group">
                        <label>Link URL</label>
                        <input type="text" id="bannerLinkUrl" placeholder="#">
                    </div>
                    <div class="form-group">
                        <label>Display Order</label>
                        <input type="number" id="bannerOrder" value="0">
                    </div>
                    <button type="submit" class="btn">Add Banner</button>
                </form>
            </div>

            <h2>Existing Banners</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="bannersTable">
                    <?php foreach ($banners as $banner): ?>
                        <tr>
                            <td><?php echo $banner['id']; ?></td>
                            <td><?php echo htmlspecialchars($banner['title']); ?></td>
                            <td><img src="<?php echo htmlspecialchars($banner['image_url']); ?>" alt="Banner" style="width:100px; height:50px; object-fit:cover;" onerror="this.style.display='none'"></td>
                            <td><?php echo $banner['display_order']; ?></td>
                            <td><?php echo $banner['is_active'] ? 'Active' : 'Inactive'; ?></td>
                            <td>
                                <button class="btn btn-small btn-edit" onclick="editBanner(<?php echo $banner['id']; ?>)">Edit</button>
                                <button class="btn btn-small btn-danger" onclick="deleteBanner(<?php echo $banner['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Cars Tab -->
        <div id="cars" class="admin-content">
            <div class="admin-form">
                <h2>Add New Car</h2>
                <form id="carForm">
                    <div class="form-group">
                        <label>Car Name</label>
                        <input type="text" id="carName" required>
                    </div>
                    <div class="form-group">
                        <label>Brand</label>
                        <input type="text" id="carBrand" required>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="text" id="carPrice" placeholder="₹5.73 Lakh" required>
                    </div>
                    <div class="form-group">
                        <label>Image URL</label>
                        <input type="text" id="carImageUrl" required>
                    </div>
                    <div class="form-group">
                        <label>Car Type</label>
                        <select id="carType" required>
                            <option value="">Select Type</option>
                            <option value="Hatchback">Hatchback</option>
                            <option value="Sedan">Sedan</option>
                            <option value="SUV">SUV</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="carMostSearched"> Most Searched
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="carLatest"> Latest
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Display Order</label>
                        <input type="number" id="carOrder" value="0">
                    </div>
                    <button type="submit" class="btn">Add Car</button>
                </form>
            </div>

            <h2>Existing Cars</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Type</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="carsTable">
                    <?php foreach ($cars as $car): ?>
                        <tr>
                            <td><?php echo $car['id']; ?></td>
                            <td><?php echo htmlspecialchars($car['name']); ?></td>
                            <td><?php echo htmlspecialchars($car['brand']); ?></td>
                            <td><?php echo htmlspecialchars($car['price']); ?></td>
                            <td><?php echo htmlspecialchars($car['car_type']); ?></td>
                            <td><img src="<?php echo htmlspecialchars($car['image_url']); ?>" alt="Car" style="width:100px; height:60px; object-fit:cover;" onerror="this.style.display='none'"></td>
                            <td>
                                <button class="btn btn-small btn-edit" onclick="editCar(<?php echo $car['id']; ?>)">Edit</button>
                                <button class="btn btn-small btn-danger" onclick="deleteCar(<?php echo $car['id']; ?>)">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Submissions Tab -->
        <div id="submissions" class="admin-content">
            <h2>Form Submissions</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Car Types</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $submissionsQuery = "SELECT * FROM form_submissions ORDER BY submitted_at DESC";
                    $submissionsResult = $conn->query($submissionsQuery);
                    while ($submission = $submissionsResult->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?php echo $submission['id']; ?></td>
                            <td><?php echo htmlspecialchars($submission['name']); ?></td>
                            <td><?php echo htmlspecialchars($submission['phone']); ?></td>
                            <td><?php echo htmlspecialchars($submission['email']); ?></td>
                            <td><?php echo htmlspecialchars($submission['address']); ?></td>
                            <td><?php echo htmlspecialchars($submission['car_types']); ?></td>
                            <td><?php echo date('Y-m-d H:i', strtotime($submission['submitted_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="assets/js/admin.js"></script>
</body>
</html>

