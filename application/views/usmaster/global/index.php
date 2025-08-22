<style>
    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 8px;
    }

    th {
        background-color: #FFA500;
        color: white;
        white-space: nowrap;
    }

    .sub-header {
        background-color: #FF8C66;
        color: white;
    }

    .sub-total,
    .total {
        background-color: #336699;
        color: white;
        font-weight: bold;
    }

    .sub-total {
        background-color: #6699CC;
    }
</style>

<div class="main-content ps-0">
    <div class="p-3">
        <div class="container mt-5">

            <h1 id="title" class="mb-4 text-left">UNSPEC Global</h1>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item">UNSPEC</li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($judul); ?></li>
                </ol>
            </nav>

            <form method="get" class="row g-3" id="filterForm" enctype="multipart/form-data">
                <div class="col-md-2">
                    <label for="periode_awal" class="form-label">Periode Awal:</label>
                    <input type="date" name="periode_awal" id="periode_awal" class="form-control" value="<?php echo htmlspecialchars($this->input->get('periode_awal')); ?>">
                </div>
                <div class="col-md-2">
                    <label for="periode_akhir" class="form-label">Periode Akhir:</label>
                    <input type="date" name="periode_akhir" id="periode_akhir" class="form-control" value="<?php echo htmlspecialchars($this->input->get('periode_akhir')); ?>">
                </div>
                <div class="col-md-2">
                    <label for="jenis_saldo" class="form-label">Jenis Saldo:</label>
                    <select name="jenis_saldo" id="jenis_saldo" class="form-select">
                        <option value="">-- Pilih Jenis Saldo --</option>
                        <option value="NON WARRANTY" <?php echo ($this->input->get('jenis_saldo') == 'NON WARRANTY') ? 'selected' : ''; ?>>Non Warranty</option>
                        <option value="WARRANTY" <?php echo ($this->input->get('jenis_saldo') == 'WARRANTY') ? 'selected' : ''; ?>>Warranty</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="search" class="form-label">Search:</label>
                    <input type="text" name="search" id="search" class="form-control" value="<?php echo htmlspecialchars($this->input->get('search')); ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="<?php echo base_url('Globalus/export_unspec_csv?' . http_build_query($_GET)); ?>" class="btn btn-success w-100">Cetak CSV</a>
                </div>
            </form>

            <div class="table-responsive mt-4" id="dataTable">
                <table>
                    <thead>
                        <tr>
                            <th>KEMUNCULAN</th>
                            <th>ND</th>
                            <th>CP</th>
                            <th>SEKTOR</th>
                            <th>NODE IP | SHELF | SLOT | PORT</th>
                            <th>STO</th>
                            <th>ODC</th>
                            <th>ODP</th>
                            <th>JENIS SALDO</th>
                            <th>TYPE PELANGGAN</th>
                            <th>FLAG HVC</th>
                            <th>ONU RX</th>
                            <th>FLAG HU</th>
                            <th>NAMA TEKNISI</th>
                            <th>JENIS TEKNISI</th>
                            <th>STATUS</th>
                            <th>SUB SEG CLOSE</th>
                            <th>SEG CLOSE</th>
                            <th>DETAIL</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php if (!empty($unspec_data)): ?>
                            <?php foreach ($unspec_data as $row) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['kemunculan']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nd']); ?></td>
                                    <td><?php echo htmlspecialchars($row['cp']); ?></td>
                                    <td><?php echo htmlspecialchars($row['sektor']); ?></td>
                                    <td><?php echo htmlspecialchars($row['NODE IP | SHELF | SLOT | PORT']); ?></td>
                                    <td><?php echo htmlspecialchars($row['sto']); ?></td>
                                    <td><?php echo htmlspecialchars($row['odc']); ?></td>
                                    <td><?php echo htmlspecialchars($row['odp']); ?></td>
                                    <td><?php echo htmlspecialchars($row['jenis saldo']); ?></td>
                                    <td><?php echo htmlspecialchars($row['type pelanggan']); ?></td>
                                    <td><?php echo htmlspecialchars($row['flag hvc']); ?></td>
                                    <td><?php echo htmlspecialchars($row['onu rx']); ?></td>
                                    <td><?php echo htmlspecialchars($row['onu rx']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama teknisi']); ?></td>
                                    <td><?php echo htmlspecialchars($row['jenis teknisi']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td><?php echo htmlspecialchars($row['sub seg close']); ?></td>
                                    <td><?php echo htmlspecialchars($row['seg close']); ?></td>
                                    <td><?php echo htmlspecialchars($row['detail']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="19">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
    document.getElementById('filterForm').addEventListener('submit', function(event) {
        const periodeAwal = document.getElementById('periode_awal').value;
        const periodeAkhir = document.getElementById('periode_akhir').value;

        if (periodeAwal && periodeAkhir && periodeAwal > periodeAkhir) {
            alert('Periode awal tidak boleh lebih besar dari periode akhir.');
            event.preventDefault();
        }
    });

    document.addEventListener('DOMContentLoaded', async function() {
        // Opsi status dengan warna badge
        const statusOptions = {
            '-': '#ccc',
            'Order': '#7BD3EA',
            'Close': '#A1EEBD',
            'Reopen': '#F6F7C4',
            'KENDALA PELANGGAN (RUKOS / MENOLAK)': '#FFB996',
            'KENDALA TEKNIS (DIST UNS / LOS | FE UNS / LOS)': '#FFCF81',
            'Cabut Layanan': '#D37676'
        };

        // Ambil data teknisi dan subsegclose dari server
        const teknisiData = await fetchData('<?= base_url('Globalus/get_teknisi') ?>');
        const subsegCloseData = await fetchData('<?= base_url('Globalus/get_subsegclose') ?>');

        // Fungsi ambil data dari server
        async function fetchData(url) {
            try {
                const response = await fetch(url);
                return await response.json();
            } catch (error) {
                console.error('Error fetching data:', error);
                return [];
            }
        }

        // Fungsi membuat dropdown
        function createDropdown(options, selectedValue) {
            const select = document.createElement('select');
            options.forEach(option => {
                const optionElement = document.createElement('option');
                optionElement.value = option.value;
                optionElement.textContent = option.label;
                if (option.value === selectedValue) {
                    optionElement.selected = true;
                }
                select.appendChild(optionElement);
            });
            return select;
        }

        // Loop pada setiap baris tabel
        const rows = document.querySelectorAll('#tableBody tr');

        rows.forEach(row => {
            const ndCell = row.cells[1]; // Kolom ND (index 1)
            const statusCell = row.cells[15]; // Kolom Status (index 15)
            const teknisiCell = row.cells[13]; // Kolom Nama Teknisi (index 16)
            const jenisCell = row.cells[14]; // Kolom Jenis Teknisi (index 17)
            const subsegCell = row.cells[16]; // Kolom Sub Seg Close (index 18)
            const segCell = row.cells[17]; // Kolom Seg Close (index 19)
            const detailCell = row.cells[18]; // Kolom Detail (index 20)

            const ndValue = ndCell.textContent.trim();

            // 1. Status - Ubah menjadi dropdown saat double click
            if (statusCell) {
                const originalStatus = statusCell.textContent.trim();
                statusCell.innerHTML = createBadge(originalStatus, statusOptions);

                statusCell.addEventListener('dblclick', () => {
                    const select = createDropdown(Object.entries(statusOptions).map(([label, _]) => ({
                        value: label,
                        label: label
                    })), originalStatus);

                    statusCell.innerHTML = '';
                    statusCell.appendChild(select);
                    select.focus();

                    select.addEventListener('blur', () => {
                        const newStatus = select.value;
                        statusCell.innerHTML = createBadge(newStatus, statusOptions);
                        updateData('update_status', {
                            nd: ndValue,
                            status: newStatus
                        });
                    });
                });
            }

            // 2. Nama Teknisi - Ubah menjadi dropdown dan sesuaikan jenis teknisi
            if (teknisiCell) {
                const originalTeknisi = teknisiCell.textContent.trim();
                const teknisiOptions = teknisiData.map(item => ({
                    value: item.nik_teknisi,
                    label: item.nama_teknisi
                }));

                teknisiCell.addEventListener('dblclick', () => {
                    const select = createDropdown(teknisiOptions, originalTeknisi);
                    teknisiCell.innerHTML = '';
                    teknisiCell.appendChild(select);
                    select.focus();

                    select.addEventListener('change', () => {
                        const selectedNik = select.value;
                        const selectedTeknisi = teknisiData.find(item => item.nik_teknisi === selectedNik);

                        // Sesuaikan jenis teknisi otomatis
                        jenisCell.textContent = selectedTeknisi ? selectedTeknisi.jenis_teknisi : '-';
                    });

                    select.addEventListener('blur', () => {
                        teknisiCell.textContent = select.options[select.selectedIndex].text;
                        updateData('update_teknisi', {
                            nd: ndValue,
                            nik_teknisi: select.value
                        });
                    });
                });
            }

            // 3. Sub Seg Close - Ubah menjadi dropdown dan sesuaikan Seg Close
            if (subsegCell) {
                const originalSubSeg = subsegCell.textContent.trim();
                const subsegOptions = subsegCloseData.map(item => ({
                    value: item.id,
                    label: item.sub_segment
                }));

                subsegCell.addEventListener('dblclick', () => {
                    const select = createDropdown(subsegOptions, originalSubSeg);
                    subsegCell.innerHTML = '';
                    subsegCell.appendChild(select);
                    select.focus();

                    select.addEventListener('change', () => {
                        const selectedId = parseInt(select.value, 10);
                        const selectedSubSeg = subsegCloseData.find(item => item.id == selectedId);

                        // Update Sub Seg Close
                        subsegCell.textContent = selectedSubSeg ? selectedSubSeg.sub_segment : '-';

                        // Sesuaikan Seg Close otomatis
                        segCell.textContent = selectedSubSeg ? selectedSubSeg.segment : '-';
                    });

                    select.addEventListener('blur', () => {
                        updateData('update_subsegclose', {
                            nd: ndValue,
                            subsegclose_id: parseInt(select.value, 10)
                        });
                    });
                });
            }

            // 4. Detail - Ubah menjadi textarea
            if (detailCell) {
                const originalDetail = detailCell.textContent.trim();

                detailCell.addEventListener('dblclick', () => {
                    const textarea = document.createElement('textarea');
                    textarea.value = originalDetail;
                    textarea.style.width = '100%';
                    detailCell.innerHTML = '';
                    detailCell.appendChild(textarea);
                    textarea.focus();

                    textarea.addEventListener('blur', () => {
                        detailCell.textContent = textarea.value;
                        updateData('update_detail', {
                            nd: ndValue,
                            detail: textarea.value
                        });
                    });
                });
            }
        });

        // Fungsi untuk membuat badge
        function createBadge(value, options) {
            return `<span class="badge" style="background-color: ${options[value] || '#ccc'}; color: #000; padding: 4px 8px; border-radius: 12px; cursor: pointer;">${value}</span>`;
        }

        // Fungsi untuk mengirim data ke server
        async function updateData(endpoint, payload) {
            try {
                const response = await fetch(`<?= base_url('Globalus/') ?>${endpoint}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const result = await response.json();
                console.log('Update Success:', result);
            } catch (error) {
                console.error('Error updating data:', error);
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('#tableBody tr');

        rows.forEach(row => {
            const onuRxCell = row.cells[12];

            if (onuRxCell) {
                let onuRxValue = parseFloat(onuRxCell.textContent.trim());

                if (!isNaN(onuRxValue)) {
                    if (onuRxValue >= -12.99) {
                        onuRxCell.textContent = 'UPPER';
                    } else if (onuRxValue >= -23.99 && onuRxValue < -13.00) {
                        onuRxCell.textContent = 'SPEC';
                    } else {
                        onuRxCell.textContent = 'UNSPEC';
                    }
                } else {
                    onuRxCell.textContent = 'TDD';
                }
            }
        });
    });

    // private

    // function export_csv($data) {
    //     header('Content-Type: text/csv');
    //     header('Content-Disposition: attachment;filename="unspec_data.csv"');

    //     $output = fopen('php://output', 'w');

    //     // Header kolom
    //     fputcsv($output, [
    //         'KEMUNCULAN', 'ND', 'CP', 'SEKTOR', 'NODE IP | SHELF | SLOT | PORT', 'STO',
    //         'ODC', 'ODP', 'JENIS SALDO', 'TYPE PELANGGAN', 'FLAG HVC', 'ONU RX', 'FLAG HU',
    //         'NAMA TEKNISI', 'JENIS TEKNISI', 'STATUS', 'SUB SEG CLOSE', 'SEG CLOSE', 'DETAIL'
    //     ]);

    //     // Isi data
    //     foreach($data as $row) {
    //         fputcsv($output, [
    //             $row['kemunculan'],
    //             $row['nd'],
    //             $row['cp'],
    //             $row['sektor'],
    //             $row['NODE IP | SHELF | SLOT | PORT'],
    //             $row['sto'],
    //             $row['odc'],
    //             $row['odp'],
    //             $row['jenis saldo'],
    //             $row['type pelanggan'],
    //             $row['flag hvc'],
    //             $row['onu rx'],
    //             $row['onu rx'], // flag HU
    //             $row['nama teknisi'],
    //             $row['jenis teknisi'],
    //             $row['status'],
    //             $row['sub seg close'],
    //             $row['seg close'],
    //             $row['detail'],
    //         ]);
    //     }

    //     fclose($output);
    //     exit;
    // }
</script>