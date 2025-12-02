<?php
session_start(); // 1. Start the "Memory"

if (isset($_POST['submit'])) {
    try {
        include 'includes/DatabaseConnection.php';
        include 'includes/DatabaseFunctions.php';

        $user = findUserByEmail($pdo, $_POST['email']);

        if ($user && password_verify($_POST['password'], $user['password'])) {
            
            $_SESSION['userid'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['roleid'] = $user['roleid'];

            if ($user['roleid'] == 2) {
                header('location: admin/questions.php');
            } else {
                header('location: index.php');
            }
            exit();

        } else {
            $error = 'Invalid email or password.';
        }
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

$title = 'Log In';
ob_start();
include 'templates/login.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';