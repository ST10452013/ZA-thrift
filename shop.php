<?php
session_start();
include 'DBConn.php';
$result = mysqli_query($conn, "SELECT * FROM tblClothes");
?>
<!DOCTYPE html>
<html>
<head>
    <title>ZA Thrift - Shop</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function showPrice(price, itemName) {
            alert(itemName + "\nSell Price: R" + price.toFixed(2));
            // Returns to same page as required by rubric
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ZA Thrift <span>Shop</span></h1>
            <p>Browse our pre-loved collection</p>
        </div>
        
        <div class="nav">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="user_dashboard.php">Dashboard</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
            <a href="shop.php">Shop</a>
            <?php if(isset($_SESSION['admin_id'])): ?>
                <a href="admin_dashboard.php">Admin Panel</a>
            <?php endif; ?>
            <a href="logout.php">Logout</a>
        </div>
        
        <div class="product-grid">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                <img src="images/<?php echo $row['image_filename']; ?>" alt="<?php echo $row['item_name']; ?>" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($row['item_name']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($row['description'], 0, 80)); ?>...</p>
                    <div class="product-price">R<?php echo number_format($row['sell_price'], 2); ?></div>
                    <button class="btn btn-primary" onclick="showPrice(<?php echo $row['sell_price']; ?>, '<?php echo addslashes($row['item_name']); ?>')">
                        🛒 Add to Cart
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="alert alert-info">No products available yet. Please check back later.</div>
        <?php endif; ?>
    </div>
</body>
</html>