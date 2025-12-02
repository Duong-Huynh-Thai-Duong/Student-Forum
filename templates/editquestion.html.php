<form action="" method="post">
    <input type="hidden" name="id" value="<?= $question['id'] ?>">
    <label for="text">Edit your question here:</label>
    <textarea name="text" rows="3" cols="40"><?=$question['text']?></textarea>
    <input type ="submit" name="submit" value="Save">
</form>