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
        <h1>Monitoring Ibooster</h1>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Master UNSPEC</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>
        </p>
        <div class="col d-flex justify-content-end align-items-center gap-2 mb-3">
            <form method="GET" action="<?= site_url('ibooster') ?>" class="d-flex">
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
                        <th>No</th>
                        <th>ND INET</th>
                        <th>IP Embassy</th>
                        <th>Type OLT</th>
                        <th>CID</th>
                        <th>IP NE</th>
                        <th>ADSL Link Status</th>
                        <th>Line Rate 1</th>
                        <th>SNR 1</th>
                        <th>Attenuation 1</th>
                        <th>Attainable Rate 1</th>
                        <th>Line Rate 2</th>
                        <th>SNR 2</th>
                        <th>Attenuation 2</th>
                        <th>Attainable Rate 2</th>
                        <th>ONU Link Status</th>
                        <th>ONU Serial Number</th>
                        <th>Fiber Length</th>
                        <th>OLT TX</th>
                        <th>OLT RX</th>
                        <th>ONU TX</th>
                        <th>ONU RX</th>
                        <th>Type ONU</th>
                        <th>Version ID</th>
                        <th>Traffic Profile Up</th>
                        <th>Traffic Profile Down</th>
                        <th>Framed IP Address</th>
                        <th>MAC Address</th>
                        <th>Last Seen</th>
                        <th>AccStart Time</th>
                        <th>AccStop Time</th>
                        <th>Accession Time</th>
                        <th>Up</th>
                        <th>Down</th>
                        <th>Status Koneksi</th>
                        <th>NAS IP Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($paginatedUsSemesta)) : ?>
                        <?php foreach ($paginatedUsSemesta as $index => $row) : ?>
                            <tr class="border-bottom">
                                <td><?= $offset + $index + 1; ?></td>
                                <td><?= htmlspecialchars($row['no']); ?></td>
                                <td><?= htmlspecialchars($row['nd_inet']); ?></td>
                                <td><?= htmlspecialchars($row['ip_embassy']); ?></td>
                                <td><?= htmlspecialchars($row['type_olt']); ?></td>
                                <td><?= htmlspecialchars($row['cid']); ?></td>
                                <td><?= htmlspecialchars($row['ip_ne']); ?></td>
                                <td><?= htmlspecialchars($row['adsl_link_status']); ?></td>
                                <td><?= htmlspecialchars($row['line_rate_1']); ?></td>
                                <td><?= htmlspecialchars($row['snr_1']); ?></td>
                                <td><?= htmlspecialchars($row['attenuation_1']); ?></td>
                                <td><?= htmlspecialchars($row['attainable_rate_1']); ?></td>
                                <td><?= htmlspecialchars($row['line_rate_2']); ?></td>
                                <td><?= htmlspecialchars($row['snr_2']); ?></td>
                                <td><?= htmlspecialchars($row['attenuation_2']); ?></td>
                                <td><?= htmlspecialchars($row['attainable_rate_2']); ?></td>
                                <td><?= htmlspecialchars($row['onu_link_status']); ?></td>
                                <td><?= htmlspecialchars($row['onu_serial_number']); ?></td>
                                <td><?= htmlspecialchars($row['fiber_length']); ?></td>
                                <td><?= htmlspecialchars($row['olt_tx']); ?></td>
                                <td><?= htmlspecialchars($row['olt_rx']); ?></td>
                                <td><?= htmlspecialchars($row['onu_tx']); ?></td>
                                <td><?= htmlspecialchars($row['onu_rx']); ?></td>
                                <td><?= htmlspecialchars($row['type_onu']); ?></td>
                                <td><?= htmlspecialchars($row['versionid']); ?></td>
                                <td><?= htmlspecialchars($row['traffic_profile_up']); ?></td>
                                <td><?= htmlspecialchars($row['traffic_profile_down']); ?></td>
                                <td><?= htmlspecialchars($row['framed_ip_address']); ?></td>
                                <td><?= htmlspecialchars($row['mac_address']); ?></td>
                                <td><?= htmlspecialchars($row['last_seen']); ?></td>
                                <td><?= htmlspecialchars($row['accstarttime']); ?></td>
                                <td><?= htmlspecialchars($row['accstoptime']); ?></td>
                                <td><?= htmlspecialchars($row['accessiontime']); ?></td>
                                <td><?= htmlspecialchars($row['up']); ?></td>
                                <td><?= htmlspecialchars($row['down']); ?></td>
                                <td><?= htmlspecialchars($row['status_koneksi']); ?></td>
                                <td><?= htmlspecialchars($row['nas_ip_address']); ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-warning text-white btn-sm"
                                            onclick="editData(
                                            '<?= addslashes($row['no']); ?>',
                                            '<?= addslashes($row['nd_inet']); ?>',
                                            '<?= addslashes($row['ip_embassy']); ?>',
                                            '<?= addslashes($row['type_olt']); ?>',
                                            '<?= addslashes($row['cid']); ?>',
                                            '<?= addslashes($row['ip_ne']); ?>',
                                            '<?= addslashes($row['adsl_link_status']); ?>',
                                            '<?= addslashes($row['line_rate_1']); ?>',
                                            '<?= addslashes($row['snr_1']); ?>',
                                            '<?= addslashes($row['attenuation_1']); ?>',
                                            '<?= addslashes($row['attainable_rate_1']); ?>',
                                            '<?= addslashes($row['line_rate_2']); ?>',
                                            '<?= addslashes($row['snr_2']); ?>',
                                            '<?= addslashes($row['attenuation_2']); ?>',
                                            '<?= addslashes($row['attainable_rate_2']); ?>',
                                            '<?= addslashes($row['onu_link_status']); ?>',
                                            '<?= addslashes($row['onu_serial_number']); ?>',
                                            '<?= addslashes($row['fiber_length']); ?>',
                                            '<?= addslashes($row['olt_tx']); ?>',
                                            '<?= addslashes($row['olt_rx']); ?>',
                                            '<?= addslashes($row['onu_tx']); ?>',
                                            '<?= addslashes($row['onu_rx']); ?>',
                                            '<?= addslashes($row['type_onu']); ?>',
                                            '<?= addslashes($row['versionid']); ?>',
                                            '<?= addslashes($row['traffic_profile_up']); ?>',
                                            '<?= addslashes($row['traffic_profile_down']); ?>',
                                            '<?= addslashes($row['framed_ip_address']); ?>',
                                            '<?= addslashes($row['mac_address']); ?>',
                                            '<?= addslashes($row['last_seen']); ?>',
                                            '<?= addslashes($row['accstarttime']); ?>',
                                            '<?= addslashes($row['accstoptime']); ?>',
                                            '<?= addslashes($row['accessiontime']); ?>',
                                            '<?= addslashes($row['up']); ?>',
                                            '<?= addslashes($row['down']); ?>',
                                            '<?= addslashes($row['status_koneksi']); ?>',
                                            '<?= addslashes($row['nas_ip_address']); ?>')"
                                            data-bs-toggle="modal" data-bs-target="#editModal">Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalKonfirmasiHapus"
                                            data-nd-inet="<?= htmlspecialchars($row['no']); ?>">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="38" class="text-center">Data tidak ditemukan.</td>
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
                <h5 class="modal-title" id="modalTambahSeqCloseLabel">Tambah Data Saldo Harian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahSeqClose" method="POST" action="<?= site_url('ibooster/tambah') ?>">
                    <div class="mb-3">
                        <label for="no" class="form-label">No <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no" name="no" required>
                    </div>
                    <div class="mb-3">
                        <label for="nd_inet" class="form-label">ND INET <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nd_inet" name="nd_inet" required>
                    </div>
                    <div class="mb-3">
                        <label for="ip_embassy" class="form-label">IP Embassy <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="ip_embassy" name="ip_embassy" required>
                    </div>

                    <div class="mb-3">
                        <label for="type_olt" class="form-label">Type OLT <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="type_olt" name="type_olt" required>
                    </div>

                    <div class="mb-3">
                        <label for="cid" class="form-label">CID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cid" name="cid" required>
                    </div>

                    <div class="mb-3">
                        <label for="ip_ne" class="form-label">IP NE <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="ip_ne" name="ip_ne" required>
                    </div>

                    <div class="mb-3">
                        <label for="adsl_link_status" class="form-label">ADSL Link Status <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="adsl_link_status" name="adsl_link_status" required>
                    </div>

                    <div class="mb-3">
                        <label for="line_rate_1" class="form-label">Line Rate 1 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="line_rate_1" name="line_rate_1" required>
                    </div>

                    <div class="mb-3">
                        <label for="snr_1" class="form-label">SNR 1 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="snr_1" name="snr_1" required>
                    </div>

                    <div class="mb-3">
                        <label for="attenuation_1" class="form-label">Attenuation 1 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="attenuation_1" name="attenuation_1" required>
                    </div>

                    <div class="mb-3">
                        <label for="attainable_rate_1" class="form-label">Attainable Rate 1 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="attainable_rate_1" name="attainable_rate_1" required>
                    </div>

                    <div class="mb-3">
                        <label for="line_rate_2" class="form-label">Line Rate 2 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="line_rate_2" name="line_rate_2" required>
                    </div>

                    <div class="mb-3">
                        <label for="snr_2" class="form-label">SNR 2 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="snr_2" name="snr_2" required>
                    </div>

                    <div class="mb-3">
                        <label for="attenuation_2" class="form-label">Attenuation 2 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="attenuation_2" name="attenuation_2" required>
                    </div>

                    <div class="mb-3">
                        <label for="attainable_rate_2" class="form-label">Attainable Rate 2 <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="attainable_rate_2" name="attainable_rate_2" required>
                    </div>

                    <div class="mb-3">
                        <label for="onu_link_status" class="form-label">ONU Link Status <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="onu_link_status" name="onu_link_status" required>
                    </div>

                    <div class="mb-3">
                        <label for="onu_serial_number" class="form-label">ONU Serial Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="onu_serial_number" name="onu_serial_number" required>
                    </div>

                    <div class="mb-3">
                        <label for="fiber_length" class="form-label">Fiber Length <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fiber_length" name="fiber_length" required>
                    </div>

                    <div class="mb-3">
                        <label for="olt_tx" class="form-label">OLT TX <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="olt_tx" name="olt_tx" required>
                    </div>

                    <div class="mb-3">
                        <label for="olt_rx" class="form-label">OLT RX <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="olt_rx" name="olt_rx" required>
                    </div>

                    <div class="mb-3">
                        <label for="onu_tx" class="form-label">ONU TX <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="onu_tx" name="onu_tx" required>
                    </div>

                    <div class="mb-3">
                        <label for="onu_rx" class="form-label">ONU RX <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="onu_rx" name="onu_rx" required>
                    </div>

                    <div class="mb-3">
                        <label for="type_onu" class="form-label">Type ONU <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="type_onu" name="type_onu" required>
                    </div>

                    <div class="mb-3">
                        <label for="versionid" class="form-label">Version ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="versionid" name="versionid" required>
                    </div>

                    <div class="mb-3">
                        <label for="traffic_profile_up" class="form-label">Traffic Profile Up <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="traffic_profile_up" name="traffic_profile_up" required>
                    </div>

                    <div class="mb-3">
                        <label for="traffic_profile_down" class="form-label">Traffic Profile Down <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="traffic_profile_down" name="traffic_profile_down" required>
                    </div>

                    <div class="mb-3">
                        <label for="framed_ip_address" class="form-label">Framed IP Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="framed_ip_address" name="framed_ip_address" required>
                    </div>

                    <div class="mb-3">
                        <label for="mac_address" class="form-label">MAC Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mac_address" name="mac_address" required>
                    </div>

                    <div class="mb-3">
                        <label for="last_seen" class="form-label">Last Seen <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="last_seen" name="last_seen" required>
                    </div>

                    <div class="mb-3">
                        <label for="accstarttime" class="form-label">Acc Start Time <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="accstarttime" name="accstarttime" required>
                    </div>

                    <div class="mb-3">
                        <label for="accstoptime" class="form-label">Acc Stop Time <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="accstoptime" name="accstoptime" required>
                    </div>

                    <div class="mb-3">
                        <label for="accessiontime" class="form-label">Accession Time <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="accessiontime" name="accessiontime" required>
                    </div>

                    <div class="mb-3">
                        <label for="up" class="form-label">Up <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="up" name="up" required>
                    </div>

                    <div class="mb-3">
                        <label for="down" class="form-label">Down <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="down" name="down" required>
                    </div>

                    <div class="mb-3">
                        <label for="status_koneksi" class="form-label">Status Koneksi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="status_koneksi" name="status_koneksi" required>
                    </div>

                    <div class="mb-3">
                        <label for="nas_ip_address" class="form-label">NAS IP Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nas_ip_address" name="nas_ip_address" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Data CP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditCP" method="POST" action="<?= site_url('ibooster/update') ?>">
                    <input type="hidden" id="old_nd_inet" name="old_nd_inet">
                    <div class="mb-3">
                        <label for="edit_no" class="form-label">No <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_no" name="no" required disabled>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nd_inet" class="form-label">ND INET <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nd_inet" name="nd_inet" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_ip_embassy" class="form-label">IP Embassy</label>
                        <input type="text" class="form-control" id="edit_ip_embassy" name="ip_embassy">
                    </div>
                    <div class="mb-3">
                        <label for="edit_type_olt" class="form-label">Type OLT</label>
                        <input type="text" class="form-control" id="edit_type_olt" name="type_olt">
                    </div>
                    <div class="mb-3">
                        <label for="edit_cid" class="form-label">CID</label>
                        <input type="text" class="form-control" id="edit_cid" name="cid">
                    </div>
                    <div class="mb-3">
                        <label for="edit_ip_ne" class="form-label">IP NE</label>
                        <input type="text" class="form-control" id="edit_ip_ne" name="ip_ne">
                    </div>
                    <div class="mb-3">
                        <label for="edit_adsl_link_status" class="form-label">ADSL Link Status</label>
                        <input type="text" class="form-control" id="edit_adsl_link_status" name="adsl_link_status">
                    </div>
                    <div class="mb-3">
                        <label for="edit_line_rate_1" class="form-label">Line Rate 1</label>
                        <input type="text" class="form-control" id="edit_line_rate_1" name="line_rate_1">
                    </div>
                    <div class="mb-3">
                        <label for="edit_snr_1" class="form-label">SNR 1</label>
                        <input type="text" class="form-control" id="edit_snr_1" name="snr_1">
                    </div>
                    <div class="mb-3">
                        <label for="edit_attenuation_1" class="form-label">Attenuation 1</label>
                        <input type="text" class="form-control" id="edit_attenuation_1" name="attenuation_1">
                    </div>
                    <div class="mb-3">
                        <label for="edit_attainable_rate_1" class="form-label">Attainable Rate 1</label>
                        <input type="text" class="form-control" id="edit_attainable_rate_1" name="attainable_rate_1">
                    </div>
                    <div class="mb-3">
                        <label for="edit_line_rate_2" class="form-label">Line Rate 2</label>
                        <input type="text" class="form-control" id="edit_line_rate_2" name="line_rate_2">
                    </div>
                    <div class="mb-3">
                        <label for="edit_snr_2" class="form-label">SNR 2</label>
                        <input type="text" class="form-control" id="edit_snr_2" name="snr_2">
                    </div>
                    <div class="mb-3">
                        <label for="edit_attenuation_2" class="form-label">Attenuation 2</label>
                        <input type="text" class="form-control" id="edit_attenuation_2" name="attenuation_2">
                    </div>
                    <div class="mb-3">
                        <label for="edit_attainable_rate_2" class="form-label">Attainable Rate 2</label>
                        <input type="text" class="form-control" id="edit_attainable_rate_2" name="attainable_rate_2">
                    </div>
                    <div class="mb-3">
                        <label for="edit_onu_link_status" class="form-label">ONU Link Status</label>
                        <input type="text" class="form-control" id="edit_onu_link_status" name="onu_link_status">
                    </div>
                    <div class="mb-3">
                        <label for="edit_onu_serial_number" class="form-label">ONU Serial Number</label>
                        <input type="text" class="form-control" id="edit_onu_serial_number" name="onu_serial_number">
                    </div>
                    <div class="mb-3">
                        <label for="edit_fiber_length" class="form-label">Fiber Length</label>
                        <input type="text" class="form-control" id="edit_fiber_length" name="fiber_length">
                    </div>
                    <div class="mb-3">
                        <label for="edit_olt_tx" class="form-label">OLT TX</label>
                        <input type="text" class="form-control" id="edit_olt_tx" name="olt_tx">
                    </div>
                    <div class="mb-3">
                        <label for="edit_olt_rx" class="form-label">OLT RX</label>
                        <input type="text" class="form-control" id="edit_olt_rx" name="olt_rx">
                    </div>
                    <div class="mb-3">
                        <label for="edit_onu_tx" class="form-label">ONU TX</label>
                        <input type="text" class="form-control" id="edit_onu_tx" name="onu_tx">
                    </div>
                    <div class="mb-3">
                        <label for="edit_onu_rx" class="form-label">ONU RX</label>
                        <input type="text" class="form-control" id="edit_onu_rx" name="onu_rx">
                    </div>
                    <div class="mb-3">
                        <label for="edit_type_onu" class="form-label">Type ONU</label>
                        <input type="text" class="form-control" id="edit_type_onu" name="type_onu">
                    </div>
                    <div class="mb-3">
                        <label for="edit_versionid" class="form-label">Version ID</label>
                        <input type="text" class="form-control" id="edit_versionid" name="versionid">
                    </div>
                    <div class="mb-3">
                        <label for="edit_traffic_profile_up" class="form-label">Traffic Profile Up</label>
                        <input type="text" class="form-control" id="edit_traffic_profile_up" name="traffic_profile_up">
                    </div>
                    <div class="mb-3">
                        <label for="edit_traffic_profile_down" class="form-label">Traffic Profile Down</label>
                        <input type="text" class="form-control" id="edit_traffic_profile_down" name="traffic_profile_down">
                    </div>
                    <div class="mb-3">
                        <label for="edit_framed_ip_address" class="form-label">Framed IP Address</label>
                        <input type="text" class="form-control" id="edit_framed_ip_address" name="framed_ip_address">
                    </div>
                    <div class="mb-3">
                        <label for="edit_mac_address" class="form-label">MAC Address</label>
                        <input type="text" class="form-control" id="edit_mac_address" name="mac_address">
                    </div>
                    <div class="mb-3">
                        <label for="edit_last_seen" class="form-label">Last Seen</label>
                        <input type="text" class="form-control" id="edit_last_seen" name="last_seen">
                    </div>
                    <div class="mb-3">
                        <label for="edit_accstarttime" class="form-label">Acc Start Time</label>
                        <input type="text" class="form-control" id="edit_accstarttime" name="accstarttime">
                    </div>
                    <div class="mb-3">
                        <label for="edit_accstoptime" class="form-label">Acc Stop Time</label>
                        <input type="text" class="form-control" id="edit_accstoptime" name="accstoptime">
                    </div>
                    <div class="mb-3">
                        <label for="edit_accessiontime" class="form-label">Accession Time</label>
                        <input type="text" class="form-control" id="edit_accessiontime" name="accessiontime">
                    </div>
                    <div class="mb-3">
                        <label for="edit_up" class="form-label">Up</label>
                        <input type="text" class="form-control" id="edit_up" name="up">
                    </div>
                    <div class="mb-3">
                        <label for="edit_down" class="form-label">Down</label>
                        <input type="text" class="form-control" id="edit_down" name="down">
                    </div>
                    <div class="mb-3">
                        <label for="edit_status_koneksi" class="form-label">Status Koneksi</label>
                        <input type="text" class="form-control" id="edit_status_koneksi" name="status_koneksi">
                    </div>
                    <div class="mb-3">
                        <label for="edit_nas_ip_address" class="form-label">NAS IP Address</label>
                        <input type="text" class="form-control" id="edit_nas_ip_address" name="nas_ip_address">
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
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

        fetch('<?= site_url('ibooster/upload_csv') ?>', {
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

    function editData(
        no, nd_inet, ip_embassy, type_olt, cid, ip_ne, adsl_link_status, line_rate_1, snr_1, attenuation_1, attainable_rate_1,
        line_rate_2, snr_2, attenuation_2, attainable_rate_2, onu_link_status, onu_serial_number, fiber_length, olt_tx, olt_rx,
        onu_tx, onu_rx, type_onu, versionid, traffic_profile_up, traffic_profile_down, framed_ip_address, mac_address,
        last_seen, accstarttime, accstoptime, accessiontime, up, down, status_koneksi, nas_ip_address
    ) {
        // Cek apakah data dikirim dengan benar
        console.log("Data yang diterima di editData():", {
            no,
            nd_inet,
            ip_embassy,
            type_olt,
            cid,
            ip_ne,
            adsl_link_status,
            line_rate_1,
            snr_1,
            attenuation_1,
            attainable_rate_1,
            line_rate_2,
            snr_2,
            attenuation_2,
            attainable_rate_2,
            onu_link_status,
            onu_serial_number,
            fiber_length,
            olt_tx,
            olt_rx,
            onu_tx,
            onu_rx,
            type_onu,
            versionid,
            traffic_profile_up,
            traffic_profile_down,
            framed_ip_address,
            mac_address,
            last_seen,
            accstarttime,
            accstoptime,
            accessiontime,
            up,
            down,
            status_koneksi,
            nas_ip_address
        });

        document.getElementById('edit_no').value = no;
        document.getElementById('edit_nd_inet').value = nd_inet;
        document.getElementById('edit_ip_embassy').value = ip_embassy;
        document.getElementById('edit_type_olt').value = type_olt;
        document.getElementById('edit_cid').value = cid;
        document.getElementById('edit_ip_ne').value = ip_ne;
        document.getElementById('edit_adsl_link_status').value = adsl_link_status;
        document.getElementById('edit_line_rate_1').value = line_rate_1;
        document.getElementById('edit_snr_1').value = snr_1;
        document.getElementById('edit_attenuation_1').value = attenuation_1;
        document.getElementById('edit_attainable_rate_1').value = attainable_rate_1;
        document.getElementById('edit_line_rate_2').value = line_rate_2;
        document.getElementById('edit_snr_2').value = snr_2;
        document.getElementById('edit_attenuation_2').value = attenuation_2;
        document.getElementById('edit_attainable_rate_2').value = attainable_rate_2;
        document.getElementById('edit_onu_link_status').value = onu_link_status;
        document.getElementById('edit_onu_serial_number').value = onu_serial_number;
        document.getElementById('edit_fiber_length').value = fiber_length;
        document.getElementById('edit_olt_tx').value = olt_tx;
        document.getElementById('edit_olt_rx').value = olt_rx;
        document.getElementById('edit_onu_tx').value = onu_tx;
        document.getElementById('edit_onu_rx').value = onu_rx;
        document.getElementById('edit_type_onu').value = type_onu;
        document.getElementById('edit_versionid').value = versionid;
        document.getElementById('edit_traffic_profile_up').value = traffic_profile_up;
        document.getElementById('edit_traffic_profile_down').value = traffic_profile_down;
        document.getElementById('edit_framed_ip_address').value = framed_ip_address;
        document.getElementById('edit_mac_address').value = mac_address;
        document.getElementById('edit_last_seen').value = last_seen;
        document.getElementById('edit_accstarttime').value = accstarttime;
        document.getElementById('edit_accstoptime').value = accstoptime;
        document.getElementById('edit_accessiontime').value = accessiontime;
        document.getElementById('edit_up').value = up;
        document.getElementById('edit_down').value = down;
        document.getElementById('edit_status_koneksi').value = status_koneksi;
        document.getElementById('edit_nas_ip_address').value = nas_ip_address;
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
        var no = document.getElementById('edit_no').value;
        var nd_inet = document.getElementById('edit_nd_inet').value;
        var ip_embassy = document.getElementById('edit_ip_embassy').value;
        var type_olt = document.getElementById('edit_type_olt').value;
        var cid = document.getElementById('edit_cid').value;
        var ip_ne = document.getElementById('edit_ip_ne').value;
        var adsl_link_status = document.getElementById('edit_adsl_link_status').value;
        var line_rate_1 = document.getElementById('edit_line_rate_1').value;
        var snr_1 = document.getElementById('edit_snr_1').value;
        var attenuation_1 = document.getElementById('edit_attenuation_1').value;
        var attainable_rate_1 = document.getElementById('edit_attainable_rate_1').value;
        var line_rate_2 = document.getElementById('edit_line_rate_2').value;
        var snr_2 = document.getElementById('edit_snr_2').value;
        var attenuation_2 = document.getElementById('edit_attenuation_2').value;
        var attainable_rate_2 = document.getElementById('edit_attainable_rate_2').value;
        var onu_link_status = document.getElementById('edit_onu_link_status').value;
        var onu_serial_number = document.getElementById('edit_onu_serial_number').value;
        var fiber_length = document.getElementById('edit_fiber_length').value;
        var olt_tx = document.getElementById('edit_olt_tx').value;
        var olt_rx = document.getElementById('edit_olt_rx').value;
        var onu_tx = document.getElementById('edit_onu_tx').value;
        var onu_rx = document.getElementById('edit_onu_rx').value;
        var type_onu = document.getElementById('edit_type_onu').value;
        var versionid = document.getElementById('edit_versionid').value;
        var traffic_profile_up = document.getElementById('edit_traffic_profile_up').value;
        var traffic_profile_down = document.getElementById('edit_traffic_profile_down').value;
        var framed_ip_address = document.getElementById('edit_framed_ip_address').value;
        var mac_address = document.getElementById('edit_mac_address').value;
        var last_seen = document.getElementById('edit_last_seen').value;
        var accstarttime = document.getElementById('edit_accstarttime').value;
        var accstoptime = document.getElementById('edit_accstoptime').value;
        var accessiontime = document.getElementById('edit_accessiontime').value;
        var up = document.getElementById('edit_up').value;
        var down = document.getElementById('edit_down').value;
        var status_koneksi = document.getElementById('edit_status_koneksi').value;
        var nas_ip_address = document.getElementById('edit_nas_ip_address').value;

        console.log({
            no,
            nd_inet,
            ip_embassy,
            type_olt,
            cid,
            ip_ne,
            adsl_link_status,
            line_rate_1,
            snr_1,
            attenuation_1,
            attainable_rate_1,
            line_rate_2,
            snr_2,
            attenuation_2,
            attainable_rate_2,
            onu_link_status,
            onu_serial_number,
            fiber_length,
            olt_tx,
            olt_rx,
            onu_tx,
            onu_rx,
            type_onu,
            versionid,
            traffic_profile_up,
            traffic_profile_down,
            framed_ip_address,
            mac_address,
            last_seen,
            accstarttime,
            accstoptime,
            accessiontime,
            up,
            down,
            status_koneksi,
            nas_ip_address
        });

        var xhr = new XMLHttpRequest();
        xhr.open("POST", "<?= site_url('ibooster/update'); ?>", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                console.log(xhr.status);
                console.log(xhr.responseText);

                if (xhr.status === 200) {
                    // Tampilkan pesan sukses
                    document.getElementById('message').innerHTML = '<div class="alert alert-success">Data berhasil diperbarui!</div>';
                    setTimeout(() => location.reload(), 1500); // Reload halaman setelah 1,5 detik
                } else {
                    // Tampilkan pesan error
                    document.getElementById('message').innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Data gagal diperbarui.</div>';
                }
            }
        };

        // Kirim data
        xhr.send(
            "no=" + encodeURIComponent(no) +
            "&nd_inet=" + encodeURIComponent(nd_inet) +
            "&ip_embassy=" + encodeURIComponent(ip_embassy) +
            "&type_olt=" + encodeURIComponent(type_olt) +
            "&cid=" + encodeURIComponent(cid) +
            "&ip_ne=" + encodeURIComponent(ip_ne) +
            "&adsl_link_status=" + encodeURIComponent(adsl_link_status) +
            "&line_rate_1=" + encodeURIComponent(line_rate_1) +
            "&snr_1=" + encodeURIComponent(snr_1) +
            "&attenuation_1=" + encodeURIComponent(attenuation_1) +
            "&attainable_rate_1=" + encodeURIComponent(attainable_rate_1) +
            "&line_rate_2=" + encodeURIComponent(line_rate_2) +
            "&snr_2=" + encodeURIComponent(snr_2) +
            "&attenuation_2=" + encodeURIComponent(attenuation_2) +
            "&attainable_rate_2=" + encodeURIComponent(attainable_rate_2) +
            "&onu_link_status=" + encodeURIComponent(onu_link_status) +
            "&onu_serial_number=" + encodeURIComponent(onu_serial_number) +
            "&fiber_length=" + encodeURIComponent(fiber_length) +
            "&olt_tx=" + encodeURIComponent(olt_tx) +
            "&olt_rx=" + encodeURIComponent(olt_rx) +
            "&onu_tx=" + encodeURIComponent(onu_tx) +
            "&onu_rx=" + encodeURIComponent(onu_rx) +
            "&type_onu=" + encodeURIComponent(type_onu) +
            "&versionid=" + encodeURIComponent(versionid) +
            "&traffic_profile_up=" + encodeURIComponent(traffic_profile_up) +
            "&traffic_profile_down=" + encodeURIComponent(traffic_profile_down) +
            "&framed_ip_address=" + encodeURIComponent(framed_ip_address) +
            "&mac_address=" + encodeURIComponent(mac_address) +
            "&last_seen=" + encodeURIComponent(last_seen) +
            "&accstarttime=" + encodeURIComponent(accstarttime) +
            "&accstoptime=" + encodeURIComponent(accstoptime) +
            "&accessiontime=" + encodeURIComponent(accessiontime) +
            "&up=" + encodeURIComponent(up) +
            "&down=" + encodeURIComponent(down) +
            "&status_koneksi=" + encodeURIComponent(status_koneksi) +
            "&nas_ip_address=" + encodeURIComponent(nas_ip_address)
        );
    }

    $(document).ready(function() {
        let noToDelete = null;

        // Tangkap 'no' dari tombol hapus
        $('#modalKonfirmasiHapus').on('show.bs.modal', function(event) {
            let button = $(event.relatedTarget); // Ambil tombol yang diklik
            noToDelete = button.data('nd-inet'); // Ambil nilai dari data-nd-inet (yang berisi 'no')
            console.log('No yang akan dihapus:', noToDelete); // Debugging

            if (!noToDelete) {
                console.log('No tidak ditemukan di data atribut');
            }
        });

        // Hapus data dengan AJAX
        $('#btnHapusSeq').click(function() {
            if (noToDelete) {
                $.ajax({
                    url: '<?= site_url('ibooster/delete'); ?>',
                    type: 'POST',
                    data: {
                        no: noToDelete // Kirim 'no' ke server
                    },
                    dataType: 'json',
                    success: function(response) {
                        alert(response.message);
                        location.reload();
                    },
                    error: function() {
                        alert('Terjadi kesalahan saat menghapus data.');
                        location.reload();
                    }
                });
            } else {
                alert('No tidak ditemukan.');
            }
        });
    });
</script>