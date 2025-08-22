    <style>
        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.3);
        }

        .icon {
            font-size: 3rem;
            opacity: 0.8;
            margin-left: 10px;
        }

        .progress-container,
        .chart-container {
            margin-top: 30px;
            padding: 15px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }
    </style>

    <?php
    // Pastikan variabel PHP memiliki nilai default jika kosong
    $dashboard_data = [
        ["title" => "Total Orders", "value" => isset($total_orders) ? $total_orders : 0, "color" => "primary", "icon" => "fa-shopping-cart"],
        ["title" => "Segment Closing", "value" => isset($total_closing) ? $total_closing : 0, "color" => "success", "icon" => "fa-check-circle"],
        ["title" => "Total Teknisi", "value" => isset($total_teknisi) ? $total_teknisi : 0, "color" => "warning", "icon" => "fa-user-cog"],
        ["title" => "Total Jadwal", "value" => isset($total_jadwal) ? $total_jadwal : 0, "color" => "danger", "icon" => "fa-calendar-alt"],
        ["title" => "Total Sektor", "value" => isset($total_sektor) ? $total_sektor : 0, "color" => "info", "icon" => "fa-industry"],
        ["title" => "Total User", "value" => isset($total_user) ? $total_user : 0, "color" => "secondary", "icon" => "fa-users"]
    ];

    $progress_orders = isset($progress_orders) ? intval($progress_orders) : 0;

    // Data pesanan per bulan
    $order_data = [
        "Jan" => isset($order_jan) ? $order_jan : 0,
        "Feb" => isset($order_feb) ? $order_feb : 0,
        "Mar" => isset($order_mar) ? $order_mar : 0,
        "Apr" => isset($order_apr) ? $order_apr : 0,
        "Mei" => isset($order_mei) ? $order_mei : 0,
        "Jun" => isset($order_jun) ? $order_jun : 0,
        "Jul" => isset($order_jul) ? $order_jul : 0,
        "Agu" => isset($order_agu) ? $order_agu : 0,
        "Sep" => isset($order_sep) ? $order_sep : 0,
        "Okt" => isset($order_okt) ? $order_okt : 0,
        "Nov" => isset($order_nov) ? $order_nov : 0,
        "Des" => isset($order_des) ? $order_des : 0
    ];
    ?>

    <div class="main-content ps-0">
        <div class="p-3">
            <h2 class="mb-3">Selamat Datang, <?= ucfirst($nama); ?></h2>
            <h2>Dashboard Analisis</h2>
            <p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
                </ol>
            </nav>
            </p>
            <div class="row row-cols-1 row-cols-md-3 g-3">
                <?php foreach ($dashboard_data as $card): ?>
                    <div class="col">
                        <div class="card bg-<?= $card['color']; ?> text-white shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5><?= $card['title']; ?></h5>
                                    <h2><?= $card['value']; ?></h2>
                                </div>
                                <i class="fa-solid <?= $card['icon']; ?> icon"></i>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Grafik Chart.js -->
            <div class="chart-container mt-4">
                <h5>Grafik Total Orders</h5>
                <canvas id="orderChart" width="400" height="200"></canvas>
            </div>

            <!-- Tempatkan elemen canvas untuk grafik -->
            <div class="chart-container mt-4">
                <h5>Grafik Sektor Per Bulan</h5>
                <canvas id="sectorPerMonthChart" width="400" height="200"></canvas>
            </div>



            <script defer src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    var ctx = document.getElementById("orderChart").getContext("2d");

                    // Ambil data dari PHP
                    var orderData = <?= json_encode(array_values($grafik_orders)); ?>;
                    var orderLabels = <?= json_encode(array_keys($grafik_orders)); ?>;

                    // Debugging: Periksa nilai di console
                    console.log("Order Labels: ", orderLabels);
                    console.log("Order Data: ", orderData);

                    // Pastikan data tidak kosong atau undefined
                    if (!orderData || orderData.length === 0) {
                        console.error("Data grafik kosong atau tidak valid.");
                        return;
                    }

                    // Buat grafik Chart.js
                    var orderChart = new Chart(ctx, {
                        type: "bar",
                        data: {
                            labels: orderLabels,
                            datasets: [{
                                label: "Total Orders",
                                data: orderData,
                                backgroundColor: "rgba(54, 162, 235, 0.6)",
                                borderColor: "rgba(54, 162, 235, 1)",
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                });

                document.addEventListener("DOMContentLoaded", function() {
                    // Ambil data dari PHP
                    var sektorPerMonthData = <?= json_encode($sektorPerbulan); ?>;
                    console.log("Data sektor per bulan:", sektorPerMonthData);

                    // Pastikan data tidak kosong
                    if (!sektorPerMonthData || Object.keys(sektorPerMonthData).length === 0) {
                        console.error("Data sektor kosong atau tidak valid.");
                        return;
                    }

                    // Ambil daftar bulan dari key array (misal: ["Jan", "Feb", "Mar", ...])
                    var months = Object.keys(sektorPerMonthData);

                    // Daftar sektor yang diharapkan
                    var sectors = ["TEGAL", "BREBES", "SLAWI", "BATANG", "PEMALANG", "PEKALONGAN1", "PEKALONGAN2", "WILSUS"];

                    // Warna untuk masing-masing sektor
                    var colors = ["#FF5733", "#33FF57", "#3357FF", "#FF33A8", "#FFC300", "#A833FF", "#33FFF5", "#A52A2A"];

                    // Buat dataset untuk setiap sektor
                    var datasets = sectors.map(function(sector, index) {
                        var data = months.map(function(month) {
                            return sektorPerMonthData[month] && sektorPerMonthData[month][sector] ? sektorPerMonthData[month][sector] : 0;
                        });

                        return {
                            label: sector,
                            data: data,
                            backgroundColor: colors[index],
                            borderColor: colors[index],
                            fill: false,
                            tension: 0.1
                        };
                    });

                    // Ambil context canvas
                    var ctx = document.getElementById("sectorPerMonthChart").getContext("2d");

                    // Buat grafik dengan tipe line
                    var sectorPerMonthChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: months,
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Total Orders'
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Bulan'
                                    }
                                }
                            }
                        }
                    });
                });
            </script>