<?php
require "database.php";
require "rules.php";

// Practice table: hides the real one while the tests run
$db->exec("CREATE TEMPORARY TABLE students (
    admission_number VARCHAR(30) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(10) NOT NULL
)");

function check(string $testName, bool $passed): void
{
    echo ($passed ? "PASS: " : "FAIL: ") . $testName . PHP_EOL;
}

check("saves a student",
    registerStudent($db, "T1", "Test Student", "SS1") === "Student saved.");

check("rejects blank name",
    registerStudent($db, "T2", "   ", "SS1") === "All fields are required.");

check("rejects duplicate number",
    registerStudent($db, "T1", "Another", "SS2") === "Admission number already exists.");

check("stores only one student",
    $db->query("SELECT COUNT(*) FROM students")->fetchColumn() == 1);

check("updates a student",
    updateStudent($db, "T1", "New Name", "SS2") === "Student updated.");

check("rejects blank name on update",
    updateStudent($db, "T1", "", "SS2") === "All fields are required.");

check("rejects unknown student",
    updateStudent($db, "T9", "Nobody", "SS1") === "Student not found.");