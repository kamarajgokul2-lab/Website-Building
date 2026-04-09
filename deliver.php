<?php
include "db.php";

$id=$_POST['id'];

$conn->query("UPDATE orders SET status='delivered' WHERE id=$id");

echo "done";
?>