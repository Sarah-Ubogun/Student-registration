<?php

const GENDERS = ["Female", "Male"];
const DEPARTMENTS = ["Science", "Arts", "Commercial"];
const FIELDS = ["first_name", "middle_name", "last_name", "gender",
    "date_of_birth", "email", "phone", "department"];

function cleanDetails(array $data): array
{
    $clean = [];
    foreach (FIELDS as $field) {
        $clean[$field] = trim($data[$field] ?? "");
    }
    return $clean;
}

function findError(array $d, string $class): string
{
    foreach ($d as $field => $value) {
        if ($value === "" && $field !== "middle_name") {
            return "All fields except middle name are required.";
        }
    }
    if ($class === "") return "All fields except middle name are required.";
    if (!in_array($d["gender"], GENDERS)) return "Choose a valid gender.";
    if (!in_array($d["department"], DEPARTMENTS)) return "Choose a valid department.";

    $date = DateTime::createFromFormat("Y-m-d", $d["date_of_birth"]);
    if (!$date || $date->format("Y-m-d") !== $d["date_of_birth"]
        || $d["date_of_birth"] >= date("Y-m-d")) {
        return "Enter a valid date of birth.";
    }
    if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL)) return "Enter a valid email.";
    if (!preg_match('/^\+?[0-9]{10,15}$/', $d["phone"])) return "Enter a valid phone number.";

    return "";
}

function fullName(array $d): string
{
    return implode(" ", array_filter([$d["first_name"], $d["middle_name"], $d["last_name"]]));
}

function studentExists(PDO $db, string $number): bool
{
    $find = $db->prepare("SELECT COUNT(*) FROM students WHERE admission_number = ?");
    $find->execute([$number]);
    return $find->fetchColumn() > 0;
}

function nextNumber(PDO $db): string
{
    $prefix = "STU-" . date("Y") . "-";

    $find = $db->prepare(
        "SELECT MAX(CAST(SUBSTRING(admission_number, 10) AS UNSIGNED))
         FROM students WHERE admission_number LIKE ?"
    );
    $find->execute([$prefix . "%"]);
    $next = (int) $find->fetchColumn() + 1;

    return $prefix . str_pad((string) $next, 4, "0", STR_PAD_LEFT);
}

function registerStudent(PDO $db, array $data, string $class): string
{
    $class = trim($class);
    $d = cleanDetails($data);

    $error = findError($d, $class);
    if ($error !== "") return $error;

    $number = nextNumber($db);
    $save = $db->prepare(
        "INSERT INTO students (admission_number, name, class, first_name, middle_name,
         last_name, gender, date_of_birth, email, phone, department)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $save->execute(array_merge([$number, fullName($d), $class], array_values($d)));

    return "Student saved. Registration number: " . $number;
}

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