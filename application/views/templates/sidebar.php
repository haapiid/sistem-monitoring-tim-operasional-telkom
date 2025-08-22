<style>
    /* Sidebar Fixed */
    .sidebar {
        height: 100vh;
        /* Selalu penuh layar */
        overflow-y: auto;
        /* Bisa scroll ke bawah */
        overflow-x: hidden;
        /* Tidak bisa geser ke samping */
        position: fixed;
        width: 250px;
        background-color: white;
        transition: all 0.3s ease-in-out;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
    }

    /* Hilangkan scroll bar horizontal */
    .sidebar::-webkit-scrollbar {
        width: 8px;
        /* Lebar scrollbar */
    }

    .sidebar::-webkit-scrollbar-thumb {
        background-color: rgba(0, 0, 0, 0.2);
        border-radius: 10px;
    }

    /* Hover efek */
    .nav-link {
        display: block;
        /* Membuat elemen mengambil seluruh lebar parent */
        width: 100%;
        /* Pastikan elemen mengisi lebar container */
        padding: 10px 15px;
        /* Tambahkan padding untuk kenyamanan */
        border-radius: 8px;
        /* Opsional: Membuat sudut membulat */
        transition: all 0.3s ease-in-out;
    }

    .nav-link:hover,
    .nav-link.active {
        background-color: rgba(0, 0, 0, 0.1) !important;
        color: #000 !important;
        transform: scale(1.05);
    }

    /* Animasi dropdown */
    .collapse {
        transition: all 0.3s ease-in-out;
        max-height: 0;
        overflow: hidden;
        opacity: 0;
    }

    .collapse.show {
        max-height: 500px;
        opacity: 1;
    }

    /* Animasi ikon dropdown */
    .arrow-icon {
        transition: transform 0.3s ease-in-out;
    }

    .arrow-icon.expanded {
        transform: rotate(180deg);
    }

    /* Animasi goyang */
    @keyframes shake {
        0% {
            transform: rotate(0deg);
        }

        25% {
            transform: rotate(5deg);
        }

        50% {
            transform: rotate(-5deg);
        }

        75% {
            transform: rotate(5deg);
        }

        100% {
            transform: rotate(0deg);
        }
    }

    /* Terapkan animasi ke logo */
    .logo {
        width: 200px;
        /* Ukuran logo */
        height: auto;
        display: block;
        transition: transform 0.3s ease-in-out;
    }

    /* Logo akan goyang saat hover */
    .logo:hover {
        animation: shake 0.5s ease-in-out;
    }

    /* User info di atas dashboard */
    .user-info-dashboard {
        position: relative;
        width: 100%;
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid #007bff;
        /* Tambahkan border */
        border-radius: 8px;
        /* Biar lebih smooth */
        padding: 12px 20px;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        animation: fadeIn 0.8s ease-in-out;
    }

    /* User info floating di pojok kiri bawah */
    .user-info-floating {
        position: fixed;
        bottom: 20px;
        left: 20px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50px;
        padding: 10px 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        transition: all 0.3s ease-in-out;
    }

    /* Hover efek */
    .user-info-floating:hover {
        background: rgba(255, 255, 255, 1);
        transform: scale(1.05);
    }

    /* User avatar/icon */
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #007bff;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: bold;
        margin-right: 10px;
    }

    /* Nama user */
    .user-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    /* Nama & role */
    .user-name {
        font-weight: bold;
    }

    .user-role {
        font-size: 0.8rem;
        color: #555;
    }

    /* Efek kaca (Glassmorphism) */
    .custom-modal {
        background: #fff;
        /* Warna putih solid */
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        animation: fadeInScale 0.3s ease-in-out;
    }

    /* Animasi muncul */
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.9);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Animasi berdenyut lebih intens */
    @keyframes pulse-strong {
        0% {
            transform: scale(1);
            opacity: 1;
            filter: drop-shadow(0 0 5px rgba(220, 53, 69, 0.5));
        }

        30% {
            transform: scale(1.3);
            opacity: 0.6;
            filter: drop-shadow(0 0 15px rgba(220, 53, 69, 0.8));
        }

        60% {
            transform: scale(1.1);
            opacity: 0.8;
            filter: drop-shadow(0 0 10px rgba(220, 53, 69, 0.6));
        }

        100% {
            transform: scale(1);
            opacity: 1;
            filter: drop-shadow(0 0 5px rgba(220, 53, 69, 0.5));
        }
    }

    /* Terapkan animasi ke ikon */
    .modal-icon {
        font-size: 50px;
        color: #dc3545;
        /* Warna merah */
        animation: pulse-strong 1s infinite ease-in-out;
    }


    /* Tombol dengan efek hover */
    .custom-btn {
        border-radius: 8px;
        transition: all 0.3s ease-in-out;
        padding: 10px 20px;
    }

    .custom-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
</style>


