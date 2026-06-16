<?php
session_start();
include 'db.php';

// Security check: Kick out anyone who isn't an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Admins only!");
}

// 1. CREATE (Add Product)
if (isset($_POST['add'])) {
    $n = $_POST['name']; $c = $_POST['category']; $p = $_POST['price']; $q = $_POST['quantity'];
    $db->query("INSERT INTO products (name, category, price, quantity) VALUES ('$n', '$c', $p, $q)");
}

// 2. UPDATE (Edit Product)
if (isset($_POST['update'])) {
    $id = $_POST['id']; $n = $_POST['name']; $c = $_POST['category']; $p = $_POST['price']; $q = $_POST['quantity'];
    $db->query("UPDATE products SET name='$n', category='$c', price=$p, quantity=$q WHERE id=$id");
}

// 3. DELETE (Remove Product)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $db->query("DELETE FROM products WHERE id=$id");
    header("Location: admin.php");
}
?>
<!DOCTYPE html>
<html>
<body>
    <h1>Admin Panel</h1>
    <a href="index.php">Back to Shop</a>
    <hr>

    <h3>Add Product</h3>
    <form method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="category" placeholder="Category" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <button type="submit" name="add">Add</button>
    </form>

    <hr>

    <h3>Manage Products</h3>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Qty</th><th>Actions</th></tr>
        <?php
        $res = $db->query("SELECT * FROM products");
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                <form method='POST'>
                    <td>{$row['id']}<input type='hidden' name='id' value='{$row['id']}'></td>
                    <td><input type='text' name='name' value='{$row['name']}'></td>
                    <td><input type='text' name='category' value='{$row['category']}'></td>
                    <td><input type='number' step='0.01' name='price' value='{$row['price']}'></td>
                    <td><input type='number' name='quantity' value='{$row['quantity']}'></td>
                    <td>
                        <button type='submit' name='update'>Save</button>
                        <a href='admin.php?delete={$row['id']}'>Delete</a>
                    </td>
                </form>
            </tr>";
        }
        ?>
    </table>
</body>
</html>