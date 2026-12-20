<?php
require_once 'order_helper.php';

$deliveryFee = 8000;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (string)($_POST['product_id'] ?? '');

    // Tambah quantity
    if ($action === 'increase' && isset($PRODUCTS[$id])) {
        $_SESSION['restaurant_cart'][$id] =
            ($_SESSION['restaurant_cart'][$id] ?? 0) + 1;

    // Kurangi quantity
    } elseif ($action === 'decrease' && isset($_SESSION['restaurant_cart'][$id])) {
        $_SESSION['restaurant_cart'][$id]--;

        if ($_SESSION['restaurant_cart'][$id] <= 0) {
            unset($_SESSION['restaurant_cart'][$id]);
        }

    // Hapus produk
    } elseif ($action === 'remove') {
        unset($_SESSION['restaurant_cart'][$id]);

    // Checkout
    } elseif ($action === 'checkout' && !empty($_SESSION['restaurant_cart'])) {

        $items = [];

        foreach ($_SESSION['restaurant_cart'] as $pid => $qty) {
            if (isset($PRODUCTS[$pid])) {
                $items[] = [
                    'id' => $pid,
                    'name' => $PRODUCTS[$pid]['name'],
                    'price' => $PRODUCTS[$pid]['price'],
                    'qty' => (int)$qty,
                    'image' => $PRODUCTS[$pid]['image']
                ];
            }
        }

        if ($items) {
            $subtotal = cart_subtotal($PRODUCTS);

            $_SESSION['restaurant_pending_order'] = [
                'order_id' => 'ORD-' . date('Ymd') . '-' .
                    strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                'date' => date('Y-m-d H:i:s'),
                'items' => $items,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee
            ];

            header('Location: payment.php');
            exit;
        }
    }

    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['restaurant_cart'];
$subtotal = cart_subtotal($PRODUCTS);
$itemCount = cart_count();

$total = $subtotal + ($itemCount ? $deliveryFee : 0);
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart | Restaurant</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="adminlte.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <style>
    .app-main {
    width: 100%;
    min-width: 0;
    min-height: 100vh;
    }

    .food-page {
        width: 100%;
        max-width: 1240px;
        min-width: 0;
        margin: 0 auto;
        padding: 26px 22px 48px;
        box-sizing: border-box;
        color: #25231f;
    }

    .food-page *,
    .food-page *::before,
    .food-page *::after {
        box-sizing: border-box;
    }

    @media (max-width: 576px) {
        .food-page {
            width: 100%;
            padding: 20px 14px 35px;
        }
    }

    .food-topline {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        gap: 16px;
    }

    .food-heading {
        font-size: 32px;
        font-weight: 750;
        margin: 5px 0;
    }

    .food-eyebrow {
        color: #b85c38;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .food-subtitle {
        color: #858078;
        font-size: 13px;
    }

    .food-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        background: #b85c38;
        color: white !important;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .food-btn-light {
        background: #b85c38;
        color: #eee8e2 !important;
        border: 1px solid #eee8e2;
    }

    .food-btn:hover {
        background:#98472b
    }

    .food-panel,
    .food-summary {
        background: white;
        border: 1px solid #eee8e2;
        border-radius: 15px;
        padding: 20px;
    }

    .food-table {
        width: 100%;
        border-collapse: collapse;
    }

    .food-table th {
        font-size: 11px;
        color: #858078;
        padding: 12px;
        border-bottom: 1px solid #eee8e2;
        text-align: left;
    }

    .food-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #f2eeea;
        font-size: 13px;
        vertical-align: middle;
    }

    .food-product {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 750;
    }

    .food-product img {
        width: 58px;
        height: 52px;
        border-radius: 9px;
        object-fit: cover;
    }

    .food-qty {
        display: inline-flex;
        align-items: center;
        border: 1px solid #eee8e2;
        border-radius: 8px;
        overflow: hidden;
    }

    .food-qty button {
        border: none;
        background: #faf8f6;
        width: 30px;
        height: 30px;
        cursor: pointer;
    }

    .food-qty span {
        min-width: 30px;
        text-align: center;
        font-weight: 700;
    }

    .food-summary {
        position: sticky;
        top: 20px;
    }

    .food-summary h3 {
        font-size: 17px;
        font-weight: 800;
    }

    .food-summary-line {
        display: flex;
        justify-content: space-between;
        color: #858078;
        font-size: 13px;
        margin: 12px 0;
    }

    .food-total {
        border-top: 1px dashed #ddd4cc;
        padding-top: 15px;
        color: #25231f;
        font-weight: 800;
        font-size: 16px;
    }

    .food-empty {
        text-align: center;
        padding: 55px 20px;
    }

    /* SAMAKAN WARNA HEADER DAN FOOTER DENGAN HOME */
    .app-header {
        background-color: #212529 !important;
        color: #6c757d !important;
        border-bottom: 1px solid #343a40 !important;
    }

    .app-header .nav-link,
    .app-header .navbar-nav .nav-link {
        color: #ced4da !important;
    }

    .app-footer {
        background-color: #212529 !important;
        color: #ced4da !important;
        border-top: 1px solid #343a40 !important;
    }

    .app-footer a {
        color: #0d6efd !important;
    }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

