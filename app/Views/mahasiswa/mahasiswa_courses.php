<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mata Kuliah</title>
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

    <?php if (session()->getFlashdata('message')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('message')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <h3 class="mb-3">Daftar Mata Kuliah</h3>

    <form id="coursesForm" method="post" action="<?= base_url('mahasiswa/enroll') ?>">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Pilih</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($courses) && is_array($courses)): ?>
                    <?php foreach ($courses as $course): ?> 
                        <tr>
                            <td><?= esc($course['course_name'])?></td>
                            <td><?= esc($course['credits'])?></td>
                            <td>
                                <input type="checkbox"
                                        name="courses[]"
                                        value="<?= esc($course['id']) ?>"
                                        data-credits="<?= esc($course['credits']) ?>"
                                        <?= in_array($course['id'], $takenCoursesId) ? 'checked' : '' ?>
                                        >
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else:?>
                    <tr>
                        <td colspan="3" class="text-center">Belum ada data mata kuliah</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="mb-2">
            <strong>Total SKS yang dipilih: <span id="totalSKS">0</span></strong>
        </div>
        <div id="errorMsg" class="text-danger mb-2"></div>
        <button type="submit" id="submitBtn" class="btn btn-success">Submit</button>
    </form>

    <script>
        const form = document.getElementById('coursesForm');
        const checkboxes = document.querySelectorAll('input[type="checkbox"][name="courses[]"]');
        const totalSKS = document.getElementById('totalSKS');
        const errorMsg = document.getElementById('errorMsg');
        const submitBtn = document.getElementById('submitBtn');

        function updateTotalSKS() {
            let total = 0;
            let checkedCount = 0;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseInt(cb.dataset.credits, 10);
                    checkedCount++;
                }
            });
            totalSKS.textContent = total;

            // kalau semua checkbox sudah checked → disable tombol submit
            if (checkedCount === checkboxes.length && checkboxes.length > 0) {
                submitBtn.disabled = true;
                errorMsg.textContent = 'Semua mata kuliah sudah diambil, tidak bisa submit lagi.';
            } else {
                submitBtn.disabled = false;
                errorMsg.textContent = '';
            }
        }

        checkboxes.forEach(cb => cb.addEventListener('change', updateTotalSKS));
        form.addEventListener('submit', function (e) {
            errorMsg.textContent = '';
            const selected = Array.from(checkboxes).filter(cb => cb.checked);
            if (selected.length === 0) {
                e.preventDefault();
                errorMsg.textContent = 'Silahkan pilih minimal satu mata kuliah!';
            }
        });

        updateTotalSKS();
    </script>
</body>
</html>
