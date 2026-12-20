<?php
require_once 'order_helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = (string)($_POST['product_id'] ?? '');

    if (isset($PRODUCTS[$id])) {
        $_SESSION['restaurant_cart'][$id] =
            ($_SESSION['restaurant_cart'][$id] ?? 0) + 1;

        $_SESSION['flash_message'] =
            $PRODUCTS[$id]['name'] . ' berhasil ditambahkan ke cart.';
    }

    header('Location: menu.php');
    exit;
}

$groups = [
    'Food' => [],
    'Drinks' => [],
    'Side Dishes' => []
];

foreach ($PRODUCTS as $id => $product) {
    $groups[$product['category']][$id] = $product;
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu | Restaurant</title>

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
        gap: 16px;
        margin-bottom: 22px;
    }

    .food-eyebrow {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        color: #b85c38;
        text-transform: uppercase;
    }

    .food-heading {
        font-size: 32px;
        font-weight: 750;
        margin: 5px 0;
    }

    .food-subtitle {
        color: #858078;
        font-size: 14px;
    }

    .food-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        background: #b85c38;
        color: white !important;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        border: none;
    }

    .food-btn:hover {
        background:#98472b
    }

    .food-section-head {
        margin: 28px 0 15px;
    }

    .food-section-head h3 {
        font-size: 20px;
        font-weight: 750;
        margin: 5px 0;
    }

    .food-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
    }

    .food-card {
        background: white;
        border: 1px solid #eee8e2;
        border-radius: 14px;
        overflow: hidden;
        min-width:0;
        transition:transform .2s,box-shadow .2s
    }

    .food-card img {
        width: 100%;
        height: 155px;
        object-fit: cover;
    }

    .food-card-body {
        padding: 13px 14px 15px;
    }

    .food-card-title {
        font-size: 15px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .food-card-desc {
        font-size: 12px;
        color: #858078;
        line-height: 1.5;
        min-height: 36px;
    }

    .food-card-foot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .food-card:hover {
        transform:translateY(-3px);
        box-shadow:0 12px 28px #34251a12
    }

    .food-price {
        font-size: 14px;
        font-weight: 800;
        color: #b85c38;
    }

    .food-add {
        border: none;
        border-radius: 8px;
        background: #fbf3ed;
        color: #b85c38;
        font-size: 12px;
        font-weight: 800;
        padding: 8px 11px;
        cursor: pointer;
    }

    .food-chip {
        display: inline-block;
        border: 1px solid #eee8e2;
        border-radius: 30px;
        background: white;
        padding: 8px 15px;
        color: #625d56;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        margin-right: 6px;
    }

    .food-chip:hover {
        background: #d3d3d3;
    }

    @media(max-width: 992px) {
        .food-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 576px) {
        .food-grid {
            gap: 11px;
        }

        .food-card img {
            height: 125px;
        }

        .food-topline {
            align-items: flex-start;
            flex-direction: column;
        }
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
            <div class="food-eyebrow">Made fresh for you</div>
            <h1 class="food-heading">Our Menu</h1>
            <p class="food-subtitle">
                Pilih hidangan yang ingin kamu nikmati hari ini.
            </p>
        </div>

        <a href="cart.php" class="food-btn">
            <i class="bi bi-bag"></i>
            Go to Cart (<?= cart_count(); ?>)
        </a>
    </div>

    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="alert alert-success">
            <?= e($_SESSION['flash_message']); ?>
            <?php unset($_SESSION['flash_message']); ?>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="#food" class="food-chip">Food</a>
        <a href="#drinks" class="food-chip">Drinks</a>
        <a href="#sides" class="food-chip">Side Dishes</a>
    </div>

    <?php foreach ($groups as $category => $items): ?>

        <?php
        $anchor = $category === 'Food'
            ? 'food'
            : ($category === 'Drinks' ? 'drinks' : 'sides');
        ?>

        <div class="food-section-head" id="<?= $anchor ?>">
            <div class="food-eyebrow">
                <?= $category === 'Food' ? 'Main course' : ($category === 'Drinks' ? 'Refresh yourself' : 'A little extra') ?>
            </div>

            <h3><?= e($category); ?></h3>
        </div>

        <div class="food-grid">

            <?php foreach ($items as $id => $item): ?>

                <article class="food-card">

                    <img
                        src="<?= e($item['image']); ?>"
                        alt="<?= e($item['name']); ?>"
                    >

                    <div class="food-card-body">

                        <h4 class="food-card-title">
                            <?= e($item['name']); ?>
                        </h4>

                        <p class="food-card-desc">
                            <?= e($item['description']); ?>
                        </p>

                        <div class="food-card-foot">

                            <span class="food-price">
                                <?= rupiah($item['price']); ?>
                            </span>

                            <form method="POST">
                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?= e($id); ?>"
                                >

                                <button
                                    type="submit"
                                    name="add_to_cart"
                                    class="food-add"
                                >
                                    <i class="bi bi-plus-lg"></i>
                                    Add
                                </button>
                            </form>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endforeach; ?>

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
