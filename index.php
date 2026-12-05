<?php
declare(strict_types=1);
require_once __DIR__ . '/config/database.php';
function escapeHtml($value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
try {
    $products = $pdo->query("SELECT p.product_id, p.product_name, p.product_type, p.quantity, p.price,
                                    c.category_name, s.supplier_name
                             FROM products p
                             LEFT JOIN categories c ON p.category_id = c.category_id
                             LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
                             ORDER BY p.product_id DESC")->fetchAll();
    $summary = $pdo->query("SELECT COUNT(*) products, COALESCE(SUM(quantity),0) units,
                                   COALESCE(SUM(quantity*price),0) stock_value,
                                   COALESCE(SUM(CASE WHEN quantity <= 5 THEN 1 ELSE 0 END),0) low_stock
                            FROM products")->fetch();
    $dbError = null;
} catch (PDOException $e) {
    error_log('Poke-Inv dashboard error: ' . $e->getMessage());
    $products = [];
    $summary = ['products' => 0, 'units' => 0, 'stock_value' => 0, 'low_stock' => 0];
    $dbError = 'Could not load inventory. Check your database settings and import database/pokeinv.sql.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#10151f">
  <title>Poke-Inv — Inventory Control</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/app.js" defer></script>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="index.php" aria-label="Poke-Inv home">
      <span class="brand-mark"><span></span><span></span><span></span><span></span></span>
      <span><strong>Poke<span>-</span>Inv</strong><small>INVENTORY OS</small></span>
    </a>
    <div class="workspace-label">WORKSPACE</div>
    <nav class="nav-menu" aria-label="Main navigation">
      <a class="nav-link active" href="#overview"><span class="nav-icon">▦</span> Overview</a>
      <a class="nav-link" href="#inventory"><span class="nav-icon">▤</span> Product inventory <span class="nav-count"><?= (int)$summary['products'] ?></span></a>
      <button class="nav-link" type="button" id="navLowStock"><span class="nav-icon">◷</span> Low stock <span class="nav-count warning"><?= (int)$summary['low_stock'] ?></span></button>
    </nav>
    <div class="sidebar-bottom">
      <div class="side-status"><span class="status-indicator"></span><div><strong>Inventory system</strong><small>PHP · MySQL</small></div></div>
      <div class="sidebar-note">Your collection, organized.<br><span>Built for Pokémon TCG sellers.</span></div>
    </div>
  </aside>

  <main class="main-area">
    <header class="topbar">
      <button class="mobile-menu" id="mobileMenu" aria-label="Toggle navigation">☰</button>
      <div class="breadcrumb">Workspace <span>/</span> <strong>Overview</strong></div>
      <div class="topbar-right"><span class="live-pill"><i></i> LIVE INVENTORY</span><div class="avatar">PI</div></div>
    </header>

    <div class="page-content">
      <section class="welcome-row" id="overview">
        <div>
          <div class="eyebrow"><span class="eyebrow-line"></span> INVENTORY MANAGEMENT</div>
          <h1>Good inventory.<br><span>Better decisions.</span></h1>
          <p class="page-subtitle">Your Pokémon TCG stock, at a glance. Keep every product accounted for.</p>
        </div>
        <button class="btn btn-primary" id="addProductBtn"><span class="plus">＋</span> Add product</button>
      </section>

      <?php if ($dbError): ?>
        <div class="alert alert-error"><strong>Database connection issue</strong><p><?= escapeHtml($dbError) ?></p></div>
      <?php endif; ?>
      <div class="alert" id="toast" role="status" aria-live="polite"></div>

      <section class="stats-grid" aria-label="Inventory summary">
        <article class="stat-card stat-dark">
          <div class="stat-top"><span>Total products</span><span class="stat-icon icon-box">▦</span></div>
          <div class="stat-value" id="totalProducts"><?= number_format((int)$summary['products']) ?></div>
          <div class="stat-foot"><span class="stat-dot"></span> Unique product records</div>
          <div class="card-orbit orbit-one"></div><div class="card-orbit orbit-two"></div>
        </article>
        <article class="stat-card">
          <div class="stat-top"><span>Units in stock</span><span class="stat-icon icon-stock">▤</span></div>
          <div class="stat-value" id="totalUnits"><?= number_format((int)$summary['units']) ?></div>
          <div class="stat-foot">Across all registered products</div>
          <div class="mini-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        </article>
        <article class="stat-card">
          <div class="stat-top"><span>Stock value</span><span class="stat-icon icon-value">$</span></div>
          <div class="stat-value" id="stockValue">$<?= number_format((float)$summary['stock_value'], 2) ?></div>
          <div class="stat-foot">Based on quantity × unit price</div>
          <div class="value-line"><svg viewBox="0 0 180 35" preserveAspectRatio="none" aria-hidden="true"><path d="M0 29 L18 24 L35 27 L52 13 L70 19 L88 8 L108 17 L126 7 L145 12 L160 3 L180 6" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
        </article>
        <article class="stat-card">
          <div class="stat-top"><span>Low stock alerts</span><span class="stat-icon icon-alert">!</span></div>
          <div class="stat-value" id="lowStock"><?= number_format((int)$summary['low_stock']) ?></div>
          <div class="stat-foot"><span class="warning-text">5 units or fewer</span> need attention</div>
          <button class="text-action" id="viewLowStock">Review low stock <span>↗</span></button>
        </article>
      </section>

      <section class="inventory-panel" id="inventory">
        <div class="panel-heading">
          <div><div class="section-kicker">YOUR CATALOG</div><h2>Product inventory</h2><p>Manage products, suppliers, and stock levels.</p></div>
          <div class="panel-actions"><button class="btn btn-secondary" id="exportBtn"><span>↓</span> Export CSV</button><button class="btn btn-primary btn-small" id="addProductBtn2">＋ Add product</button></div>
        </div>
        <div class="toolbar">
          <label class="search-box"><span>⌕</span><input type="search" id="searchInput" placeholder="Search products, era, supplier..." autocomplete="off"><kbd>⌘ K</kbd></label>
          <div class="filter-group">
            <select id="categoryFilter" aria-label="Filter by era"><option value="">All eras</option></select>
            <select id="stockFilter" aria-label="Filter by stock"><option value="">Any stock level</option><option value="in">In stock</option><option value="low">Low stock (≤5)</option><option value="out">Out of stock</option></select>
          </div>
        </div>
        <div class="table-meta"><span id="tableCount"><?= number_format(count($products)) ?> products</span><span class="meta-right"><span class="table-dot"></span> Synced with database</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th class="check-col"><input type="checkbox" id="selectAll" aria-label="Select all visible products"></th><th>PRODUCT</th><th>ERA</th><th>TYPE</th><th>SUPPLIER</th><th>STOCK STATUS</th><th>UNIT PRICE</th><th class="action-heading">ACTIONS</th></tr></thead>
            <tbody id="productsBody">
            <?php foreach ($products as $p): ?>
              <tr>
                <td><input type="checkbox" aria-label="Select product"></td>
                <td><div class="product-cell"><span class="product-thumb"><?= escapeHtml(substr($p['product_name'], 0, 1)) ?></span><div><strong><?= escapeHtml($p['product_name']) ?></strong><small>#<?= (int)$p['product_id'] ?></small></div></div></td>
                <td><?= escapeHtml($p['category_name'] ?: 'Uncategorized') ?></td><td><?= escapeHtml($p['product_type'] ?: '—') ?></td><td><?= escapeHtml($p['supplier_name'] ?: '—') ?></td>
                <td><span class="stock-badge <?= (int)$p['quantity'] === 0 ? 'stock-out' : ((int)$p['quantity'] <= 5 ? 'stock-low' : 'stock-good') ?>"><?= (int)$p['quantity'] === 0 ? 'Out of stock' : ((int)$p['quantity'] <= 5 ? 'Low stock · ' : 'In stock · ') . number_format((int)$p['quantity']) ?></span></td>
                <td class="price-cell">$<?= number_format((float)$p['price'], 2) ?></td><td><button class="icon-button edit-product" data-id="<?= (int)$p['product_id'] ?>" aria-label="Edit product">✎</button><button class="icon-button delete-product" data-id="<?= (int)$p['product_id'] ?>" aria-label="Delete product">×</button></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$products): ?><tr><td colspan="8" class="empty-state"><span>▤</span><strong>Your inventory is ready</strong><p>Add your first product to get started.</p></td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
        <div class="table-footer"><span id="footerCount">Showing <?= count($products) ? '1–'.count($products) : '0' ?> of <?= count($products) ?> products</span><span>Prices displayed in USD</span></div>
      </section>
      <footer class="page-footer"><span>© <?= date('Y') ?> Poke-Inv Inventory OS</span><span>Keep your collection in control <span class="footer-spark">✳</span></span></footer>
    </div>
  </main>
</div>

<div class="modal-backdrop" id="productModal" aria-hidden="true">
  <section class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-heading"><div><div class="section-kicker">PRODUCT DETAILS</div><h2 id="modalTitle">Add product</h2><p>Fill in the product information below.</p></div><button class="modal-close" id="closeModal" aria-label="Close dialog">×</button></div>
    <form id="productForm">
      <input type="hidden" id="productId" name="product_id">
      <label class="field full">Product name <span>*</span><input id="productName" name="product_name" maxlength="150" required placeholder="e.g. Scarlet & Violet Booster Box"></label>
      <div class="form-grid">
        <label class="field">Era / category<select id="productCategory" name="category_id"><option value="">Choose era</option></select></label>
        <label class="field">Supplier<select id="productSupplier" name="supplier_id"><option value="">Choose supplier</option></select></label>
        <label class="field">Product type<input id="productType" name="product_type" maxlength="50" placeholder="e.g. Booster Box"></label>
        <label class="field">Quantity <span>*</span><input id="productQuantity" name="quantity" type="number" min="0" step="1" value="0" required></label>
        <label class="field">Unit price (USD) <span>*</span><input id="productPrice" name="price" type="number" min="0" max="99999999.99" step="0.01" required placeholder="0.00"></label>
        <label class="field full">Description<textarea id="productDescription" name="description" rows="3" placeholder="Optional notes about this product"></textarea></label>
      </div>
      <div class="form-error" id="formError" role="alert"></div>
      <div class="modal-actions"><button type="button" class="btn btn-secondary" id="cancelModal">Cancel</button><button type="submit" class="btn btn-primary" id="saveProductBtn">Save product <span>→</span></button></div>
    </form>
  </section>
</div>
<div class="confirm-backdrop" id="confirmModal" aria-hidden="true"><div class="confirm-card" role="alertdialog" aria-modal="true" aria-labelledby="confirmTitle"><div class="confirm-symbol">!</div><h2 id="confirmTitle">Delete this product?</h2><p>This will permanently remove the product record from your inventory.</p><div class="modal-actions"><button class="btn btn-secondary" id="cancelDelete">Cancel</button><button class="btn btn-danger" id="confirmDelete">Delete product</button></div></div></div>
</body>
</html>
