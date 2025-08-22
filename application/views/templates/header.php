<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $this->security->get_csrf_token_name(); ?>">
    <meta name="csrf-hash" content="<?= $this->security->get_csrf_hash(); ?>">

    <title><?php echo $judul ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Tambahkan ini di dalam <head> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">




    <style>
        .sidebar {
            background-color: #f8f9fa;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            padding: 15px;
            overflow-y: auto;
            box-sizing: border-box;
        }

        .sidebar a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.3s ease-in-out;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }


        .nav-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            position: relative;
            font-size: 1rem;
            color: #333;
        }

        .nav-link .arrow-icon {
            margin-left: auto;
            padding-left: 50px;
            font-size: 1rem;
            color: #333;
        }

        .nav-pills .nav-link {
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .nav-pills .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 240px;
            padding: 10px;
            background-color: #f8f9fa;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .table {
            overflow: hidden;
            background-color: #fff;
            width: 100%;
        }

        .table thead th {
            text-align: center;
            vertical-align: middle;
            font-weight: 200;
            background-color: #6c757d;
            color: #fff;
            /* padding: 10px; */
        }

        .table tbody tr {
            border-bottom: 1px solid #dee2e6;
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        .table tbody tr td {
            text-align: center;
            vertical-align: middle;
            padding: 10px;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            color: #fff;
            transition: background-color 0.3s ease;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            color: #fff;
            transition: background-color 0.3s ease;
            padding: 5px 10px;
            border-radius: 4px;
        }

        .btn-danger:hover {
            background-color: #b02a37;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }
        }
    </style>
</head>

<body>