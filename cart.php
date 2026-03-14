<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

/* ===== LANGUAGE SYSTEM ===== */
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'en';

if ($lang === 'ar') {
    $translations = include(__DIR__ . '/lang/ar.php');
} else {
    $translations = include(__DIR__ . '/lang/en.php');
}

if (!is_array($translations)) {
    $translations = [
        "my_cart" => "My Cart",
        "continue_shopping" => "Continue Shopping",
        "logout" => "Logout",
        "empty_cart" => "Your cart is empty",
        "status" => "Status",
        "delete_product" => "Delete Product",
        "remove" => "Remove",
        "confirm_purchase" => "Confirm Purchase",
        "confirm_message" => "Are you sure you want to confirm this purchase?"
    ];
}
/* =========================== */

$user_id = $_SESSION['user_id'];

$cart_items = mysqli_query($conn, "
    SELECT products.id AS product_id, products.name, products.description, products.price,
           SUM(cart.quantity) AS total_quantity,
           MAX(cart.status) AS status
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$user_id' AND cart.status != 'cancelled'
    GROUP BY products.id
");
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <title><?= $translations['my_cart'] ?? 'My Cart'; ?> - Cookie Factory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="header-box">
        <h1><?= $translations['my_cart'] ?? 'My Cart'; ?></h1>
        
        <div class="header-buttons">
            <a class="back" href="index.php?lang=<?= $lang ?>">
                ← <?= $translations['continue_shopping'] ?? 'Continue Shopping'; ?>
            </a>

            <a class="logout" href="logout.php">
                <?= $translations['logout'] ?? 'Logout'; ?>
            </a>
        </div>
    </div>
</header>

<main class="cart-container">

<?php if(mysqli_num_rows($cart_items) == 0){ ?>

    <p class="empty-cart">
        <?= $translations['empty_cart'] ?? 'Your cart is empty'; ?> 🛒
    </p>

<?php } else { ?>

    <div class="cart-items">

    <?php while($item = mysqli_fetch_assoc($cart_items)){ 
        
        $imageName = strtolower(str_replace(' ', '_', $item['name'])) . ".jpg";
        $imagePath = "images/" . $imageName;

        if(!file_exists($imagePath)){
            $imagePath = "images/products/waffly.jpg";
        }
    ?>

        <div class="cart-card">
            <img src="<?= $imagePath ?>" 
                 alt="<?= htmlspecialchars($item['name']); ?>" 
                 class="product-image">

            <div class="product-content">
                <h3><?= htmlspecialchars($item['name']); ?></h3>
                <p><?= htmlspecialchars($item['description']); ?></p>

                <p class="price">
                    $<?= number_format($item['price'],2); ?> × <?= $item['total_quantity']; ?> 
                    = $<?= number_format($item['price'] * $item['total_quantity'], 2); ?>
                </p>

                <p class="status">
                    <?= $translations['status'] ?? 'Status'; ?>:
                    <?php
$statusText = $item['status'];

if ($lang === 'ar') {
    if ($statusText === 'purchased') $statusText = 'تم الشراء';
    if ($statusText === 'pending') $statusText = 'قيد الانتظار';
}
?>
<span class="<?= $item['status']; ?>">
    <?= $statusText; ?>
</span>
                </p>

                <form method="POST" action="cart_action.php" class="cart-action-form">
                    <input type="hidden" name="product_id" value="<?= $item['product_id']; ?>">

                   <button type="submit" name="cancel_item" class="cancel-btn">
    <?= $translations['delete_product'] ?? 'Cancel Item'; ?>
</button>
                </form>
            </div>
        </div>

    <?php } ?>

    </div>

    <form method="POST" action="cart_action.php"
          class="confirm-form"
          onsubmit="return confirm('<?= $translations['confirm_message'] ?? 'Are you sure you want to confirm this purchase?'; ?>');">

        <button type="submit" name="confirm_purchase" class="confirm-btn">
            <?= $translations['confirm_purchase'] ?? 'Confirm Purchase'; ?> ✅
        </button>
    </form>

<?php } ?>

</main>

</body>
</html>