<div class="container my-5">
    <h1>Yeni Tapşırıq</h1>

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
        <input type="text" class="form-control" id="title" name="title" placeholder="Tapşırıq adını daxil edin">
    </div>
    <div class="form-group">
        <label for="description">Açıqlaması</label>
        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Tapşırıq açıqlamasını yazın"></textarea>
    </div>
    <button type="submit" class="btn btn-primary mt-2">Yadda saxla</button>
    <a href="/tasks" class="btn btn-warning mt-2">Geri</a>
</form>
</div>

