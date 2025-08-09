<div class="container my-5">
    <h1>Tapşırıq Redaktə</h1>

<?php if (isset($error)) : ?>
<div class="alert alert-danger mt-3" role="alert">
    <?php echo $error; ?>
</div>
<?php endif; ?>
<?php if (isset($success)) : ?>
<div class="alert alert-success mt-3" role="alert">
    <?php echo $success; ?>
</div>
<?php endif; ?>

<form action="" method="POST">
    <div class="form-group">
        <label for="title">Tapşırıq adı</label>
        <input type="text" class="form-control" id="title" name="title" value="<?php echo isset($task['title']) ? $task['title']: '' ?>">
    </div>
    <div class="form-group">
        <label for="description">Açıqlaması</label>
        <textarea class="form-control" id="description" name="description" rows="3"><?php echo isset($task['description'])? $task['description']: '' ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary mt-2">Güncəllə</button>
    <a href="/tasks" class="btn btn-warning mt-2">Geri</a>
</form>
</div>

