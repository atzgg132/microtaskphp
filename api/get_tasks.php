<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $now = date('Y-m-d H:i:s');

    // 1. Identify tasks that are about to expire (Active + Time passed)
    // We need to penalize the users BEFORE we mark them expired so we know who to penalize.

    $stmtFindExpired = $pdo->prepare("
        SELECT ta.user_id, ta.id 
        FROM task_assignments ta
        JOIN tasks t ON ta.task_id = t.task_id
        WHERE ta.status = 'active' AND t.expiry_at < ?
    ");
    $stmtFindExpired->execute([$now]);
    $expiredAssignments = $stmtFindExpired->fetchAll();

    if (count($expiredAssignments) > 0) {
        $pdo->beginTransaction();

        $updateScoreStmt = $pdo->prepare("UPDATE users SET reliability_score = reliability_score - 5 WHERE user_id = ?");
        $expireTaskStmt = $pdo->prepare("UPDATE task_assignments SET status = 'expired' WHERE id = ?");

        foreach ($expiredAssignments as $assignment) {
            $updateScoreStmt->execute([$assignment['user_id']]);
            $expireTaskStmt->execute([$assignment['id']]);
        }

        $pdo->commit();
    }

    // Fetch Available Tasks
    $stmtAvailable = $pdo->prepare("
        SELECT t.*, u.name as creator_name 
        FROM tasks t
        JOIN users u ON t.created_by = u.user_id
        WHERE t.expiry_at > ? 
        AND t.task_id NOT IN (SELECT task_id FROM task_assignments WHERE status != 'rejected')
        ORDER BY t.priority DESC, t.created_at DESC
    ");
    $stmtAvailable->execute([$now]);
    $availableTasks = $stmtAvailable->fetchAll();

    // Fetch My Active/In-Progress Tasks
    $stmtMyActive = $pdo->prepare("
        SELECT t.*, ta.id as assignment_id, ta.started_at, ta.status
        FROM tasks t
        JOIN task_assignments ta ON t.task_id = ta.task_id
        WHERE ta.user_id = ? AND ta.status = 'active'
    ");
    $stmtMyActive->execute([$_SESSION['user_id']]);
    $myActiveTasks = $stmtMyActive->fetchAll();

    // Fetch Completed Tasks
    $stmtCompleted = $pdo->prepare("
        SELECT t.*, ta.id as assignment_id, ta.completed_at, ta.status
        FROM tasks t
        JOIN task_assignments ta ON t.task_id = ta.task_id
        WHERE ta.status = 'completed' AND (ta.user_id = ? OR ? = 'manager')
        LIMIT 10
    ");
    $stmtCompleted->execute([$_SESSION['user_id'], $_SESSION['role']]);
    $completedTasks = $stmtCompleted->fetchAll();

    // Fetch Expired Tasks
    $stmtExpired = $pdo->prepare("
        SELECT t.*, ta.status
        FROM tasks t
        LEFT JOIN task_assignments ta ON t.task_id = ta.task_id
        WHERE (ta.status = 'expired') OR (t.expiry_at < ? AND ta.id IS NULL)
        LIMIT 10
    ");
    $stmtExpired->execute([$now]);
    $expiredTasks = $stmtExpired->fetchAll();


    echo json_encode([
        'available' => $availableTasks,
        'active' => $myActiveTasks,
        'completed' => $completedTasks,
        'expired' => $expiredTasks,
        'server_time' => $now
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>