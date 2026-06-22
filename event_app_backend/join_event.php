<?php
require 'cors.php';
require 'db.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->user_id, $data->event_id)) {
    try {
        // APPEL DE LA PROCÉDURE STOCKÉE (Exigence Prof)
        $stmt = $pdo->prepare("CALL sp_inscription(?, ?)");
        $stmt->execute([$data->user_id, $data->event_id]);
        echo json_encode(["success" => true]);
    } catch(Exception $e) {
        // Le Trigger ou la Procédure renverra une erreur si complet
        echo json_encode(["success" => false, "message" => "Erreur ou Événement complet."]);
    }
}
?>