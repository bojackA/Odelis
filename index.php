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

/* Load language safely */
if ($lang === 'ar') {
    $translations = include(__DIR__ . '/lang/ar.php');
} else {
    $translations = include(__DIR__ . '/lang/en.php');
}

/* If file failed for any reason */
if (!is_array($translations)) {
    $translations = [
        "welcome" => "Welcome",
        "view_cart" => "View Cart",
        "logout" => "Logout",
        "view" => "View"
    ];
}

/* =========================== */

$categories = [
    "cookie" => "images/oreo.jpg",
    "waffle" => "images/waffly.jpg",
    "bread" => "images/oreo.jpg",
    "brownie cookie" => "images/brownie.jpg",
    "protein" => "images/diet.jpg"
];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <title>Cookie Factory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="header-box">

        <!-- Language Switch -->
        <div class="language-switch">
            <a href="?lang=en"
       class="lang-btn <?= $lang === 'en' ? 'active' : '' ?>">
        EN
    </a>

    <a href="?lang=ar"
       class="lang-btn <?= $lang === 'ar' ? 'active' : '' ?>">
        AR
    </a>
        </div>

        <h1>
            <?= ($lang === 'ar') ? 'اوديليز' : "O'delis"; ?>
        </h1>

        <div class="header-buttons">

            <a href="cart.php" class="cart-btn">
                🛒 <?= $translations['view_cart'] ?? 'View Cart'; ?>
            </a>

            <a href="logout.php" class="logout-btn">
                <?= $translations['logout'] ?? 'Logout'; ?>
            </a>

        </div>

    </div>
</header>

<main class="products-container">
    <?php foreach($categories as $cat => $image): ?>
        <div class="product-card category-card">
            
            <img src="<?= $image ?>" alt="<?= $cat ?>" class="category-image">

            <br>

            <h3>
<?= $translations[$cat] ?? ucfirst($cat); ?>
</h3>

            <form method="GET" action="category.php">
                <input type="hidden" name="category" value="<?= $cat ?>">
                <button type="submit">
    <?= $translations['view']; ?> 
   
</button>
            </form>

        </div>
    <?php endforeach; ?>
</main>

</body>
</html>