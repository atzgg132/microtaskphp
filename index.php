<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Micro-Task System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center py-4 bg-light">
    <main class="form-signin w-100 m-auto" style="max-width: 330px; padding: 15px;">
        <h1 class="h3 mb-3 fw-normal text-center">Please sign in</h1>
        <div class="list-group">
            <button type="button" class="list-group-item list-group-item-action" onclick="login(1)">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Alice Manager</h5>
                    <small>Manager</small>
                </div>
            </button>
            <button type="button" class="list-group-item list-group-item-action" onclick="login(2)">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Bob Member</h5>
                    <small>Member</small>
                </div>
            </button>
            <button type="button" class="list-group-item list-group-item-action" onclick="login(3)">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">Charlie Member</h5>
                    <small>Member</small>
                </div>
            </button>
        </div>
    </main>

    <script>
        async function login(userId) {
            try {
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ user_id: userId })
                });
                const result = await response.json();
                if (result.success) {
                    window.location.href = result.redirect;
                } else {
                    alert('Login failed');
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
    </script>
</body>

</html>