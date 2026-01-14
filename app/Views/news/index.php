
<div style="display:flex; justify-content:space-between; align-items: center;">
    <h2><?= esc($title) ?></h2>
    <a href="news/create" style="background-color:aqua; padding:5px; border-radius:20px;">Create news item</a>
</div>

<?php if ($news_list !== []): ?>
    <div style="display:grid; gap:5px">
        <?php foreach ($news_list as $news_item): ?>
            <div class="news-item" style="display:flex; justify-content:space-between; border:1px solid black; border-radius:5px; padding:15px;">
                <div>
                    <h3><?= esc($news_item['title']) ?></h3>
                    <div class="main">
                        <?= esc($news_item['body']) ?>
                    </div>
                    <p><a href="news/<?= esc($news_item['slug'], 'url') ?>">View article</a></p>
                </div>
                <div class="actions" style="display:flex; gap:5px;">
                    <form action="<?= site_url('news/' . $news_item['id']) ?>" method="post" style="display:inline;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                    <div>
                        <button onclick="window.location='<?= site_url('news/' . $news_item['id'] . '/edit') ?>'">
                            Edit
                        </button>  
                    </div>                              
                </div>
            </div>
        <?php endforeach ?>
    </div>

<?php else: ?>
    <h3>No News</h3>
    <p>Unable to find any news for you.</p>

<?php endif ?>