<?php include('header.php'); ?>
<?php include('sidebar.php'); ?>

<main class="app-main">

<div class="food-page">

    <div class="food-topline">
        <div>
            <div class="food-eyebrow">Your selection</div>
            <h1 class="food-heading">Shopping Cart</h1>
            <p class="food-subtitle">
                Periksa kembali pesananmu sebelum melanjutkan.
            </p>
        </div>

        <a href="menu.php" class="food-btn food-btn-light">
            Continue Shopping
        </a>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="food-panel">

                <h3 class="fs-5 fw-bold mb-3">
                    Cart Items
                </h3>

                <?php if (!$cart): ?>

                    <div class="food-empty">

                        <i class="bi bi-bag fs-1"></i>

                        <h3>Cart kamu masih kosong</h3>

                        <p>Pilih makanan dan minuman favoritmu.</p>

                        <a href="menu.php" class="food-btn">
                            Explore Menu
                        </a>

                    </div>

                <?php else: ?>

                    <div class="table-responsive">

                        <table class="food-table">

                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php foreach ($cart as $id => $qty): ?>

                                <?php
                                if (!isset($PRODUCTS[$id])) continue;

                                $p = $PRODUCTS[$id];
                                ?>

                                <tr>

                                    <td>
                                        <div class="food-product">

                                            <img
                                                src="<?= e($p['image']); ?>"
                                                alt=""
                                            >

                                            <span>
                                                <?= e($p['name']); ?>
                                            </span>

                                        </div>
                                    </td>

                                    <td>
                                        <?= rupiah($p['price']); ?>
                                    </td>

                                    <td>

                                        <div class="food-qty">

                                            <form method="POST">
                                                <input type="hidden" name="product_id" value="<?= e($id); ?>">
                                                <input type="hidden" name="action" value="decrease">

                                                <button type="submit">−</button>
                                            </form>

                                            <span><?= (int)$qty; ?></span>

                                            <form method="POST">
                                                <input type="hidden" name="product_id" value="<?= e($id); ?>">
                                                <input type="hidden" name="action" value="increase">

                                                <button type="submit">+</button>
                                            </form>

                                        </div>

                                    </td>

                                    <td class="fw-bold">
                                        <?= rupiah($p['price'] * $qty); ?>
                                    </td>

                                    <td>

                                        <form method="POST">

                                            <input type="hidden" name="product_id" value="<?= e($id); ?>">
                                            <input type="hidden" name="action" value="remove">

                                            <button
                                                type="submit"
                                                class="btn btn-sm text-danger"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                    <a href="menu.php" class="mt-3 d-inline-block">
                        <i class="bi bi-plus-circle"></i>
                        Add more items
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <div class="col-lg-4">

            <aside class="food-summary">

                <h3>Order Summary</h3>

                <div class="food-summary-line">
                    <span>Subtotal (<?= $itemCount; ?> items)</span>
                    <strong><?= rupiah($subtotal); ?></strong>
                </div>

                <div class="food-summary-line">
                    <span>Delivery fee</span>
                    <strong><?= rupiah($itemCount ? $deliveryFee : 0); ?></strong>
                </div>

                <div class="food-summary-line food-total">
                    <span>Total</span>
                    <span><?= rupiah($total); ?></span>
                </div>

                <?php if ($cart): ?>

                    <form method="POST"
                        onsubmit="return confirm('Lanjut ke pemilihan metode pembayaran?')">

                        <input type="hidden" name="action" value="checkout">

                        <button
                            type="submit"
                            class="food-btn w-100 mt-3"
                        >
                            Continue to Payment
                        </button>

                    </form>

                <?php else: ?>

                    <button class="food-btn w-100 mt-3" disabled>
                        Continue to Payment
                    </button>

                <?php endif; ?>

                <p class="text-center mt-3"
                    style="font-size:11px;color:#858078">
                    Pesanan akan masuk ke Order History setelah checkout.
                </p>

            </aside>

        </div>

    </div>

</div>

</main>

<?php include('footer.php'); ?>

</div>

<script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"
></script>

<!-- Bootstrap 5 -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
    crossorigin="anonymous"
></script>

<!-- AdminLTE -->
<script src="./js/adminlte.js"></script>

</body>
</html>
