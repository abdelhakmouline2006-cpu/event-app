<?php
require 'cors.php';
require 'db.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->user_id, $data->event_id)) {
    $stmt = $pdo->prepare("DELETE FROM participations WHERE user_id = ? AND event_id = ?");
    $stmt->execute([$data->user_id, $data->event_id]);
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes"]);
}
?>