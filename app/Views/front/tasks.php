<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tapşırıq cədvəli</h1>
        <a href="/create/task" class="btn btn-primary">Yeni tapşırıq</a>

    </div>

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

        <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Tarix</th>
                <th scope="col">Başlıq (Tapşırıq adı)</th>
                <th scope="col">Açıqlama</th>
            </tr>
        </thead>
        <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['id']) ?></td>
                        <td><?= htmlspecialchars($Carbon::parse($task['created_at'])->TranslatedFormat('d F Y')) ?></td>
                        <td><?= htmlspecialchars($task['title']) ?></td>
                        <td><?= htmlspecialchars($task['description']) ?></td>
                        <td>
                            <a href="/update/task/<?= $task['id'] ?>" class="btn btn-warning btn-sm">Redaktə et</a>
                            <a href="/delete/task/<?= $task['id'] ?>" class="btn btn-danger btn-sm">Sil</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
        </tbody>

    </table>

</div>