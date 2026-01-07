<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    http_response_code(403);
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT ta.id as assignment_id, t.title, u.name as completer_name, uc.name as creator_name, ta.completed_at, ta.completion_comment
        FROM task_assignments ta
        JOIN tasks t ON ta.task_id = t.task_id
        JOIN users u ON ta.user_id = u.user_id
        JOIN users uc ON t.created_by = uc.user_id
        LEFT JOIN task_reviews tr ON ta.id = tr.assignment_id
        WHERE ta.status = 'completed' AND tr.review_id IS NULL
    ");
    $stmt->execute();
    echo json_encode($stmt->fetchAll());
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>