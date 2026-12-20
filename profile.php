<?php
session_start();
require_once 'koneksi.php';

// Pastikan pengguna sudah login
if (empty($_SESSION['user_email'])) {
    header('Location: index.php');
    exit;
}

// Ambil data pengguna berdasarkan email akun yang login
$email = $_SESSION['user_email'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT nama_lengkap, email, tanggal_lahir, no_telp, alamat
     FROM tb_user
     WHERE email = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die('Data pengguna tidak ditemukan.');
}

function e($value) {
    return htmlspecialchars((string)($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

$initial = strtoupper(substr($user['nama_lengkap'], 0, 1));
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile | Warung Amar</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">
    <link rel="stylesheet" href="adminlte.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <style>
        .app-main {
            width: 100%;
            min-width: 0;
            min-height: 100vh;
        }

        .profile-container {
            width: 100%;
            padding: 28px;
        }

        .profile-heading {
            margin-bottom: 24px;
        }

        .profile-heading h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .profile-heading p {
            color: #858585;
            margin: 0;
        }

        .profile-card {
            background: #fff;
            border: 1px solid #eeeeee;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .profile-cover {
            height: 145px;
            background: #212529;
        }

        .profile-identity {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 0 28px 25px;
            margin-top: -42px;
        }

        .profile-avatar {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: #b85c38;
            color: white;
            border: 5px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .profile-name {
            padding-top: 40px;
        }

        .profile-name h3 {
            font-size: 21px;
            font-weight: 700;
            margin: 0 0 4px;
            color: #212529;
        }

        .profile-name span {
            color: #858585;
            font-size: 14px;
        }

        .profile-content {
            padding: 25px 28px;
            border-top: 1px solid #eeeeee;
        }

        .profile-content h4 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .profile-field {
            margin-bottom: 22px;
        }

        .profile-field:last-child {
            margin-bottom: 0;
        }

        .profile-label {
            display: block;
            color: #888;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .profile-value {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #292929;
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .profile-value i {
            color: #b85c38;
            font-size: 17px;
            width: 20px;
        }

        @media (max-width: 768px) {
            .profile-container {
                padding: 18px;
            }

            .profile-identity {
                padding-left: 18px;
                padding-right: 18px;
            }

            .profile-content {
                padding: 22px 18px;
            }
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg">

<div class="app-wrapper">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main class="app-main">

        <div class="profile-container">

            <div class="profile-heading">
                <h2>My Profile</h2>
                <p>Informasi dan data pribadi akun Warung Amar.</p>
            </div>

            <div class="profile-card">

                <div class="profile-cover"></div>

                <div class="profile-identity">

                    <div class="profile-avatar">
                        <?= e($initial); ?>
                    </div>

                    <div class="profile-name">
                        <h3><?= e($user['nama_lengkap']); ?></h3>
                        <span><?= e($user['email']); ?></span>
                    </div>

                </div>

                <div class="profile-content">

                    <h4>Personal Information</h4>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="profile-field">
                                <span class="profile-label">Nama Lengkap</span>
                                <div class="profile-value">
                                    <i class="bi bi-person"></i>
                                    <?= e($user['nama_lengkap']); ?>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="profile-field">
                                <span class="profile-label">Email</span>
                                <div class="profile-value">
                                    <i class="bi bi-envelope"></i>
                                    <?= e($user['email']); ?>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="profile-field">
                                <span class="profile-label">Tanggal Lahir</span>
                                <div class="profile-value">
                                    <i class="bi bi-calendar-event"></i>
                                    <?= e(
                                        !empty($user['tanggal_lahir'])
                                            ? date('d F Y', strtotime($user['tanggal_lahir']))
                                            : '-'
                                    ); ?>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="profile-field">
                                <span class="profile-label">Nomor Telepon</span>
                                <div class="profile-value">
                                    <i class="bi bi-telephone"></i>
                                    <?= e($user['no_telp']); ?>
                                </div>
                            </div>

                        </div>

                        <div class="col-12">

                            <div class="profile-field">
                                <span class="profile-label">Alamat</span>
                                <div class="profile-value">
                                    <i class="bi bi-geo-alt"></i>
                                    <?= e($user['alamat']); ?>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <?php include 'footer.php'; ?>

</div>

<script src="./js/adminlte.js"></script>

</body>
</html>
