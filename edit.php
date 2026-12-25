<?php
require "database.php";

$number = $_GET["number"] ?? "";
$message = "";

$find = $db->prepare("SELECT * FROM students WHERE admission_number = ?");
$find->execute([$number]);
$student = $find->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    exit("Student not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $class = trim($_POST["class"]);

    if ($name === "" || $class === "") {
        $message = "All fields are required.";
    } else {
        $update = $db->prepare(
            "UPDATE students SET name = ?, class = ? WHERE admission_number = ?"
        );
        $update->execute([$name, $class, $number]);
        $student["name"] = $name;
        $student["class"] = $class;
        $message = "Student updated.";
    }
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