<?php
require "database.php";
require "rules.php";

$number = $_GET["number"] ?? "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = updateStudent($db, $number, $_POST["name"], $_POST["class"]);
}

$find = $db->prepare("SELECT * FROM students WHERE admission_number = ?");
$find->execute([$number]);
$student = $find->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    exit("Student not found.");
}
?>
<h1>Edit <?php echo htmlspecialchars($number); ?></h1>
<p><?php echo $message; ?></p>

<form method="post">
    <p>Name: <input name="name" value="<?php echo htmlspecialchars($student["name"]); ?>"></p>
    <p>Class: <input name="class" value="<?php echo htmlspecialchars($student["class"]); ?>"></p>
    <button type="submit">Save</button>
</form>
<p><a href="students.php">Back to students</a></p>