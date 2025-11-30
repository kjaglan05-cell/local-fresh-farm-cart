<?php
// === Render PostgreSQL Database Connection ===

$host     = "dpg-d4log4ali9vc73edtp6g-a.oregon-postgres.render.com";
$port     = "5432";
$dbname   = "farm_cart_db";
$user     = "farm_cart_db_user";
$pass     = "YS1Af9Eqp6iVv9PtpXdGo1Wvv2EJG7BQ";

// PostgreSQL DSN (Connection String)
$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";

try {
    // Create PDO instance
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,   // Error mode
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Fetch associative arrays
    ]);
    
    // Optional: Uncomment this line to test connection
    // echo "Connected successfully!";
} 
catch (PDOException $e) {
    echo "<h3>Database connection failed.</h3>";
    echo "<p>Please check your credentials in db.php.</p>";
    exit;
}
?>
