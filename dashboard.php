<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-wrapper">
    <script>
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
        history.go(1);
    };
    </script>

    <?php
    include 'auth.php';
    include 'db.php';

    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'] ?? 'User';

    // Handle task completion toggle
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
        if ($_POST['action'] == 'toggle_complete') {
            $task_id = $_POST['task_id'];
            $stmt = $db->prepare("UPDATE tasks SET completed = NOT completed WHERE id = ? AND user_id = ?");
            $stmt->execute([$task_id, $user_id]);
            exit;
        }
    }

    // Fetch all tasks
    $stmt = $db->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY completed ASC, created_at DESC");
    $stmt->execute([$user_id]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate statistics
    $total_tasks = count($tasks);
    $completed_tasks = count(array_filter($tasks, fn($t) => $t['completed'] == 1));
    ?>

    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="dashboard-title">
                <h1>Task Dashboard</h1>
                <p>Manage and organize your tasks efficiently</p>
            </div>
            <div class="dashboard-user-info">
                <p>Welcome, <strong><?= htmlspecialchars($username) ?></strong></p>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $total_tasks ?></div>
                <div class="stat-label">Total Tasks</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $completed_tasks ?></div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_tasks - $completed_tasks ?></div>
                <div class="stat-label">Pending</div>
            </div>
        </div>

        <!-- Add Task Section -->
        <div class="add-task-section">
            <form action="add_task.php" method="POST" class="add-task-form">
                <input type="text" name="task" placeholder="Add a new task..." required>
                <button type="submit">+ Add Task</button>
            </form>
        </div>

        <!-- Tasks Section -->
        <div class="tasks-section">
            <h2>📋 Your Tasks</h2>
            
            <?php if (empty($tasks)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <p>No tasks yet. Create one to get started!</p>
                </div>
            <?php else: ?>
                <ul class="tasks-list">
                    <?php foreach ($tasks as $task): ?>
                        <li class="task-item <?= $task['completed'] ? 'completed' : '' ?>">
                            <div class="task-content">
                                <input type="checkbox" class="task-checkbox" 
                                       <?= $task['completed'] ? 'checked' : '' ?>
                                       onchange="toggleTask(<?= $task['id'] ?>)">
                                <span class="task-text"><?= htmlspecialchars($task['task']) ?></span>
                            </div>
                            <div class="task-actions">
                                <a href="edit_task.php?id=<?= $task['id'] ?>" class="task-btn task-btn-edit">✏️ Edit</a>
                                <a href="delete_task.php?id=<?= $task['id'] ?>" class="task-btn task-btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this task?')">🗑️ Delete</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function toggleTask(taskId) {
        const formData = new FormData();
        formData.append('action', 'toggle_complete');
        formData.append('task_id', taskId);

        fetch(window.location.href, {
            method: 'POST',
            body: formData
        }).then(() => {
            location.reload();
        }).catch(error => console.error('Error:', error));
    }
    </script>
</body>
</html>