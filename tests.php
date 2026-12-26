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

check("saves without a middle name",
    registerStudent($db, "T1", $good, "SS1") === "Student saved.");
check("rejects blank first name",
    registerStudent($db, "T2", with($good, "first_name", " "), "SS1") !== "Student saved.");
check("rejects bad email",
    registerStudent($db, "T3", with($good, "email", "abc"), "SS1") === "Enter a valid email.");
check("rejects bad phone",
    registerStudent($db, "T4", with($good, "phone", "12ab"), "SS1") === "Enter a valid phone number.");
check("rejects future birth date",
    registerStudent($db, "T5", with($good, "date_of_birth", "2999-01-01"), "SS1") === "Enter a valid date of birth.");
check("rejects duplicate number",
    registerStudent($db, "T1", $good, "SS1") === "Admission number already exists.");
check("updates a student",
    updateStudent($db, "T1", $good, "SS2") === "Student updated.");
check("rejects unknown student",
    updateStudent($db, "T9", $good, "SS1") === "Student not found.");