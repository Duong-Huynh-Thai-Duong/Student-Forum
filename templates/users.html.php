<h2>Manage Users</h2>

<p><a href="adduser.php">Add a new User</a></p>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8')?></td>
            <td><?=htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8')?></td>
            <td>
                <a href="edituser.php?id=<?=$user['id']?>">Edit</a>
            </td>
            <td>
                <form action="deleteuser.php" method="post">
                    <input type="hidden" name="id" value="<?=$user['id']?>">
                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>