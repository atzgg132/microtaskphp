<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';
$taskId = $data['task_id'] ?? 0;
$assignmentId = $data['assignment_id'] ?? 0;
$comment = $data['completion_comment'] ?? null;

try {
    if ($action === 'pick') {
        $check = $pdo->prepare("SELECT id FROM task_assignments WHERE task_id = ?");
        $check->execute([$taskId]);
        if ($check->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Task already taken']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO task_assignments (task_id, user_id, status) VALUES (?, ?, 'active')");
        $stmt->execute([$taskId, $_SESSION['user_id']]);
        echo json_encode(['success' => true]);

    } elseif ($action === 'start') {
        $stmt = $pdo->prepare("UPDATE task_assignments SET started_at = NOW() WHERE id = ? AND user_id = ?");
        $stmt->execute([$assignmentId, $_SESSION['user_id']]);
        echo json_encode(['success' => true]);

    } elseif ($action === 'complete') {
        $stmt = $pdo->prepare("UPDATE task_assignments SET completed_at = NOW(), status = 'completed', completion_comment = ? WHERE id = ? AND user_id = ? AND status != 'expired'");
        $stmt->execute([$comment, $assignmentId, $_SESSION['user_id']]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Task expired or already completed']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>