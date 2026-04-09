<?php
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email=? AND password=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => "success",
        "user_id" => $row['id'],
        "role" => $row['role'],
        "name" => $row['name']   // 🔥 THIS IS THE FIX
    ]);
} else {
    echo json_encode(["status" => "fail"]);
}
?>