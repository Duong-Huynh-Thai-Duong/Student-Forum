<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header('location: login.php');
    exit();
}
try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    $title = 'Contact Support';

    if (isset($_POST['message'])) {
        
        $userid = $_SESSION['userid'];

        insertMessage($pdo, $userid, $_POST['subject'], $_POST['message']);

        $response = "Message saved to database! (Assigned to User ID: $userid)";
    }

    ob_start();
    include 'templates/contact.html.php';
    $output = ob_get_clean();

} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';