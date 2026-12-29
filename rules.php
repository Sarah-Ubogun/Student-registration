<?php
// Registration rules, used by the web pages and the tests

// Choices allowed in the drop-down lists
const GENDERS = ["Female", "Male"];
const DEPARTMENTS = ["Science", "Arts", "Commercial"];
const FIELDS = ["first_name", "middle_name", "last_name", "gender",
    "date_of_birth", "email", "phone", "department"];

// Removes extra spaces from what the user typed
function cleanDetails(array $data): array
{
    $clean = [];
    foreach (FIELDS as $field) {
        $clean[$field] = trim($data[$field] ?? "");
    }
    return $clean;
}

// Returns an error message, or "" if everything is valid
function findError(array $d, string $class): string
{
    // Middle name is the only optional detail
    foreach ($d as $field => $value) {
        if ($value === "" && $field !== "middle_name") {
            return "All fields except middle name are required.";
        }
    }
    if ($class === "") return "All fields except middle name are required.";
    if (!in_array($d["gender"], GENDERS)) return "Choose a valid gender.";
    if (!in_array($d["department"], DEPARTMENTS)) return "Choose a valid department.";

    // The date must be real and in the past
    $date = DateTime::createFromFormat("Y-m-d", $d["date_of_birth"]);
    if (!$date || $date->format("Y-m-d") !== $d["date_of_birth"]
        || $d["date_of_birth"] >= date("Y-m-d")) {
        return "Enter a valid date of birth.";
    }
    if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL)) return "Enter a valid email.";
    // 10 to 15 digits, with an optional + in front
    if (!preg_match('/^\+?[0-9]{10,15}$/', $d["phone"])) return "Enter a valid phone number.";

    return "";
}

// Joins the names, skipping an empty middle name
function fullName(array $d): string
{
    return implode(" ", array_filter([$d["first_name"], $d["middle_name"], $d["last_name"]]));
}

// Is this registration number already in the table?
function studentExists(PDO $db, string $number): bool
{
    $find = $db->prepare("SELECT COUNT(*) FROM students WHERE admission_number = ?");
    $find->execute([$number]);
    return $find->fetchColumn() > 0;
}

// Creates the next number for this year, such as STU-2026-0002
function nextNumber(PDO $db): string
{
    $prefix = "STU-" . date("Y") . "-";

    // Find the highest number used so far this year
    $find = $db->prepare(
        "SELECT MAX(CAST(SUBSTRING(admission_number, 10) AS UNSIGNED))
         FROM students WHERE admission_number LIKE ?"
    );
    $find->execute([$prefix . "%"]);
    $next = (int) $find->fetchColumn() + 1;

    // Pad with zeros to four digits
    return $prefix . str_pad((string) $next, 4, "0", STR_PAD_LEFT);
}

// Checks the details, then saves a new student
function registerStudent(PDO $db, array $data, string $class): string
{
    $class = trim($class);
    $d = cleanDetails($data);

    $error = findError($d, $class);
    if ($error !== "") return $error;

    // Stop the same person being registered twice
    $same = $db->prepare(
        "SELECT admission_number FROM students
         WHERE first_name = ? AND last_name = ? AND date_of_birth = ?"
    );
    $same->execute([$d["first_name"], $d["last_name"], $d["date_of_birth"]]);
    $old = $same->fetchColumn();
    if ($old !== false) {
        return "This student is already registered with number " . $old . ".";
    }
        // Use the typed number, or generate one if the box is blank
    $number = trim($data["admission_number"] ?? "");
    if ($number === "") {
        $number = nextNumber($db);
    } elseif (!preg_match('/^[A-Za-z0-9-]{3,30}$/', $number)) {
        return "Use 3 to 30 letters, numbers or hyphens for the admission number.";
    } elseif (studentExists($db, $number)) {
        return "Admission number already exists.";
    }
    // The ? marks keep typed values separate from the database command
    $save = $db->prepare(
        "INSERT INTO students (admission_number, name, class, first_name, middle_name,
         last_name, gender, date_of_birth, email, phone, department)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $save->execute(array_merge([$number, fullName($d), $class], array_values($d)));

    return "Student saved. Registration number: " . $number;
}

// Checks the details, then changes an existing student
function updateStudent(PDO $db, string $number, array $data, string $class): string
{
    $class = trim($class);
    $d = cleanDetails($data);

    $error = findError($d, $class);
    if ($error !== "") return $error;
    if (!studentExists($db, $number)) return "Student not found.";

    $update = $db->prepare(
        "UPDATE students SET name = ?, class = ?, first_name = ?, middle_name = ?,
         last_name = ?, gender = ?, date_of_birth = ?, email = ?, phone = ?, department = ?
         WHERE admission_number = ?"
    );
    $update->execute(array_merge([fullName($d), $class], array_values($d), [$number]));

    return "Student updated.";
}