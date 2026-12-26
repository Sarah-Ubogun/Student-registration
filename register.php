<?php
require "database.php";
require "rules.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = registerStudent($db, $_POST["admission_number"], $_POST, $_POST["class"]);
}
?>
<h1>Register a student</h1>
<p><?php echo $message; ?></p>

<form method="post">
    <p>Admission number: <input name="admission_number"></p>
    <p>First name: <input name="first_name" maxlength="30"></p>
    <p>Middle name (optional): <input name="middle_name" maxlength="30"></p>
    <p>Last name: <input name="last_name" maxlength="30"></p>
    <p>Class: <input name="class"></p>
    <button type="submit">Register</button>
</form>
<p><a href="students.php">View students</a></p>