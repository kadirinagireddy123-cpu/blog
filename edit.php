<?php require 'config.php'; require_login();
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $stmt->execute([trim($_POST['title']), trim($_POST['content']), $id]);
    header('Location: index.php'); exit;
}
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch() ?: exit('Post not found');
?>
<h2>Edit post</h2>
<form method="post">
  <?= csrf_field() ?>
  <input name="title" value="<?= e($post['title']) ?>" required maxlength="200"><br><br>
  <textarea name="content" rows="8" cols="50" required><?= e($post['content']) ?></textarea><br><br>
  <button>Update</button>
</form>
<a href="index.php">Back</a>