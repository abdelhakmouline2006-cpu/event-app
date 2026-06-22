<?php
require 'cors.php';
require 'db.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->role, $data->id) && $data->role === 'admin') {
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$data->id]);
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes ou non autorisé"]);
}
?>