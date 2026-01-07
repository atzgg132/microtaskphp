<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (isset($data['user_id'])) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$data['user_id']]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            echo json_encode(['success' => true, 'redirect' => $user['role'] == 'manager' ? 'create_task.php' : 'dashboard.php']);
        } else {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'User not found']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'User ID required']);
    }
}
?>