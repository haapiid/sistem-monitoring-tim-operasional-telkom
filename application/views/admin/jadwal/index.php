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
        <h1>Daftar Jadwal</h1>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>
        </p>
        <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
            <form method="GET" action="<?= site_url('jadwal') ?>" class="d-flex">
                <div class="input-group" style="max-width: 250px;">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" placeholder="Search" name="search"
                        value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                </div>
            </form>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
                <i class="bi bi-plus-circle"></i> Tambah
            </button>
            <button class="btn btn-success" onclick="toggleUploadCard()">
                <i class="bi bi-file-earmark-arrow-up"></i> Upload CSV
            </button>
        </div>
        <?php
        $perPage = 25;
        $page = isset($_GET['page']) ? $_GET['page'] : 1;
        $offset = ($page - 1) * $perPage;
        $totalData = count($jadwal);
        $totalPages = ceil($totalData / $perPage);
        $paginatedJadwal = array_slice($jadwal, $offset, $perPage);
        ?>
        <div class="table-responsive">
            <table class="table table-borderless m-0 border">
                <thead class="bg-secondary text-white rounded-top">
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Teknisi</th>
                        <th>Tanggal</th>
                        <th>Sektor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($paginatedJadwal)) : ?>
                        <?php foreach ($paginatedJadwal as $index => $row) : ?>
                            <tr class="border-bottom">
                                <td><?= $offset + $index + 1; ?></td>
                                <td><?= $row['nik_teknisi']; ?></td>
                                <td><?= $row['nama_teknisi']; ?></td>
                                <td><?= $row['tgl']; ?></td>
                                <td><?= $row['sektor']; ?></td>
                                <td><?= $row['status']; ?></td>
                                <td>
                                    <button class="btn btn-warning text-white btn-sm    " data-bs-toggle="modal" data-bs-target="#modalEditJadwal" data-id-jadwal="91">
                                        Edit
                                    </button>
                                    <a href="<?= site_url('jadwal/delete/' . $row['id']); ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center">Data tidak ditemukan.</td>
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

<div class="modal fade" id="modalTambahJadwal" tabindex="-1" aria-labelledby="modalTambahJadwalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahJadwalLabel">Tambah Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahJadwal" action="<?= site_url('jadwal/tambah_jadwal') ?>" method="POST">
                    <div class="mb-3">
                        <label for="tambah_sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                        <select class="form-select" id="tambah_sektor" name="sektor" required>
                            <option value="" disabled selected>-- Pilih Sektor --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tambah_nik_teknisi" class="form-label">Teknisi<span class="text-danger">*</span></label>
                        <select class="form-select" id="tambah_nik_teknisi" name="nik_teknisi" required>
                            <option value="" disabled selected>-- Pilih Teknisi --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tambah_tgl" class="form-label">Tanggal<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tambah_tgl" name="tgl" required>
                    </div>

                    <div class="mb-3">
                        <label for="tambah_status" class="form-label">Status<span class="text-danger">*</span></label>
                        <select class="form-select" id="tambah_status" name="status" required>
                            <option value=""> Pilih Status </option>
                            <option value="M">Masuk</option>
                            <option value="I">Izin</option>
                            <option value="L">Libur</option>
                            <option value="R">Resign</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" onclick="submitTambahJadwal()">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Jadwal -->
