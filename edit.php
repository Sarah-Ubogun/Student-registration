<?php
// Page for changing a student's details
require "database.php";
require "rules.php";
require "photo.php";

$number = $_GET["number"] ?? ""; // taken from the page address
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // A new photo is optional when editing
    $file = $_FILES["passport"] ?? null;
    $hasPhoto = $file && $file["error"] !== UPLOAD_ERR_NO_FILE;
    $message = $hasPhoto ? photoError($file) : "";

    if ($message === "") {
        $message = updateStudent($db, $number, $_POST, $_POST["class"]);
        if ($hasPhoto && $message === "Student updated.") {
            savePhoto($db, $number, $file);
        }
    }
}

// Load the student to fill the form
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
<?php require "header.php"; ?>
<h1>Edit <?php echo htmlspecialchars($number); ?></h1>
<p><?php echo $message; ?></p>

<form method="post" enctype="multipart/form-data">
    <?php require "form_fields.php"; ?>
    <p>New photo (optional): <input type="file" name="passport" accept="image/jpeg,image/png"></p>
    <button type="submit">Save</button>
</form>
<p><a href="students.php">Back to students</a></p>