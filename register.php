<?php
require "database.php";
require "rules.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = registerStudent($db, $_POST["admission_number"], $_POST["name"], $_POST["class"]);
}
?>
<h1>Register a student</h1>
<p><?php echo $message; ?></p>

<form method="post">
    <p>Admission number: <input name="admission_number"></p>
    <p>Name: <input name="name"></p>
    <p>Class: <input name="class"></p>
    <button type="submit">Register</button>
</form>
<p><a href="students.php">View students</a></p>