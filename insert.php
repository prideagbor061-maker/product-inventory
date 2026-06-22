<?php

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$productName = trim($_POST['product_name'] ?? '');
$price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

$errors = [];

if (strlen($productName) < 3 || strlen($productName) > 100) {
    $errors[] = 'Product name must contain between 3 and 100 characters.';
}

if ($price === false || $price === null || $price <= 0) {
    $errors[] = 'Price must be greater than 0.';
}

if ($quantity === false || $quantity === null || $quantity < 1) {
    $errors[] = 'Quantity must be a whole number of at least 1.';
}

if (!empty($errors)) {
    exit(implode('<br>', array_map('htmlspecialchars', $errors)));
}

$sql = '
    INSERT INTO products (product_name, price, quantity)
    VALUES (:product_name, :price, :quantity)
';

$statement = $pdo->prepare($sql);

$statement->execute([
    'product_name' => $productName,
    'price' => $price,
    'quantity' => $quantity
]);

header('Location: index.php?success=1');
exit;