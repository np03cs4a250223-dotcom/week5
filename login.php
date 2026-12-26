
<?php
require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([trim($_POST['username'] ?? '')]);

    $user = $stmt->fetch();

    if ($user && password_verify(
        $_POST['password'] ?? '',
        $user['password']
    )) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | StudyNest</title>
    <link rel="stylesheet" href="Workshop1.css">
</head>
<body>

<h2>Login</h2>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">

    <label>Username:</label>
    <input type="text" name="username" placeholder="Username">

    <label>Password:</label>
    <input type="password" name="password" placeholder="Password">

    <button type="submit">Login</button>

</form>

<a href="register.php">Create an account</a>

<br><br>

<a href="index.php">Back to StudyNest</a>

</body>
</html>
