<?php
$pageTitle = "Home | Local Fresh Farm Cart";
require 'db.php';
require 'header.php';

// Simple seasonal query (for demo: status = 'seasonal')
$stmtSeasonal = $pdo->prepare("SELECT * FROM products WHERE status IN ('seasonal','available') ORDER BY created_at DESC LIMIT 4");
$stmtSeasonal->execute();
$seasonalProducts = $stmtSeasonal->fetchAll();

// Low stock
$stmtLow = $pdo->prepare("SELECT * FROM products WHERE status = 'low_stock' ORDER BY created_at DESC LIMIT 4");
$stmtLow->execute();
$lowStock = $stmtLow->fetchAll();
?>

<section class="hero">
    <div class="hero-text">
        <h1>Fresh, Local Produce. Straight From Nearby Farms.</h1>
        <p>
            Designed for communities where big-box stores are far and delivery apps are too expensive.
            Browse what nearby farms have in stock today, with clear availability and seasonal recommendations.
        </p>
        <a class="btn-primary" href="products.php">Browse All Produce</a>
    </div>
    <div class="hero-visual">
        <div class="bubble bubble-1"></div>
        <div class="bubble bubble-2"></div>
        <div class="bubble bubble-3"></div>
    </div>
</section>

<section class="section">
    <h2>In Season Now</h2>
    <div class="product-grid">
        <?php foreach ($seasonalProducts as $p): ?>
            <article class="product-card">
                <img src="<?= htmlspecialchars($p['image_path'] ?: 'images/placeholder.jpg') ?>"
                     alt="Photo of <?= htmlspecialchars($p['name']) ?>" />
                <h3><?= htmlspecialchars($p['name']) ?></h3>
                <p class="category"><?= htmlspecialchars($p['category']) ?></p>
                <p class="price">$<?= htmlspecialchars($p['price']) ?></p>
                <p class="status status-<?= htmlspecialchars($p['status']) ?>">
                    <?= ucfirst(str_replace('_',' ', $p['status'])) ?>
                </p>
                <a class="btn-secondary" href="product-details.php?id=<?= $p['id'] ?>">View Details</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <h2>Low Stock – Get Them Before They're Gone</h2>
    <div class="product-grid">
        <?php if (!$lowStock): ?>
            <p>No low stock items right now – check back soon!</p>
        <?php else: ?>
            <?php foreach ($lowStock as $p): ?>
                <article class="product-card highlight-low">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="price">$<?= htmlspecialchars($p['price']) ?></p>
                    <p class="status status-low_stock">Low stock</p>
                    <a class="btn-secondary" href="product-details.php?id=<?= $p['id'] ?>">View Details</a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require 'footer.php'; ?>
