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

function old(array $student, string $field): string
{
    return htmlspecialchars($student[$field] ?? "");
}
?>
<h1>Edit <?php echo htmlspecialchars($number); ?></h1>
<p><?php echo $message; ?></p>

<form method="post">
    <p>First name: <input name="first_name" maxlength="30" value="<?php echo old($student, "first_name"); ?>"></p>
    <p>Middle name (optional): <input name="middle_name" maxlength="30" value="<?php echo old($student, "middle_name"); ?>"></p>
    <p>Last name: <input name="last_name" maxlength="30" value="<?php echo old($student, "last_name"); ?>"></p>
    <p>Class: <input name="class" value="<?php echo old($student, "class"); ?>"></p>
    <button type="submit">Save</button>
</form>
<p><a href="students.php">Back to students</a></p>