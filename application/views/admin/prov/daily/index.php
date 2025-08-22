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
    .table td:nth-child(16) {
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
                    <li class="breadcrumb-item">Provisioning</li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
                </ol>
            </nav>
            </p>
            <form method="get" action="<?= site_url('provdaily') ?>" class="row g-3">
                <div class="col-md-4">
                    <label for="sektor" class="form-label">Pilih Sektor:</label>
                    <select name="sektor" id="sektor" class="form-select">
                        <option value="">-- Pilih Sektor --</option>
                        <option value="6" <?= $sektor == 6 ? 'selected' : '' ?>>SLAWI</option>
                        <option value="7" <?= $sektor == 7 ? 'selected' : '' ?>>TEGAL</option>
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
                            <th rowspan="2" class="bg-primary">NIK</th>
                            <th rowspan="2" class="bg-primary">NAMA TEKNISI</th>
                            <th rowspan="2" class="bg-warning">STATUS</th>
                            <th colspan="4" class="bg-success">INDIHOME</th>
                            <th colspan="4" class="bg-success">INDIBIZ</th>
                            <th colspan="3" class="bg-success">DATIN</th>
                            <th colspan="1" class="bg-success">ORBIT</th>
                            <th rowspan="2" class="prod-column">TOTAL PROD</th>
                            <th rowspan="2" class="bg-white text-black">SUMMARY</th>
                        </tr>
                        <tr>
                            <th class="bg-success">AO</th>
                            <th class="bg-success">MO</th>
                            <th class="bg-success">PDA</th>
                            <th class="bg-success">UNSC</th>
                            <th class="bg-success">AO</th>
                            <th class="bg-success">MO</th>
                            <th class="bg-success">PDA</th>
                            <th class="bg-success">UNSC</th>
                            <th class="bg-success">AO</th>
                            <th class="bg-success">MO</th>
                            <th class="bg-success">UNSC</th>
                            <th class="bg-success">AO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($productivity)) : ?>
                            <tr>
                                <td colspan="17" class="text-danger">Tidak ada data untuk sektor dan tanggal tersebut.</td>
                            </tr>
                        <?php else :
                            $total_INDIHOME_AO = $total_INDIHOME_MO = $total_INDIHOME_PDA = $total_INDIHOME_UNSC = 0;
                            $total_INDIBIZ_AO = $total_INDIBIZ_MO = $total_INDIBIZ_PDA = $total_INDIBIZ_UNSC = 0;
                            $total_DATIN_AO = $total_DATIN_MO = $total_DATIN_UNSC = 0;
                            $total_ORBIT_AO = 0;
                            $total_prod = 0;
                        ?>
                            <?php foreach ($productivity as $p) :
                                $total_INDIHOME_AO += $p['INDIHOME_AO'];
                                $total_INDIHOME_MO += $p['INDIHOME_MO'];
                                $total_INDIHOME_PDA += $p['INDIHOME_PDA'];
                                $total_INDIHOME_UNSC += $p['INDIHOME_UNSC'];

                                $total_INDIBIZ_AO += $p['INDIBIZ_AO'];
                                $total_INDIBIZ_MO += $p['INDIBIZ_MO'];
                                $total_INDIBIZ_PDA += $p['INDIBIZ_PDA'];
                                $total_INDIBIZ_UNSC += $p['INDIBIZ_UNSC'];

                                $total_DATIN_AO += $p['DATIN_AO'];
                                $total_DATIN_MO += $p['DATIN_MO'];
                                $total_DATIN_UNSC += $p['DATIN_UNSC'];

                                $total_ORBIT_AO += $p['ORBIT_AO'];

                                $total_prod += $p['total_prod'];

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
                                    <td><?= $p['INDIHOME_AO'] ?></td>
                                    <td><?= $p['INDIHOME_MO'] ?></td>
                                    <td><?= $p['INDIHOME_PDA'] ?></td>
                                    <td><?= $p['INDIHOME_UNSC'] ?></td>
                                    <td><?= $p['INDIBIZ_AO'] ?></td>
                                    <td><?= $p['INDIBIZ_MO'] ?></td>
                                    <td><?= $p['INDIBIZ_PDA'] ?></td>
                                    <td><?= $p['INDIBIZ_UNSC'] ?></td>
                                    <td><?= $p['DATIN_AO'] ?></td>
                                    <td><?= $p['DATIN_MO'] ?></td>
                                    <td><?= $p['DATIN_UNSC'] ?></td>
                                    <td><?= $p['ORBIT_AO'] ?></td>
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
                                <th><?= $total_INDIHOME_AO ?></th>
                                <th><?= $total_INDIHOME_MO ?></th>
                                <th><?= $total_INDIHOME_PDA ?></th>
                                <th><?= $total_INDIHOME_UNSC ?></th>
                                <th><?= $total_INDIBIZ_AO ?></th>
                                <th><?= $total_INDIBIZ_MO ?></th>
                                <th><?= $total_INDIBIZ_PDA ?></th>
                                <th><?= $total_INDIBIZ_UNSC ?></th>
                                <th><?= $total_DATIN_AO ?></th>
                                <th><?= $total_DATIN_MO ?></th>
                                <th><?= $total_DATIN_UNSC ?></th>
                                <th><?= $total_ORBIT_AO ?></th>
                                <th>
                                    <?php
                                    $avg_prod = $total_teknisi_m > 0 ? $total_prod / $total_teknisi_m : 0;
                                    echo '<strong>' . number_format($avg_prod, 2) . '</strong>';
                                    ?>
                                </th>
                                <th class="bg-secondary text-white">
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