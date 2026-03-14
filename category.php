<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("db.php");

/* ===== LANGUAGE SYSTEM ===== */
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'en';

$translations = [];

if ($lang === 'ar') {
    $translations = include(__DIR__ . '/lang/ar.php');
} else {
    $translations = include(__DIR__ . '/lang/en.php');
}

if (!is_array($translations)) {
    $translations = [
        "welcome" => "Welcome",
        "view_cart" => "View Cart",
        "logout" => "Logout",
        "back" => "Back to Categories",
        "add_to_cart" => "Add to Cart",
        "no_products" => "No products found in this category."
    ];
}
/* =========================== */

if(!isset($_GET['category'])) {
    header("Location: index.php");
    exit();
}

$category = mysqli_real_escape_string($conn, $_GET['category']);

$result = mysqli_query($conn, "SELECT * FROM products WHERE category='$category'");
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <title><?= ucfirst($category) ?> - Cookie Factory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="header-box">
        <h1><?= ucfirst($category) ?>s</h1>

        <p>
            <?= $translations['welcome'] ?? 'Welcome'; ?>
           
        </p>

        <div class="header-buttons">

            <a href="index.php?lang=<?= $lang ?>" class="back">
                <?= $translations['back'] ?? 'Back to Categories'; ?>
            </a>

            <a href="cart.php?lang=<?= $lang ?>" class="view-cart-btn">
                🛒 <?= $translations['view_cart'] ?? 'View Cart'; ?>
            </a>

            <a href="logout.php" class="logout">
                <?= $translations['logout'] ?? 'Logout'; ?>
            </a>

        </div>

        <?php if(isset($_SESSION['cart_message'])): ?>
            <p class="success-message"><?= $_SESSION['cart_message']; ?></p>
            <?php unset($_SESSION['cart_message']); ?>
        <?php endif; ?>

    </div>
</header>

<main class="products-container">

<?php if(mysqli_num_rows($result) == 0): ?>

    <p class="empty-cart">
        <?= $translations['no_products'] ?? 'No products found in this category.'; ?>
    </p>

<?php else: ?>

<?php while($product = mysqli_fetch_assoc($result)): ?>

    <div class="product-card product-with-image">

        <?php
            $imageName = strtolower(str_replace(' ', '_', $product['name'])) . ".jpg";
            $imagePath = "images/" . $imageName;

            if(!file_exists($imagePath)) {
                $imagePath = "images/products/waffly.jpg";
            }
        ?>

        <img src="<?= $imagePath; ?>" 
             alt="<?= htmlspecialchars($product['name']); ?>" 
             class="product-image">

        <div class="product-content">
            <h3><?= htmlspecialchars($product['name']); ?></h3>
            <p class="description"><?= htmlspecialchars($product['description']); ?></p>
            <p class="price">$<?= number_format($product['price'], 2); ?></p>

            <form method="POST" action="cart_action.php">
                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">

                <div class="quantity-counter">
                    <button type="button" class="qty-btn decrement">−</button>
                    <input type="number" name="quantity" value="1" min="1">
                    <button type="button" class="qty-btn increment">+</button>
                </div>

                <button type="submit" name="add_to_cart">
                    <?= $translations['add_to_cart'] ?? 'Add to Cart'; ?>
                </button>
            </form>
        </div>

    </div>

<?php endwhile; ?>
<?php endif; ?>

</main>

<script>
document.querySelectorAll('.quantity-counter').forEach(counter => {
    const input = counter.querySelector('input');
    const btnDec = counter.querySelector('.decrement');
    const btnInc = counter.querySelector('.increment');

    btnDec.addEventListener('click', () => {
        let val = parseInt(input.value);
        if(val > parseInt(input.min)) input.value = val - 1;
    });

    btnInc.addEventListener('click', () => {
        let val = parseInt(input.value);
        input.value = val + 1;
    });
});
</script>

</body>
</html>