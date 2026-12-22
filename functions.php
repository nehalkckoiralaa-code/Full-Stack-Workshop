<?php

const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

function e($value) {
    return htmlspecialchars((string) $value);
}

function formatDuration($weeks) {
    return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

function imageUrl($name) {
    $folder = is_file(__DIR__ . '/uploads/' . $name) ? 'uploads/' : 'Img%20and%20vid/';
    return $folder . rawurlencode($name);
}

function deleteUpload($name) {
    $path = __DIR__ . '/uploads/' . basename((string) $name);
    if (is_file($path)) {
        unlink($path);
    }
}

function readCourseForm(&$errors) {
    $course = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'level' => $_POST['level'] ?? '',
        'length_weeks' => trim($_POST['length_weeks'] ?? ''),
    ];

    if ($course['title'] === '' || mb_strlen($course['title']) > 100) {
        $errors[] = 'Title is required (maximum 100 characters).';
    }
    if ($course['description'] === '' || mb_strlen($course['description']) > 255) {
        $errors[] = 'Description is required (maximum 255 characters).';
    }
    if (!in_array($course['level'], LEVELS, true)) {
        $errors[] = 'Choose a level.';
    }
    $range = ['options' => ['min_range' => 1, 'max_range' => 52]];
    if (filter_var($course['length_weeks'], FILTER_VALIDATE_INT, $range) === false) {
        $errors[] = 'Length must be a whole number from 1 to 52.';
    }

    return $course;
}

function uploadImage(&$errors) {
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $file = $_FILES['file'] ?? null;

    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }
    if ($errors) {
        return null;
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $name;
}
