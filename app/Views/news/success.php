<h2>News: <?= esc($news['title']) ?></h2>
<p><?= esc($news['body'] ?? '') ?></p>
<a href="<?= site_url("news") ?>">Return to news</a>