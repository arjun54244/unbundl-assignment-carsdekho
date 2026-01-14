<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = $data['name'] ?? '';
    $brand = $data['brand'] ?? '';
    $price = $data['price'] ?? '';
    $imageUrl = $data['image_url'] ?? '';
    $carType = $data['car_type'] ?? '';
    $isMostSearched = $data['is_most_searched'] ?? 0;
    $isLatest = $data['is_latest'] ?? 0;
    $displayOrder = $data['display_order'] ?? 0;
    
    $stmt = $conn->prepare("INSERT INTO cars (name, brand, price, image_url, car_type, is_most_searched, is_latest, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssiii", $name, $brand, $price, $imageUrl, $carType, $isMostSearched, $isLatest, $displayOrder);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Car added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding car: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

