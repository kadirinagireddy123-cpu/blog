<?php require 'config.php'; require_login();
$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
?>
<h1>My Blog</h1>
<a href="create.php">New post</a> | <a href="logout.php">Logout</a>
<?php foreach ($posts as $p): ?>
  <hr>
  <h2><?= e($p['title']) ?></h2>
  <p><?= nl2br(e($p['content'])) ?></p>
  <small><?= $p['created_at'] ?></small><br>
  <a href="edit.php?id=<?= $p['id'] ?>">Edit</a>
  <form method="post" action="delete.php" onsubmit="return confirm('Delete this post?')">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $p['id'] ?>">
    <button>Delete</button>
  </form>
<?php endforeach; ?>