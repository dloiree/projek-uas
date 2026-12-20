
<?php
require_once 'order_helper.php';

$pending = $_SESSION['restaurant_pending_order'] ?? null;

if (!$pending) {
    header('Location: cart.php');
    exit;
}

$error = '';
$method = $_POST['payment_method'] ?? '';

$bankData = [
    'sender_name' => trim($_POST['sender_name'] ?? ''),
    'sender_bank' => trim($_POST['sender_bank'] ?? ''),
    'sender_account' => trim($_POST['sender_account'] ?? ''),
    'transfer_amount' => trim($_POST['transfer_amount'] ?? ''),
    'transfer_reference' => trim($_POST['transfer_reference'] ?? '')
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $names = [
        'cash' => 'Cash',
        'qris' => 'QRIS',
        'mbank' => 'Transfer Bank'
    ];

    if (!isset($names[$method])) {
        $error = 'Silakan pilih metode pembayaran.';

    } elseif ($method === 'mbank') {

        if (
            $bankData['sender_name'] === '' ||
            $bankData['sender_bank'] === '' ||
            $bankData['sender_account'] === '' ||
            $bankData['transfer_amount'] === '' ||
            $bankData['transfer_reference'] === ''
        ) {
            $error = 'Lengkapi seluruh data transfer bank terlebih dahulu.';

        } elseif (
            !ctype_digit($bankData['transfer_amount']) ||
            (int)$bankData['transfer_amount'] !== (int)$pending['total']
        ) {
            $error = 'Nominal transfer harus sama dengan total pesanan, yaitu ' .
                rupiah($pending['total']) . '.';
        }
    }

    if ($error === '') {

        $order = $pending;

        $order['payment_method'] = $names[$method];

        $order['payment_status'] = (
            $method === 'cash'
        ) ? 'Bayar di tempat' : 'Menunggu Verifikasi';

        if ($method === 'mbank') {
            $order['transfer_details'] = $bankData;
        }

        $order['status'] = 'Processing';

        $_SESSION['restaurant_orders'][] = $order;

        unset($_SESSION['restaurant_pending_order']);

        $_SESSION['restaurant_cart'] = [];

        header(
            'Location: receipt.php?id=' .
            urlencode($order['order_id'])
        );

        exit;
    }
}
?>

<!doctype html>
<html lang="id">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Payment | Warung Amar</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">

<link rel="stylesheet" href="adminlte.css">
<link rel="stylesheet" href="sidebar.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

<style>

.app-main {
    width: 100%;
    min-width: 0;
    min-height: 100vh;
}

.pay-page {
    max-width: 900px;
    margin: auto;
    padding: 28px 22px 48px;
    color: #25231f;
}

.pay-card {
    background: #fff;
    border: 1px solid #eee8e2;
    border-radius: 15px;
    padding: 22px;
    margin-bottom: 18px;
}

.pay-title {
    font-size: 30px;
    font-weight: 750;
}

.eyebrow {
    color: #b85c38;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.pay-option {
    display: flex;
    align-items: center;
    gap: 12px;
    border: 1px solid #eee8e2;
    border-radius: 12px;
    padding: 15px;
    margin: 10px 0;
    cursor: pointer;
}

.pay-option:has(input:checked) {
    border-color: #b85c38;
    background: #fff9f6;
}

.pay-option input {
    accent-color: #b85c38;
}

.pay-option i {
    font-size: 23px;
    color: #b85c38;
}

.pay-btn {
    background: #b85c38;
    color: white;
    border: 0;
    border-radius: 9px;
    padding: 12px 18px;
    font-weight: 700;
}

.placeholder {
    background: #faf8f6;
    border: 1px dashed #d7c9be;
    border-radius: 12px;
    padding: 18px;
    text-align: center;
}

/* QRIS PALSU */

.fake-qr {
    width: 176px;
    height: 176px;
    margin: 12px auto;
    background-color: #fff;
    background-image: repeating-conic-gradient(
        #171717 0% 25%,
        #fff 0% 50%
    );
    background-size: 16px 16px;
    border: 9px solid white;
    outline: 1px solid #ddd;
    position: relative;
}

