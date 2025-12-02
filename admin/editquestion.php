<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

try{
    if (isset($_POST['text'])) {
        updateQuestion($pdo, $_POST['id'], $_POST['text']);
        header('Location: questions.php'); 
    } else {
        $question = getQuestion($pdo, $_GET['id']);
        $title = 'Edit Question';
        ob_start();
        include '../templates/editquestion.html.php';
        $output = ob_get_clean();
    }
}catch(PDOException $e){
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';