<?php
require_once 'session.php';
require_once 'db.php';
requireLogin();

$message = '';
$messageClass = '';
$title = '';
$author = '';
$year = '';

function getUploadPath()
{
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    return $uploadDir;
}

function handleCoverUpload()
{
    if (empty($_FILES['cover']['name']) || $_FILES['cover']['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = mime_content_type($_FILES['cover']['tmp_name']);
    if (!in_array($fileType, $allowedTypes, true)) {
        return false;
    }

    $fileName = time() . '_' . basename($_FILES['cover']['name']);
    $uploadPath = getUploadPath();
    $destination = $uploadPath . '/' . $fileName;

    if (move_uploaded_file($_FILES['cover']['tmp_name'], $destination)) {
        return 'uploads/' . $fileName;
    }

    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $coverPath = handleCoverUpload();

    if ($title === '' || $author === '') {
        $message = 'Title and Author are required.';
        $messageClass = 'error';
    } elseif ($coverPath === false) {
        $message = 'The uploaded cover image must be a JPG, PNG, or GIF file.';
        $messageClass = 'error';
    } else {
        if ($year === '') {
            $year = null;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO books (title, author, year, cover_path) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $author, $year, $coverPath]);
            $message = 'Book added successfully!';
            $messageClass = 'success';
            $title = '';
            $author = '';
            $year = '';
        } catch (PDOException $e) {
            $message = 'Unable to save the book. Please try again.';
            $messageClass = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Add Book</h2>

    <?php if ($message): ?>
        <div class="alert <?= htmlspecialchars($messageClass) ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form action="add.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required>
        </div>

        <div class="form-group">
            <label for="author">Author *</label>
            <input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>" required>
        </div>

        <div class="form-group">
            <label for="year">Publication Year</label>
            <input type="number" id="year" name="year" value="<?= htmlspecialchars($year) ?>" min="1000" max="<?= date('Y') + 1 ?>">
        </div>

        <div class="form-group">
            <label for="cover">Cover Image</label>
            <input type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/gif">
        </div>

        <button type="submit" name="add">Add Book</button>
    </form>

    <p><a href="dashboard.php">← Back to Dashboard</a></p>
</div>

</body>
</html>