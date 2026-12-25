<?php
require "database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $number = trim($_POST["admission_number"]);
    $name = trim($_POST["name"]);
    $class = trim($_POST["class"]);

    if ($number === "" || $name === "" || $class === "") {
        $message = "All fields are required.";
       } else {
        $find = $db->prepare(
            "SELECT COUNT(*) FROM students WHERE admission_number = ?"
        );
        $find->execute([$number]);

        if ($find->fetchColumn() > 0) {
            $message = "Admission number already exists.";
        } else {
            $save = $db->prepare(
                "INSERT INTO students (admission_number, name, class) VALUES (?, ?, ?)"
            );
            $save->execute([$number, $name, $class]);
            $message = "Student saved.";
        }
    }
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