<?php
$pageTitle = "Add Product | Local Fresh Farm Cart";
require 'db.php';
require 'header.php';

$errors = [];
$success = "";

// Get farms for dropdown
$farmStmt = $pdo->query("SELECT id, name FROM farms");
$farms = $farmStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $farm_id  = $_POST['farm_id'] ?? '';
    $category = trim($_POST['category'] ?? '');
    $price    = $_POST['price'] ?? '';
    $status   = $_POST['status'] ?? 'available';
    $expected = $_POST['expected_date'] ?? null;
    $desc     = trim($_POST['description'] ?? '');

    // Server-side validation
    if ($name === '') $errors[] = "Product name is required.";
    if ($farm_id === '') $errors[] = "Farm is required.";
    if ($category === '') $errors[] = "Category is required.";
    if ($price === '' || !is_numeric($price) || $price <= 0) {
        $errors[] = "Valid price is required.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO products 
            (farm_id, name, category, price, status, expected_date, description) 
            VALUES (:farm_id, :name, :category, :price, :status, :expected_date, :description)");

        $stmt->bindValue(':farm_id', $farm_id, PDO::PARAM_INT);
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':category', $category);
        $stmt->bindValue(':price', $price);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':expected_date', $expected ?: null);
        $stmt->bindValue(':description', $desc);

        if ($stmt->execute()) {
            $success = "Product added successfully.";
            // Clear fields
            $name = $category = $price = $status = $expected = $desc = "";
            $farm_id = "";
        } else {
            $errors[] = "Error saving product.";
        }
    }
}
?>

<section class="section">
    <h1>Add New Product</h1>
    <p>This page simulates a farmer/admin adding new produce to the catalog.</p>

    <?php if ($success): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="alert error">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form id="add-product-form" class="form" method="post" novalidate>
        <div class="form-group">
            <label for="name">Product Name<span aria-hidden="true">*</span></label>
            <input type="text" id="name" name="name" required
                   value="<?= htmlspecialchars($name ?? '') ?>" />
        </div>

        <div class="form-group">
            <label for="farm_id">Farm<span aria-hidden="true">*</span></label>
            <select id="farm_id" name="farm_id" required>
                <option value="">Select farm</option>
                <?php foreach ($farms as $farm): ?>
                    <option value="<?= $farm['id'] ?>"
                        <?= (isset($farm_id) && $farm_id == $farm['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($farm['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="category">Category<span aria-hidden="true">*</span></label>
            <input type="text" id="category" name="category" required
                   placeholder="e.g. vegetables, fruit, dairy"
                   value="<?= htmlspecialchars($category ?? '') ?>" />
        </div>

        <div class="form-group">
            <label for="price">Price ($)<span aria-hidden="true">*</span></label>
            <input type="number" id="price" name="price" required step="0.01" min="0"
                   value="<?= htmlspecialchars($price ?? '') ?>" />
        </div>

        <div class="form-group">
            <label for="status">Availability Status</label>
            <select id="status" name="status">
                <option value="available">Available</option>
                <option value="low_stock">Low stock</option>
                <option value="unavailable">Unavailable</option>
                <option value="coming_soon">Coming soon</option>
                <option value="seasonal">Seasonal</option>
            </select>
        </div>

        <div class="form-group">
            <label for="expected_date">Expected Date (if out of stock)</label>
            <input type="date" id="expected_date" name="expected_date"
                   value="<?= htmlspecialchars($expected ?? '') ?>" />
        </div>

        <div class="form-group">
            <label for="description">Short Description</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($desc ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn-primary">Save Product</button>
    </form>
</section>

<?php require 'footer.php'; ?>
