
<?php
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
        $imageName = $resource['ResourceImage'];

        if (isset($_FILES['resourceImage']) &&
            $_FILES['resourceImage']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['resourceImage']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Image upload failed.';
            } else {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                $fileType = mime_content_type($_FILES['resourceImage']['tmp_name']);

                if (!in_array($fileType, $allowedTypes, true)) {
                    $error = 'Only JPG, PNG and WEBP images are allowed.';
                } elseif ($_FILES['resourceImage']['size'] > 2 * 1024 * 1024) {
                    $error = 'Image must be smaller than 2 MB.';
                } else {
                    $extension = strtolower(pathinfo($_FILES['resourceImage']['name'], PATHINFO_EXTENSION));
                    $imageName = bin2hex(random_bytes(8)) . '.' . $extension;
                    $uploadPath = __DIR__ . '/uploads/' . $imageName;

                    if (!move_uploaded_file($_FILES['resourceImage']['tmp_name'], $uploadPath)) {
                        $error = 'Could not save the image.';
                    }
                }
            }
        }

        if ($error === '') {
            $update = $pdo->prepare(
                'UPDATE Resources
                 SET Title = ?, ResourceType = ?, ResourceURL = ?, ModuleID = ?, ResourceImage = ?
                 WHERE ResourceID = ?'
            );

            $update->execute([$title, $type, $url, $moduleID, $imageName, $id]);

            header('Location: index.php');
            exit;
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
               value="<?= htmlspecialchars($resource['Title']) ?>" required>

        <label for="resourceType">Resource Type</label>
        <select id="resourceType" name="resourceType" required>
            <?php foreach (['PDF', 'Video', 'Article', 'Website'] as $type): ?>
                <option value="<?= $type ?>"
                    <?= $resource['ResourceType'] === $type ? 'selected' : '' ?>>
                    <?= $type ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="resourceURL">Resource URL</label>
        <input type="url" id="resourceURL" name="resourceURL"
               value="<?= htmlspecialchars($resource['ResourceURL']) ?>" required>

        <label for="moduleID">Module</label>
        <select id="moduleID" name="moduleID" required>
            <?php foreach ($modules as $module): ?>
                <option value="<?= (int)$module['ModuleID'] ?>"
                    <?= (int)$resource['ModuleID'] === (int)$module['ModuleID'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($module['ModuleName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="resourceImage">Change Resource Image (optional)</label>
        <input type="file" id="resourceImage" name="resourceImage"
               accept=".jpg,.jpeg,.png,.webp">

        <button type="submit">Update Resource</button>
    </form>

    <p><a href="index.php">Back to Resources</a></p>
</main>

</body>
</html>
