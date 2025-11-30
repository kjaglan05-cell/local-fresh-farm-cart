<?php
$pageTitle = "Browse Produce | Local Fresh Farm Cart";
require 'db.php';
require 'header.php';

// Category filter
$category = $_GET['category'] ?? '';
if ($category) {
    $stmt = $pdo->prepare("SELECT p.*, f.name AS farm_name FROM products p 
                           JOIN farms f ON p.farm_id = f.id
                           WHERE category = ?
                           ORDER BY created_at DESC");
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query("SELECT p.*, f.name AS farm_name FROM products p 
                         JOIN farms f ON p.farm_id = f.id
                         ORDER BY created_at DESC");
}
$products = $stmt->fetchAll();

// Get distinct categories
$catStmt = $pdo->query("SELECT DISTINCT category FROM products");
$categories = $catStmt->fetchAll();
?>

<section class="section">
    <h1>Browse Local Produce</h1>
    <form class="filter-bar" method="get">
        <label for="category">Filter by category:</label>
        <select name="category" id="category" onchange="this.form.submit()">
            <option value="">All</option>
            <?php foreach ($categories as $c): ?>
                <?php $cval = $c['category']; ?>
                <option value="<?= htmlspecialchars($cval) ?>"
                    <?= $category === $cval ? 'selected' : '' ?>>
                    <?= htmlspecialchars(ucfirst($cval)) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Apply</button></noscript>
    </form>

    <div class="product-grid">
        <?php if (!$products): ?>
            <p>No products found.</p>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <article class="product-card" data-product-id="<?= $p['id'] ?>">
                    <img src="<?= htmlspecialchars($p['image_path'] ?: 'images/placeholder.jpg') ?>"
                         alt="Photo of <?= htmlspecialchars($p['name']) ?>" />
                    <h2><?= htmlspecialchars($p['name']) ?></h2>
                    <p class="farm">Farm: <?= htmlspecialchars($p['farm_name']) ?></p>
                    <p class="category"><?= htmlspecialchars($p['category']) ?></p>
                    <p class="price">$<?= htmlspecialchars($p['price']) ?></p>
                    <p class="status status-<?= htmlspecialchars($p['status']) ?>">
                        <?= ucfirst(str_replace('_',' ', $p['status'])) ?>
                    </p>
                    <div class="card-actions">
                        <a href="product-details.php?id=<?= $p['id'] ?>" class="btn-secondary">
                            View Details
                        </a>
                        <button type="button" class="btn-primary add-to-cart-btn">
                            Add to Cart
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require 'footer.php'; ?>
