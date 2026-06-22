<?php
require 'cors.php';
require 'db.php';

if(isset($_GET['event_id'])) {
    $stmt = $pdo->prepare("SELECT u.id, u.name, u.email FROM users u
                           JOIN participations p ON u.id = p.user_id
                           WHERE p.event_id = ?");
    $stmt->execute([$_GET['event_id']]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} else {
    echo json_encode([]);
}
?>