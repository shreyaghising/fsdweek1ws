
<?php
require 'connect.php';

// Search
$search = trim($_GET['search'] ?? '');

// Pagination
$limit = 5;
$page = max(1, (int)($_GET['page'] ?? 1));

// Count matching products
$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM Products
     WHERE productName LIKE :search'
);

$countStmt->execute([
    ':search' => '%' . $search . '%'
]);

$totalProducts = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($totalProducts / $limit));

$page = min($page, $totalPages);

$offset = ($page - 1) * $limit;

// Fetch products
$stmt = $pdo->prepare(
    'SELECT * FROM Products
     WHERE productName LIKE :search
     ORDER BY productID
     LIMIT :limit OFFSET :offset'
);

$stmt->bindValue(':search', '%' . $search . '%');
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Products</title>
</head>
<body>

    <h1>Products</h1>

    <p><a href="add.php">Add product</a></p>

    <!-- Search -->
    <form method="get">
        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="<?= htmlspecialchars($search) ?>">

        <button type="submit">Search</button>

        <a href="products.php">Clear</a>
    </form>

    <p>
        Total products found: <?= $totalProducts ?>
    </p>

    <!-- Products table -->
    <table border="1" cellpadding="8">

        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>

        <?php if ($products): ?>

            <?php foreach ($products as $row): ?>

                <tr>

                    <td>
                        <?php if (!empty($row['productImage'])): ?>

                            <img
                                src="uploads/<?= htmlspecialchars($row['productImage']) ?>"
                                width="80"
                                alt="Product image">

                        <?php else: ?>

                            No image

                        <?php endif; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['productName'] ?? '') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['price'] ?? '') ?>
                    </td>

                    <td>
                        <a href="edit.php?id=<?= urlencode($row['productID']) ?>">
                            Edit
                        </a>

                        |

                        <a
                            href="delete.php?id=<?= urlencode($row['productID']) ?>"
                            onclick="return confirm('Are you sure you want to delete this product?')">
                            Delete
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">No products found.</td>
            </tr>

        <?php endif; ?>

    </table>

    <!-- Pagination -->
    <p>

        <?php if ($page > 1): ?>

            <a href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">
                Previous
            </a>

        <?php endif; ?>

        Page <?= $page ?> of <?= $totalPages ?>

        <?php if ($page < $totalPages): ?>

            <a href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">
                Next
            </a>

        <?php endif; ?>

    </p>

</body>
</html>
