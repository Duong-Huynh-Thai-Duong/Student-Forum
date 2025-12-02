<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="questions.css">
    <title><?= $title?></title>
</head>
<body>
    <header><h1>Student Forum</h1></header>
    <nav>
    <ul>
        <?php 
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        ?>

        <?php if (isset($_SESSION['userid'])): ?>
            <li><a href="index.php">Home</a></li>
            <li><a href="questions.php">Questions List</a></li>
            <li><a href="addquestions.php">Add Question</a></li>
            <li><a href="contact.php">Contact</a></li>

            <li style="float: right; border-left: 1px solid #aaa;">
                <span style="padding: 0 10px; color: lightgreen;">
                    Welcome, <?= htmlspecialchars($_SESSION['name']) ?>
                </span>
                <a href="logout.php">Log Out</a>
            </li>

        <?php else: ?>
            <li><a href="login.php">Log In</a></li>
            <li><a href="signup.php">Sign Up</a></li>
        <?php endif; ?>
    </ul>
    </nav>
    <main>
        <?= $output?>
    </main>
    <footer>&copy; IJDB 2023</footer>
</body>
</html>