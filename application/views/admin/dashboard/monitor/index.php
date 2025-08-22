<style>
    .table {
        border-collapse: collapse;
        width: 100%;
        font-size: 14px;
    }

    .table th,
    .table td {
        border: 1px solid #333;
        padding: 8px;
    }

    .table th {
        text-align: center;
        vertical-align: middle;
    }

    thead tr th {
        font-size: 12px;
    }

    thead th {
        font-weight: bold !important;
        color: white !important;
    }

    .table-responsive {
        overflow-x: auto;
    }

    /* Gaya untuk header kolom PROD */
    .table th.bg-secondary {
        background-color: #6c757d !important;
        color: white !important;
    }

    /* Gaya untuk isi kolom PROD */
    .table td:last-child {
        background-color: #6c757d !important;
        color: white !important;
    }
    
</style>

<div class="main-content col ps-0">
    <div class="p-3">
        <h3 class="text-st">Dashboard Monitor</h3>
        <p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item">Assurance</li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
                </ol>
            </nav>
            </p>
        <form method="GET" action="">
            <div class="d-flex justify-content-between mb-3">
                <div class="d-flex align-items-center">
                    <label for="tanggal" class="mr-2"><strong>Tanggal:</strong></label>
                    <input type="date" id="tanggal" name="tanggal" class="form-control w-auto" value="<?= isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d') ?>">
                    <div class="d-flex align-items-center">
                        <button type="submit" class="btn btn-primary ms-3">Tampilkan</button>
                    </div>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="font-bold text-white">
                    <tr class="bg-dark text-white">
                        <th rowspan="2" class="bg-primary text-white">TEAM LEADER</th>
                        <th rowspan="2" class="bg-primary text-white" >SEKTOR</th>
                        <th colspan="3" class="bg-warning text-white">JUMLAH TEKNISI</th>
                        <th colspan="2" class="bg-success text-white">TEKNISI HARI INI</th>
                        <th colspan="6" class="bg-primary text-white">PRODUKTIVITAS</th>
                        <th rowspan="2" class="bg-secondary text-white">PROD</th>
                    </tr>
                    <tr class="bg-light">
                        <th class="bg-warning text-white">TACT</th>
                        <th class="bg-warning text-white">NON TACT</th>
                        <th class="bg-warning text-white">TOTAL</th>
                        <th class="bg-success text-white">TEK HI</th>
                        <th class="bg-success text-white">TGT 80%</th>
                        <th class="bg-primary text-white">REG</th>
                        <th class="bg-primary text-white">SQM</th>
                        <th class="bg-primary text-white">US</th>
                        <th class="bg-primary text-white">INFRA</th>
                        <th class="bg-primary text-white">PRED</th>
                        <th class="bg-primary text-white">BENJAR</th>
                    </tr>

                </thead>
                <tbody>
                    <?php if (!empty($monitoring)): ?>
                        <?php foreach ($monitoring as $row): ?>
                            <tr class="<?= $row['nama_sektor'] === 'TOTAL' ? 'bg-secondary text-white' : '' ?>">
                                <td><?= $row['tl'] ?></td>
                                <td><?= $row['nama_sektor'] ?></td>
                                <td><?= $row['tact'] ?></td>
                                <td><?= $row['non_tact'] ?></td>
                                <td><?= $row['total_teknisi'] ?></td>
                                <td><?= $row['tek_hi'] ?></td>
                                <td><?= $row['tgt_80'] ?>%</td>
                                <td><?= $row['reg'] ?></td>
                                <td><?= $row['sqm'] ?></td>
                                <td><?= $row['us'] ?></td>
                                <td><?= $row['infra'] ?></td>
                                <td><?= $row['pred'] ?></td>
                                <td><?= $row['benjar'] ?></td>
                                <td><?= $row['reg'] + $row['sqm'] + $row['us'] + $row['infra'] + $row['pred'] + $row['benjar'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="bg-secondary text-white">
                            <td colspan="14">Tidak ada data untuk tanggal yang dipilih.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>