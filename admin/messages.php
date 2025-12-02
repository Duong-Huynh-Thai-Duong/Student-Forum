<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header('location: ../login.php');
    exit();
}
if ($_SESSION['roleid'] == 1) {
    header('location: ../index.php');
    exit();
}
try {
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    $messages = allMessages($pdo);
    $title = 'Support Inbox';

    ob_start();
    include '../templates/messages.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';