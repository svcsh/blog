<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn,
        "INSERT INTO posts (title, content, user_id)
         VALUES ('$title', '$content', '$user_id')"
    );

    header("Location: index.php");
    exit();
}
?>

<form method="POST">
    <h2>Add Post</h2>
    <input type="text" name="title" required><br><br>
    <textarea name="content" required></textarea><br><br>
    <button name="submit">Add</button>
</form>
