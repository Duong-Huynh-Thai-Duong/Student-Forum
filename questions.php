<?php

session_start();
if (!isset($_SESSION['userid'])) {
    header('location: login.php');
    exit();
}
try{
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    $questions = allQuestions($pdo);
    $title = 'Questions List';
    $totalQuestions = totalQuestions($pdo);

    $imgPath = 'img/';

    ob_start();
    include 'templates/student_questions.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';