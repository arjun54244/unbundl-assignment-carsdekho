<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $title = $data['title'] ?? '';
    $description = $data['description'] ?? '';
    $imageUrl = $data['image_url'] ?? '';
    $linkUrl = $data['link_url'] ?? '#';
    $displayOrder = $data['display_order'] ?? 0;
    $isActive = $data['is_active'] ?? 1;
    
    $stmt = $conn->prepare("INSERT INTO banners (title, description, image_url, link_url, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssii", $title, $description, $imageUrl, $linkUrl, $displayOrder, $isActive);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Banner added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding banner: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

