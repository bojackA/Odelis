<?php
session_start();
include("db.php");

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'en';
$translations = ($lang === 'ar')
    ? include(__DIR__ . '/lang/ar.php')
    : include(__DIR__ . '/lang/en.php');

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE phone='$phone'");

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php");
            exit();

        } else {

            $error = $translations['incorrect_password'];

        }

    } else {

        $error = $translations['phone_not_registered'] ?? "Phone number not registered";

    }

}
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
<title><?= $translations['login'] ?> - <?= $translations['brand'] ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/auth.css">
</head>

<body>

<div class="container">
<div class="card">

<h2><?= $translations['welcome_back'] ?></h2>

<?php if($error): ?>
<p class="error-message"><?= $error ?></p>
<?php endif; ?>

<form method="POST">

<input type="text"
       name="phone"
       placeholder="<?= $translations['phone'] ?? 'Phone Number' ?>"
       required>

<input type="password"
       name="password"
       placeholder="<?= $translations['password'] ?>"
       required>

<button type="submit">
<?= $translations['login'] ?>
</button>

</form>

<p class="switch">
<?= $translations['no_account'] ?>

<a href="signup.php?lang=<?= $lang ?>">
<?= $translations['signup'] ?>
</a>
</p>

<div style="margin-top:15px;">
<a href="?lang=en">EN</a> |
<a href="?lang=ar">AR</a>
</div>

</div>
</div>

</body>
</html>