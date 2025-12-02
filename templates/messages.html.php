<h2>Email Inbox</h2>

<?php if (empty($messages)): ?>
    <p>No messages found.</p>
<?php else: ?>
    <table border="1" cellpadding="5" style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background-color:#eee;">
                <th>From (User)</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
            <tr>
                <td>
                    <strong><?=htmlspecialchars($msg['name'], ENT_QUOTES, 'UTF-8')?></strong><br>
                    <small><?=htmlspecialchars($msg['email'], ENT_QUOTES, 'UTF-8')?></small>
                </td>
                <td><?=htmlspecialchars($msg['subject'], ENT_QUOTES, 'UTF-8')?></td>
                <td><?=nl2br(htmlspecialchars($msg['text'], ENT_QUOTES, 'UTF-8'))?></td>
                <td>
                    <form action="deletemessage.php" method="post" style="margin:0;">
                        <input type="hidden" name="id" value="<?=$msg['id']?>">
                        <input type="submit" value="Delete">
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>