<?php
$conn = new mysqli("localhost", "root", "", "blog");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO students (name, email, phone, course) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['course']);
    $stmt->execute();
    header("Location: view.php");
    exit;
}
?>
<form method="post">
  <input name="name" placeholder="Name" required>
  <input name="email" type="email" placeholder="Email" required>
  <input name="phone" placeholder="Phone" required>
  <input name="course" placeholder="Course" required>
  <button>Save</button>
</form>