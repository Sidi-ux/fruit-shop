<?php
session_start(); // Start session to track user & cart
include 'db.php'; // Connect to database

// 1. HANDLE LOGIN (Req 2)
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];
    
    // Direct query - very easy to explain for a defense
    $result = $db->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['username']; // Save to session
        $_SESSION['role'] = $user['role'];         // Save role (admin/customer)
        $_SESSION['cart'] = array();               // Create empty cart
    } else {
        echo "<script>alert('Wrong login!');</script>";
    }
}

// 2. HANDLE LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
}

// 3. HANDLE ADD TO CART
if (isset($_POST['add_to_cart'])) {
    $pid = $_POST['product_id'];
    // Add item or increase quantity in the session cart array
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]++;
    } else {
        $_SESSION['cart'][$pid] = 1;
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h1>Fruit Shop</h1>

    <nav>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION['username'])): ?>
            | <a href="cart.php">Cart</a> <?php if ($_SESSION['role'] == 'admin'): ?>
                | <a href="admin.php">Admin Panel</a>
            <?php endif; ?>
            | <a href="index.php?logout=1">Logout</a>
        <?php endif; ?>
    </nav>
    <hr>

    <?php if (!isset($_SESSION['username'])): ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    <?php else: ?>
        <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <?php endif; ?>

    <hr>

    <h3>Products</h3>
    <table border="1">
        <tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr>
        <?php
        $res = $db->query("SELECT * FROM products");
        while ($row = $res->fetch_assoc()) {
            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['category']}</td>
                <td>\${$row['price']}</td>
                <td>{$row['quantity']}</td>
                <td>";
            if (isset($_SESSION['username'])) {
                echo "<form method='POST'>
                        <input type='hidden' name='product_id' value='{$row['id']}'>
                        <button type='submit' name='add_to_cart'>Add to Cart</button>
                      </form>";
            } else {
                echo "Log in to buy";
            }
            echo "</td></tr>";
        }
        ?>
    </table>
</body>
</html>