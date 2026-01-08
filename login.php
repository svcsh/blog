<?php
include 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        $_SESSION['user_id'] = $user['id'];

        header("Location: index.php");
        exit();
    } else {
        echo "Invalid credentials";
    }
}
?>

<form method="POST">
    <h2>Login</h2>
    <input type="text" name="username" required><br><br>
    <input type="password" name="password" required><br><br>
    <button name="login">Login</button>
</form>
