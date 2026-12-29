<?php
// Page for registering a new student
require "database.php";
require "rules.php";
require "photo.php";

$message = "";
$values = $_POST; // keeps what was typed if there is an error

// Runs only after the Register button is clicked
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = photoError($_FILES["passport"] ?? null);

    if ($message === "") {
        $message = registerStudent($db, $_POST, $_POST["class"]);
        if (str_starts_with($message, "Student saved.")) {
            // The number is the last word of the message
            $number = substr($message, strrpos($message, " ") + 1);
            savePhoto($db, $number, $_FILES["passport"]);
            $values = []; // clear the form
        }
    }
}
?>
<?php require "header.php"; ?>
<p><?php echo $message; ?></p>

<!-- enctype allows the form to send a photo -->
<form method="post" enctype="multipart/form-data">
    <p>Admission number (leave blank to generate): <input name="admission_number" maxlength="30"
        value="<?php echo htmlspecialchars($values["admission_number"] ?? ""); ?>"></p>
    <?php require "form_fields.php"; ?>
    <p>Passport photo: <input type="file" name="passport" accept="image/jpeg,image/png"></p>
    <button type="submit">Register</button>
</form>
<p><a href="students.php">View students</a></p>