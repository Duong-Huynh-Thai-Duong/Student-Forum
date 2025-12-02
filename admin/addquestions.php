<?php
session_start();
if (!isset($_SESSION['userid'])) {
    header('location: ../login.php');
    exit();
}
if ($_SESSION['roleid'] == 1) { // If Student, kick back to home
    header('location: ../index.php');
    exit();
}
if(isset($_POST['text'])){
    try{
        include '../includes/DatabaseConnection.php';
        include '../includes/DatabaseFunctions.php';

        
        $imgName = null;
        if (isset($_FILES['img']) && $_FILES['img']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES['img']['tmp_name'];
                $origName = basename($_FILES['img']['name']);
                $ext = pathinfo($origName, PATHINFO_EXTENSION);
                $imgName = time() . '_' . bin2hex(random_bytes(6)) . ($ext ? '.' . $ext : '');
                $destDir = __DIR__ . '/../img/';
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }
                $dest = $destDir . $imgName;
                if (!move_uploaded_file($tmpName, $dest)) {
                    throw new Exception('Failed to move uploaded file.');
                }
            } else {
                throw new Exception('File upload error code: ' . $_FILES['img']['error']);
            }
        }

        insertQuestion($pdo, $_POST['text'], $_POST['users'], $_POST['modules'], $imgName);
        header('location: questions.php');
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }catch (Exception $e) {
        $title = 'An error has occurred';
        $output = 'Error: ' . $e->getMessage();
    }
}else{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';
    $title = 'Add a new question';
    $users = allUsers($pdo);
    $modules = allModules($pdo);
    ob_start();
    include '../templates/addquestion.html.php';
    $output = ob_get_clean();
}
include '../templates/admin_layout.html.php';