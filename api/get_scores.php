<?php
require_once '../config.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT name, reliability_score FROM users WHERE role = 'member' ORDER BY reliability_score DESC");
    echo json_encode($stmt->fetchAll());
} catch (PDOException $e) {
    echo json_encode([]);
}
?>