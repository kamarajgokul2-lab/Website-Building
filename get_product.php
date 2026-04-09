<?php
include "db.php";

$id=$_GET['id'];

$res=$conn->query("SELECT * FROM products WHERE id=$id");

echo json_encode($res->fetch_assoc());
?>