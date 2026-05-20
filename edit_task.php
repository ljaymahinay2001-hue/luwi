<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-wrapper">
    <?php
    include 'auth.php';
    include 'db.php';

    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $db->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$task) {
        die("Task not found or access denied!");
    }

    $error = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $new_task = trim($_POST['task']);

        if (empty($new_task)) {
            $error = 'Task cannot be empty!';
        } else {
            $stmt = $db->prepare("UPDATE tasks SET task = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND user_id = ?");
            $stmt->execute([$new_task, $id, $user_id]);
            header("Location: dashboard.php");
            exit;
        }
    }
    ?>

    <div class="dashboard-container">
        <div class="add-task-section" style="max-width: 600px; margin-top: 40px;">
            <h2 style="color: var(--dark); margin-bottom: 20px;">✏️ Edit Task</h2>

            <?php if ($error): ?>
                <div class="alert alert-error show" style="margin-bottom: 20px;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="add-task-form">
                <input type="text" name="task" value="<?= htmlspecialchars($task['task']) ?>" 
                       placeholder="Update your task..." required style="margin-bottom: 15px; flex: 1;">
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="form-button" style="margin: 0; width: auto; flex: 1;">Update Task</button>
                    <a href="dashboard.php" style="padding: 12px 25px; background: #e0e0e0; color: var(--dark); border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; text-decoration: none; text-align: center; display: flex; align-items: center; justify-content: center;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>