<?php require 'config.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $stmt = $pdo->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $stmt->execute([trim($_POST['title']), trim($_POST['content'])]);
    header('Location: index.php'); exit;
}
?>
<h2>New post</h2>
<form method="post">
  <?= csrf_field() ?>
  <input name="title" placeholder="Title" required maxlength="200"><br><br>
  <textarea name="content" placeholder="Content" rows="8" cols="50" required></textarea><br><br>
  <button>Publish</button>
</form>
<a href="index.php">Back</a>