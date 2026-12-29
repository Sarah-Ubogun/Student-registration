# Great Academy Secondary School: Student Registration

Register, search and update students using PHP and MySQL.

## Features
- First, middle (optional) and last name
- Gender, date of birth, email, phone, department and class
- Passport photo upload (JPG or PNG, up to 2 MB)
- Admission number typed in, or generated (such as STU-2026-0001)

## How to run
1. Put this folder in C:\xampp\htdocs\student-registration
2. Start Apache and MySQL in XAMPP
3. Run: php database.php
4. Open http://localhost/student-registration/register.php

## How to test
    php tests.php

## Assumptions
- The admission number can be typed, or generated if left blank. It must be unique and cannot be edited.
- Students with the same first name, last name and date of birth are treated as the same person.
- All details are required except middle name. A photo is required for new students.
- For local practice only: there is no login, and MySQL uses XAMPP's default account.