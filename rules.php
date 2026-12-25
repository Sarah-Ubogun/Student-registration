<?php

function registerStudent(PDO $db, string $number, string $name, string $class): string
{
    $number = trim($number);
    $name = trim($name);
    $class = trim($class);

    if ($number === "" || $name === "" || $class === "") {
        return "All fields are required.";
    }

    $find = $db->prepare("SELECT COUNT(*) FROM students WHERE admission_number = ?");
    $find->execute([$number]);

    if ($find->fetchColumn() > 0) {
        return "Admission number already exists.";
    }

    $save = $db->prepare(
        "INSERT INTO students (admission_number, name, class) VALUES (?, ?, ?)"
    );
    $save->execute([$number, $name, $class]);

    return "Student saved.";
}

function updateStudent(PDO $db, string $number, string $name, string $class): string
{
    $name = trim($name);
    $class = trim($class);

    if ($name === "" || $class === "") {
        return "All fields are required.";
    }

    $find = $db->prepare("SELECT COUNT(*) FROM students WHERE admission_number = ?");
    $find->execute([$number]);

    if ($find->fetchColumn() == 0) {
        return "Student not found.";
    }

    $update = $db->prepare("UPDATE students SET name = ?, class = ? WHERE admission_number = ?");
    $update->execute([$name, $class, $number]);

    return "Student updated.";
}