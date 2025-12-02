<h2>Manage Modules</h2>
<p><a href="addmodule.php">Add a new Module</a></p>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Module Name</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($modules as $module): ?>
        <tr>
            <td><?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8')?></td>
            <td>
                <a href="editmodule.php?id=<?=$module['id']?>">Edit</a>
            </td>
            <td>
                <form action="deletemodule.php" method="post" style="margin:0;">
                    <input type="hidden" name="id" value="<?=$module['id']?>">
                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>