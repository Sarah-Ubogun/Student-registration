<?php
// Page for viewing and searching students
require "database.php";

$search = trim($_GET["search"] ?? "");
// An empty search matches everyone
$query = $db->prepare(
    "SELECT * FROM students WHERE admission_number LIKE ? OR name LIKE ? ORDER BY name"
);
$query->execute(["%$search%", "%$search%"]);
$students = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require "header.php"; ?>
<h1>Students</h1>
<p><a href="register.php">Register a student</a></p>

<form method="get">
    <input name="search" placeholder="Name or registration number">
    <button type="submit">Search</button>
</form>

<?php if (count($students) === 0): ?>
    <p>Student not found.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr><th>Photo</th><th>Number</th><th>Name</th><th>Department</th><th>Class</th><th>Action</th></tr>
        <!-- One row for each student -->
        <?php foreach ($students as $student): ?>
            <tr>
                <td>
                    <?php if (!empty($student["passport"])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($student["passport"]); ?>" width="60" alt="Passport">
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($student["admission_number"]); ?></td>
                <td><?php echo htmlspecialchars($student["name"]); ?></td>
                <td><?php echo htmlspecialchars($student["department"] ?? ""); ?></td>
                <td><?php echo htmlspecialchars($student["class"]); ?></td>
                <td><a href="edit.php?number=<?php echo urlencode($student["admission_number"]); ?>">Edit</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>