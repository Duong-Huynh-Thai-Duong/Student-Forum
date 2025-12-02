<p><?=$totalQuestions?> questions have been submitted to the Student Forum.</p>

<?php foreach($questions as $question): ?>
    <blockquote>
        <?=htmlspecialchars($question['text'], ENT_QUOTES, 'UTF-8')?>
        <?php $imgPath = isset($imgPath) ? $imgPath : 'img/'; ?>
        <?php if (!empty($question['img'])): ?>
            <div class="question-img" style="margin-top:8px;">
                <img src="<?= htmlspecialchars($imgPath . $question['img'], ENT_QUOTES, 'UTF-8') ?>" alt="Question img" style="max-width:300px; display:block;">
            </div>
        <?php endif; ?>

        <div class="question-date" style="color:#666; font-size:0.9em; margin-top:6px;">Date: <?= htmlspecialchars($question['date'], ENT_QUOTES, 'UTF-8') ?></div>

        <br/><?=htmlspecialchars($question['moduleName'], ENT_QUOTES, 'UTF-8')?>
        (by <a href="mailto:<?=htmlspecialchars($question['email'], ENT_QUOTES, 'UTF-8')?>">
            <?=htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8')?></a>)
        
        <?php if ($question['userid'] == $_SESSION['userid']): ?>
        
        <div class="controls" style="margin-top: 10px; border-top: 1px dashed #ccc; padding-top: 5px;">
            <a href="editquestion.php?id=<?=$question['id']?>">Edit</a>    
                
            <form action="deletequestion.php" method="post" style="display:inline;">
                <input type="hidden" name="id" value="<?=$question['id']?>">
                <input type="submit" value="Delete">
            </form>
        </div>

    <?php endif; ?>
    </blockquote>
<?php endforeach; ?>