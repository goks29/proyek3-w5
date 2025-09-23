<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Mahasiswa</title>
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

    <!-- modal confirm -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">Konfirmasi Hapus</div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="deleteMessage">Apakah anda yakin ingin menghapus data ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Mahasiswa</h3>
        <a href="<?= base_url('admin/manage_mahasiswa/new') ?>" class="btn btn-success">Tambah Mahasiswa</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="mhs"></tbody>
    </table>

    <!-- modal edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- isi form -->
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
        const mahasiswaData = <?= json_encode($mahasiswa) ?>;

        // fungsi alert
        function showAlert(message, type = 'success') {
            const alertPlaceholder = document.createElement('div');
            alertPlaceholder.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show mt-3" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            document.body.prepend(alertPlaceholder);

            setTimeout(() => {
                const alert = bootstrap.Alert.getOrCreateInstance(alertPlaceholder.querySelector('.alert'));
                alert.close();
            }, 3000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const tableMhs = document.getElementById('mhs');
            let id = null;
            let nama = null;

            // render tabel
            function render(data) {
                tableMhs.innerHTML = '';
                data.forEach(m => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${m.id}</td>
                        <td>${m.username}</td>
                        <td>${m.full_name}</td>
                        <td>
                            <button class="btn btn-danger btn-sm del" data-id="${m.id}">Hapus</button>
                            <button class="btn btn-info btn-sm edit" data-id="${m.id}">Edit</button>
                        </td>
                    `;
                    tableMhs.appendChild(tr);
                });
            }

            render(mahasiswaData);

            // event klik di tabel
            tableMhs.addEventListener('click', e => {
                // hapus
                if (e.target.classList.contains('del')) {
                    id = e.target.dataset.id;
                    nama = e.target.closest('tr').children[3].textContent;

                    document.getElementById("deleteMessage").textContent =
                        `Apakah anda yakin ingin menghapus mahasiswa "${nama}" ?`;

                    const deleteModal = new bootstrap.Modal(document.getElementById("deleteModal"));
                    deleteModal.show();
                }

                // edit
                if (e.target.classList.contains('edit')) {
                    const id = e.target.dataset.id;
                    const modalEl = document.getElementById('editModal');
                    const editModal = new bootstrap.Modal(modalEl);

                    fetch(`<?= base_url('admin/manage_mahasiswa/edit/') ?>${id}`)
                        .then(res => res.text())
                        .then(html => {
                            const modalBody = modalEl.querySelector('.modal-body');
                            modalBody.innerHTML = html;

                            editModal.show();

                            const form = modalBody.querySelector('form');
                            form.addEventListener('submit', function(ev) {
                                ev.preventDefault();
                                const formData = new FormData(form);
                                fetch(form.action, { method: 'POST', body: formData })
                                    .then(res => res.json())
                                    .then(result => {
                                        if (result.success) {
                                            const index = mahasiswaData.findIndex(m => m.id == id);
                                            if (index >= 0) {
                                                mahasiswaData[index].username  = formData.get('username');
                                                mahasiswaData[index].full_name = formData.get('full_name');
                                                render(mahasiswaData);
                                            }
                                            showAlert(`<strong>Sukses!</strong> Data Mahasiswa berhasil diperbarui.`);
                                            editModal.hide();
                                        } else {
                                            showAlert(`<strong>Gagal!</strong> ${result.message || 'Terjadi kesalahan.'}`, 'danger');
                                        }
                                    })
                                    .catch(err => {
                                        console.error(err);
                                        showAlert('<strong>Error!</strong> Tidak dapat terhubung ke server.', 'danger');
                                    });
                            });
                        });
                }
            });

            document.getElementById("confirmDeleteBtn").addEventListener('click', () => {
                if (!id) return;

                fetch(`<?= base_url('admin/manage_mahasiswa/delete') ?>/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(result => {
                    if (result.success) {
                        const index = mahasiswaData.findIndex(m => m.id == id);
                        if (index >= 0) {
                            mahasiswaData.splice(index, 1);
                            render(mahasiswaData);
                            showAlert(`<strong>Sukses!</strong> Data mahasiswa "${nama}" berhasil dihapus.`);
                        }
                    } else {
                        showAlert(`<strong>Gagal!</strong> ${result.message || 'Terjadi kesalahan di server.'}`, 'danger');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showAlert('<strong>Error!</strong> Tidak dapat terhubung ke server.', 'danger');
                });

                bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            });
        });
    </script>

    <?php if (session()->getFlashdata('message')): ?>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            showAlert("<?= session()->getFlashdata('message') ?>");
        });
    </script>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            showAlert("<?= session()->getFlashdata('error') ?>", "danger");
        });
    </script>
    <?php endif; ?>

</body>
</html>
