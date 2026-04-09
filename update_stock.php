<?php
include "db.php";

$id = $_POST['id'];
$qty = $_POST['qty'];

// Increase stock
$conn->query("UPDATE products SET stock = stock + $qty WHERE id = $id");

echo "Stock updated successfully!";
?>