<?php
include 'db_config.php';

$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';

$query = "SELECT * FROM tbl_products";

if (!empty($category)) {
    $query .= " WHERE product_type = '$category'";
}

$result = $conn->query($query);



$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = [
        'id' => $row['product_id'],
        'title' => $row['product_title'],
        'desc' => $row['product_desc'],
        'price' => $row['product_price'],
        'image' => $row['product_image']
    ];
}

echo json_encode([
    'success' => true,
    'products' => $products
]);
?>
