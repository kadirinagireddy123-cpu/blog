<?php require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if ($username === '' || strlen($password) < 8) {
        $error = 'Enter a username and a password of 8 or more characters.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php'); exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            $error = 'That username is already taken.';
        }
    }
}
?>
<h2>Register</h2>
<p><?= e($error) ?></p>
<form method="post">
  <?= csrf_field() ?>
  <input name="username" placeholder="Username" required>
  <input name="password" type="password" placeholder="Password" required minlength="8">
  <button>Register</button>
</form>
<a href="login.php">Already registered? Login</a>