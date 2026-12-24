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
function findStudent(array $students, string $number): ?array
{
    return $students[$number] ?? null;
}

foreach (["code-01-2026", "code-99-2026"] as $number) {
    $student = findStudent($students, $number);

    if ($student === null) {
        echo "Student not found: " . $number . PHP_EOL;
    } else {
        echo "Found: " . $student["name"] . ", " . $student["class"] . PHP_EOL;
    }
}
function updateStudent(array $students, string $number, string $class): array
{
    if (findStudent($students, $number) === null) {
        throw new InvalidArgumentException("Student not found.");
    }

    if (trim($class) == "") {
        throw new InvalidArgumentException("Class is required.");
    }

    $students[$number]["class"] = $class;

    return $students;
}

foreach (["code-01-2026", "code-99-2026"] as $number) {
    try {
        $students = updateStudent($students, $number, "SS3");
        echo "Updated: " . $number . " is now in SS3" . PHP_EOL;
    } catch (InvalidArgumentException $error) {
        echo "Error: " . $error->getMessage() . PHP_EOL;
    }
}