<form action="" method="post" enctype="multipart/form-data">
    <label for='text'>Type your question here:</label>
    <textarea name="text" rows="3" cols="40"></textarea>
    
    <select name="users">
        <option value="">Select a User</option>
        <?php foreach($users as $user): ?>
            <option value="<?=htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8')?>">
            <?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8')?>
            </option>   
        <?php endforeach; ?>
    </select>

    <select name="modules">
        <option value="">Select a Module</option>
        <?php foreach($modules as $module): ?>
            <option value="<?=htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8')?>">
            <?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="img">Optional Image:</label>
    <input type="file" name="img" accept="img/*">
    
    <input type="submit" name="submit" value="Add">
</form>