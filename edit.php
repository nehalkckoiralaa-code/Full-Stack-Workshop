<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT title, description, level, length_weeks, image FROM courses WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$errors = [];
$course = $record;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = readCourseForm($errors);
    $image = uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET title = :title, description = :description, level = :level,
                     length_weeks = :length_weeks, image = COALESCE(:image, image), alt = :alt
                 WHERE id = :id'
            );
            $stmt->execute($course + ['image' => $image, 'alt' => $course['title'], 'id' => $id]);
            if ($image !== null) {
                deleteUpload($record['image']);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            deleteUpload($image);
            error_log($ex->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$heading = 'Edit course';
$button = 'Save changes';
require __DIR__ . '/form.php';
