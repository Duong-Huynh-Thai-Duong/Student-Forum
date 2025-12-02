<?php
session_start();

try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    $title = 'Sign Up';

    if (isset($_POST['name'])) {
        if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['password'])) {
            $error = 'Please fill in all fields';
        } else {

            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            
            $studentRoleId = 1; // Assuming 1 is the ID for 'Student' role

            insertUser($pdo, $_POST['name'], $_POST['email'], $password, $studentRoleId);

            $newUser = findUserByEmail($pdo, $_POST['email']);

            $_SESSION['userid'] = $newUser['id'];
            $_SESSION['name'] = $newUser['name'];
            $_SESSION['roleid'] = $newUser['roleid'];
            
            header('location: index.php');
        }
    }
    
    ob_start();
    include 'templates/signup.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';