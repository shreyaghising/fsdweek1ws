
<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid resource ID.');
}

$stmt = $pdo->prepare('SELECT * FROM Resources WHERE ResourceID = ?');
$stmt->execute([$id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Resource not found.');
}

$modules = $pdo->query(
    'SELECT ModuleID, ModuleName FROM Modules ORDER BY ModuleName'
)->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $type = trim($_POST['resourceType'] ?? '');
    $url = trim($_POST['resourceURL'] ?? '');
    $moduleID = filter_input(INPUT_POST, 'moduleID', FILTER_VALIDATE_INT);

    if ($title === '' || $type === '' || $url === '' || !$moduleID) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($url, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid URL.';
    } else {
        $maxSize = 2 * 1024 * 1024;

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $imageName = null;
        $imagePath = null;
        $mime = null;
        $oldImage = $resource['ResourceImage'];

        $file = $_FILES['resourceImage'] ?? null;

        if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = 'The upload failed. Please try again.';
            } elseif ($file['size'] > $maxSize) {
                $error = 'File is too large. Maximum size is 2 MB.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                if (!isset($allowed[$mime])) {
                    $error = 'Only JPG, PNG or WEBP images are allowed.';
                    $mime = null;
                }
            }
        }

        if ($error === '' && $mime !== null) {
            $imageName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            $imagePath = __DIR__ . '/uploads/' . $imageName;

            if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                $error = 'The image could not be saved.';
                $imageName = null;
                $imagePath = null;
            }
        }

        if ($error === '') {
            try {
                $update = $pdo->prepare(
                    'UPDATE Resources
                     SET Title = :title,
                         ResourceType = :type,
                         ResourceURL = :url,
                         ModuleID = :module,
                         ResourceImage = COALESCE(:image, ResourceImage)
                     WHERE ResourceID = :id'
                );

                $update->execute([
                    ':title' => $title,
                    ':type' => $type,
                    ':url' => $url,
                    ':module' => $moduleID,
                    ':image' => $imageName,
                    ':id' => $id
                ]);

                if ($imagePath !== null && $oldImage !== null) {
                    $oldImagePath = __DIR__ . '/uploads/' . basename($oldImage);

                    if (is_file($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                header('Location: index.php');
                exit;

            } catch (PDOException $e) {
                if ($imagePath !== null && is_file($imagePath)) {
                    unlink($imagePath);
                }

                error_log($e->getMessage());
                $error = 'Could not update the resource. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource - StudySpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>StudySpace</h1>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<main>
    <h2>Edit Resource</h2>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label for="title">Resource Title</label>
        <input type="text" id="title" name="title"
               value="<?= htmlspecialchars($_POST['title'] ?? $resource['Title']) ?>" required>

        <label for="resourceType">Resource Type</label>
        <select id="resourceType" name="resourceType" required>
            <?php foreach (['PDF', 'Video', 'Article', 'Website'] as $type): ?>
                <option value="<?= htmlspecialchars($type) ?>"
                    <?= ($_POST['resourceType'] ?? $resource['ResourceType']) === $type ? 'selected' : '' ?>>
                    <?= htmlspecialchars($type) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="resourceURL">Resource URL</label>
        <input type="url" id="resourceURL" name="resourceURL"
               value="<?= htmlspecialchars($_POST['resourceURL'] ?? $resource['ResourceURL']) ?>" required>

        <label for="moduleID">Module</label>
        <select id="moduleID" name="moduleID" required>
            <?php foreach ($modules as $module): ?>
                <option value="<?= (int)$module['ModuleID'] ?>"
                    <?= (int)($_POST['moduleID'] ?? $resource['ModuleID']) === (int)$module['ModuleID'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($module['ModuleName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="resourceImage">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="resourceImage" name="resourceImage"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Update Resource</button>
    </form>

    <p><a href="index.php">Back to Resources</a></p>
</main>

</body>
</html>
