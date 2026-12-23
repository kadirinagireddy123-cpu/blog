<?php
$conn = new mysqli("localhost", "root", "", "blog");
$rows = $conn->query("SELECT * FROM students");
?>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <?php foreach ($r as $value): ?>
        <td><?= htmlspecialchars((string)$value) ?></td>
      <?php endforeach; ?>
    </tr>
  <?php endforeach; ?>
</table>