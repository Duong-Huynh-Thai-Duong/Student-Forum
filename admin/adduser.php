<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

if (isset($_POST['name'])) {
    try {
        $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        insertUser($pdo, $_POST['name'], $_POST['email'], $hashedPassword, $_POST['roleid']);
        header('location: users.php');
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
        include '../templates/admin_layout.html.php';
    }
} else {
    $title = 'Add a new user';
    
    $roles = allRoles($pdo);
    
    ob_start();
    include '../templates/adduser.html.php';
    $output = ob_get_clean();
    include '../templates/admin_layout.html.php';
}