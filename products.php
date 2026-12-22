<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$message = $_SESSION['product_added'] ?? '';
unset($_SESSION['product_added']);

$result = $conn->query("SELECT * FROM products");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Products</title>
</head>
<body>
    <div class="form-box products-box">
        <h2>Products</h2>
        <div class="top-bar">
            <span>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></span>
            <a class="logout-btn" href="logout.php">Logout</a>
        </div>
        <p><?= $message ?></p>
        <table cellpadding="10">
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>

            <?php while ($product = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= $product['price'] ?></td>
                    <td><?= $product['quantity'] ?></td>
                    <td>
                        <div class="actions">
                            <a href="edit_product.php?id=<?= $product['id'] ?>">Edit</a>
                            <form action="delete_product.php" method="post" onsubmit="return confirm('Are you sure?')">
                                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                <button type="submit" name="delete">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <p><a class="add-btn" href="add_product.php">Add Product</a></p>
    </div>
</body>
</html>