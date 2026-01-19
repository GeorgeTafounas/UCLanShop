<?php
include 'db_config.php';


$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';

$query = "SELECT * FROM tbl_products";
if (!empty($category)) {
    $query .= " WHERE product_type = '$category'";
}

$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Student Shop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Student Shop</h1>
        <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="cart.php">Cart</a></li>
            <?php if (isset($_SESSION['username'])): ?>
                <li><span class="welcome">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span></li>
                <li><a href="logout.php" class="logout-btn">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" id="login-btn">Login</a></li>
            <?php endif; ?>
        </ul>
        </nav>
    </header>

    <main>
        <section class="products">
            <h2>Browse Products</h2>
            
            <div class="filter-box">
                <select id="categoryFilter">
                    <option value="">All Products</option>
                    <option value="UCLan Hoodie">Hoodies</option>
                    <option value="UCLan Logo Tshirt">T-Shirts</option>
                    <option value="UCLan Logo Jumper">Jumpers</option>
                </select>
            </div>

            <div class="product-grid" id="productGrid">
                <?php while($product = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <img src="<?= htmlspecialchars($product['product_image']) ?>" 
                             alt="<?= htmlspecialchars($product['product_title']) ?>">
                        <h3><?= htmlspecialchars($product['product_title']) ?></h3>
                        <p><?= htmlspecialchars($product['product_desc']) ?></p>
                        <p class="price">£<?= number_format($product['product_price'], 2) ?></p>
                        <button class="add-to-cart" data-id="<?= $product['product_id'] ?>">
                            Add to Cart
                        </button>
                        <a href="item.php?id=<?= $product['product_id'] ?>" class="read-more">
                            Read More
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>

<footer class="footer">
    <div class="footer-column">
        <h3>Links</h3>
        <a href="#">Students' Union</a>
    </div>
    <div class="footer-column">
        <h3>Contact</h3>
        <p>Email: <a href="mailto:suinformation@uclan.ac.uk">suinformation@uclan.ac.uk</a></p>
        <p>Phone: 01772 89 3000</p>
    </div>
    <div class="footer-column">
        <h3>Location</h3>
        <p>
            University of Central Lancashire Students' Union,<br>
            Fylde Road, Preston, PR1 7BY<br>
            Registered in England<br>
            Company Number: 7623917<br>
            Registered Charity Number: 1142616
        </p>
    </div>
</footer>

<script src="scripts.js"></script>
</body>
</html>