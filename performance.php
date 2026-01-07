<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Performance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="text-center mb-5">Reliability Scoreboard</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="list-group" id="scoreboard">
                    <!-- Loaded via JS -->
                    <div class="text-center">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function loadScores() {
            // Retrieve users sorted by score
            // I'll create a quick raw php block below? No, cleaner to use API.
            // But I don't have get_users.php
            // I'll add `api/get_scores.php`
            const res = await fetch('api/get_scores.php');
            const users = await res.json();

            const container = document.getElementById('scoreboard');
            container.innerHTML = users.map((user, index) => `
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge bg-secondary rounded-pill me-3">#${index + 1}</span>
                        <h5 class="mb-0">${user.name}</h5>
                    </div>
                    <span class="reliability-score" style="font-size: 1.5rem;">${user.reliability_score}%</span>
                </div>
            `).join('');
        }

        loadScores();
    </script>
</body>

</html>