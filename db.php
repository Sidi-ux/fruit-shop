<?php
// db.php - Simple connection using mysqli
$db = new mysqli("localhost", "root", "", "fruit_shop");

// If connection fails, stop the script
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
?>