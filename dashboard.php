<?php

require 'session.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_email = '';

require 'db.php';
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

$user_email = '';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT email FROM users WHERE id = '$user_id'";
$stmt = $pdo->query($sql);


    $user = $stmt->fetch();
    if ($user) {
        $user_email = $user['email'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <form method="POST">
    <button type="submit" name="logout">Logout</button>
</form>


<h1>Welcome to my site</h1>
<?php if ($user_email): ?>
    <p>Logged In User : <?php echo $user_email; ?></p>
<?php endif; ?>

<a href="login.php">
    <button>Login</button>
</a>

</body>
</html>
