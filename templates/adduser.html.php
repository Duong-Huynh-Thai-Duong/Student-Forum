<h2>Add User</h2>
<form action="" method="post">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <label for="roleid">Role:</label>
    <select name="roleid" id="roleid" required>
        <?php foreach($roles as $role): ?>
            <option value="<?=htmlspecialchars($role['id'], ENT_QUOTES, 'UTF-8')?>">
                <?=htmlspecialchars($role['roleName'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Add User">
</form>