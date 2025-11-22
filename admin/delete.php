<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    header("Location: ../login.php");
    exit;
}
require_once '../config.php'; // Uses $pdo

$id = $_GET['id'] ?? null;
$type = $_GET['type'] ?? null;

if (!$id || !$type) {
    header("Location: dashboard.php");
    exit;
}

$table = "";
$redirect_url = "";

if ($type == 'service') {
    $table = 'services';
    $redirect_url = 'manage_services.php';
} elseif ($type == 'project') {
    $table = 'projects';
    $redirect_url = 'manage_projects.php';
} else {
    header("Location: dashboard.php");
    exit;
}

try {
    $sql = "DELETE FROM $table WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
} catch (PDOException $e) {
    // You could set a session error message here
    // For now, we just stop it from crashing
}

$pdo = null; // Close connection
header("Location: $redirect_url");
exit;
?>