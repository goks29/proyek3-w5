<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="container my-4">

    <h3 class="mb-4">Edit Mahasiswa</h3>

    <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-warning">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>

    <form method="post" action="<?= base_url('admin/manage_mahasiswa/update/' . $user['id']) ?>">

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input 
                type="text" 
                id="username" 
                name="username" 
                class="form-control" 
                value="<?= esc($user['username']) ?>" 
                required>
        </div>

        <div class="mb-3">
            <label for="full_name" class="form-label">Nama Lengkap</label>
            <input 
                type="text" 
                id="full_name" 
                name="full_name" 
                class="form-control" 
                value="<?= esc($user['full_name']) ?>" 
                required>
        </div>

        <div class="mb-3">
            <label for="entry_year" class="form-label">Tanggal Masuk</label>
            <input 
                type="date" 
                id="entry_year" 
                name="entry_year" 
                class="form-control" 
                value="<?= esc($student['entry_year']) ?>" 
                required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password Baru (Opsional)</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="form-control">
            <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
