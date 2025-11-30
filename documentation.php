<?php
$pageTitle = "Documentation | Local Fresh Farm Cart";
require 'header.php';
?>

<section class="section documentation">
    <h1>Project Documentation</h1>

    <h2>Project Overview</h2>
    <p>
        Local Fresh Farm Cart is a dynamic PHP web application that connects neighbourhood residents
        to nearby local farms. The application solves a real Canadian problem: grocery stores are far,
        delivery apps charge high fees, and small daily-need items are not easily accessible. This project
        provides a simple platform where users can browse fresh produce, check availability, and view
        alternatives when certain items are out of stock. Farmers (admin) can add new items through a
        validated form.
    </p>

    <h2>Features Implemented (Assignment Checklist)</h2>
    <ul>
        <li><strong>Dynamic Content from Database:</strong> Products and seasonal items are fetched from the Render PostgreSQL database on pages like Home, Products, and Product Details.</li>
        <li><strong>At Least One Form with Validation:</strong> The “Add Product” page includes required-field checks, price validation, and server-side PHP validation.</li>
        <li><strong>Insert/Update Records:</strong> Admins can add new produce items, which are securely inserted using prepared statements.</li>
        <li><strong>Security Measures:</strong> All database queries are executed using prepared statements to prevent SQL injection.</li>
        <li><strong>CSS Animations:</strong> Used in the hero section (floating bubbles) and interactive button hover transitions.</li>
        <li><strong>Grid/Flexbox Layout:</strong> The product catalogue uses CSS Grid, and layout sections use Flexbox.</li>
        <li><strong>JavaScript/jQuery:</strong> Mobile navigation toggle uses jQuery. Cart system uses JavaScript + localStorage.</li>
        <li><strong>Responsive Design:</strong> The site includes responsive grid layouts, flex layouts, and mobile navigation.</li>
        <li><strong>Accessibility:</strong> Semantic tags (&lt;header&gt;, &lt;nav&gt;, &lt;main&gt;, &lt;footer&gt;), alt text, form labels, and screen-reader-only text.</li>
        <li><strong>Well-Tested:</strong> HTML/CSS validation screenshots are included below.</li>
    </ul>

    <h2>How to Use This Website</h2>
    <ol>
        <li>Navigate to <strong>Browse Produce</strong> to view all available items.</li>
        <li>Click any product to view detailed information such as availability, expected restock date, and recommended alternatives.</li>
        <li>Click <strong>Add to Cart</strong> to place items in your cart using local JavaScript storage.</li>
        <li>Admins can go to <strong>Add Product</strong> to insert new produce into the database.</li>
        <li>Use the navigation bar to access Documentation and Sources.</li>
    </ol>

    <h2>Validation Screenshots</h2>
    <p>Add your screenshot images here after validation:</p>
    <ul>
        <li>HTML validation result for index.php</li>
        <li>HTML validation result for products.php</li>
        <li>CSS validation result for styles.css</li>
    </ul>

    <h2>ER Diagram</h2>
    <p>Farm → Products (One-to-Many relationship)</p>
    <pre>
farms
└── id (PK)
    name
    location

products
└── id (PK)
    farm_id (FK → farms.id)
    name
    category
    price
    status
    expected_date
    description
    image_path
    created_at
    </pre>

</section>

<?php require 'footer.php'; ?>
