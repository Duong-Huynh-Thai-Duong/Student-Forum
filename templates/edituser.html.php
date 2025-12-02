<h2>Edit User</h2>
<form action="" method="post">
    <input type="hidden" name="id" value="<?=$user['id']?>">

    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8')?>" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?=htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8')?>" required>

    <label for="roleid">Role:</label>
    <select name="roleid" id="roleid" required>
        <?php foreach($roles as $role): ?>
            <option value="<?=htmlspecialchars($role['id'], ENT_QUOTES, 'UTF-8')?>"
                <?php if ($user['roleid'] == $role['id']) echo 'selected'; ?> >
                <?=htmlspecialchars($role['roleName'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" name="submit" value="Save User">
</form>