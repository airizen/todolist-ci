<!DOCTYPE html>
<html>
<head>
    <title>Tambah Task</title>
</head>
<body>

<h1>Tambah Task</h1>

<form action="/tasks/store" method="post">
    <p>
        <label>Judul</label><br>
        <input type="text" name="title" required>
    </p>

    <p>
        <label>Status</label><br>
        <select name="status">
            <option value="belum">Belum</option>
            <option value="proses">Proses</option>
            <option value="selesai">Selesai</option>
        </select>
    </p>

    <p>
        <label>Catatan</label><br>
        <textarea name="note"></textarea>
    </p>

    <button type="submit">Simpan</button>
</form>

<p><a href="/tasks">← Kembali</a></p>

</body>
</html>
