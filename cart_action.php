<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ===============================
   ADD TO CART
================================= */
if(isset($_POST['add_to_cart'])){
    $product_id = (int)$_POST['product_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    $check = mysqli_query($conn, "
        SELECT * FROM cart 
        WHERE user_id='$user_id' 
        AND product_id='$product_id' 
        AND status='pending'
    ");

    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "
            UPDATE cart 
            SET quantity = quantity + $quantity 
            WHERE user_id='$user_id' 
            AND product_id='$product_id' 
            AND status='pending'
        ");
    } else {
        mysqli_query($conn, "
            INSERT INTO cart (user_id, product_id, quantity, status) 
            VALUES ('$user_id', '$product_id', '$quantity', 'pending')
        ");
    }

    $_SESSION['cart_message'] = "Added to cart!";
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

/* ===============================
   CONFIRM PURCHASE (FIXED)
================================= */
if(isset($_POST['confirm_purchase'])){

    // Get all pending cart items with product prices
    $cart_query = mysqli_query($conn, "
        SELECT cart.*, products.price
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id='$user_id'
        AND cart.status='pending'
    ");

    if(mysqli_num_rows($cart_query) == 0){
        header("Location: cart.php");
        exit();
    }

    $total_price = 0;
    $cart_items = [];

    while($item = mysqli_fetch_assoc($cart_query)){
        $total_price += $item['price'] * $item['quantity'];
        $cart_items[] = $item;
    }

    // Create order
   // Get user's phone number
$user_query = mysqli_query($conn, "SELECT phone FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$user_phone = $user_data['phone'];

mysqli_query($conn, "
    INSERT INTO orders (user_id, phone, total_price, status, created_at)
    VALUES ('$user_id', '$user_phone', '$total_price', 'completed', NOW())
");

    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach($cart_items as $item){
        mysqli_query($conn, "
            INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase)
            VALUES (
                '$order_id',
                '{$item['product_id']}',
                '{$item['quantity']}',
                '{$item['price']}'
            )
        ");
    }

    // Mark cart as purchased
    mysqli_query($conn, "
        UPDATE cart 
        SET status='purchased' 
        WHERE user_id='$user_id' 
        AND status='pending'
    ");

    header("Location: cart.php");
    exit();
}
/* ===============================
   CANCEL ITEM (PENDING OR PURCHASED)
================================= */

if(isset($_POST['cancel_item'])){

    $product_id = (int)$_POST['product_id'];

    // Cancel in cart
    mysqli_query($conn, "
        UPDATE cart
        SET status='cancelled'
        WHERE user_id='$user_id'
        AND product_id='$product_id'
        AND status IN ('pending','purchased')
    ");

    // Cancel in order_items if it was already purchased
    mysqli_query($conn, "
        UPDATE order_items oi
        JOIN orders o ON oi.order_id = o.id
        SET oi.status='cancelled'
        WHERE o.user_id='$user_id'
        AND oi.product_id='$product_id'
    ");

    header("Location: cart.php");
    exit();
}