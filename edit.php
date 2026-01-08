<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Post ID not provided";
    exit();
}

$id = intval($_GET['id']);

// Fetch post
$result = mysqli_query($conn, "SELECT * FROM posts WHERE id = $id");
$post = mysqli_fetch_assoc($result);

if (!$post) {
    echo "Post not found";
    exit();
}

// Update post
if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    mysqli_query($conn,
        "UPDATE posts SET title='$title', content='$content' WHERE id=$id"
    );

    header("Location: index.php");
    exit();
}
?>

<form method="POST">
    <h2>Edit Post</h2>
    <input type="text" name="title" value="<?php echo $post['title']; ?>" required><br><br>
    <textarea name="content" required><?php echo $post['content']; ?></textarea><br><br>
    <button name="update">Update</button>
</form>
