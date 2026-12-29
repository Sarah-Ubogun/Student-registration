<?php

try {
$db = new PDO("mysql:host=localhost", "root", "");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE DATABASE IF NOT EXISTS student_registration");
$db->exec("USE student_registration");

$db->exec("CREATE TABLE IF NOT EXISTS students (
    admission_number VARCHAR(30) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(10) NOT NULL
)");

$db->exec("ALTER TABLE students
    ADD COLUMN IF NOT EXISTS first_name VARCHAR(50),
    ADD COLUMN IF NOT EXISTS middle_name VARCHAR(50),
    ADD COLUMN IF NOT EXISTS last_name VARCHAR(50),
    ADD COLUMN IF NOT EXISTS gender VARCHAR(10),
    ADD COLUMN IF NOT EXISTS date_of_birth DATE,
    ADD COLUMN IF NOT EXISTS email VARCHAR(100),
    ADD COLUMN IF NOT EXISTS phone VARCHAR(20),
    ADD COLUMN IF NOT EXISTS department VARCHAR(50),
    ADD COLUMN IF NOT EXISTS passport VARCHAR(255)
");
} catch (PDOException $error) {
    error_log($error->getMessage()); // details go to the log, not the user
    exit("Database problem. Check that MySQL is running in XAMPP.");
}