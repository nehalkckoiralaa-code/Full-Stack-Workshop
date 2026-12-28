<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$course = ['title' => '', 'description' => '', 'level' => 'Beginner', 'length_weeks' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = readCourseForm($errors);
    $image = uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (title, description, level, length_weeks, image, alt)
                 VALUES (:title, :description, :level, :length_weeks, :image, :alt)'
            );
            $stmt->execute($course + ['image' => $image ?? '', 'alt' => $course['title']]);
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            deleteUpload($image);
            error_log($ex->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$heading = 'Add course';
$button = 'Add course';
require __DIR__ . '/form.php';
