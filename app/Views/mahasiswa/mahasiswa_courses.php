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
        .alert-placeholder {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            width: auto;
        }
    </style>
</head>
<body class="container my-4">

    <div class="alert-placeholder"></div>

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
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('coursesForm');
            const checkboxes = document.querySelectorAll('input[type="checkbox"][name="courses[]"]');
            const totalSKS = document.getElementById('totalSKS');
            const errorMsg = document.getElementById('errorMsg');
            const submitBtn = document.getElementById('submitBtn');

            function showAlert(message, type = 'success') {
                const alertPlaceholder = document.querySelector('.alert-placeholder');
                const wrapper = document.createElement('div');
                wrapper.innerHTML = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                alertPlaceholder.append(wrapper);

                setTimeout(() => {
                    wrapper.remove();
                }, 3000);
            }

            function updateTotalSKS() {
                let total = 0;
                let checkedCount = 0;
                let allChecked = true;

                checkboxes.forEach(cb => {
                    if (cb.checked) {
                        total += parseInt(cb.dataset.credits, 10);
                        checkedCount++;
                    } else {
                        allChecked = false;
                    }
                });
                totalSKS.textContent = total;

                // Nonaktifkan tombol submit jika semua mata kuliah sudah diambil (dan sudah dicentang)
                if (allChecked && checkboxes.length > 0) {
                    submitBtn.disabled = true;
                    errorMsg.textContent = 'Semua mata kuliah sudah diambil, tidak bisa submit lagi.';
                } else {
                    submitBtn.disabled = false;
                    errorMsg.textContent = '';
                }
            }

            checkboxes.forEach(cb => cb.addEventListener('change', updateTotalSKS));

            form.addEventListener('submit', function (e) {
                e.preventDefault(); //Pas submit, halaman tidak reload
                errorMsg.textContent = '';
                
                const selected = Array.from(checkboxes).filter(cb => cb.checked);
                if (selected.length === 0) {
                    errorMsg.textContent = 'Silakan pilih minimal satu mata kuliah!';
                    return;
                }

                const formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                    } else {
                        showAlert(data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Terjadi kesalahan saat menghubungi server.', 'danger');
                });
            });

            updateTotalSKS();
        });
    </script>
</body>
</html>