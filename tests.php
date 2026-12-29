<?php
require "database.php";
require "rules.php";

$db->exec("CREATE TEMPORARY TABLE students (
    admission_number VARCHAR(30) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(10) NOT NULL,
    first_name VARCHAR(50), middle_name VARCHAR(50), last_name VARCHAR(50),
    gender VARCHAR(10), date_of_birth DATE, email VARCHAR(100),
    phone VARCHAR(20), department VARCHAR(50), passport VARCHAR(255)
)");

function check(string $testName, bool $passed): void
{
    echo ($passed ? "PASS: " : "FAIL: ") . $testName . PHP_EOL;
}

$good = ["first_name" => "Test", "middle_name" => "", "last_name" => "Student",
    "gender" => "Female", "date_of_birth" => "2010-05-01",
    "email" => "test@example.com", "phone" => "08000000000", "department" => "Science"];

// A copy of the good details with one value changed
function with(array $good, string $field, string $value): array
{
    $good[$field] = $value;
    return $good;
}

$year = date("Y");
$first = "STU-$year-0001";

check("creates the first number",
    registerStudent($db, $good, "SS1") === "Student saved. Registration number: $first");
check("gives the next student a new number",
    registerStudent($db, $good, "SS1") === "Student saved. Registration number: STU-$year-0002");
check("rejects blank first name",
    registerStudent($db, with($good, "first_name", " "), "SS1") === "All fields except middle name are required.");
check("rejects bad email",
    registerStudent($db, with($good, "email", "abc"), "SS1") === "Enter a valid email.");
check("rejects bad phone",
    registerStudent($db, with($good, "phone", "12ab"), "SS1") === "Enter a valid phone number.");
check("rejects future birth date",
    registerStudent($db, with($good, "date_of_birth", "2999-01-01"), "SS1") === "Enter a valid date of birth.");
check("stores only the two good students",
    $db->query("SELECT COUNT(*) FROM students")->fetchColumn() == 2);
check("updates a student",
    updateStudent($db, $first, $good, "SS2") === "Student updated.");
check("rejects unknown student",
    updateStudent($db, "X9", $good, "SS1") === "Student not found.");

require "photo.php";

check("requires a photo",
    photoError(null) === "Choose a passport photograph.");
check("rejects a photo over 2 MB",
    photoError(["error" => UPLOAD_ERR_OK, "size" => 3 * 1024 * 1024])
    === "Upload failed. The photo must be 2 MB or smaller.");
check("rejects a file that is not a picture",
    photoError(["error" => UPLOAD_ERR_OK, "size" => 100, "tmp_name" => __FILE__])
    === "Upload a JPG or PNG photo.");

// The database must refuse a number that is already used
try {
    $db->prepare("INSERT INTO students (admission_number, name, class) VALUES (?, ?, ?)")
       ->execute([$first, "Copy", "SS1"]);
    $blocked = false;
} catch (PDOException $error) {
    $blocked = true;
}
check("blocks a duplicate number", $blocked);

// Read the student back to confirm the update was saved
$savedClass = $db->query("SELECT class FROM students WHERE admission_number = '$first'")->fetchColumn();
check("retrieves the updated class", $savedClass === "SS2");

$typed = with($good, "admission_number", "GA-001");
check("saves a typed admission number",
    registerStudent($db, $typed, "SS1") === "Student saved. Registration number: GA-001");
check("rejects a typed duplicate",
    registerStudent($db, $typed, "SS1") === "Admission number already exists.");