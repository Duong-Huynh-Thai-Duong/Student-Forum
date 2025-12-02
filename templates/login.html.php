<h2>Log In</h2>

<?php if (isset($error)): ?>
    <div class="errors"><?= $error ?></div>
<?php endif; ?>

<form action="" method="post">
    <label for="email">Email Address:</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password:</label>
    <input type="password" name="password" id="password" required>

    <input type="submit" name="submit" value="Log In">
</form>

<p>Don't have an account? <a href="signup.php">Sign up here</a></p>