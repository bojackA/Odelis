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

    if ($_POST['password'] !== $_POST['confirm_password']) {
        $error = $translations['password_mismatch'];
    } else {

        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Check if phone already exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE phone='$phone'");

        if (mysqli_num_rows($check) > 0) {

            $error = $translations['phone_exists'] ?? "Phone number already registered";

        } else {

            $insert = mysqli_query($conn,
                "INSERT INTO users (name, phone, password)
                 VALUES ('$name', '$phone', '$password')"
            );

            if ($insert) {

                $_SESSION['user_id'] = mysqli_insert_id($conn);
                $_SESSION['user_name'] = $name;

                header("Location: index.php");
                exit();

            } else {

                $error = $translations['something_wrong'];

            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
<title><?= $translations['signup'] ?> - <?= $translations['brand'] ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/auth.css">
</head>

<body>

<div class="container">
<div class="card">

<h2><?= $translations['create_account'] ?></h2>

<?php if($error): ?>
<p class="error-message"><?= $error ?></p>
<?php endif; ?>

<form method="POST">

<input type="text"
       name="name"
       placeholder="<?= $translations['name'] ?>"
       required>

<input type="text"
       name="phone"
       placeholder="<?= $translations['phone'] ?? 'Phone Number' ?>"
       required>

<input type="password"
       name="password"
       placeholder="<?= $translations['password'] ?>"
       required>

<input type="password"
       name="confirm_password"
       placeholder="<?= $translations['confirm_password'] ?>"
       required>

<button type="submit">
<?= $translations['signup'] ?>
</button>

</form>

<p class="switch">
<?= $translations['have_account'] ?>

<a href="login.php?lang=<?= $lang ?>">
<?= $translations['login'] ?>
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