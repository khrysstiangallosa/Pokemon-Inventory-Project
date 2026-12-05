<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/../config/database.php';

function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function body(): array {
    $decoded = json_decode(file_get_contents('php://input'), true);
    return is_array($decoded) ? $decoded : [];
}
function validateProduct(array $data): array {
    $name = trim((string)($data['product_name'] ?? ''));
    $type = trim((string)($data['product_type'] ?? ''));
    $quantity = filter_var($data['quantity'] ?? null, FILTER_VALIDATE_INT);
    $price = filter_var($data['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $category = ($data['category_id'] ?? '') === '' ? null : filter_var($data['category_id'], FILTER_VALIDATE_INT);
    $supplier = ($data['supplier_id'] ?? '') === '' ? null : filter_var($data['supplier_id'], FILTER_VALIDATE_INT);
    $description = trim((string)($data['description'] ?? ''));

    if ($name === '' || strlen($name) > 150) throw new InvalidArgumentException('Product name is required (maximum 150 characters).');
    if ($type !== '' && strlen($type) > 50) throw new InvalidArgumentException('Product type must be 50 characters or fewer.');
    if ($quantity === false || $quantity === null || $quantity < 0) throw new InvalidArgumentException('Quantity must be a whole number of 0 or more.');
    if ($price === false || $price === null || $price < 0 || $price > 99999999.99) throw new InvalidArgumentException('Price must be a valid non-negative amount.');
    if ($category === false || $supplier === false) throw new InvalidArgumentException('Invalid category or supplier.');
    return [
        'product_name' => $name,
        'category_id' => $category ?: null,
        'supplier_id' => $supplier ?: null,
        'product_type' => $type !== '' ? $type : null,
        'quantity' => $quantity,
        'price' => $price,
        'description' => $description !== '' ? $description : null,
    ];
}
try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'GET') {
        $sql = "SELECT p.product_id, p.product_name, p.category_id, p.supplier_id,
                       p.product_type, p.quantity, p.price, p.description,
                       c.category_name, s.supplier_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
                ORDER BY p.product_id DESC";
        $products = $pdo->query($sql)->fetchAll();
        $summary = $pdo->query("SELECT COUNT(*) products, COALESCE(SUM(quantity),0) units,
                                       COALESCE(SUM(quantity * price),0) stock_value,
                                       COALESCE(SUM(CASE WHEN quantity <= 5 THEN 1 ELSE 0 END),0) low_stock
                                FROM products")->fetch();
        respond(200, ['success' => true, 'products' => $products, 'summary' => $summary]);
    }

    if ($method === 'POST') {
        $data = validateProduct(body());
        $stmt = $pdo->prepare("INSERT INTO products (product_name, category_id, supplier_id, product_type, quantity, price, description)
                               VALUES (:product_name, :category_id, :supplier_id, :product_type, :quantity, :price, :description)");
        $stmt->execute($data);
        respond(201, ['success' => true, 'message' => 'Product added to inventory.', 'id' => (int)$pdo->lastInsertId()]);
    }

    if ($method === 'PUT') {
        $data = body();
        $id = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) respond(422, ['success' => false, 'message' => 'A valid product ID is required.']);
        $product = validateProduct($data);
        $product['product_id'] = $id;
        $stmt = $pdo->prepare("UPDATE products SET product_name=:product_name, category_id=:category_id,
                               supplier_id=:supplier_id, product_type=:product_type, quantity=:quantity,
                               price=:price, description=:description WHERE product_id=:product_id");
        $stmt->execute($product);
        respond(200, ['success' => true, 'message' => $stmt->rowCount() ? 'Product updated.' : 'No changes made.']);
    }

    if ($method === 'DELETE') {
        $data = body();
        $id = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) respond(422, ['success' => false, 'message' => 'A valid product ID is required.']);
        $stmt = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
        $stmt->execute([$id]);
        if (!$stmt->rowCount()) respond(404, ['success' => false, 'message' => 'Product not found.']);
        respond(200, ['success' => true, 'message' => 'Product deleted.']);
    }

    header('Allow: GET, POST, PUT, DELETE');
    respond(405, ['success' => false, 'message' => 'Method not allowed.']);
} catch (InvalidArgumentException $e) {
    respond(422, ['success' => false, 'message' => $e->getMessage()]);
} catch (PDOException $e) {
    error_log('Poke-Inv API error: ' . $e->getMessage());
    respond(500, ['success' => false, 'message' => 'Database operation failed. Check that your database schema is up to date.']);
} catch (Throwable $e) {
    error_log('Poke-Inv unexpected error: ' . $e->getMessage());
    respond(500, ['success' => false, 'message' => 'Unexpected server error.']);
}
