<h2>Contact Admin</h2>

<?php if (isset($response)): ?>
    <div class="errors" style="background-color: lightgreen; color: green; border-color: green;">
        <?= $response ?>
    </div>
<?php endif; ?>

<form action="" method="post">
    <label for="subject">Subject:</label>
    <input type="text" name="subject" id="subject" required>

    <label for="message">Message:</label>
    <textarea name="message" id="message" rows="5" cols="40" required></textarea>

    <input type="submit" name="submit" value="Send Message">
</form>