<?php
require "student.php";

function check(string $testName, bool $passed): void
{
    echo ($passed ? "PASS: " : "FAIL: ") . $testName . PHP_EOL;
}

function isRejected(callable $action): bool
{
    try {
        $action();
        return false;
    } catch (InvalidArgumentException $error) {
        return true;
    }
}

$list = addStudent([], "T1", "Test Student", "SS1");

check("adds a student", findStudent($list, "T1") !== null);
check("rejects blank name", isRejected(fn() => addStudent([], "T2", "", "SS1")));
check("rejects duplicate", isRejected(fn() => addStudent($list, "T1", "Another", "SS1")));
check("rejects unknown update", isRejected(fn() => updateStudent($list, "T9", "SS2")));

// Integration test: add, update, then find
$list = updateStudent($list, "T1", "SS2");
check("add, update and find work together", findStudent($list, "T1")["class"] === "SS2");