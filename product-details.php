<?php
$pageTitle = "Product Details | Local Fresh Farm Cart";
require 'db.php';
require 'header.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    echo "<p>Invalid product.</p>";
    require 'footer.php';
    exit;
}

// Fetch product
$stmt = $pdo->prepare("SELECT p.*, f.name AS farm_name, f.location AS farm_location
                       FROM products p
                       JOIN farms f ON p.farm_id = f.id
                       WHERE p.id = ?");
stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<p>Product not found.</p>";
    require 'footer.php';
    exit;
}

// Recommendations
$recStmt = $pdo->prepare("SELECT p.*, f.name AS farm_name 
                          FROM products p
                          JOIN farms f ON p.farm_id = f.id
                          WHERE p.category = ? 
                            AND p.status = 'available'
                            AND p.id != ?
                          LIMIT 4");
$recStmt->execute([$product['category'], $product['id']]);
$recommendations = $recStmt->fetchAll();
?>

<section class="section product-detail">
    <div class="detail-main">
        <img src="<?= htmlspecialchars($product['image_path'] ?: 'images/placeholder.jpg') ?>"
             alt="Photo of <?= htmlspecialchars($product['name']) ?>" />
        <div>
            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p class="farm">
                From: <?= htmlspecialchars($product['farm_name']) ?> – 
                <?= htmlspecialchars($product['farm_location']) ?>
            </p>
            <p class="category">Category: <?= htmlspecialchars($product['category']) ?></p>
            <p class="price">Price: $<?= htmlspecialchars($product['price']) ?></p>
            <p class="status status-<?= htmlspecialchars($product['status']) ?>">
                Availability: <?= ucfirst(str_replace('_',' ', $product['status'])) ?>
            </p>

            <?php if (!empty($product['expected_date'])): ?>
                <p class="expected">Expected back: 
                    <?= htmlspecialchars($product['expected_date']) ?>
                </p>
            <?php endif; ?>

            <p class="description">
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </p>

            <button type="button" class="btn-primary add-to-cart-btn"
                    data-product-id="<?= $product['id'] ?>">
                Add to Cart
            </button>
        </div>
    </div>
</section>

<section class="section">
    <h2>
        <?php if ($product['status'] === 'unavailable' || $product['status'] === 'coming_soon'): ?>
            This item isn’t available – try these instead:
        <?php else: ?>
            You may also like:
        <?php endif; ?>
    </h2>

    <div class="product-grid">
        <?php if (!$recommendations): ?>
            <p>No similar items available right now. Check back soon!</p>
        <?php else: ?>
            <?php foreach ($recommendations as $p): ?>
                <article class="product-card" data-product-id="<?= $p['id'] ?>">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="farm"><?= htmlspecialchars($p['farm_name']) ?></p>
                    <p class="price">$<?= htmlspecialchars($p['price']) ?></p>
                    <button type="button" class="btn-secondary add-to-cart-btn">
                        Add to Cart
                    </button>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require 'footer.php'; ?>