.fake-qr:after {
    content: 'DEMO';
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    background: #ffffffd9;
    color: #b42318;
    font-size: 25px;
    font-weight: 900;
    letter-spacing: 3px;
    transform: rotate(-25deg);
}

.muted {
    color: #858078;
    font-size: 13px;
}

.form-label {
    font-weight: 650;
    font-size: 14px;
}

.form-control,
.form-select {
    border-color: #e8e1db;
    border-radius: 9px;
    padding: 10px 12px;
}

.form-control:focus,
.form-select:focus {
    border-color: #b85c38;
    box-shadow: 0 0 0 .2rem #b85c3820;
}

.app-header,
.app-footer {
    background: #212529 !important;
    color: #ced4da !important;
}

.app-header .nav-link {
    color: #ced4da !important;
}

@media(max-width:576px) {

    .pay-page {
        padding: 20px 14px;
    }

    .pay-card {
        padding: 17px;
    }

    .pay-title {
        font-size: 26px;
    }

}

</style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

<?php include('header.php'); ?>

<?php include('sidebar.php'); ?>

<main class="app-main">

<div class="pay-page">

<div class="eyebrow">SECURE CHECKOUT</div>

<h1 class="pay-title">Payment Method</h1>

<p class="muted">
Pilih metode pembayaran untuk menyelesaikan pesanan.
</p>


<!-- RINGKASAN PEMBAYARAN -->

<div class="pay-card">

<h5 class="fw-bold">Ringkasan Pembayaran</h5>

<div class="d-flex justify-content-between">
    <span>Order ID</span>
    <strong><?= e($pending['order_id']); ?></strong>
</div>

<div class="d-flex justify-content-between mt-2">
    <span>Subtotal</span>
    <strong><?= rupiah($pending['subtotal']); ?></strong>
</div>

<div class="d-flex justify-content-between mt-2">
    <span>Delivery fee</span>
    <strong><?= rupiah($pending['delivery_fee']); ?></strong>
</div>

<hr>

<div class="d-flex justify-content-between fs-5">
    <strong>Total</strong>
    <strong><?= rupiah($pending['total']); ?></strong>
</div>

</div>


<?php if ($error): ?>

<div class="alert alert-danger">
    <?= e($error); ?>
</div>

<?php endif; ?>


<form method="POST" id="paymentForm">


<!-- PILIH METODE PEMBAYARAN -->

<div class="pay-card">

<h5 class="fw-bold">Pilih Pembayaran</h5>

<label class="pay-option">

<input
    type="radio"
    name="payment_method"
    value="cash"
    required
    <?= $method === 'cash' ? 'checked' : ''; ?>
>

<i class="bi bi-cash-stack"></i>

<span>
    <strong>Cash</strong>
    <br>
    <small class="muted">
        Bayar di kasir / saat pesanan diterima.
    </small>
</span>

</label>


<label class="pay-option">

<input
    type="radio"
    name="payment_method"
    value="qris"
    required
    <?= $method === 'qris' ? 'checked' : ''; ?>
>

<i class="bi bi-qr-code"></i>

<span>
    <strong>QRIS</strong>
    <br>
    <small class="muted">
        Tampilkan QRIS palsu untuk demo tampilan.
    </small>
</span>

</label>


<label class="pay-option">

<input
    type="radio"
    name="payment_method"
    value="mbank"
    required
    <?= $method === 'mbank' ? 'checked' : ''; ?>
>

<i class="bi bi-bank"></i>

<span>
    <strong>Transfer Bank</strong>
    <br>
    <small class="muted">
        Isi data transfer untuk konfirmasi pembayaran.
    </small>
</span>

</label>

</div>


<!-- QRIS PALSU -->

<div
    class="pay-card"
    id="qrisBox"
    <?= $method === 'qris' ? '' : 'hidden'; ?>
>

<h5 class="fw-bold">Pembayaran QRIS</h5>

<div class="placeholder">

<div
    class="fake-qr"
    aria-label="QRIS palsu untuk demo">
</div>

<strong class="text-danger">
    QRIS PALSU — DEMO SAJA
</strong>

<p class="muted mt-2 mb-0">
    Kode ini hanya tampilan contoh dan tidak dapat
    dipindai untuk pembayaran sungguhan.
</p>

</div>

</div>


<!-- FORMULIR TRANSFER BANK -->

