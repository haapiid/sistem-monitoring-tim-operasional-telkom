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

    .table-responsive {
        overflow-x: auto;
    }

    /* Gaya untuk kolom TOTAL PROD (kolom ke-10) */
    .table th:nth-child(10),
    .table td:nth-child(10) {
        background-color: #6c757d !important;
        color: white !important;
    }
</style>

<div class="main-content ps-0">
    <div class="p-3">
        <div class="container mt-5">
            <h1 id="title" class="mb-4 text-left">Daily Productivity</h1>
            <p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item">Assurance</li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
                </ol>
            </nav>
            </p>
            <form method="get" action="<?= site_url('daily') ?>" class="row g-3">
                <div class="col-md-4">
                    <label for="sektor" class="form-label">Pilih Sektor:</label>
                    <select name="sektor" id="sektor" class="form-select">
                        <option value="">-- Pilih Sektor --</option>
                        <option value="1" <?= $sektor == 1 ? 'selected' : '' ?>>BATANG</option>
                        <option value="2" <?= $sektor == 2 ? 'selected' : '' ?>>BREBES</option>
                        <option value="3" <?= $sektor == 3 ? 'selected' : '' ?>>PEKALONGAN 1</option>
                        <option value="4" <?= $sektor == 4 ? 'selected' : '' ?>>PEKALONGAN 2</option>
                        <option value="5" <?= $sektor == 5 ? 'selected' : '' ?>>PEMALANG</option>
                        <option value="6" <?= $sektor == 6 ? 'selected' : '' ?>>SLAWI</option>
                        <option value="7" <?= $sektor == 7 ? 'selected' : '' ?>>TEGAL</option>
                        <option value="8" <?= $sektor == 8 ? 'selected' : '' ?>>WILSUS</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tanggal" class="form-label">Tanggal:</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= $tanggal ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>

            <h3 class="mt-5">Tabel Teknisi</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="bg-primary text-white">NIK</th>
                            <th class="bg-primary text-white">Nama Teknisi</th>
                            <th class="bg-warning text-white">Status</th>
                            <th class="bg-success text-white">REG</th>
                            <th class="bg-success text-white">SQM</th>
                            <th class="bg-success text-white">US</th>
                            <th class="bg-success text-white">INFRA</th>
                            <th class="bg-success text-white">PRED</th>
                            <th class="bg-success text-white">BENJAR</th>
                            <th>TOTAL PROD</th>
                            <th class="bg-white text-black">SUMMARY</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($productivity)) : ?>
                            <tr>
                                <td colspan="11" class="text-danger">Tidak ada data untuk sektor dan tanggal tersebut.</td>
                            </tr>
                        <?php else :
                            $total_reg     = $total_sqm = $total_us = $total_infra = $total_pred = $total_benjar = $total_prod = 0;
                        ?>
                            <?php foreach ($productivity as $p) :
                                $total_reg     += $p['REG'];
                                $total_sqm     += $p['SQM'];
                                $total_us      += $p['US'];
                                $total_infra   += $p['INFRA'];
                                $total_pred    += $p['PRED'];
                                $total_benjar  += $p['BENJAR'];
                                $total_prod    += $p['total_prod'];

                                // Logika untuk kolom Summary per baris
                                if ($p['status_jadwal'] === 'L') {
                                    $summary_text = 'Vocation';
                                    $summary_class = 'bg-white text-dark';
                                } elseif ($p['total_prod'] <= 1) {
                                    $summary_text = 'Poor';
                                    $summary_class = 'bg-danger text-white';
                                } elseif ($p['total_prod'] > 1 && $p['total_prod'] <= 3) {
                                    $summary_text = 'Fair';
                                    $summary_class = 'bg-warning text-dark';
                                } else {
                                    $summary_text = 'Excellent';
                                    $summary_class = 'bg-primary text-white';
                                }
                            ?>
                                <tr>
                                    <td><?= $p['nik_teknisi'] ?></td>
                                    <td><?= $p['nama_teknisi'] ?></td>
                                    <td>
                                        <span class="badge <?= $p['status_jadwal'] === 'M' ? 'bg-success' : ($p['status_jadwal'] === 'L' ? 'bg-danger' : 'bg-secondary') ?>">
                                            <?= $p['status_jadwal'] ?>
                                        </span>
                                    </td>
                                    <td><?= $p['REG'] ?></td>
                                    <td><?= $p['SQM'] ?></td>
                                    <td><?= $p['US'] ?></td>
                                    <td><?= $p['INFRA'] ?></td>
                                    <td><?= $p['PRED'] ?></td>
                                    <td><?= $p['BENJAR'] ?></td>
                                    <td><strong><?= $p['total_prod'] ?></strong></td>
                                    <td>
                                        <span class="badge <?= $summary_class ?>"><?= $summary_text ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($productivity)) : ?>
                        <tfoot>
                            <tr class="total-row" style="background-color: #6c757d; color: white;">
                                <th colspan="2">Total</th>
                                <?php
                                // Menghitung jumlah teknisi dengan status 'M'
                                $total_teknisi_m = count(array_filter($productivity, function ($p) {
                                    return $p['status_jadwal'] === 'M';
                                }));
                                ?>
                                <th><strong><?= $total_teknisi_m ?></strong></th>
                                <th><?= $total_reg ?></th>
                                <th><?= $total_sqm ?></th>
                                <th><?= $total_us ?></th>
                                <th><?= $total_infra ?></th>
                                <th><?= $total_pred ?></th>
                                <th><?= $total_benjar ?></th>
                                <th>
                                    <?php
                                    $avg_prod = $total_teknisi_m > 0 ? $total_prod / $total_teknisi_m : 0;
                                    echo '<strong>' . number_format($avg_prod, 2) . '</strong>';
                                    ?>
                                </th>
                                <th class="bg-primary text-white">
                                    <?php
                                    // Logika summary untuk baris total
                                    if ($avg_prod <= 1) {
                                        $summary_total_text  = 'Poor';
                                        $summary_total_class = 'bg-danger text-white';
                                    } elseif ($avg_prod > 1 && $avg_prod <= 3) {
                                        $summary_total_text  = 'Fair';
                                        $summary_total_class = 'bg-warning text-dark';
                                    } else {
                                        $summary_total_text  = 'Excellent';
                                        $summary_total_class = 'bg-primary text-white';
                                    }
                                    ?>
                                    <span class="badge <?= $summary_total_class ?>"><?= $summary_total_text ?></span>
                                </th>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sektorSelect = document.getElementById("sektor");
        const titleElement = document.getElementById("title");

        function updateTitle() {
            const sektorText = sektorSelect.options[sektorSelect.selectedIndex].text;
            titleElement.textContent = sektorText === "-- Pilih Sektor --" ? "Daily Productivity" : `Daily ${sektorText}`;
        }

        updateTitle(); // Jalankan saat halaman pertama kali dimuat
        sektorSelect.addEventListener("change", updateTitle); // Jalankan saat sektor dipilih
    });
</script>