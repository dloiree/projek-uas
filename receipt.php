<?php
require_once 'order_helper.php';

$id = $_GET['id'] ?? '';
$receipt = null;

foreach ($_SESSION['restaurant_orders'] as $order) {

    if (($order['order_id'] ?? '') === $id) {
        $receipt = $order;
        break;
    }

}

if (!$receipt) {
    header('Location: history.php');
    exit;
}
?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Receipt | Warung Amar</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">

    <link rel="stylesheet" href="adminlte.css">
    <link rel="stylesheet" href="sidebar.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <style>
        .app-main {
            width: 100%;
            min-height: 100vh;
        }

        .receipt-page {
            max-width: 760px;
            margin: auto;
            padding: 30px 22px 48px;
            color: #25231f;
        }

        .receipt-card {
            background: white;
            border: 1px solid #eee8e2;
            border-radius: 15px;
            padding: 26px;
        }

        .receipt-head {
            text-align: center;
            border-bottom: 1px dashed #d8cec6;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .receipt-head i {
            font-size: 38px;
            color: #b85c38;
        }

        .line {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin: 11px 0;
            font-size: 14px;
        }

        .total {
            border-top: 1px dashed #d8cec6;
            padding-top: 15px;
            font-size: 18px;
            font-weight: 800;
        }

        .status {
            display: inline-block;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 700;
        }

        .app-header,
        .app-footer {
            background: #212529 !important;
            color: #ced4da !important;
        }

        @media print {

            .app-header,
            .app-sidebar,
            .app-footer,
            .no-print {
                display: none !important;
            }

            .receipt-page {
                padding: 0;
            }

            .receipt-card {
                border: 0;
            }
        }
    </style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <?php include('header.php'); ?>
    <?php include('sidebar.php'); ?>

    <main class="app-main">

        <div class="receipt-page">

            <div class="receipt-card">

                <!-- HEADER RECEIPT -->
                <div class="receipt-head">

                    <i class="bi bi-receipt"></i>

                    <h2 class="fw-bold mt-2">
                        Warung Amar
                    </h2>

                    <div class="text-secondary">
                        Bukti Pesanan / Payment Receipt
                    </div>

                    <div class="mt-3">

                        <span class="status">
                            <?= e($receipt['payment_status'] ?? '-'); ?>
                        </span>

                    </div>

                </div>

                <!-- ORDER INFORMATION -->
                <div class="line">

                    <span>Order ID</span>

                    <strong>
                        <?= e($receipt['order_id']); ?>
                    </strong>

                </div>

                <div class="line">

                    <span>Tanggal</span>

                    <strong>
                        <?= date(
                            'd M Y, H:i',
                            strtotime($receipt['date'])
                        ); ?>
                    </strong>

                </div>

                <div class="line">

                    <span>Metode Pembayaran</span>

                    <strong>
                        <?= e($receipt['payment_method'] ?? '-'); ?>
                    </strong>

                </div>

                <hr>

                <!-- ORDER ITEMS -->
                <h6 class="fw-bold">
                    Detail Pesanan
                </h6>

                <?php foreach ($receipt['items'] as $item): ?>

                    <div class="line">

                        <span>
                            <?= e($item['name']); ?>
                            × <?= (int)$item['qty']; ?>
                        </span>

                        <strong>
                            <?= rupiah(
                                $item['price'] * $item['qty']
                            ); ?>
                        </strong>

                    </div>

                <?php endforeach; ?>

                <hr>

                <!-- TOTAL -->
                <div class="line">

                    <span>Subtotal</span>

                    <strong>
                        <?= rupiah($receipt['subtotal']); ?>
                    </strong>

                </div>

                <div class="line">

                    <span>Delivery fee</span>

                    <strong>
                        <?= rupiah($receipt['delivery_fee']); ?>
                    </strong>

                </div>

                <div class="line total">

                    <span>Total</span>

                    <span>
                        <?= rupiah($receipt['total']); ?>
                    </span>

                </div>

                <p class="text-secondary small mt-3">

                    <?php if (
                        ($receipt['payment_method'] ?? '') === 'Cash'
                    ): ?>

                        Bayar secara tunai saat pesanan diterima
                        atau di kasir.

                    <?php else: ?>

                        Pembayaran belum diverifikasi.
                        Bukti ini bukan konfirmasi pembayaran berhasil.

                    <?php endif; ?>

                </p>

            </div>

            <!-- BUTTONS -->
            <div class="d-flex flex-wrap gap-2 mt-3 no-print">

                <button
                    class="btn text-white"
                    style="background:#b85c38"
                    onclick="window.print()"
                >
                    <i class="bi bi-printer"></i>
                    Cetak Bukti
                </button>

                <a href="history.php" class="btn btn-light">
                    Order History
                </a>

                <a href="menu.php" class="btn btn-light">
                    Kembali ke Menu
                </a>

            </div>

        </div>

    </main>

    <?php include('footer.php'); ?>

</div>

<script src="./js/adminlte.js"></script>

</body>
</html>