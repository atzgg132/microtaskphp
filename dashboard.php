<?php require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Micro-Task System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand text-primary fw-bold" href="#">MicroTask</a>
            <div class="d-flex align-items-center">
                <span class="me-3">Hello, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <?php if ($_SESSION['role'] === 'manager'): ?>
                    <a href="create_task.php" class="btn btn-sm btn-primary me-2">Manager View</a>
                <?php endif; ?>
                <a href="index.php" class="btn btn-sm btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row g-4" id="taskBoard">
            <!-- Columns: Available, In Progress, Completed -->
            <div class="col-md-4">
                <h5 class="text-secondary border-bottom pb-2">Available Tasks</h5>
                <div id="available-tasks" class="task-column">
                    <!-- Loaded via JS -->
                </div>
            </div>
            <div class="col-md-4">
                <h5 class="text-primary border-bottom pb-2">My In Progress</h5>
                <div id="active-tasks" class="task-column">
                    <!-- Loaded via JS -->
                </div>
            </div>
            <div class="col-md-4">
                <h5 class="text-success border-bottom pb-2">My Completed / History</h5>
                <div id="completed-tasks" class="task-column">
                    <!-- Loaded via JS -->
                </div>
                <h5 class="text-danger border-bottom pb-2 mt-4">Expired / Missed</h5>
                <div id="expired-tasks" class="task-column">
                    <!-- Loaded via JS -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Task Details -->
    <div class="modal fade" id="taskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Task Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h4 id="modalTitle"></h4>
                    <p id="modalInfo"></p>
                    <div id="modalTimer" class="display-6 text-center my-3 timer"></div>
                    <div id="modalActions" class="d-grid gap-2"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        // Dashboard Logic
        const Dashboard = {
            init: async function () {
                this.loadTasks();
                setInterval(() => this.loadTasks(), 5000); // Poll every 5s
            },

            loadTasks: async function () {
                const res = await fetch('api/get_tasks.php');
                const data = await res.json();
                this.renderColumn('available-tasks', data.available, 'available');
                this.renderColumn('active-tasks', data.active, 'active');
                this.renderColumn('completed-tasks', data.completed, 'completed');
                this.renderColumn('expired-tasks', data.expired, 'expired');
                App.updateTimers(); // Trigger global timer update
            },

            renderColumn: function (id, tasks, type) {
                const container = document.getElementById(id);
                container.innerHTML = tasks.map(task => this.createCard(task, type)).join('');
            },

            createCard: function (task, type) {
                let badge = '';
                if (task.priority === 'high') badge = '<span class="badge bg-danger">High</span>';
                if (task.priority === 'medium') badge = '<span class="badge bg-warning text-dark">Medium</span>';
                if (task.priority === 'low') badge = '<span class="badge bg-success">Low</span>';

                let actionBtn = '';
                let timerHtml = '';

                if (type === 'available') {
                    actionBtn = `<button class="btn btn-sm btn-outline-primary w-100 mt-2" onclick="Dashboard.pickTask(${task.task_id})">Pick Task</button>`;
                } else if (type === 'active') {
                    if (task.started_at) {
                        timerHtml = `<div class="timer text-center my-2" data-expiry="${task.expiry_at}">Loading...</div>`;
                        actionBtn = `<button class="btn btn-sm btn-success w-100" onclick="Dashboard.completeTask(${task.assignment_id})">Mark Complete</button>`;
                    } else {
                        if (!task.started_at) {
                            actionBtn = `<button class="btn btn-sm btn-primary w-100" onclick="Dashboard.startTask(${task.assignment_id})">Start Task</button>`;
                        }
                    }
                }

                return `
                <div class="card task-card priority-${task.priority} mb-3">
                    <div class="card-body">
                        <h6 class="card-title d-flex justify-content-between">
                            ${task.title}
                            ${badge}
                        </h6>
                        <small class="text-muted">${task.estimated_minutes} min | Exp: ${new Date(task.expiry_at).toLocaleTimeString()}</small>
                        ${timerHtml}
                        ${actionBtn}
                    </div>
                </div>`;
            },

            pickTask: async function (taskId) {
                if (!confirm('Pick this task?')) return;
                await this.postAction({ action: 'pick', task_id: taskId });
                this.loadTasks();
            },

            startTask: async function (assignmentId) {
                await this.postAction({ action: 'start', assignment_id: assignmentId });
                this.loadTasks();
            },

            completeTask: async function (assignmentId) {
                const comment = prompt('Optional: Add a completion note or proof link:');
                if (comment === null) return; // Cancelled

                await this.postAction({
                    action: 'complete',
                    assignment_id: assignmentId,
                    completion_comment: comment
                });
                this.loadTasks();
            },

            postAction: async function (data) {
                const res = await fetch('api/task_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await res.json();
                if (!result.success) alert(result.message);
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            Dashboard.init();
        });
    </script>
</body>

</html>