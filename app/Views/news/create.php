<h2><?= esc($title) ?></h2>

<?= session()->getFlashdata('error') ?>
<?= validation_list_errors() ?>

<?=
    $action = isset($news) ? site_url('news/' . $news['id']) : site_url('news');
?>

<form action="<?= $action ?>" method="post">
    <?= csrf_field() ?>
    <?php if(isset($news)): ?>
        <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <label for="title">Title</label>
    <input type="input" name="title" value="<?= $news['title'] ?? set_value('title') ?>">
    <br>

    <label for="body">Text</label>
    <textarea name="body" cols="45" rows="4"><?= $news['body'] ?? set_value('body') ?></textarea>
    <br>

    <input type="submit" name="submit" value="<?= isset($news) ? 'Update news item' : 'Create news item' ?>">
</form>