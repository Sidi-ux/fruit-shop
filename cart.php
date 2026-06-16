<?php
session_start();
include 'db.php';

// Handle updating the quantity (Req 3 - edit products temporarily)
if (isset($_POST['update'])) {
    $pid = $_POST['product_id'];
    $qty = $_POST['qty'];
    if ($qty <= 0) {
        unset($_SESSION['cart'][$pid]); // Remove item if 0
    } else {
        $_SESSION['cart'][$pid] = $qty; // Update quantity
    }
}
?>
<!DOCTYPE html>
<html>
<body>
    <h1>Your Cart</h1>
    <a href="index.php">Back to Shop</a>
    <hr>

    <table border="1">
        <tr><th>Name</th><th>Price</th><th>Quantity</th><th>Action</th></tr>
        <?php
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $pid => $qty) {
                $res = $db->query("SELECT * FROM products WHERE id=$pid");
                $p = $res->fetch_assoc();
                echo "<tr>
                    <td>{$p['name']}</td>
                    <td>\${$p['price']}</td>
                    <td>
                        <form method='POST'>
                            <input type='hidden' name='product_id' value='$pid'>
                            <input type='number' name='qty' value='$qty' style='width:50px;'>
                            <button type='submit' name='update'>Update</button>
                        </form>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Cart is empty</td></tr>";
        }
        ?>
    </table>
</body>
</html>