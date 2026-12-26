<?php
require "database.php";
require "rules.php";

$message = "";
$values = $_POST;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = registerStudent($db, $_POST, $_POST["class"]);
    if (str_starts_with($message, "Student saved.")) {
        $values = [];
    }
}
?>
<h1>Register a student</h1>
<p><?php echo $message; ?></p>

<form method="post">
    <?php require "form_fields.php"; ?>
    <button type="submit">Register</button>
</form>
<p><a href="students.php">View students</a></p>