<div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 sidebar bg-white shadow-lg rounded">
    <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-3 min-vh-100">
        <div class="d-flex align-items-center pb-3 mb-md-0 me-md-auto">
            <img src="<?= base_url('public/images/telkom_akses_logo.png'); ?>" alt="Logo STO Tegal" class="logo" style="width: 200px; height: auto;">
        </div>

        <?php
        $CI = &get_instance();
        $CI->load->helper('auth_helper');
        check_login();

        $role = $CI->session->userdata('role');
        $nama_user = $CI->session->userdata('nama');
        $menus = get_sidebar_menu($role);

        $current_page = $CI->uri->segment(1);
        ?>

        <!-- User Info Floating di Atas Dashboard -->
        <div class="user-info-dashboard">
            <div class="user-avatar"><?= strtoupper(substr($nama_user, 0, 1)); ?></div>
            <div class="user-text">
                <span class="user-name"><?= $nama_user; ?></span>
                <span class="user-role"><?= ucfirst($role); ?></span>
            </div>
        </div>
        </nav>


        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
            <?php foreach ($menus as $menu): ?>
                <li class="nav-item">
                    <?php if (isset($menu['dropdown'])): ?>
                        <a href="javascript:void(0);" class="nav-link text-dark d-flex justify-content-between align-items-center dropdown-toggle" data-bs-toggle="collapse" data-target="#submenu_<?= $menu['url']; ?>" aria-expanded="false">
                            <span><i class="fs-4 <?= $menu['icon'] ?>"></i> <span class="ms-1 d-none d-sm-inline"> <?= $menu['label'] ?> </span></span>
                            <i class="bi bi-chevron-down arrow-icon"></i>
                        </a>
                        <ul class="collapse nav flex-column ms-1" id="submenu_<?= $menu['url']; ?>">
                            <?php foreach ($menu['dropdown'] as $sub): ?>
                                <li class="nav-item">
                                    <?php if (isset($sub['dropdown'])): ?>
                                        <a href="javascript:void(0);" class="nav-link text-dark d-flex justify-content-between align-items-center dropdown-toggle" data-bs-toggle="collapse" data-target="#submenu_<?= $sub['url']; ?>" aria-expanded="false">
                                            <span><i class="fs-4 <?= $sub['icon'] ?? '' ?>"></i> <span class="ms-1 d-none d-sm-inline"> <?= $sub['label'] ?> </span></span>
                                            <i class="bi bi-chevron-down arrow-icon"></i>
                                        </a>
                                        <ul class="collapse nav flex-column ms-1" id="submenu_<?= $sub['url']; ?>">
                                            <?php foreach ($sub['dropdown'] as $dropdown): ?>
                                                <li><a href="<?= base_url($dropdown['url']) ?>" class="nav-link px-0 text-secondary"> <?= $dropdown['label'] ?> </a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <a href="<?= base_url($sub['url']) ?>" class="nav-link px-0 text-secondary <?= $sub['class'] ?? '' ?>"> <?= $sub['label'] ?> </a>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <a href="<?= base_url($menu['url']) ?>" class="nav-link text-dark <?= ($current_page == $menu['url']) ? 'active' : '' ?>">
                            <i class="fs-4 <?= $menu['icon'] ?>"></i> <span class="ms-1 d-none d-sm-inline"> <?= $menu['label'] ?> </span>
                        </a>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>

            <li class="nav-item mt-auto">
                <a href="javascript:void(0);" class="nav-link text-dark" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fs-4 bi bi-box-arrow-right"></i> <span class="ms-1 d-none d-sm-inline">Log Out</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Modal Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">
            <div class="modal-header border-0 text-center d-block">
                <i class="bi bi-exclamation-triangle-fill text-warning modal-icon"></i>
                <h5 class="modal-title mt-2" id="logoutModalLabel">Konfirmasi Logout</h5>
            </div>
            <div class="modal-body text-center">
                <p>Apakah Anda yakin ingin keluar?</p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-secondary custom-btn" data-bs-dismiss="modal">Batal</button>
                <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger custom-btn">Ya, Logout</a>
            </div>
        </div>
    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll("[data-bs-toggle='collapse']").forEach(function(element) {
            element.addEventListener("click", function() {
                let target = document.querySelector(this.getAttribute("data-target"));
                let icon = this.querySelector(".arrow-icon");

                if (target) {
                    let isExpanded = target.classList.contains("show");

                    // Tutup semua submenu lain di dalamnya jika ada
                    let parentMenu = this.closest(".nav");
                    parentMenu.querySelectorAll(".collapse").forEach(submenu => {
                        if (submenu !== target) {
                            submenu.classList.remove("show");
                            submenu.previousElementSibling?.querySelector(".arrow-icon")?.classList.remove("expanded");
                        }
                    });

                    // Toggle submenu yang diklik
                    target.classList.toggle("show");
                    icon.classList.toggle("expanded", !isExpanded);
                }
            });
        });
    });
</script>