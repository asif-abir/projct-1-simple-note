<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO notes (user_id, title, content) VALUES ('$user_id', '$title', '$content')";
    mysqli_query($conn, $query);

    header("Location: dashboard.php");
}
?>

<h2>Add New Note</h2>
<form method="POST">
  <input type="text" name="title" placeholder="Note title" required><br><br>
  <textarea name="content" placeholder="Write your note..." required></textarea><br><br>
  <button name="save">Save Note</button>
</form>
