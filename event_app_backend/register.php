<?php
require 'cors.php';
require 'db.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->name, $data->email, $data->password)) {
    $password = password_hash($data->password, PASSWORD_DEFAULT);
    $role = 'user'; // Default role
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data->name, $data->email, $password, $role]);
        echo json_encode(["success" => true, "message" => "User registered successfully"]);
    } catch(Exception $e) {
        echo json_encode(["success" => false, "message" => "Email already exists"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid input"]);
}
?>