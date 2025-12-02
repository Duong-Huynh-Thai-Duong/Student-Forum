<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../questions.css">
    <title><?= $title?></title>
</head>
<body>
    <header id="admin"><h1>Student Forum Admin Area</h1></header>
    <nav>
    <ul>
        <?php 
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        ?>

        <li><a href="questions.php">Questions List</a></li>
        <li><a href="addquestions.php">Add a Question</a></li>
        <li><a href="users.php">Manage Users</a></li>
        <li><a href="modules.php">Manage Modules</a></li>
        <li><a href="messages.php">Inbox</a></li>
        <!-- <li><a href="../index.php">Public Site</a></li> -->

        <li style="float: right; border-left: 1px solid #aaa;">
            <span style="padding: 0 10px; color: lightgreen; font-weight: bold;">
                Admin: <?= htmlspecialchars($_SESSION['name'] ?? 'Unknown') ?>
            </span>
            <a href="../logout.php">Log Out</a>
        </li>
    </ul>
    </nav>
    <main>
        <?= $output?>
    </main>
    <footer>&copy; IJDB 2023</footer>
</body>
</html>