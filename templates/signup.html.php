<h2>Sign Up for an Account</h2>

<?php if (isset($error)): ?>
    <div class="errors"><?= $error ?></div>
<?php endif; ?>

<form action="" method="post">
    <label for="name">Your Name:</label>
    <input type="text" name="name" id="name" required>

    <label for="email">Your Email:</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password:</label>
    <input type="password" name="password" id="password" required>

    <input type="submit" name="submit" value="Register Account">
</form>