<?php
include "db.php";

$user_id = $_GET['user_id'];

// ✅ JOIN products to get name + image
$sql = "SELECT o.id, o.total, o.date, p.name, p.image
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.user_id = $user_id
        ORDER BY o.id DESC";

$res = $conn->query($sql);

$data = [];

while($row = $res->fetch_assoc()){
  $data[] = $row;
}

echo json_encode($data);
?>