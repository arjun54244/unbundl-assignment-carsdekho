<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $logoUrl = $data['logo_url'] ?? '';
    $menuItems = json_encode($data['menu_items'] ?? []);
    
    // Check if header exists
    $checkQuery = "SELECT id FROM header_content ORDER BY id DESC LIMIT 1";
    $checkResult = $conn->query($checkQuery);
    
    if ($checkResult && $checkResult->num_rows > 0) {
        $row = $checkResult->fetch_assoc();
        $headerId = $row['id'];
        // Update existing
        $stmt = $conn->prepare("UPDATE header_content SET logo_url = ?, menu_items = ? WHERE id = ?");
        $stmt->bind_param("ssi", $logoUrl, $menuItems, $headerId);
    } else {
        // Insert new
        $stmt = $conn->prepare("INSERT INTO header_content (logo_url, menu_items) VALUES (?, ?)");
        $stmt->bind_param("ss", $logoUrl, $menuItems);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Header updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating header']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>

