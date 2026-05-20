<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Verify task belongs to user
$stmt = $db->prepare("SELECT id FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
if (!$stmt->fetch()) {
    die("Task not found or access denied!");
}

// Delete the task
$stmt = $db->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);

header("Location: dashboard.php");
exit;