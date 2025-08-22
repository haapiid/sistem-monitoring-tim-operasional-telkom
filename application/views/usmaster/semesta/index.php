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
            <h1>Data UNSPEC</h1>
            <p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Master UNSPEC</li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
                </ol>
            </nav>
            </p>
            <div class="col d-flex justify-content-end align-items-center gap-2 mb-3">
                <form method="GET" action="<?= site_url('semesta') ?>" class="d-flex">
                    <div class="input-group" style="max-width: 250px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" placeholder="Search" name="search"
                            value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </form>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahSeqClose">
                    <i class="bi bi-plus-circle"></i> Tambah
                </button>
                <button class="btn btn-success" onclick="toggleUploadCard()">
                    <i class="bi bi-file-earmark-arrow-up"></i> Upload CSV
                </button>
            </div>
            <?php
            $perPage = 10;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($page - 1) * $perPage;
            $totalData = count($us_semesta);
            $totalPages = ceil($totalData / $perPage);
            $paginatedUsSemesta = array_slice($us_semesta, $offset, $perPage);
            ?>
            <div class="table-responsive">
                <table class="table table-borderless m-0 border">
                    <thead class="bg-secondary text-white rounded-top">
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>ND INET</th>
                            <th>Sektor</th>
                            <th>Node ID IP</th>
                            <th>Shelf Slot Port Onu</th>
                            <th>Fiber Length</th>
                            <th>STO</th>
                            <th>ODC</th>
                            <th>ODP</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($paginatedUsSemesta)) : ?>
                            <?php foreach ($paginatedUsSemesta as $index => $row) : ?>
                                <tr class="border-bottom">
                                    <td><?= $offset + $index + 1; ?></td>
                                    <td><?= $row['id']; ?></td>
                                    <td><?= $row['s_nd_inet']; ?></td>
                                    <td><?= $row['sektor_name']; ?></td>
                                    <td><?= $row['s_node_id_ip']; ?></td>
                                    <td><?= $row['s_shelf_slot_port_onu']; ?></td>
                                    <td><?= $row['s_fiber_lenght']; ?></td>
                                    <td><?= $row['sto_name']; ?></td>
                                    <td><?= $row['s_odc']; ?></td>
                                    <td><?= $row['s_odp']; ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-warning text-white btn-sm"
                                                onclick="editData(<?= $row['id']; ?>, '<?= addslashes($row['s_nd_inet']); ?>', '<?= addslashes($row['s_sektor']); ?>', '<?= addslashes($row['s_node_id_ip']); ?>', '<?= addslashes($row['s_shelf_slot_port_onu']); ?>', '<?= addslashes($row['s_fiber_lenght']); ?>', '<?= addslashes($row['s_sto']); ?>', '<?= addslashes($row['s_odc']); ?>', '<?= addslashes($row['s_odp']); ?>')"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal">
                                                Edit
                                            </button>
                                            <button class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalKonfirmasiHapus"
                                                data-id="<?= $row['id']; ?>">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="11" class="text-center">Data tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mt-3">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?= $page - 1; ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <?php
                    $maxVisiblePages = 5;
                    $startPage = max(1, min($page - floor($maxVisiblePages / 2), $totalPages - $maxVisiblePages + 1));
                    $endPage = min($startPage + $maxVisiblePages - 1, $totalPages);
                    if ($startPage > 1) {
                        echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                        if ($startPage > 2) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }
                    for ($i = $startPage; $i <= $endPage; $i++) {
                        echo sprintf(
                            '<li class="page-item %s"><a class="page-link" href="?page=%d">%d</a></li>',
                            ($page == $i ? 'active' : ''),
                            $i,
                            $i
                        );
                    }
                    if ($endPage < $totalPages) {
                        if ($endPage < $totalPages - 1) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                        echo sprintf(
                            '<li class="page-item"><a class="page-link" href="?page=%d">%d</a></li>',
                            $totalPages,
                            $totalPages
                        );
                    }
                    ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?= $page + 1; ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>


    <div class="modal fade" id="modalTambahSeqClose" tabindex="-1" aria-labelledby="modalTambahSeqCloseLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahSeqCloseLabel">Tambah Seq Close</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formTambahSeqClose" method="POST" action="<?= site_url('semesta/tambah') ?>">
                        <!-- ID -->
                        <div class="mb-3">
                            <label for="id" class="form-label">ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="id" name="id" required>
                            <div class="invalid-feedback">ID harus diisi.</div>
                        </div>

                        <!-- Sektor -->
                        <div class="mb-3">
                            <label for="s_sektor" class="form-label">Sektor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="s_sektor" name="s_sektor" required>
                            <div class="invalid-feedback">Sektor harus diisi.</div>
                        </div>

                        <!-- Node ID IP -->
                        <div class="mb-3">
                            <label for="s_node_id_ip" class="form-label">Node ID IP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="s_node_id_ip" name="s_node_id_ip" required>
                            <div class="invalid-feedback">Node ID IP harus diisi.</div>
                        </div>

                        <!-- Shelf Slot Port ONU -->
                        <div class="mb-3">
                            <label for="s_shelf_slot_port_onu" class="form-label">Shelf Slot Port ONU <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="s_shelf_slot_port_onu" name="s_shelf_slot_port_onu" required>
                            <div class="invalid-feedback">Shelf Slot Port ONU harus diisi.</div>
                        </div>

                        <!-- Fiber Length -->
                        <div class="mb-3">
                            <label for="s_fiber_lenght" class="form-label">Fiber Length <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="s_fiber_lenght" name="s_fiber_lenght" required>
                            <div class="invalid-feedback">Fiber Length harus diisi.</div>
                        </div>

                        <!-- STO -->
                        <div class="mb-3">
                            <label for="s_sto" class="form-label">STO <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="s_sto" name="s_sto" required>
                            <div class="invalid-feedback">STO harus diisi.</div>
                        </div>

                        <!-- ODC -->
                        <div class="mb-3">
                            <label for="s_odc" class="form-label">ODC <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="s_odc" name="s_odc" required>
                            <div class="invalid-feedback">ODC harus diisi.</div>
                        </div>

                        <!-- ODP -->
                        <div class="mb-3">
                            <label for="s_odp" class="form-label">ODP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="s_odp" name="s_odp" required>
                            <div class="invalid-feedback">ODP harus diisi.</div>
                        </div>

                        <!-- ND INET -->
                        <div class="mb-3">
                            <label for="s_nd_inet" class="form-label">ND INET <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="s_nd_inet" name="s_nd_inet" required>
                            <div class="invalid-feedback">ND INET harus diisi.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" form="formTambahSeqClose" class="btn btn-success">Tambah</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Data Semesta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formEditSemesta" method="POST" action="<?= site_url('semesta/update') ?>">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="mb-3">
                            <label for="edit_nd_inet" class="form-label">ND INET<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nd_inet" name="s_nd_inet" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_s_sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                            <select class="form-control" id="edit_s_sektor" name="s_sektor" required>
                                <option value="">Pilih Sektor</option>
                                <?php foreach ($sektor as $s): ?>
                                    <option value="<?= $s->id; ?>" <?= (isset($selected_sektor) && $selected_sektor == $s->id) ? 'selected' : ''; ?>>
                                        <?= $s->sektor; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_s_node_id_ip" class="form-label">Node ID IP<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_s_node_id_ip" name="s_node_id_ip" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_s_shelf_slot_port_onu" class="form-label">Shelf Slot Port ONU<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_s_shelf_slot_port_onu" name="s_shelf_slot_port_onu" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_s_fiber_length" class="form-label">Fiber Length<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_s_fiber_lenght" name="s_fiber_lenght" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_s_sto" class="form-label">STO<span class="text-danger">*</span></label>
                            <select class="form-control" id="edit_s_sto" name="s_sto" required>
                                <option value="">Pilih STO</option>
                                <?php foreach ($uslis_ref as $sto): ?>
                                    <option value="<?= $sto->id; ?>" <?= isset($selected_sto) && $selected_sto == $sto->id ? 'selected' : ''; ?>>
                                        <?= $sto->nama; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_s_odc" class="form-label">ODC<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_s_odc" name="s_odc" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_s_odp" class="form-label">ODP<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_s_odp" name="s_odp" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" form="formEditSemesta" class="btn btn-success">Simpan</button>
                </div>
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
                    <p>Apakah Anda yakin ingin menghapus segmen ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="btnHapusSeq">Hapus</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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

            fetch('<?= site_url('semesta/upload_csv') ?>', {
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

        // Function to set values to the edit form fields
        function editData(id, s_nd_inet, s_sektor, s_node_id_ip, s_shelf_slot_port_onu, s_fiber_lenght, s_sto, s_odc, s_odp) {
            // Set values to form fields
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nd_inet').value = s_nd_inet;
            document.getElementById('edit_s_sektor').value = s_sektor;
            document.getElementById('edit_s_node_id_ip').value = s_node_id_ip;
            document.getElementById('edit_s_shelf_slot_port_onu').value = s_shelf_slot_port_onu;
            document.getElementById('edit_s_fiber_lenght').value = s_fiber_lenght;
            document.getElementById('edit_s_sto').value = s_sto;
            document.getElementById('edit_s_odc').value = s_odc;
            document.getElementById('edit_s_odp').value = s_odp;
        }

        $(document).on('submit', '#form-update', function(e) {
            e.preventDefault();

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload(); // Reload halaman setelah update berhasil
                    } else {
                        alert('Gagal: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Terjadi kesalahan sistem. Coba lagi nanti.');
                    console.error(xhr.responseText); // Log error di console
                }
            });
        });

        // If you prefer to use XMLHttpRequest instead of jQuery
        function submitEditForm() {
            var id = document.getElementById('edit_id').value;
            var s_sektor = document.getElementById('edit_s_sektor').value;
            var s_node_id_ip = document.getElementById('edit_s_node_id_ip').value;
            var s_shelf_slot_port_onu = document.getElementById('edit_s_shelf_slot_port_onu').value;
            var s_fiber_lenght = document.getElementById('edit_s_fiber_lenght').value;
            var s_sto = document.getElementById('edit_s_sto').value;
            var s_odc = document.getElementById('edit_s_odc').value;
            var s_odp = document.getElementById('edit_s_odp').value;
            var s_nd_inet = document.getElementById('edit_nd_inet').value;

            console.log({
                id,
                s_sektor,
                s_node_id_ip,
                s_shelf_slot_port_onu,
                s_fiber_lenght,
                s_sto,
                s_odc,
                s_odp,
                s_nd_inet
            });

            var xhr = new XMLHttpRequest();
            xhr.open("POST", "<?= site_url('semesta/update'); ?>", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    console.log(xhr.status);
                    console.log(xhr.responseText);

                    if (xhr.status === 200) {
                        // On success, show success message
                        document.getElementById('message').innerHTML = '<div class="alert alert-success">Data berhasil diperbarui!</div>';
                    } else {
                        // On error, show error message
                        document.getElementById('message').innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Data gagal diperbarui.</div>';
                    }
                }
            };

            xhr.send("id=" + id +
                "&s_sektor=" + s_sektor +
                "&s_node_id_ip=" + s_node_id_ip +
                "&s_shelf_slot_port_onu=" + s_shelf_slot_port_onu +
                "&s_fiber_lenght=" + s_fiber_lenght +
                "&s_sto=" + s_sto +
                "&s_odc=" + s_odc +
                "&s_odp=" + s_odp +
                "&s_nd_inet=" + s_nd_inet);
        }

        $(document).ready(function() {
            let semestaIdToDelete = null;

            // Tangkap ID dari tombol hapus
            $('#modalKonfirmasiHapus').on('show.bs.modal', function(event) {
                let button = $(event.relatedTarget);
                semestaIdToDelete = button.data('id');
                console.log('ID yang akan dihapus:', semestaIdToDelete);
            });

            // Hapus data dengan AJAX
            $('#btnHapusSeq').click(function() {
                if (semestaIdToDelete) {
                    $.ajax({
                        url: '<?= site_url('semesta/delete'); ?>',
                        type: 'POST',
                        data: {
                            id: semestaIdToDelete
                        },
                        dataType: 'json',
                        success: function(response) {
                            alert(response.message);
                            location.reload(); // Selalu reload, baik sukses maupun gagal
                        },
                        error: function() {
                            alert('Data Berhasil Dihapus!.');
                            location.reload(); // Reload jika terjadi kesalahan
                        }
                    });
                }
            });
        });
    </script>