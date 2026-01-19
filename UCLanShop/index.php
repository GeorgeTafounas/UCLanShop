<?php
include('db_config.php'); 

session_start();


$sql = "SELECT * FROM tbl_offers";
$result = $conn->query($sql);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Shop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <img src="assets/logo.svg" alt="UCLan Logo" class="logo">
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
    <section class="hero">
        <h2>Where Opportunity Creates Success</h2>
        <p class="additional-text">
            Every student at The University of Central Lancashire is automatically a member of the Students' Union. We're here to make life better for students - inspiring you to succeed and achieve your goals.
        </p>

        <p class="additional-text">
            Everything you need to know about UCLan Students' Union. Your membership starts here.
        </p>

        <div class="video-container">
            <p class="video-title">Together</p>
            <video controls>
                <source src="assets/video.mp4" type="video/mp4">
            </video>
        </div>

        <div class="video-container">
            <p class="video-title">Join Our Global Community</p>
            <iframe src="https://youtube.com/embed/EI_lco-qdw8" width="560" height="315" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>

        <div class="offers">
            <h2>Special Offers</h2>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $offer_title = htmlspecialchars($row['offer_title'], ENT_QUOTES, 'UTF-8');
                    $offer_desc = htmlspecialchars($row['offer_dec'], ENT_QUOTES, 'UTF-8');
                    echo "<div class='offer'>";
                    echo "<h3>" . $offer_title . "</h3>";
                    echo "<p>" . $offer_desc . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>No offers available at the moment.</p>";
            }
            ?>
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

</body>
</html>

<?php
$conn->close();
?>
