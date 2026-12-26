<?php
// Rules for the passport photograph

// Returns an error message, or "" if the photo is acceptable
function photoError(?array $file): string
{
    if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) return "Choose a passport photograph.";
    if ($file["error"] !== UPLOAD_ERR_OK || $file["size"] > 2 * 1024 * 1024) {
        return "Upload failed. The photo must be 2 MB or smaller.";
    }
    // Look inside the file, because a file name can be misleading
    $info = getimagesize($file["tmp_name"]);
    if (!$info || !in_array($info["mime"], ["image/jpeg", "image/png"])) {
        return "Upload a JPG or PNG photo.";
    }
    return "";
}

// Stores the photo in "uploads" and records its name in the database
function savePhoto(PDO $db, string $number, array $file): void
{
    $type = getimagesize($file["tmp_name"])["mime"] === "image/png" ? "png" : "jpg";
    // Name the photo after the registration number
    $fileName = preg_replace('/[^A-Za-z0-9-]/', '', $number) . "." . $type;

    if (!is_dir(__DIR__ . "/uploads")) mkdir(__DIR__ . "/uploads");

    if (move_uploaded_file($file["tmp_name"], __DIR__ . "/uploads/" . $fileName)) {
        $db->prepare("UPDATE students SET passport = ? WHERE admission_number = ?")
           ->execute([$fileName, $number]);
    }
}