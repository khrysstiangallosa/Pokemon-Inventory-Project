<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';
try {
    $categories = $pdo->query('SELECT category_id AS id, category_name AS name FROM categories ORDER BY category_name')->fetchAll();
    $suppliers = $pdo->query('SELECT supplier_id AS id, supplier_name AS name FROM suppliers ORDER BY supplier_name')->fetchAll();
    echo json_encode(['success' => true, 'categories' => $categories, 'suppliers' => $suppliers]);
} catch (PDOException $e) {
    error_log('Poke-Inv options error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to load categories and suppliers.']);
}
