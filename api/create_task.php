<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['title']) || empty($data['estimated_minutes']) || empty($data['priority'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }

    $title = $data['title'];
    $minutes = (int) $data['estimated_minutes'];
    $priority = $data['priority'];

    // Calculate expiry time (e.g., created_at + minutes + some buffer? Or explicit expiry?)
    // Requirement says: "Expiry time" is an input.
    // Let's assume input is handling it, or we calculate it.
    // Let's expect 'expiry_minutes' or actual datetime.
    // "Estimated time (10, 15, 30 minutes)" -> this is for doing it.
    // "Expiry time" -> when the task disappears.
    // Let's assume the manager sets an expiry datetime or duration from now.
    // For simplicity, let's say "Expires in X hours"

    $expiryOffset = isset($data['expiry_minutes']) ? (int) $data['expiry_minutes'] : 60; // default 1 hour
    $expiryAt = date('Y-m-d H:i:s', strtotime("+$expiryOffset minutes"));

    try {
        $stmt = $pdo->prepare("INSERT INTO tasks (title, estimated_minutes, priority, expiry_at, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $minutes, $priority, $expiryAt, $_SESSION['user_id']]);

        echo json_encode(['success' => true, 'message' => 'Task created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>