><?php
include 'auth.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task = trim($_POST['task']);

    if (!empty($task)) {
        $stmt = $db->prepare("INSERT INTO tasks (user_id, task, completed) VALUES (?, ?, 0)");
        $stmt->execute([$_SESSION['user_id'], $task]);
    }
}

header("Location: dashboard.php");
exit;