<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// ✅ check if email already exists
$check = $conn->query("SELECT * FROM users WHERE email='$email'");

if($check->num_rows > 0){
  echo "exists";
  exit();
}

// ✅ insert new user
$sql = "INSERT INTO users (name,email,password,role) 
        VALUES ('$name','$email','$password','user')";

if($conn->query($sql)){
  echo "success";
}else{
  echo "error";
}
?>