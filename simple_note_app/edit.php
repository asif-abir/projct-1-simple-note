<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM notes WHERE id=$id AND user_id=$user_id");
$note = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $query = "UPDATE notes SET title='$title', content='$content' WHERE id=$id AND user_id=$user_id";
    mysqli_query($conn, $query);

    header("Location: dashboard.php");
}
?>

<h2>Edit Note</h2>
<form method="POST">
  <input type="text" name="title" value="<?= $note['title'] ?>" required><br><br>
  <textarea name="content" required><?= $note['content'] ?></textarea><br><br>
  <button name="update">Update Note</button>
</form>
