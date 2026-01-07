<?php require_once 'config.php'; 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Tasks - Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Manager Review</a>
            <div class="d-flex">
                <a href="create_task.php" class="btn btn-outline-light me-2">Create Task</a>
                <a href="dashboard.php" class="btn btn-outline-light me-2">Board</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <h3 class="mb-4">Tasks Awaiting Review</h3>
        <div id="review-list">
             <div class="text-center">Loading...</div>
        </div>
    </div>

    <script>
        async function loadReviews() {
            const res = await fetch('api/get_reviews.php');
            const tasks = await res.json();
            
            const container = document.getElementById('review-list');
            if(tasks.length === 0) {
                container.innerHTML = '<div class="alert alert-info">No tasks pending review.</div>';
                return;
            }

            container.innerHTML = tasks.map(task => `
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5>${task.title}</h5>
                            <span class="badge bg-secondary">${task.creator_name}</span>
                        </div>
                        <p>Completed by: <strong>${task.completer_name}</strong> at ${task.completed_at}</p>
                        ${task.completion_comment ? `<div class="alert alert-light border"><strong>Note/Proof:</strong> ${task.completion_comment}</div>` : ''}
                        <div class="btn-group">
                            <button class="btn btn-success" onclick="submitReview(${task.assignment_id}, 'accepted')">Accept (+10)</button>
                            <button class="btn btn-danger" onclick="submitReview(${task.assignment_id}, 'rejected')">Reject (-10)</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        async function submitReview(assignmentId, decision) {
            if(!confirm(`Confirm ${decision}?`)) return;
            const res = await fetch('api/review_task.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ assignment_id: assignmentId, decision: decision })
            });
            const result = await res.json();
            if(result.success) {
                loadReviews();
            } else {
                alert('Error: ' + result.message);
            }
        }

        loadReviews();
    </script>
</body>
</html>