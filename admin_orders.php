<?php
include "db.php";

// get ALL orders (admin view)
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>