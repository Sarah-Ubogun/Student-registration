<?php

$db = new PDO("mysql:host=localhost", "root", "");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE DATABASE IF NOT EXISTS student_registration");
$db->exec("USE student_registration");

$db->exec("CREATE TABLE IF NOT EXISTS students (
    admission_number VARCHAR(30) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(10) NOT NULL
)");

echo "Database is ready" . PHP_EOL;