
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $delete = $pdo->prepare(
            'DELETE FROM Resources WHERE ResourceID = ?'
        );

        $delete->execute([$id]);

        if (!empty($resource['ResourceImage'])) {
            $imagePath = __DIR__ . '/uploads/' . basename($resource['ResourceImage']);

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        exit('Could not delete the resource. Please try again.');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource - StudySpace</title>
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
    <h2>Delete Resource</h2>

    <p>Are you sure you want to delete this resource?</p>

    <p>
        <strong><?= htmlspecialchars($resource['Title']) ?></strong>
    </p>

    <form method="POST">
        <button type="submit">Yes, Delete Resource</button>
        <a href="index.php">Cancel</a>
    </form>
</main>

</body>
</html>
