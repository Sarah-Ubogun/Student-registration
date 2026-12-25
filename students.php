<?php
require "database.php";

$search = trim($_GET["search"] ?? "");

$query = $db->prepare(
    "SELECT * FROM students
     WHERE admission_number LIKE ? OR name LIKE ?
     ORDER BY name"
);
$query->execute(["%$search%", "%$search%"]);
$students = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Students</h1>
<p><a href="register.php">Register a student</a></p>

<form method="get">
    <input name="search" placeholder="Name or admission number">
    <button type="submit">Search</button>
</form>

<?php if (count($students) === 0): ?>
    <p>Student not found.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr><th>Admission number</th><th>Name</th><th>Class</th><th>Action</th></tr>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?php echo htmlspecialchars($student["admission_number"]); ?></td>
                <td><?php echo htmlspecialchars($student["name"]); ?></td>
                <td><?php echo htmlspecialchars($student["class"]); ?></td>
                <td><a href="edit.php?number=<?php echo urlencode($student["admission_number"]); ?>">Edit</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>