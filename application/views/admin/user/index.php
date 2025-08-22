<style>
    .drag-area {
        border: 2px dashed #0d6efd;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
    }

    .drag-area:hover {
        background: #f8f9fa;
        cursor: pointer;
    }
</style>

<div class="main-content ps-0">
    <div class="p-3">
        <h2>Daftar Pengguna</h2>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>
        </p>

        <!-- Notifikasi -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"> <?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES); ?> </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"> <?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES); ?> </div>
        <?php endif; ?>

        <!-- Tombol Tambah User -->
        <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">Tambah User</button>
        </div>

        <!-- Tabel User -->
        <div class="table-responsive">
            <table class="table table-borderless m-0 border">
                <thead class="bg-secondary text-white">
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Sektor</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users) && is_array($users)): ?>
                        <?php $no = 1;
                        foreach ($users as $user): ?>
                            <tr class="border-bottom">
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($user['nik'], ENT_QUOTES); ?></td>
                                <td><?= htmlspecialchars($user['nama'], ENT_QUOTES); ?></td>
                                <td><?= htmlspecialchars($user['sektor'], ENT_QUOTES); ?></td>
                                <td><?= htmlspecialchars($user['role'], ENT_QUOTES); ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm editUserBtn"
                                        data-user='<?= json_encode($user); ?>'>Edit</button>
                                    <a href="<?= site_url('user/delete_user/' . urlencode($user['id'])); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data pengguna.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <!-- Modal Tambah User -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= site_url('user/add_user'); ?>" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                        <div class="mb-3">
                            <label for="nik" class="form-label">NIK<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nik" name="nik" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                            <select class="form-control" id="sektor" name="sektor" required>
                                <?php foreach ($sectors as $sector): ?>
                                    <option value="<?= $sector['id']; ?>"><?= htmlspecialchars($sector['sektor'], ENT_QUOTES); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role<span class="text-danger">*</span></label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="admin">Admin</option>
                                <option value="team leader">Team Leader</option>
                                <option value="viewer">Viewer</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password<span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('user/edit_user'); ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="mb-3">
                        <label for="edit_nik" class="form-label">NIK<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nik" name="nik" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nama" class="form-label">Nama<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                        <select class="form-control" id="edit_sektor" name="sektor" required>
                            <?php foreach ($sectors as $sector): ?>
                                <option value="<?= $sector['id']; ?>"><?= htmlspecialchars($sector['sektor'], ENT_QUOTES); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_role" class="form-label">Role<span class="text-danger">*</span></label>
                        <select class="form-control" id="edit_role" name="role" required>
                            <option value="admin">Admin</option>
                            <option value="team leader">Team Leader</option>
                            <option value="viewer">Viewer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">Password (Opsional)</label>
                        <input type="password" class="form-control" id="edit_password" name="password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Menampilkan modal jika ada flashdata error
        <?php if ($this->session->flashdata('error')): ?>
            $('#ubahPasswordModal').modal('show');
        <?php endif; ?>

        // Validasi konfirmasi password sebelum submit
        $('form').on('submit', function(e) {
            const passwordBaru = $('#password_baru').val();
            const konfirmasiPassword = $('#konfirmasi_password').val();

            if (passwordBaru !== konfirmasiPassword) {
                alert('Konfirmasi password tidak cocok. Silakan periksa kembali.');
                e.preventDefault(); // Mencegah submit form
            }
        });

        // Indikator kekuatan password
        $('#password_baru').on('input', function() {
            const password = $(this).val();
            let strength = 'Lemah';
            let color = 'red';

            if (password.length >= 8 && /[A-Z]/.test(password) && /[0-9]/.test(password)) {
                strength = 'Kuat';
                color = 'green';
            } else if (password.length >= 6) {
                strength = 'Sedang';
                color = 'orange';
            }

            $('#password_strength').text(`Kekuatan password: ${strength}`).css('color', color);
        });

        // Tampilkan/Sembunyikan password (Password Baru)
        $('#togglePasswordBaru').on('click', function() {
            const passwordInput = $('#password_baru');
            const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
            passwordInput.attr('type', type);
            $(this).text(type === 'password' ? 'Tampilkan' : 'Sembunyikan');
        });

        // Tampilkan/Sembunyikan password (Konfirmasi Password)
        $('#toggleKonfirmasiPassword').on('click', function() {
            const passwordInput = $('#konfirmasi_password');
            const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
            passwordInput.attr('type', type);
            $(this).text(type === 'password' ? 'Tampilkan' : 'Sembunyikan');
        });
    });

    $(document).ready(function() {
        $('.editUserBtn').on('click', function() {
            const user = $(this).data('user');
            $('#edit_id').val(user.id);
            $('#edit_nik').val(user.nik);
            $('#edit_nama').val(user.nama);
            $('#edit_sektor').val(user.sektor);
            $('#edit_role').val(user.role);
            $('#editUserModal').modal('show');
        });
    });
</script>