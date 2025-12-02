<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

if (isset($_POST['name'])) {
    try {
        updateUser($pdo, $_POST['id'], $_POST['name'], $_POST['email'], $_POST['roleid']);
        header('location: users.php');
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
        include '../templates/admin_layout.html.php';
    }
} else {
    try {
        $user = getUser($pdo, $_GET['id']);
        $roles = allRoles($pdo); 
        
        $title = 'Edit user';
        ob_start();
        include '../templates/edituser.html.php';
        $output = ob_get_clean();
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
    include '../templates/admin_layout.html.php';
}