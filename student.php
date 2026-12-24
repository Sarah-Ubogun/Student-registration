<?php

function addStudent(array $students, string $number, string $name, string $class): array
{
    if (trim($number) == "" || trim($name) == "" || trim($class) == "") {
        throw new InvalidArgumentException("All fields are required.");
    }

    if (isset($students[$number])) {
        throw new InvalidArgumentException("Admission number already exists.");
    }

    $students[$number] = ["name" => $name, "class" => $class];

    return $students;
}

$students = [];
$students = addStudent($students, "code-01-2026", "Daniel Akpan", "SS2");
echo "Student added: " . $students["code-01-2026"]["name"] . PHP_EOL;
try {
    $students = addStudent($students, "code-01-2026", "Daniel Akpan", "SS2");
    echo "Student added again" . PHP_EOL;
} catch (InvalidArgumentException $error) {
    echo "Error: " . $error->getMessage() . PHP_EOL;
}