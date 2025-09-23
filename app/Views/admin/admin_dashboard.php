<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background:#f8f9fa; }
        .dashboard-card { border-radius:1rem; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="container py-4">
    <h1 class="mb-4 text-primary">Hai Admin 👋</h1>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card dashboard-card p-3">
                <h5 class="card-title">Total Mahasiswa</h5>
                <p class="display-6 text-success"><?= esc($totalMahasiswa) ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dashboard-card p-3">
                <h5 class="card-title">Mata Kuliah</h5>
                <p class="display-6 text-info"><?= esc($totalMatkul) ?></p>
            </div>
        </div>
    </div>
</body>
</html>
