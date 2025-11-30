<?php
if (!isset($pageTitle)) {
    $pageTitle = "Local Fresh Farm Cart";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="css/styles.css" />
    <!-- jQuery CDN (for at least one jQuery feature) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="js/main.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="brand">
        <a href="index.php">Local Fresh Farm Cart</a>
    </div>
    <button class="nav-toggle" aria-expanded="false" aria-controls="main-nav">
        ☰ <span class="sr-only">Toggle navigation</span>
    </button>
    <nav id="main-nav" class="main-nav" aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="products.php">Browse Produce</a>
        <a href="add-product.php">Add Product</a>
        <a href="cart.php">Cart</a>
        <a href="documentation.php">Documentation</a>
        <a href="sources.php">Sources</a>
    </nav>
</header>
<main>
