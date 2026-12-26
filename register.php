<?php
require "database.php";
require "rules.php";
require "photo.php";

$message = "";
$values = $_POST;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = photoError($_FILES["passport"] ?? null);

    if ($message === "") {
        $message = registerStudent($db, $_POST, $_POST["class"]);
        if (str_starts_with($message, "Student saved.")) {
            $number = substr($message, strrpos($message, " ") + 1);
            savePhoto($db, $number, $_FILES["passport"]);
            $values = [];
        }
    }
}
?>
<?php require "header.php"; ?>
<h1>Register a student</h1>
<p><?php echo $message; ?></p>

<form method="post" enctype="multipart/form-data">
    <?php require "form_fields.php"; ?>
    <p>Passport photo: <input type="file" name="passport" accept="image/jpeg,image/png"></p>
    <button type="submit">Register</button>
</form>
<p><a href="students.php">View students</a></p>