<div
    class="pay-card"
    id="bankBox"
    <?= $method === 'mbank' ? '' : 'hidden'; ?>
>

<h5 class="fw-bold">
Formulir Konfirmasi Transfer Bank
</h5>

<div class="alert alert-warning py-2">

<small>
Silakan transfer melalui rekening resmi restoran terlebih dahulu.
Formulir ini hanya mencatat informasi transfer dan tidak
memproses atau memverifikasi pembayaran otomatis.
</small>

</div>


<!-- NAMA PENGIRIM -->

<div class="mb-3">

<label class="form-label" for="sender_name">
Nama Pengirim
</label>

<input
    class="form-control"
    id="sender_name"
    name="sender_name"
    type="text"
    placeholder="Nama sesuai rekening pengirim"
    value="<?= e($bankData['sender_name']); ?>"
>

</div>


<!-- BANK ASAL -->

<div class="mb-3">

<label class="form-label" for="sender_bank">
Bank Asal
</label>

<select
    class="form-select"
    id="sender_bank"
    name="sender_bank"
>

<option value="">Pilih bank</option>

<?php
$banks = [
    'BCA',
    'BRI',
    'BNI',
    'Mandiri',
    'BSI',
    'CIMB Niaga',
    'Permata',
    'Bank lainnya'
];

foreach ($banks as $bank):
?>

<option
    value="<?= e($bank); ?>"
    <?= $bankData['sender_bank'] === $bank ? 'selected' : ''; ?>
>
    <?= e($bank); ?>
</option>

<?php endforeach; ?>

</select>

</div>


<!-- NOMOR REKENING -->

<div class="mb-3">

<label class="form-label" for="sender_account">
Nomor Rekening Pengirim
</label>

<input
    class="form-control"
    id="sender_account"
    name="sender_account"
    type="text"
    inputmode="numeric"
    placeholder="Masukkan nomor rekening pengirim"
    value="<?= e($bankData['sender_account']); ?>"
>

</div>


<!-- NOMINAL TRANSFER -->

<div class="mb-3">

<label class="form-label" for="transfer_amount">
Nominal Transfer (Rp)
</label>

<input
    class="form-control"
    id="transfer_amount"
    name="transfer_amount"
    type="number"
    min="1"
    placeholder="<?= (int)$pending['total']; ?>"
    value="<?= e($bankData['transfer_amount']); ?>"
>

<small class="muted">
Nominal harus sama dengan total pesanan:
<?= rupiah($pending['total']); ?>
</small>

</div>


<!-- NOMOR REFERENSI -->

<div class="mb-1">

<label class="form-label" for="transfer_reference">
Nomor Referensi / Berita Transfer
</label>

<input
    class="form-control"
    id="transfer_reference"
    name="transfer_reference"
    type="text"
    placeholder="Nomor referensi dari bukti transfer"
    value="<?= e($bankData['transfer_reference']); ?>"
>

</div>

</div>


<!-- TOMBOL -->

<div class="d-flex flex-wrap gap-2">

<a href="cart.php" class="btn btn-light">
    Kembali ke Cart
</a>

<button class="pay-btn" type="submit">
    Konfirmasi Pesanan
</button>

</div>

</form>


<p class="muted mt-3">
Catatan: QRIS di halaman ini adalah gambar palsu untuk demo.
Transfer bank juga belum terhubung ke payment gateway
atau sistem verifikasi.
</p>

</div>

</main>

<?php include('footer.php'); ?>

</div>


<script>

const qrisBox = document.getElementById('qrisBox');
const bankBox = document.getElementById('bankBox');

const bankFields = bankBox.querySelectorAll('input, select');

function updatePaymentFields() {

    const selected = document.querySelector(
        'input[name="payment_method"]:checked'
    )?.value || '';

    qrisBox.hidden = selected !== 'qris';

    bankBox.hidden = selected !== 'mbank';

    bankFields.forEach(field => {
        field.required = selected === 'mbank';
    });

}

document.querySelectorAll(
    'input[name="payment_method"]'
).forEach(input => {

    input.addEventListener('change', updatePaymentFields);

});

updatePaymentFields();

</script>


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"></script>

<script src="./js/adminlte.js"></script>

</body>
</html>
