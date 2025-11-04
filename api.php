<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// DB CONNECT
$conn = new mysqli("sql303.infinityfree.com", "if0_40284476", "EwPEfVl1QNo", "if0_40284476_beauty");
if ($conn->connect_error) {
    echo json_encode(["error" => "DB Error: " . $conn->connect_error]);
    exit;
}

$barcode = $_GET['barcode'] ?? '';

if (empty($barcode)) {
    echo json_encode([]);
    exit;
}

// SEARCH PRODUCT
$stmt = $conn->prepare("SELECT barcode, product_name, brand, categories, ingredients, quantity FROM products WHERE barcode = ? LIMIT 1");
$stmt->bind_param("s", $barcode);
$stmt->execute();
$result = $stmt->get_result();

$product = [];
if ($row = $result->fetch_assoc()) {
    // BRAND FIX: xx:patanjali → Patanjali
    if (empty($row['brand']) && !empty($row['categories']) && strpos($row['categories'], 'xx:') === 0) {
        $row['brand'] = ucfirst(str_replace('xx:', '', $row['categories']));
        $row['categories'] = '';
    }
    $product = $row;
}

echo json_encode([$product]);
$stmt->close();
$conn->close();
?>