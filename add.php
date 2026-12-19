
<?php
require_once __DIR__ . '/connect.php';

$title = '';
$resourceType = '';
$resourceURL = '';
$moduleID = '';
$error = '';

$modules = $pdo->query(
    'SELECT ModuleID, ModuleName FROM Modules ORDER BY ModuleName'
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $resourceType = trim($_POST['resourceType'] ?? '');
    $resourceURL = trim($_POST['resourceURL'] ?? '');
    $moduleID = trim($_POST['moduleID'] ?? '');

    if ($title === '' || $resourceType === '' || $resourceURL === '' || $moduleID === '') {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($resourceURL, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid resource URL.';
    } else {
        $imageName = null;

        if (isset($_FILES['resourceImage']) && $_FILES['resourceImage']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['resourceImage']['error'] !== UPLOAD_ERR_OK) {
                $error = 'There was a problem uploading the image.';
            } else {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                $fileType = mime_content_type($_FILES['resourceImage']['tmp_name']);

                if (!in_array($fileType, $allowedTypes, true)) {
                    $error = 'Only JPG, PNG and WEBP images are allowed.';
                } elseif ($_FILES['resourceImage']['size'] > 2 * 1024 * 1024) {
                    $error = 'The image must be smaller than 2 MB.';
                } else {
                    $extension = strtolower(pathinfo($_FILES['resourceImage']['name'], PATHINFO_EXTENSION));
                    $imageName = bin2hex(random_bytes(8)) . '.' . $extension;
                    $uploadPath = __DIR__ . '/uploads/' . $imageName;

                    if (!move_uploaded_file($_FILES['resourceImage']['tmp_name'], $uploadPath)) {
                        $error = 'Could not save the uploaded image.';
                    }
                }
            }
        }

        if ($error === '') {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO Resources (Title, ResourceType, ResourceURL, ModuleID, ResourceImage)
                     VALUES (:title, :type, :url, :module, :image)'
                );

                $stmt->execute([
                    ':title' => $title,
                    ':type' => $resourceType,
                    ':url' => $resourceURL,
                    ':module' => $moduleID,
                    ':image' => $imageName
                ]);

                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Could not add the resource. Please check your information.';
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
    <title>Add Resource - StudySpace</title>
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
    <h2>Add New Resource</h2>

    <?php if ($error !== ''): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label for="title">Resource Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
            required
        >

        <label for="resourceType">Resource Type</label>
        <select id="resourceType" name="resourceType" required>
            <option value="">Select type</option>
            <option value="PDF" <?= $resourceType === 'PDF' ? 'selected' : '' ?>>PDF</option>
            <option value="Video" <?= $resourceType === 'Video' ? 'selected' : '' ?>>Video</option>
            <option value="Article" <?= $resourceType === 'Article' ? 'selected' : '' ?>>Article</option>
            <option value="Website" <?= $resourceType === 'Website' ? 'selected' : '' ?>>Website</option>
        </select>

        <label for="resourceURL">Resource URL</label>
        <input
            type="url"
            id="resourceURL"
            name="resourceURL"
            value="<?= htmlspecialchars($resourceURL) ?>"
            required
        >

        <label for="moduleID">Module</label>
        <select id="moduleID" name="moduleID" required>
            <option value="">Select module</option>
            <?php foreach ($modules as $module): ?>
                <option
                    value="<?= (int)$module['ModuleID'] ?>"
                    <?= (string)$moduleID === (string)$module['ModuleID'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($module['ModuleName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="resourceImage">Resource Image (optional)</label>
        <input
            type="file"
            id="resourceImage"
            name="resourceImage"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <button type="submit">Add Resource</button>
    </form>

    <p><a href="index.php">Back to Resources</a></p>
</main>

</body>
</html>
