<?php
require_once 'db.php';

$statement = $pdo->query(
    'SELECT * FROM products ORDER BY id DESC'
);

$products = $statement->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Product Inventory System</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="page-header">
        <h1>Product Inventory System</h1>
        <p>Add products and monitor your available inventory.</p>
    </header>
<?php if (isset($_GET['success'])): ?>
    <div class="success-message">
        Product added successfully.
    </div>
<?php endif; ?>
    <main class="inventory-layout">

        <!-- Product form section -->
        <section class="card form-section">
            <h2>Add Product</h2>

            <form
                id="productForm"
                action="insert.php"
                method="POST"
                novalidate
            >
                <div class="form-group">
                    <label for="product_name">Product Name</label>

                    <input
                        type="text"
                        id="product_name"
                        name="product_name"
                        maxlength="100"
                        placeholder="For example: Wireless Mouse"
                        required
                    >

                    <p class="error-message" id="productNameError"></p>
                </div>

                <div class="form-group">
                    <label for="price">Price</label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0.01"
                        step="0.01"
                        placeholder="0.00"
                        required
                    >

                    <p class="error-message" id="priceError"></p>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        step="1"
                        placeholder="1"
                        required
                    >

                    <p class="error-message" id="quantityError"></p>
                </div>

                <button type="submit">Add Product</button>
            </form>
        </section>

        <!-- Inventory table section -->
        <section class="card table-section">
            <h2>Current Inventory</h2>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Date Added</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($products) > 0): ?>

                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($product['id']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product['product_name']) ?>
                                    </td>

                                    <td>
                                        $<?= number_format($product['price'], 2) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product['quantity']) ?>
                                    </td>

                                    <td>
                                        <?= date('d M Y, h:i A', strtotime($product['date_added'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-message">
                                    No products have been added yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <script src="script.js"></script>
</body>
</html>
