<?php
require 'cors.php';
require 'db.php';

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : 0;

// On appelle une fonction SQL fc_places_restantes dans la requête
$sql = "SELECT e.*, 
        fc_places_restantes(e.id) as remaining_seats,
        (SELECT COUNT(*) FROM participations p WHERE p.event_id = e.id AND p.user_id = ?) as is_joined
        FROM events e ORDER BY date ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Erreur SQL: " . $e->getMessage()]);
}
?>