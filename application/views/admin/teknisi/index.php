<style>
    .upload-card {
        display: none;
        position: absolute;
        top: 20%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 50%;
        z-index: 1050;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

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
<div class="main-content col ps-0">
    <div class="p-3">
        <h1>Daftar Teknisi</h1>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>
        </p>
        <div class="row mb-3">
            <div class="col d-flex justify-content-end align-items-center flex-wrap gap-2">
                <form method="GET" action="<?= site_url('teknisi') ?>" class="d-flex">
                    <div class="input-group" style="max-width: 250px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" placeholder="Search" name="search"
                            value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                    </div>
                </form>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahTeknisi">
                    <i class="bi bi-plus-circle"></i> Tambah
                </button>
                <button class="btn btn-success" onclick="toggleUploadCard()">
                    <i class="bi bi-file-earmark-arrow-up"></i> Upload CSV
                </button>
            </div>
        </div>
        <?php
        $perPage = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $perPage;
        $totalData = count($teknisi);
        $totalPages = ceil($totalData / $perPage);
        $paginatedTeknisi = array_slice($teknisi, $offset, $perPage);
        ?>
        <div class="table-responsive">
            <table class="table table-borderless m-0 border">
                <thead class="bg-secondary text-white rounded-top">
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama Teknisi</th>
                        <th>Sektor</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($paginatedTeknisi)) : ?>
                        <?php foreach ($paginatedTeknisi as $index => $row) : ?>
                            <tr class="border-bottom">
                                <td><?= $offset + $index + 1; ?></td>
                                <td><?= $row['nik_teknisi']; ?></td>
                                <td><?= $row['nama_teknisi']; ?></td>
                                <td><?= $row['sektor']; ?></td>
                                <td><?= $row['jenis']; ?></td>
                                <td><?= $row['status']; ?></td>
                                <td>
                                    <button class="btn btn-warning text-white btn-sm" onclick="showEditModal('<?= addslashes($row['nik_teknisi']); ?>', '<?= addslashes($row['nama_teknisi']); ?>', '<?= addslashes($row['sektor']); ?>', '<?= addslashes($row['jenis']); ?>', '<?= addslashes($row['status']); ?>')">
                                        Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalKonfirmasiHapus"
                                        data-nik_teknisi="<?= $row['nik_teknisi']; ?>">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mt-3">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= $page - 1; ?>&search=<?= urlencode($_GET['search'] ?? '') ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php
                $maxVisiblePages = 5;
                $startPage = max(1, min($page - floor($maxVisiblePages / 2), $totalPages - $maxVisiblePages + 1));
                $endPage = min($startPage + $maxVisiblePages - 1, $totalPages);
                if ($startPage > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?page=1&search=' . urlencode($_GET['search'] ?? '') . '">1</a></li>';
                    if ($startPage > 2) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }
                for ($i = $startPage; $i <= $endPage; $i++) {
                    echo sprintf(
                        '<li class="page-item %s"><a class="page-link" href="?page=%d&search=%s">%d</a></li>',
                        ($page == $i ? 'active' : ''),
                        $i,
                        urlencode($_GET['search'] ?? ''),
                        $i
                    );
                }
                if ($endPage < $totalPages) {
                    if ($endPage < $totalPages - 1) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    echo sprintf(
                        '<li class="page-item"><a class="page-link" href="?page=%d&search=%s">%d</a></li>',
                        $totalPages,
                        urlencode($_GET['search'] ?? ''),
                        $totalPages
                    );
                }
                ?>
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= $page + 1; ?>&search=<?= urlencode($_GET['search'] ?? '') ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="modal fade" id="modalEditTeknisi" tabindex="-1" aria-labelledby="modalEditTeknisiLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditTeknisiLabel">Edit Teknisi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="formEditTeknisi">
                            <input type="hidden" id="edit_nik" name="nik">
                            <input type="hidden" id="update_order" name="update_order" value="true">

                            <div class="mb-3">
                                <label for="edit_nama_teknisi" class="form-label">Nama Teknisi<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_nama_teknisi" name="nama_teknisi" value="<?= isset($teknisi['nama_teknisi']) ? $teknisi['nama_teknisi'] : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_sektor" name="sektor" required>
                                    <?php foreach ($sektor as $s) : ?>
                                        <option value="<?= $s['id']; ?>"><?= $s['sektor']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_jenis" class="form-label">Jenis<span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_jenis" name="jenis" required>
                                    <option value="IOAN">IOAN</option>
                                    <option value="BANTEK">BANTEK</option>
                                    <option value="MAINTENANCE">MAINTENANCE</option>
                                    <option value="PROVISIONING">PROVISIONING</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Status<span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_status" name="status" required>
                                    <option value="ACTIVE">ACTIVE</option>
                                    <option value="INACTIVE">INACTIVE</option>
                                </select>
                            </div>
                        </form>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" onclick="submitEditTeknisi()">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalTambahTeknisi" tabindex="-1" aria-labelledby="modalTambahTeknisiLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Teknisi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="<?= site_url('teknisi/tambah') ?>" method="POST">
                            <div class="mb-3">
                                <label for="nik" class="form-label">NIK<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nik" name="nik" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama_teknisi" class="form-label">Nama Teknisi<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_teknisi" name="nama_teknisi" required>
                            </div>
                            <div class="mb-3">
                                <label for="sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                                <select class="form-select" id="sektor" name="sektor" required>
                                    <option value="">-- Pilih Sektor --</option>
                                    <?php foreach ($sektor as $s) : ?>
                                        <option value="<?= $s['id']; ?>"><?= $s['sektor']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis<span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis" name="jenis" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="IOAN">IOAN</option>
                                    <option value="BANTEK">BANTEK</option>
                                    <option value="MAINTENANCE">MAINTENANCE</option>
                                    <option value="PROVISIONING">PROVISIONING</option>

                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status<span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="ACTIVE">ACTIVE</option>
                                    <option value="INACTIVE">INACTIVE</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Tambah</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="upload-card" id="uploadCard">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0">Upload CSV</h5>
                    <button class="btn-close" onclick="toggleUploadCard()"></button>
                </div>
                <div class="drag-area" id="dragArea">
                    <i class="bi bi-cloud-upload display-4 text-primary"></i>
                    <p class="mt-3" id="fileText">Drag & Drop your CSV file here or click to browse</p>
                    <input type="file" class="form-control d-none" id="fileInput" accept=".csv" onchange="handleFileChange(event)">
                </div>
                <div class="mt-3" id="fileInfo" style="display: none;">
                    <div class="d-flex align-items-center border p-2 rounded">
                        <i class="bi bi-file-earmark-text text-primary fs-4 me-2"></i>
                        <div>
                            <p class="m-0" id="fileName"></p>
                            <small id="fileSize"></small>
                        </div>
                        <button class="btn btn-sm btn-danger ms-auto" onclick="removeFile()">X</button>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary" onclick="uploadCSV()">Upload</button>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalKonfirmasiHapus" tabindex="-1" aria-labelledby="modalKonfirmasiHapusLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalKonfirmasiHapusLabel">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus teknisi ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" id="btnHapusTeknisi">Hapus</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            let selectedFile = null;

            function toggleUploadCard() {
                const card = document.getElementById('uploadCard');
                card.style.display = card.style.display === 'none' || card.style.display === '' ? 'block' : 'none';
            }

            document.querySelector('.drag-area').addEventListener('click', () => {
                document.getElementById('fileInput').click();
            });

            function handleFileChange(event) {
                const file = event.target.files[0];
                if (file) {
                    selectedFile = file;

                    document.getElementById('fileInfo').style.display = 'block';
                    document.getElementById('fileName').textContent = file.name;
                    document.getElementById('fileSize').textContent = (file.size / 1024).toFixed(2) + ' KB';

                    document.getElementById('fileText').style.display = 'none';
                }
            }

            function removeFile() {
                selectedFile = null;
                document.getElementById('fileInput').value = "";
                document.getElementById('fileInfo').style.display = 'none';
                document.getElementById('fileText').style.display = 'block';
            }

            function uploadCSV() {
                if (!selectedFile) {
                    alert("Please select a CSV file first.");
                    return;
                }

                const formData = new FormData();
                formData.append('file', selectedFile);

                fetch('<?= site_url('teknisi/upload_csv') ?>', {
                        method: 'POST',
                        body: formData,
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('File successfully uploaded.');
                            window.location.reload();
                        } else {
                            alert('Error uploading file.');
                        }
                    })
                    .catch(error => {
                        alert('An error occurred during the upload.');
                    });
            }

            $(document).ready(function() {
                let nikTeknisiToDelete = null;

                $('#modalKonfirmasiHapus').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget);
                    nikTeknisiToDelete = button.data('nik_teknisi');
                });

                $('#btnHapusTeknisi').click(function() {
                    if (nikTeknisiToDelete !== null) {
                        $.ajax({
                            url: '<?= site_url('teknisi/delete'); ?>',
                            type: 'POST',
                            data: {
                                nik_teknisi: nikTeknisiToDelete
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    alert(response.message);
                                    location.reload();
                                } else {
                                    alert(response.message);
                                }
                                $('#modalKonfirmasiHapus').modal('hide');
                            },
                            error: function(xhr, status, error) {
                                console.error('Error:', error);
                                alert('Terjadi kesalahan saat menghapus data.');
                                $('#modalKonfirmasiHapus').modal('hide');
                            }
                        });
                    }
                });
            });

            function showEditModal(nik, nama, sektor, jenis, status) {
                // Isi field dengan data
                document.getElementById("edit_nik").value = nik;
                document.getElementById("edit_nama_teknisi").value = nama;

                // Set sektor
                let sektorDropdown = document.getElementById("edit_sektor");
                for (let option of sektorDropdown.options) {
                    if (option.value == sektor) {
                        option.selected = true;
                        break;
                    }
                }

                // Set jenis
                let jenisDropdown = document.getElementById("edit_jenis");
                for (let option of jenisDropdown.options) {
                    if (option.value == jenis) {
                        option.selected = true;
                        break;
                    }
                }

                // Set status
                let statusDropdown = document.getElementById("edit_status");
                for (let option of statusDropdown.options) {
                    if (option.value == status) {
                        option.selected = true;
                        break;
                    }
                }

                // Tampilkan modal
                var modal = new bootstrap.Modal(document.getElementById('modalEditTeknisi'));
                modal.show();
            }



            function submitEditTeknisi() {
                let form = document.getElementById("formEditTeknisi");
                let formData = new FormData(form);

                fetch("<?= site_url('teknisi/update') ?>", {
                        method: "POST",
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log("Server Response:", data); // Debugging
                        if (data.success) {
                            alert("Teknisi berhasil diperbarui!");
                            window.location.reload();
                        } else {
                            console.error("Error response:", data); // Debugging
                            alert("Gagal memperbarui teknisi: " + (data.message || "Unknown error"));
                        }
                    })
                    .catch(error => {
                        console.error("Update Error:", error);
                        alert("Terjadi kesalahan saat memperbarui teknisi. Cek console untuk detail.");
                    });
            }
        </script>