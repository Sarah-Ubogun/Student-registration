<?php

function cleanNames(array $data): array
{
    return [
        trim($data["first_name"] ?? ""),
        trim($data["middle_name"] ?? ""),
        trim($data["last_name"] ?? ""),
    ];
}

function registerStudent(PDO $db, string $number, array $data, string $class): string
{
    $number = trim($number);
    $class = trim($class);
    [$first, $middle, $last] = cleanNames($data);

    if ($number === "" || $first === "" || $last === "" || $class === "") {
        return "All fields except middle name are required.";
    }

    $find = $db->prepare("SELECT COUNT(*) FROM students WHERE admission_number = ?");
    $find->execute([$number]);

    if ($find->fetchColumn() > 0) {
        return "Admission number already exists.";
    }

    $name = implode(" ", array_filter([$first, $middle, $last]));
    $save = $db->prepare(
        "INSERT INTO students (admission_number, name, first_name, middle_name, last_name, class)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $save->execute([$number, $name, $first, $middle, $last, $class]);

    return "Student saved.";
}

function updateStudent(PDO $db, string $number, array $data, string $class): string
{
    $class = trim($class);
    [$first, $middle, $last] = cleanNames($data);

    if ($first === "" || $last === "" || $class === "") {
        return "All fields except middle name are required.";
    }

    $find = $db->prepare("SELECT COUNT(*) FROM students WHERE admission_number = ?");
    $find->execute([$number]);

    if ($find->fetchColumn() == 0) {
        return "Student not found.";
    }

    $name = implode(" ", array_filter([$first, $middle, $last]));
    $update = $db->prepare(
        "UPDATE students SET name = ?, first_name = ?, middle_name = ?, last_name = ?, class = ?
         WHERE admission_number = ?"
    );
    $update->execute([$name, $first, $middle, $last, $class, $number]);

    return "Student updated.";
}