<?php
require "database.php";
require "rules.php";

$message = "";
$values = $_POST;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = registerStudent($db, $_POST["admission_number"], $_POST, $_POST["class"]);
    if ($message === "Student saved.") {
        $values = [];
    }
}
?>
<h1>Register a student</h1>
<p><?php echo $message; ?></p>

<form method="post">
    <p>Admission number: <input name="admission_number" maxlength="30"
        value="<?php echo htmlspecialchars($values["admission_number"] ?? ""); ?>"></p>
    <?php require "form_fields.php"; ?>
    <button type="submit">Register</button>
</form>
<p><a href="students.php">View students</a></p>