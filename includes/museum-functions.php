<?php

// Shared helpers for museum images (admin museum pages + Locations page).

// Folder where museum card images are stored.
const MUSEUM_IMAGE_DIR = "images/museums/";

// Returns the image path to display for a museum row, or "" if none.
// Only the image stored in the museum's database record is used.
function museumImagePath($museum) {

    $image = trim($museum['image'] ?? '');

    if ($image !== '' && is_file(__DIR__ . '/../' . $image)) {

        return $image;

    }

    return "";

}

// Validates and saves an uploaded museum image.
// Returns ["path" => "...", "error" => ""]; path is "" when nothing was uploaded.
function uploadMuseumImage($file) {

    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {

        return ["path" => "", "error" => ""];

    }

    if ($file['error'] !== UPLOAD_ERR_OK) {

        return ["path" => "", "error" => "Image upload failed."];

    }

    $allowed = [
        "image/jpeg" => "jpg",
        "image/png" => "png"
    ];

    $type = mime_content_type($file['tmp_name']);

    if (!isset($allowed[$type]) || $file['size'] > 5000000) {

        return ["path" => "", "error" => "Please upload a JPG or PNG image under 5 MB."];

    }

    $path = MUSEUM_IMAGE_DIR . uniqid("museum_") . "." . $allowed[$type];

    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path)) {

        return ["path" => "", "error" => "Failed to upload image."];

    }

    return ["path" => $path, "error" => ""];

}

// Deletes an image only if it was uploaded through the admin (museum_*.ext)
// and no other museum still uses it. Other images (e.g. national_gallery.jpg) are never deleted.
function removeUploadedMuseumImage($con, $path, $excludeMuseumId = 0) {

    if ($path === '' || strpos($path, MUSEUM_IMAGE_DIR . 'museum_') !== 0) {

        return;

    }

    $stmt = mysqli_prepare($con, "SELECT COUNT(*) FROM museums WHERE image = ? AND museum_id <> ?");
    mysqli_stmt_bind_param($stmt, "si", $path, $excludeMuseumId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    $fullPath = __DIR__ . '/../' . $path;

    if ($count == 0 && is_file($fullPath)) {

        unlink($fullPath);

    }

}
