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

$good = ["first_name" => "Test", "middle_name" => "", "last_name" => "Student"];

check("saves without a middle name",
    registerStudent($db, "T1", $good, "SS1") === "Student saved.");
check("rejects blank first name",
    registerStudent($db, "T2", ["first_name" => " ", "last_name" => "A"], "SS1") !== "Student saved.");
check("rejects blank last name",
    registerStudent($db, "T3", ["first_name" => "A", "last_name" => ""], "SS1") !== "Student saved.");
check("rejects duplicate number",
    registerStudent($db, "T1", $good, "SS1") === "Admission number already exists.");
check("stores only one student",
    $db->query("SELECT COUNT(*) FROM students")->fetchColumn() == 1);
check("updates a student",
    updateStudent($db, "T1", $good, "SS2") === "Student updated.");
check("rejects unknown student",
    updateStudent($db, "T9", $good, "SS1") === "Student not found.");