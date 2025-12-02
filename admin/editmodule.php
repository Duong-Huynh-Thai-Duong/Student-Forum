<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

if (isset($_POST['moduleName'])) {
    try {
        updateModule($pdo, $_POST['id'], $_POST['moduleName']);
        header('location: modules.php');
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
        include '../templates/admin_layout.html.php';
    }
} else {
    try {
        $module = getModule($pdo, $_GET['id']);
        $title = 'Edit Module';
        ob_start();
        include '../templates/editmodule.html.php';
        $output = ob_get_clean();
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }
    include '../templates/admin_layout.html.php';
}