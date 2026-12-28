<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT title, image FROM courses WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE id = :id');
        $del->execute(['id' => $id]);
        deleteUpload($record['image']);
        header('Location: index.php');
        exit;
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css">
  <title>Delete course</title>
</head>
<body>
  <main class="form-page">
    <p><a href="index.php">Home</a> | <a href="logout.php">Logout</a></p>
    <?php if ($error): ?>
      <p class="error"><?= e($error) ?></p>
    <?php endif; ?>
    <p>Are you sure you want to delete <strong><?= e($record['title']) ?></strong>?</p>
    <form method="post">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>
</body>
</html>
