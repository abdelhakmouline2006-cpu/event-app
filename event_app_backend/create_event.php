<?php
require 'cors.php';
require 'db.php';

$data = json_decode(file_get_contents("php://input"));

// On vérifie que TOUTES les données sont là, y compris 'capacity'
if(isset($data->role, $data->title, $data->date, $data->capacity) && $data->role === 'admin') {
    try {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, date, capacity, status) VALUES (?, ?, ?, ?, 'ouvert')");
        $stmt->execute([
            $data->title, 
            $data->description, 
            $data->date, 
            $data->capacity
        ]);
        echo json_encode(["success" => true, "message" => "Événement créé"]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => "Erreur SQL: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes ou non autorisé"]);
}
?>