<div class="modal fade" id="modalEditJadwal" tabindex="-1" aria-labelledby="modalEditJadwalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditJadwalLabel">Edit Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditJadwal" action="<?= site_url('jadwal/update') ?>" method="POST">
                    <input type="hidden" id="edit_id" name="id">

                    <div class="mb-3">
                        <label for="edit_sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_sektor" name="sektor" required>
                            <option value="" disabled selected>-- Pilih Sektor --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_nik_teknisi" class="form-label">Teknisi<span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_nik_teknisi" name="nik_teknisi" required>
                            <option value="" disabled selected>-- Pilih Teknisi --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_tgl" class="form-label">Tanggal<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="edit_tgl" name="tgl" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status<span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="">Pilih Status</option>
                            <option value="M">Masuk</option>
                            <option value="I">Izin</option>
                            <option value="L">Libur</option>
                            <option value="R">Resign</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" onclick="submitEditJadwal()">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Global variables to store the selected file and form data
    let selectedFile = null;

    // Toggle visibility of the upload card
    function toggleUploadCard() {
        const card = document.getElementById('uploadCard');
        card.style.display = card.style.display === 'none' || card.style.display === '' ? 'block' : 'none';
    }

    // Trigger file input when drag area is clicked
    document.querySelector('.drag-area').addEventListener('click', () => {
        document.getElementById('fileInput').click();
    });

    // Handle file selection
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

    // Remove selected file
    function removeFile() {
        selectedFile = null;
        document.getElementById('fileInput').value = "";
        document.getElementById('fileInfo').style.display = 'none';
        document.getElementById('fileText').style.display = 'block';
    }

    // Upload the CSV file
    function uploadCSV() {
        if (!selectedFile) {
            alert("Please select a CSV file first.");
            return;
        }

        const formData = new FormData();
        formData.append('file', selectedFile);

        fetch('<?= site_url('jadwal/upload_csv') ?>', {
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

    // Initialize add and edit schedule modal forms
    document.addEventListener("DOMContentLoaded", function() {
        // Event listener for selecting sector in add form
        document.getElementById("modalTambahJadwal").addEventListener("show.bs.modal", function() {
            loadSektor("tambah_sektor");
        });

        document.getElementById("modalEditJadwal").addEventListener("show.bs.modal", function(event) {
            const button = event.relatedTarget; // Mengambil tombol yang membuka modal
            const idJadwal = button.getAttribute('data-id-jadwal'); // Mengambil ID jadwal dari tombol
            loadEditJadwal(idJadwal); // Memanggil fungsi untuk memuat data jadwal
        });



        // Event listener for sector change in add form
        document.getElementById("tambah_sektor").addEventListener("change", function() {
            let sektorId = this.value;
            loadTeknisi(sektorId, "tambah_nik_teknisi");
        });

        // Event listener for sector change in edit form
        document.getElementById("edit_sektor").addEventListener("change", function() {
            let sektorId = this.value;
            loadTeknisi(sektorId, "edit_nik_teknisi");
        });
    });

    // Load the sectors into dropdown
    function loadSektor(elementId) {
        fetch("<?= site_url('jadwal/get_sektor'); ?>")
            .then(response => response.json())
            .then(data => {
                if (data.status === "error") {
                    console.error("Error loading sector:", data.message);
                    alert("Error loading sector: " + data.message);
                    return;
                }
                let sektorDropdown = document.getElementById(elementId);
                sektorDropdown.innerHTML = '<option value="" disabled selected>-- Select Sector --</option>';
                data.forEach(sektor => {
                    sektorDropdown.innerHTML += `<option value="${sektor.id}">${sektor.sektor}</option>`;
                });
            })
            .catch(error => {
                console.error("Error loading sectors:", error);
                alert("Error loading sectors.");
            });
    }

    // Load technicians based on selected sector
    function loadTeknisi(sektorId, elementId) {
        fetch("<?= site_url('jadwal/get_teknisi_by_sektor/'); ?>" + sektorId)
            .then(response => response.json())
            .then(data => {
                if (data.status === "error") {
                    console.error("Error loading technicians:", data.message);
                    alert("Error loading technicians: " + data.message);
                    return;
                }
                let teknisiDropdown = document.getElementById(elementId);
                teknisiDropdown.innerHTML = '<option value="" disabled selected>-- Select Technician --</option>';
                data.forEach(teknisi => {
                    teknisiDropdown.innerHTML += `<option value="${teknisi.nik_teknisi}">${teknisi.nama_teknisi}</option>`;
                });
            })
            .catch(error => {
                console.error("Error loading technicians:", error);
                alert("Error loading technicians.");
            });
    }

    // Add new schedule
    function submitTambahJadwal() {
        const nik_teknisi = document.getElementById('tambah_nik_teknisi').value;
        const sektor = document.getElementById('tambah_sektor').value;
        const tgl = document.getElementById('tambah_tgl').value;
        const status = document.getElementById('tambah_status').value;

        if (!nik_teknisi || !sektor || !tgl || !status) {
            alert("All fields must be filled.");
            return;
        }

        const formData = new FormData();
        formData.append('nik_teknisi', nik_teknisi);
        formData.append('sektor', sektor);
        formData.append('tgl', tgl);
        formData.append('status', status);

        fetch("<?= site_url('jadwal/tambah_jadwal'); ?>", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    alert("Schedule added successfully!");
                    location.reload();
                } else {
                    alert("Failed to add schedule: " + data.message);
                }
            })
            .catch(error => {
                console.error("Error submitting schedule:", error);
                alert("Error submitting schedule data.");
            });
    }

    function loadEditJadwal(id) {
        if (!id) {
            alert("ID jadwal tidak ditemukan.");
            return;
        }

        fetch("<?= site_url('jadwal/get_jadwal_by_id/') ?>" + id)
            .then(response => response.json())
            .then(data => {
                if (data.status === "error") {
                    alert("Error loading schedule data.");
                    return;
                }

                jadwal = data.jadwal;
                const teknisiList = data.teknisi;
                const sektor = data.sektor;
                const allSectors = data.all_sektor;

                // Isi data ke form
                document.getElementById("edit_id").value = jadwal.id;


                // Mengisi dropdown sektor
                const sektorDropdown = document.getElementById("edit_sektor");
                sektorDropdown.innerHTML = ''; // Kosongkan dulu opsi yang ada

                allSectors.forEach(item => {
                    let sektorOption = document.createElement("option");
                    sektorOption.value = item.id; // Menyimpan ID sektor
                    sektorOption.textContent = item.sektor; // Menampilkan nama sektor

                    // Tandai sektor yang dipilih
                    if (item.id == jadwal.sektor) {
                        sektorOption.selected = true; // Sektor yang dipilih akan terpilih
                    }

                    sektorDropdown.appendChild(sektorOption);
                });

                let sektorOption = document.createElement("option");
                sektorOption.value = jadwal.sektor;
                sektorOption.textContent = sektor.sektor; // Nama sektor dari jadwal
                sektorDropdown.appendChild(sektorOption);

                // Memuat teknisi berdasarkan sektor
                const teknisiDropdown = document.getElementById("edit_nik_teknisi");
                teknisiDropdown.innerHTML = ''; // Kosongkan dulu opsi yang ada
                teknisiList.forEach(teknisi => {
                    let teknisiOption = document.createElement("option");
                    teknisiOption.value = teknisi.nik_teknisi;
                    teknisiOption.textContent = teknisi.nama_teknisi; // Nama teknisi
                    teknisiDropdown.appendChild(teknisiOption);
                });

                // Pilih teknisi yang sesuai
                document.getElementById("edit_nik_teknisi").value = jadwal.nik_teknisi;

                // Isi tanggal dan status
                document.getElementById("edit_tgl").value = jadwal.tgl;
                document.getElementById("edit_status").value = jadwal.status;
            })
            .catch(error => {
                alert("Error loading schedule data.");
                console.error(error);
            });
    }


    function submitEditJadwal() {
        const id = document.getElementById('edit_id').value; // Ganti edit_id_jadwal menjadi edit_id
        const nik_teknisi = document.getElementById('edit_nik_teknisi').value;
        const sektor = document.getElementById('edit_sektor').value;
        const tgl = document.getElementById('edit_tgl').value;
        const status = document.getElementById('edit_status').value;

        if (!nik_teknisi || !sektor || !tgl || !status) {
            alert("All fields must be filled.");
            return;
        }

        const formData = new FormData();
        formData.append('id', id); // Ganti id_jadwal menjadi id
        formData.append('nik_teknisi', nik_teknisi);
        formData.append('sektor', sektor);
        formData.append('tgl', tgl);
        formData.append('status', status);

        fetch("<?= site_url('jadwal/edit_jadwal'); ?>", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    alert("Schedule updated successfully!");
                    location.reload();
                } else {
                    alert("Failed to update schedule: " + data.message);
                }
            })
            .catch(error => {
                console.error("Error submitting updated schedule:", error);
                alert("Error submitting updated schedule.");
            });
    }
</script>