
<?php
require 'connect.php';

$id = $_GET['id'] ?? '';

if ($id === '') {
    exit('Product ID is missing.');
}

$stmt = $pdo->prepare(
    'DELETE FROM Products WHERE productID = ?'
);

$stmt->execute([$id]);

header('Location: products.php');
exit;
?>
