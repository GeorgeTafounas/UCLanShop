<?php
include('db_config.php');

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);

    $product_sql = "SELECT * FROM tbl_products WHERE product_id = ?";
    $product_stmt = $conn->prepare($product_sql);
    $product_stmt->bind_param("i", $product_id);
    $product_stmt->execute();
    $product_result = $product_stmt->get_result();

    if ($product_result->num_rows > 0) {
        $product = $product_result->fetch_assoc();
    } else {
        die("Product not found.");
    }
    $product_stmt->close();

    $review_sql = "SELECT r.*, u.user_full_name 
                   FROM tbl_reviews r 
                   JOIN tbl_users u ON r.user_id = u.user_id 
                   WHERE r.product_id = ? 
                   ORDER BY r.review_timestamp DESC";
    $review_stmt = $conn->prepare($review_sql);
    $review_stmt->bind_param("i", $product_id);
    $review_stmt->execute();
    $review_result = $review_stmt->get_result();
    $reviews = $review_result->fetch_all(MYSQLI_ASSOC);
    $review_stmt->close();

    $totalRatings = 0;
    $reviewCount = count($reviews);
    foreach ($reviews as $review) {
        $totalRatings += $review['review_rating'];
    }
    $averageRating = $reviewCount > 0 ? round($totalRatings / $reviewCount, 1) : 0;
} else {
    die("No product ID provided.");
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
    <title><?= htmlspecialchars($product['product_title']) ?> - Product Details</title>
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
    <?php if (isset($product)): ?>
        <section class="product-details">
            <div class="product-header">
                <h2><?= htmlspecialchars($product['product_title']) ?></h2>
                <?php if ($reviewCount > 0): ?>
                    <div class="product-rating">
                        <div class="stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i <= round($averageRating) ? 'filled' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="rating-text"><?= $averageRating ?> (<?= $reviewCount ?> reviews)</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <img src="<?= htmlspecialchars($product['product_image']) ?>" 
                 alt="<?= htmlspecialchars($product['product_title']) ?>">
            <p><strong>Description:</strong> <?= htmlspecialchars($product['product_desc']) ?></p>
            <p><strong>Price:</strong> £<?= number_format($product['product_price'], 2) ?></p>
            <p><strong>Type:</strong> <?= htmlspecialchars($product['product_type']) ?></p>
            <button class="add-to-cart" data-id="<?= $product['product_id'] ?>">Add to Cart</button>
        </section>

        <section class="product-reviews">
            <h3>Customer Reviews</h3>
            
            <?php if ($reviewCount > 0): ?>
                <div class="reviews-list">
                    <?php foreach ($reviews as $review): ?>
                        <div class="review">
                            <div class="review-header">
                                <span class="review-author"><?= htmlspecialchars($review['user_full_name']) ?></span>
                                <div class="review-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?= $i <= $review['review_rating'] ? 'filled' : '' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="review-date"><?= date('M j, Y', strtotime($review['review_timestamp'])) ?></span>
                            </div>
                            <h4 class="review-title"><?= htmlspecialchars($review['review_title']) ?></h4>
                            <p class="review-text"><?= nl2br(htmlspecialchars($review['review_desc'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-reviews">No reviews yet. Be the first to review this product!</p>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <p>Product details not available.</p>
    <?php endif; ?>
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

</body>
</html>
<?php
$conn->close();
?>