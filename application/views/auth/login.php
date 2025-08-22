<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* Background Animation */
        body {
            font-family: 'Poppins', sans-serif;
            /* Menggunakan font Poppins */
            background: linear-gradient(to right, #00bcd4, #2196f3);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 100%;
            max-width: 900px;
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s forwards;
        }

        .card-body {
            padding: 3rem;
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 2;
        }

        .form-control {
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .form-control::placeholder {
            color: #aaa;
        }

        .input-group-text {
            cursor: pointer;
            background-color: #e0f7fa;
        }

        .input-group {
            margin-bottom: 1rem;
        }

        .img-fluid {
            border-top-left-radius: 1.5rem;
            border-bottom-left-radius: 1.5rem;
            animation: slideIn 1s ease-out;
        }

        .btn {
            border-radius: 1.5rem;
            background-color: #007bff;
            color: white;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .btn-outline-secondary {
            border-radius: 1.5rem;
            border: 2px solid #007bff;
            color: #007bff;
        }

        .btn-outline-secondary:hover {
            background-color: #007bff;
            color: white;
        }

        /* Animasi */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            0% {
                opacity: 0;
                transform: translateX(-50px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .card-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-bottom: 1.5rem;
            animation: fadeIn 1s ease-in-out 0.3s forwards;
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        .alert {
            font-weight: bold;
            text-align: center;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .img-container {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #ffffff;
            padding: 2rem;
            border-top-left-radius: 1.5rem;
            border-bottom-left-radius: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: #007bff;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #0056b3;
        }

        /* Mobile Friendly */
        @media (max-width: 767px) {
            .card-body {
                padding: 1.5rem;
            }

            .card-title {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="card shadow-lg">
        <div class="row g-0">
            <!-- Gambar di sisi kiri -->
            <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center img-container">
                <img src="<?php echo base_url('public/images/telkom_akses_logo.png'); ?>" class="img-fluid" alt="Logo Telkom">
            </div>

            <!-- Form Login -->
            <div class="col-md-6">
                <div class="card-body">
                    <h2 class="card-title mb-3">Login</h2>
                    <p class="card-text text-muted mb-4 text-center">Silakan masuk untuk mengakses sistem</p>

                    <!-- Pesan Error -->
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger text-center">
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Pesan Sukses -->
                    <?php if ($this->session->flashdata('login_success')): ?>
                        <div class="alert alert-success text-center">
                            <?php echo $this->session->flashdata('login_success'); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo site_url('auth/process_login'); ?>" method="POST">
                        <div class="mb-3">
                            <label for="nik" class="form-label"><span>*</span> NIK</label>
                            <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukkan NIK Anda" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label"><span>*</span> Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password Anda" required>
                                <span class="input-group-text" id="togglePassword">
                                    <i class="fas fa-eye-slash"></i>
                                </span>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Password visibility toggle -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            let passwordField = document.getElementById('password');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                this.innerHTML = '<i class="fas fa-eye"></i>';
            } else {
                passwordField.type = 'password';
                this.innerHTML = '<i class="fas fa-eye-slash"></i>';
            }
        });
        $(document).ready(function() {
            // Cek jika ada login success
            if ($('.alert-success').length > 0) {
                alert($('.alert-success').text());
            }
        });
    </script>

 


</body>

</html>