<style>
    .main-content {
        width: 100%;
        overflow-x: auto;
    }

    .thead-green th {
        background-color: #28a745 !important;
        color: white !important;
        font-weight: bold;
        /* Menebalkan teks pada thead */
    }

    .main-content table {
        font-size: 12px;
        width: 100%;
        border-collapse: collapse;
    }

    .main-content th,
    .main-content td {
        padding: 8px;
        text-align: center;
        border: 1px solid #ddd;
        white-space: nowrap;
    }

    .main-content tbody tr:last-child {
        background-color: #6c757d !important;
        /* Secondary */
        color: white !important;
    }

    .main-content tbody tr td:last-child {
        background-color: #6c757d !important;
        /* Secondary */
        color: white !important;
    }

    .main-content tbody tr:last-child td {
        color: white !important;
    }

    .avg-row {
        background-color: #f8f9fa;
        font-weight: bold;
    }

    .wilsus-row {
        background-color: white !important;
        font-weight: bold;
        color: black !important;
        text-align: right;
    }

    .witel-row {
        background-color: black !important;
        font-weight: bold;
        color: white !important;
        text-align: right;
    }

    .thead-green th {
        background-color: #28a745 !important;
        /* Hijau */
        color: white !important;
        /* Teks putih */
        font-weight: bold;
        /* Teks tebal */
    }

    /* Styling untuk kolom AVG */
    .avg-column {
        background-color: #6c757d !important;
        /* Warna abu-abu */
        color: white !important;
        /* Teks putih */
        text-align: center !important;
        /* Teks rata tengah */
    }
</style>

<div class="main-content col ps-0">
    <div class="p-3">
        <h1 class="text-left">Monthly</h1>
        <p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item">Assurance</li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
                </ol>
            </nav>
            </p>
        <div class="mb-4">
            <form method="GET" action="<?= site_url('monthly') ?>" class="d-flex align-items-center gap-3">
                <label for="periode" class="mb-0">Pilih Periode :</label>
                <select id="periode" name="bulan" class="form-control w-auto" style="width: 150px;">
                    <?php
                    $tahun = date('Y');
                    for ($bulan = 1; $bulan <= 12; $bulan++):
                        $value = sprintf('%02d', $bulan);
                        $selected = ($selectedMonth == $value) ? 'selected' : '';
                    ?>
                        <option value="<?= $value ?>" <?= $selected ?>><?= date('F', mktime(0, 0, 0, $bulan, 1)) . " $tahun" ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
            </form>
        </div>

        <div class="table-wrapper">
            <table class="table table-bordered table-striped">
            <thead class="thead-green">
    <tr>
        <th>SEKTOR</th>
        <?php for ($i = 1; $i <= $daysInMonth; $i++): ?>
            <th><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></th>
        <?php endfor; ?>
        <th class="avg-column">AVG</th>
    </tr>
</thead>


                <tbody>
                    <?php if (!empty($dataTable)): ?>
                        <?php foreach ($dataTable as $data): ?>
                            <tr>
                                <td><?= htmlspecialchars($data['sektor']) ?></td>
                                <?php
                                $total = 0;
                                $count = 0;
                                for ($i = 1; $i <= $daysInMonth; $i++):
                                    $dateKey = str_pad($i, 2, '0', STR_PAD_LEFT);
                                    $altKey = (string) $i;
                                    $value = isset($data[$dateKey]) ? (float)$data[$dateKey] : (isset($data[$altKey]) ? (float)$data[$altKey] : 0);
                                    if ($value > 0) {
                                        $total += $value;
                                        $count++;
                                    }
                                ?>
                                    <td><?= $value > 0 ? number_format($value, 2) : '-' ?></td>
                                <?php endfor; ?>
                                <td><strong><?= $count > 0 ? number_format($total / $count, 2) : '-' ?></strong></td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (isset($wilsusRow)): ?>
                            <tr class="wilsus-row">
                                <td><strong>WILSUS</strong></td>
                                <?php for ($i = 1; $i <= $daysInMonth; $i++):
                                    $dateKey = str_pad($i, 2, '0', STR_PAD_LEFT);
                                ?>
                                    <td><?= isset($wilsusRow[$dateKey]) ? $wilsusRow[$dateKey] : '-' ?></td>
                                <?php endfor; ?>
                            </tr>
                        <?php endif; ?>

                        <?php if (isset($witelRow)): ?>
                            <tr class="witel-row">
                                <td><strong>WITEL PEKALONGAN</strong></td>
                                <?php for ($i = 1; $i <= $daysInMonth; $i++):
                                    $dateKey = str_pad($i, 2, '0', STR_PAD_LEFT);
                                ?>
                                    <td><?= isset($witelRow[$dateKey]) ? $witelRow[$dateKey] : '-' ?></td>
                                <?php endfor; ?>
                            </tr>
                        <?php endif; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $daysInMonth + 1 ?>" class="text-center">Tidak ada data untuk periode ini</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>