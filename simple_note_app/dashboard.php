<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM notes WHERE user_id = $user_id ORDER BY id DESC");
?>

<h2><?php echo $_SESSION['username'];?></h2>
<a href="logout.php">Logout</a> | <a href="add_note.php">Add New Note</a>

<h3>Your Notes:</h3>
<?php while($note = mysqli_fetch_assoc($result)): ?>
  <div style="border:1px solid #ccc;padding:10px;margin:10px 0;">
    <h4><?= $note['title'] ?></h4>
    <p><?= nl2br($note['content']) ?></p>
    <small>Created: <?= $note['created_at'] ?> |  Updated: <?= $note['updated_at'] ?></small><br>
    <a href="edit_note.php?id=<?= $note['id'] ?>">Edit</a> |
    <a href="delete_note.php?id=<?= $note['id'] ?>" onclick="return confirm('Delete this note?')">Delete</a>
  </div>
<?php endwhile; ?>
