<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header('location: login.php');
    exit();
}

if ($_SESSION['roleid'] == 2) {
    header('location: admin/questions.php');
    exit();
}
$title = 'Student Forum';
ob_start();
include 'templates/home.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';