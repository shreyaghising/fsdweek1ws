
<?php
require 'connect.php';

$name = '';
$price = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $imageName = null;

    if ($name === '' || strlen($name) > 100) {
        $error = 'Enter a name of up to 100 characters.';
    } elseif (!is_numeric($price) || $price < 0) {
        $error = 'Enter a valid price.';
    } else {
        if (isset($_FILES['productImage']) &&
            $_FILES['productImage']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['productImage']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Image upload failed.';
            } else {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $extension = strtolower(
                    pathinfo($_FILES['productImage']['name'], PATHINFO_EXTENSION)
                );

                if (!in_array($extension, $allowed)) {
                    $error = 'Only JPG, PNG and GIF images are allowed.';
                } else {
                    $imageName = bin2hex(random_bytes(8)) . '.' . $extension;
                    $destination = __DIR__ . '/uploads/' . $imageName;

                    if (!move_uploaded_file(
                        $_FILES['productImage']['tmp_name'],
                        $destination
                    )) {
                        $error = 'Could not save the uploaded image.';
                    }
                }
            }
        }

        if ($error === '') {
            $id = bin2hex(random_bytes(10));

            $stmt = $pdo->prepare(
                'INSERT INTO Products (productID, productName, price, productImage)
                 VALUES (?, ?, ?, ?)'
            );

            $stmt->execute([$id, $name, $price, $imageName]);

            header('Location: products.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add product</title>
</head>
<body>

<h1>Add product</h1>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

    <p>
        Name:
        <input type="text" name="name"
               value="<?= htmlspecialchars($name) ?>">
    </p>

    <p>
        Price:
        <input type="text" name="price"
               value="<?= htmlspecialchars($price) ?>">
    </p>

    <p>
        Product image:
        <input type="file" name="productImage" accept="image/*">
    </p>

    <button type="submit">Add product</button>

</form>

<p><a href="products.php">Back to products</a></p>

</body>
</html>
