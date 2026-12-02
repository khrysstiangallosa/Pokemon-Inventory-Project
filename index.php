<?php

require_once __DIR__ . '/config/database.php';

$error = null;
$products = [];

try {
    $sql = "
        SELECT
            p.product_id,
            p.product_name,
            p.product_type,
            p.quantity,
            p.price,
            c.category_name,
            s.supplier_name

        FROM products p

        LEFT JOIN categories c
            ON p.category_id = c.category_id

        LEFT JOIN suppliers s
            ON p.supplier_id = s.supplier_id

        ORDER BY c.category_name ASC, p.product_name ASC
    ";

    $stmt = $pdo->query($sql);
    $products = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = "Unable to retrieve products from the database.";
}

function escape($value) {
    return htmlspecialchars((string)($value ?? 'N/A'), ENT_QUOTES, 'UTF-8');
}

$totalProducts = count($products);
$totalQuantity = array_sum(array_column($products, 'quantity'));
$totalValue = 0;

foreach ($products as $product) {
    $totalValue += (float)$product['price'] * (int)$product['quantity'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Poke-Inv | Inventory Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="header">
    <div class="header-content">
        <div class="brand">
            <div class="brand-icon">P</div>
            <div>
                <h1>Poke-Inv</h1>
                <p>Pokémon Inventory Management</p>
            </div>
        </div>

        <div class="connection-status">
            <span class="status-dot"></span>
            Database Connected
        </div>
    </div>
</header>

<main class="container">

    <section class="welcome">
        <div>
            <p class="eyebrow">INVENTORY MANAGEMENT</p>
            <h2>Product Dashboard</h2>
            <p class="subtitle">
                View and monitor your Pokémon Trading Card Game inventory.
            </p>
        </div>
    </section>

    <?php if ($error): ?>

        <div class="error-message">
            <?= escape($error) ?>
        </div>

    <?php else: ?>

        <section class="stats">

            <div class="stat-card">
                <span class="stat-label">Total Products</span>
                <h3><?= number_format($totalProducts) ?></h3>
                <p>Registered product records</p>
            </div>

            <div class="stat-card">
                <span class="stat-label">Total Stock</span>
                <h3><?= number_format($totalQuantity) ?></h3>
                <p>Units currently in inventory</p>
            </div>

            <div class="stat-card">
                <span class="stat-label">Inventory Value</span>
                <h3>$<?= number_format($totalValue, 2) ?></h3>
                <p>Based on current stock quantity</p>
            </div>

        </section>

        <section class="inventory-section">

            <div class="section-heading">
                <div>
                    <h2>Product Inventory</h2>
                    <p>All registered products from your database</p>
                </div>

                <span class="record-count">
                    <?= number_format($totalProducts) ?> Records
                </span>
            </div>

            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Era</th>
                            <th>Product Type</th>
                            <th>Supplier</th>
                            <th>Quantity</th>
                            <th>Price (USD)</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($products)): ?>

                        <tr>
                            <td colspan="7" class="empty-state">
                                No products found. Add product records to your database first.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($products as $product): ?>

                            <tr>
                                <td>#<?= escape($product['product_id']) ?></td>

                                <td class="product-name">
                                    <?= escape($product['product_name']) ?>
                                </td>

                                <td>
                                    <span class="era-tag">
                                        <?= escape($product['category_name']) ?>
                                    </span>
                                </td>

                                <td><?= escape($product['product_type']) ?></td>

                                <td><?= escape($product['supplier_name']) ?></td>

                                <td>
                                    <span class="quantity">
                                        <?= number_format((int)$product['quantity']) ?>
                                    </span>
                                </td>

                                <td class="price">
                                    $<?= number_format((float)$product['price'], 2) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

    <?php endif; ?>

    <footer>
        <p>Poke-Inv Inventory Management System</p>
        <p>Powered by PHP and MariaDB</p>
    </footer>

</main>

</body>
</html>
