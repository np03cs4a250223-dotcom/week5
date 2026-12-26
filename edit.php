
<?php
require __DIR__ . '/connect.php';
require 'auth_check.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, title, description, category, image
     FROM courses WHERE id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$title = $record['title'];
$description = $record['description'];
$category = $record['category'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');

    if ($title === '' || strlen($title) > 255) {
        $errors[] = 'Title is required (maximum 255 characters).';
    }

    if (strlen($description) > 65535) {
        $errors[] = 'Description is too long.';
    }

    if (strlen($category) > 100) {
        $errors[] = 'Category must be within 100 characters.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET title = :title,
                     description = :description,
                     category = :category,
                     image = COALESCE(:image, image)
                 WHERE id = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'category' => $category,
                'image' => $imageFile,
                'id' => $id
            ]);

            if ($imageFile !== null && !empty($record['image'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['image']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
    <link rel="stylesheet" href="Workshop1.css">
</head>
<body>

<h2>Edit Course</h2>

<?php if ($errors): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" novalidate>
    <label>Title</label>
    <input name="title" value="<?= htmlspecialchars($title) ?>">

    <label>Description</label>
    <input name="description" value="<?= htmlspecialchars($description) ?>">

    <label>Category</label>
    <input name="category" value="<?= htmlspecialchars($category) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <button type="submit">Save changes</button>
</form>

<a href="index.php">Cancel</a>

</body>
</html>
