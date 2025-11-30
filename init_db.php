<?php
require "db.php";

try {

    // Create farms table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS farms (
            id SERIAL PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            location VARCHAR(150) NOT NULL
        );
    ");

    // Create products table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id SERIAL PRIMARY KEY,
            farm_id INT NOT NULL REFERENCES farms(id),
            name VARCHAR(100) NOT NULL,
            category VARCHAR(50) NOT NULL,
            price NUMERIC(6,2) NOT NULL,
            status VARCHAR(20) DEFAULT 'available',
            expected_date DATE,
            description TEXT,
            image_path VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    echo "<h2>Tables created successfully!</h2>";
    echo "<p>You can now delete this file (init_db.php).</p>";

} catch (PDOException $e) {
    echo "<h2>Error creating tables:</h2>";
    echo $e->getMessage();
}
