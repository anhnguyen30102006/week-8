<p><?=$totalJokes?> jokes have been submitted to the Internet Joke Database.</p>
<?php foreach ($jokes as $joke): ?>
    <blockquote>
        <?php if (!empty($joke['image'])): ?>
            <div>
                <img src="images/<?= htmlspecialchars($joke['image'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="Joke image" style="max-width:200px; display:block; margin-bottom:.5em;">
            </div>
        <?php endif; ?>

        <p><?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?></p>
        (by <a href="mailto:<?= htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($joke['authorname'], ENT_QUOTES, 'UTF-8') ?></a>)
        <a href="editjoke.php?id=<?= $joke['id'] ?>">Edit</a>
        <footer>Category: <?= htmlspecialchars($joke['categoryname'], ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars(date('j M Y', strtotime($joke['jokedate'])), ENT_QUOTES, 'UTF-8') ?></footer>

        <form action="deletejoke.php" method="post">
            <input type="hidden" name="id" value="<?= $joke['id'] ?>">
            <input type="submit" value="Delete">
        </form>
    </blockquote>
<?php endforeach; ?>