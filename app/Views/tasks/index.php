<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>
</head>
<body>

<h1>Daftar Task</h1>

<?php if (empty($tasks)) : ?>
    <p>Belum ada task.</p>
<?php else : ?>
    <p><a href="/tasks/create">+ Tambah Task</a></p>
    <ul>
        <?php foreach ($tasks as $task) : ?>
            <li>
                <strong><?= esc($task['title']) ?></strong><br>
                Status: <?= esc($task['status']) ?><br>
                Catatan: <?= esc($task['note']) ?><br>
                Dibuat: <?= esc($task['created_at']) ?>
            </li>
            <hr>
        <?php endforeach ?>
    </ul>
<?php endif ?>

</body>
</html>
