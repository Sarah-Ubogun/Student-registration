<?php
require "database.php";
require "rules.php";

$number = $_GET["number"] ?? "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = updateStudent($db, $number, $_POST, $_POST["class"]);
}

$find = $db->prepare("SELECT * FROM students WHERE admission_number = ?");
$find->execute([$number]);
$student = $find->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    exit("Student not found.");
}

// After an error, keep what the user typed
$failed = $message !== "" && $message !== "Student updated.";
$values = $failed ? $_POST : $student;
?>
<h1>Edit <?php echo htmlspecialchars($number); ?></h1>
<p><?php echo $message; ?></p>

<form method="post">
    <?php require "form_fields.php"; ?>
    <button type="submit">Save</button>
</form>
<p><a href="students.php">Back to students</a></p>