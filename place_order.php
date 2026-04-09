<?php
include "db.php";

// get POST form data
$user_id = $_POST['user_id'];
$cart = json_decode($_POST['cart'], true);

foreach($cart as $item){

  $product_id = $item['id'];
  $qty = $item['qty'];

  // get product
  $p = $conn->query("SELECT * FROM products WHERE id=$product_id")->fetch_assoc();

  if(!$p || $p['stock'] <= 0){
    continue;
  }

  // reduce stock
  $conn->query("UPDATE products SET stock = stock - $qty WHERE id=$product_id");

  // insert order (store total price)
  $total = $p['price'] * $qty;

  $conn->query("INSERT INTO orders (user_id, product_id, total)
  VALUES ($user_id, $product_id, $total)");
}

echo "success";
?>