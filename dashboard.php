<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Home | Restaurant</title>

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css"
      integrity="sha256-VzMk9RVNVApO0cXfOO7il3dD8OPyu0aDyyLDd8EEGk8="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="adminlte.css" />
    <link rel="stylesheet" href="sidebar.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/jsvectormap.min.css"
      integrity="sha256-Zshqz6X+Rs2Rf5sPtiSba+rwLBL1ZTyLBppbYOstR9M="
      crossorigin="anonymous"
    />
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <?php
        include('header.php');
      ?>
      <!--end::Header-->
      <!--begin::Sidebar-->
        <?php
          include('sidebar.php');
        ?>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        
<style>
:root{--food-ink:#25231f;--food-muted:#858078;--food-accent:#b85c38;--food-soft:#fbf3ed;--food-line:#eee8e2}
.food-topline{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px}
.food-eyebrow{font-size:11px;font-weight:700;letter-spacing:2px;color:var(--food-accent);text-transform:uppercase}
.food-heading{font-size:clamp(25px,3vw,34px);font-weight:750;letter-spacing:-1px;margin:5px 0}
.food-subtitle{color:var(--food-muted);font-size:14px;margin:0}
.food-btn{display:inline-flex;align-items:center;gap:8px;border:0;border-radius:9px;padding:11px 17px;background:var(--food-accent);color:white!important;text-decoration:none;font-size:13px;font-weight:700}
.food-btn:hover{background:#98472b}.food-btn-light{background:#b85c38 ;color:white!important;border:1px solid var(--food-line)}
.food-hero{position:relative;overflow:hidden;border-radius:18px;background:#30251f;color:white;min-height:300px;display:flex;align-items:center;padding:42px;margin-bottom:28px}
.food-hero:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(27,20,16,.92),rgba(27,20,16,.52) 55%,rgba(27,20,16,.08)),url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1500&q=85') center/cover;opacity:.95}
.food-hero-content{position:relative;z-index:1;max-width:520px}.food-hero h2{font-size:clamp(30px,4vw,46px);font-weight:800;line-height:1.12;letter-spacing:-1.4px;margin:12px 0}
.food-hero p{color:#eee2d9;max-width:430px;line-height:1.7;font-size:14px;margin-bottom:22px}
.food-section-head{display:flex;justify-content:space-between;align-items:end;gap:12px;margin:28px 0 15px}.food-section-head h3{font-size:20px;font-weight:750;margin:0}.food-link{color:var(--food-accent);font-size:13px;font-weight:700;text-decoration:none}
.food-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:17px}
.food-card{background:#fff;border:1px solid var(--food-line);border-radius:14px;overflow:hidden;min-width:0;transition:transform .2s,box-shadow .2s}
.food-card:hover{transform:translateY(-3px);box-shadow:0 12px 28px #34251a12}
.food-card img{width:100%;height:155px;object-fit:cover;display:block;background:#eee}
.food-card-body{padding:13px 14px 15px}.food-card-title{font-size:15px;font-weight:750;margin:0 0 5px}.food-card-desc{font-size:12px;color:var(--food-muted);line-height:1.5;min-height:36px;margin:0 0 12px}
.food-card-foot{display:flex;justify-content:space-between;align-items:center;gap:8px}.food-price{font-size:14px;font-weight:800;color:var(--food-accent)}
.food-add{border:0;border-radius:8px;background:var(--food-soft);color:var(--food-accent);font-size:12px;font-weight:800;padding:8px 11px}
.food-category-row{display:flex;flex-wrap:wrap;gap:9px;margin:18px 0 20px}.food-chip{border:1px solid var(--food-line);border-radius:30px;background:#fff;padding:8px 15px;color:#625d56;font-size:12px;font-weight:700;text-decoration:none}.food-chip.active{background:var(--food-accent);border-color:var(--food-accent);color:white}
.food-panel{background:#fff;border:1px solid var(--food-line);border-radius:15px;padding:20px}
.food-table{width:100%;border-collapse:collapse}.food-table th{font-size:11px;letter-spacing:.7px;text-transform:uppercase;color:var(--food-muted);font-weight:800;padding:12px;border-bottom:1px solid var(--food-line);text-align:left}.food-table td{padding:14px 12px;border-bottom:1px solid #f2eeea;vertical-align:middle;font-size:13px}.food-product{display:flex;align-items:center;gap:12px;font-weight:750}.food-product img{width:58px;height:52px;border-radius:9px;object-fit:cover}
.food-qty{display:inline-flex;align-items:center;border:1px solid var(--food-line);border-radius:8px;overflow:hidden}.food-qty button{border:0;background:#faf8f6;width:30px;height:30px;color:#554d46}.food-qty span{min-width:30px;text-align:center;font-weight:700}
.food-summary{background:#fff;border:1px solid var(--food-line);border-radius:15px;padding:20px;position:sticky;top:20px}.food-summary h3{font-size:17px;font-weight:800;margin:0 0 17px}.food-summary-line{display:flex;justify-content:space-between;color:var(--food-muted);font-size:13px;margin:12px 0}.food-total{border-top:1px dashed #ddd4cc;padding-top:15px;margin-top:15px;color:var(--food-ink);font-weight:800;font-size:16px}
.food-status{display:inline-block;padding:6px 10px;border-radius:20px;font-size:11px;font-weight:800;background:#eaf6ed;color:#37824a}.food-status.pending{background:#fff4df;color:#a76a13}.food-status.cancel{background:#fcebea;color:#b44a43}
.food-empty{text-align:center;padding:55px 20px}.food-empty i{font-size:42px;color:#c7b8ad}.food-empty h3{font-size:18px;margin:12px 0 6px}.food-empty p{color:var(--food-muted);font-size:13px}
.food-note{background:var(--food-soft);border-radius:10px;padding:13px 15px;color:#77513e;font-size:12px;line-height:1.6}
@media(max-width:992px){.food-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.food-hero{padding:30px;min-height:270px}}
@media(max-width:576px){.food-topline{align-items:flex-start;flex-direction:column}.food-grid{gap:11px}.food-card img{height:125px}.food-card-body{padding:10px}.food-card-desc{min-height:48px}.food-hero{padding:25px 20px}.food-table th:nth-child(2),.food-table td:nth-child(2){display:none}.food-panel{padding:10px;overflow-x:auto}}


/* CONSISTENT PAGE DISPLAY SIZE */
.app-main {
    width: 100%;
    min-width: 0;
    min-height: 0;
    background: #faf9f7;
}
.food-page {
    width: 100%;
    max-width: 1240px;
    min-width: 0;
    margin: 0 auto;
    padding: 26px 22px 48px;
    color: var(--food-ink);
    box-sizing: border-box;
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

        <div class="food-page">
          
<div class="food-topline">
 <div><div class="food-eyebrow">Welcome to our table</div><h1 class="food-heading">Home</h1><p class="food-subtitle">Nikmati hidangan favorit, dibuat dengan bahan pilihan.</p></div>
 <a class="food-btn food-btn-light" href="history.php"><i class="bi bi-receipt"></i> Order History</a>
</div>
<section class="food-hero">
 <div class="food-hero-content">
  <div class="food-eyebrow" style="color:#f0b28f">Fresh · Warm · Delicious</div>
  <h2>Good food.<br>Good mood.</h2>
  <p>Temukan pilihan makanan dan minuman lezat untuk menemani harimu. Pesan dengan mudah, nikmati setiap gigitan.</p>
  <a href="menu.php" class="food-btn">Explore Our Menu</a>
 </div>
</section>
<div class="food-section-head"><div><div class="food-eyebrow">Our selection</div><h3>Menu pilihan</h3></div><a class="food-link" href="menu.php">Lihat semua menu</a></div>
<div class="food-grid">
 <article class="food-card"><img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=700&q=80" alt="Classic beef burger"><div class="food-card-body"><h4 class="food-card-title">Classic Beef Burger</h4><p class="food-card-desc">Beef patty juicy dengan sayuran segar dan saus spesial.</p><div class="food-card-foot"><span class="food-price">Rp 38.000</span><a class="food-add" href="menu.php">View menu</a></div></div></article>
 <article class="food-card"><img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=700&q=80" alt="Creamy pasta"><div class="food-card-body"><h4 class="food-card-title">Creamy Mushroom Pasta</h4><p class="food-card-desc">Pasta lembut dengan saus krim dan jamur.</p><div class="food-card-foot"><span class="food-price">Rp 42.000</span><a class="food-add" href="menu.php">View menu</a></div></div></article>
 <article class="food-card"><img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=700&q=80" alt="Fresh iced drink"><div class="food-card-body"><h4 class="food-card-title">Iced Lychee Tea</h4><p class="food-card-desc">Teh dingin dengan rasa leci yang menyegarkan.</p><div class="food-card-foot"><span class="food-price">Rp 18.000</span><a class="food-add" href="menu.php">View menu</a></div></div></article>
 <article class="food-card"><img src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=700&q=80" alt="French fries"><div class="food-card-body"><h4 class="food-card-title">Crispy French Fries</h4><p class="food-card-desc">Kentang goreng renyah dengan bumbu gurih.</p><div class="food-card-foot"><span class="food-price">Rp 20.000</span><a class="food-add" href="menu.php">View menu</a></div></div></article>
</div>
<div class="food-section-head"><div><div class="food-eyebrow">Easy ordering</div><h3>Pesan dalam tiga langkah</h3></div></div>
<div class="row g-3">
 <div class="col-md-4"><div class="food-panel h-100"><i class="bi bi-journal-richtext fs-3" style="color:var(--food-accent)"></i><h5 class="mt-3 fw-bold">Pilih menu</h5><p class="food-subtitle">Jelajahi makanan, minuman, dan side dish favoritmu.</p></div></div>
 <div class="col-md-4"><div class="food-panel h-100"><i class="bi bi-bag-plus fs-3" style="color:var(--food-accent)"></i><h5 class="mt-3 fw-bold">Masukkan ke cart</h5><p class="food-subtitle">Atur jumlah pesanan sebelum checkout.</p></div></div>
 <div class="col-md-4"><div class="food-panel h-100"><i class="bi bi-check2-circle fs-3" style="color:var(--food-accent)"></i><h5 class="mt-3 fw-bold">Selesaikan pesanan</h5><p class="food-subtitle">Lihat kembali pesananmu melalui order history.</p></div></div>
</div>

        </div>
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <?php
        include('footer.php');
      ?>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="./js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
  </body>
  <!--end::Body-->
</html>
