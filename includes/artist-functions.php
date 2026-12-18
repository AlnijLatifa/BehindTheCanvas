<?php

// Shared helpers for artist images (admin artist pages + Artists pages).

// Folder where artist images are stored.
const ARTIST_IMAGE_DIR = "images/artists/";

// Prefix given to images uploaded through the Admin dashboard.
const ARTIST_UPLOAD_PREFIX = "artist_";

// Portrait files that shipped with the project. Existing artists have no
// image saved in the database, so the public pages have always found their
// portrait by name. Kept so that every existing artist looks exactly the same.
function artistPortraitFiles() {

    return [
        'Jacques-Louis David' => 'Jacques_Louis_David.jpg',
        'Vincent van Gogh' => 'Vincent_van_Gogh.jpg',
        'Jan Matejko' => 'Jan_Matejko.jpg',
        'Gustav Klimt' => 'Gustav_Klimt.jpg',
        'Leonardo da Vinci' => 'Leonardo_da_Vinci.jpg',
        'Guido Reni' => 'Guido_Reni.jpg',
        'Paul Delaroche' => 'Paul_Delaroche.jpg',
        'Edvard Munch' => 'Edvard_Munch.jpg',
        'Johannes Vermeer' => 'Johannes_Vermeer.jpg',
        'Salvador Dalí' => 'Salvador_Dali.jpg',
        'René Magritte' => 'Rene_Magritte.jpg',
        'Sandro Botticelli' => 'Sandro_Botticelli.png'

    ];

}

// Returns the file name (inside images/artists/) to display for an artist row,
// or "" if there is none. Order:
//   1. an image uploaded through the Admin dashboard (so a replacement shows),
//   2. the portrait that shipped with the project for this artist's name,
//   3. any other image saved in the artist's database record.
function artistImageFile($artist) {

    $dir = __DIR__ . '/../' . ARTIST_IMAGE_DIR;

    $saved = basename(trim($artist['image'] ?? ''));

    if ($saved !== '' && strpos($saved, ARTIST_UPLOAD_PREFIX) === 0 && is_file($dir . $saved)) {

        return $saved;

    }

    $portraits = artistPortraitFiles();
    $name = trim($artist['artist_name'] ?? '');

    if (isset($portraits[$name]) && is_file($dir . $portraits[$name])) {

        return $portraits[$name];

    }

    if ($saved !== '' && is_file($dir . $saved)) {

        return $saved;

    }

    return "";

}

// Same as artistImageFile(), but returns a relative path for <img src>, or "".
function artistImagePath($artist) {

    $file = artistImageFile($artist);

    return $file === '' ? '' : ARTIST_IMAGE_DIR . rawurlencode($file);

}

// Validates and saves an uploaded artist image.
// Returns ["path" => "...", "error" => ""]; path is "" when nothing was uploaded.
function uploadArtistImage($file) {

    if (!isset($file) || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {

        return ["path" => "", "error" => ""];

    }

    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {

        return ["path" => "", "error" => "The image must be smaller than 5 MB."];

    }

    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {

        return ["path" => "", "error" => "Image upload failed."];

    }

    if ($file['size'] <= 0 || $file['size'] > 5000000) {

        return ["path" => "", "error" => "The image must be smaller than 5 MB."];

    }

    // Check the file name extension, the real file type and that it is a readable image.
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    $allowed = [
        "image/jpeg" => ["jpg", "jpeg"],
        "image/png" => ["png"]
    ];

    $type = mime_content_type($file['tmp_name']);

    if (
        !isset($allowed[$type]) ||
        !in_array($extension, $allowed[$type], true) ||
        @getimagesize($file['tmp_name']) === false
    ) {

        return ["path" => "", "error" => "Please upload a JPG, JPEG or PNG image."];

    }

    $saveExtension = $type === "image/png" ? "png" : "jpg";

    // Unique file name, e.g. images/artists/artist_6b24e0c1a2f3d9c41b7e.jpg
    $path = ARTIST_IMAGE_DIR . uniqid(ARTIST_UPLOAD_PREFIX) . bin2hex(random_bytes(4)) . "." . $saveExtension;

    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $path)) {

        return ["path" => "", "error" => "Failed to upload image."];

    }

    return ["path" => $path, "error" => ""];

}

// Deletes an image only if it was uploaded through the Admin dashboard
// (artist_*) and no other artist still uses it. The portraits that shipped
// with the project are never deleted.
function removeUploadedArtistImage($con, $path, $excludeArtistId = 0) {

    $file = basename(trim($path ?? ''));

    if ($file === '' || strpos($file, ARTIST_UPLOAD_PREFIX) !== 0) {

        return;

    }

    $fullPath = ARTIST_IMAGE_DIR . $file;

    $stmt = mysqli_prepare($con, "SELECT COUNT(*) FROM artists WHERE image = ? AND artist_id <> ?");
    mysqli_stmt_bind_param($stmt, "si", $fullPath, $excludeArtistId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    $diskPath = __DIR__ . '/../' . $fullPath;

    if ($count == 0 && is_file($diskPath)) {

        unlink($diskPath);

    }

}

// Simple per-session token so that add, edit and delete requests can only
// come from the admin's own forms.
function artistFormToken() {

    if (empty($_SESSION['artist_form_token'])) {

        $_SESSION['artist_form_token'] = bin2hex(random_bytes(32));

    }

    return $_SESSION['artist_form_token'];

}

function isValidArtistFormToken($token) {

    return is_string($token)
        && !empty($_SESSION['artist_form_token'])
        && hash_equals($_SESSION['artist_form_token'], $token);

}
