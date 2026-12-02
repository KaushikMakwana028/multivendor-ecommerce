<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - ' : ''; ?>Ghanshyam Murti Bhandar</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&family=Rozha+One&display=swap');

        :root {
            --primary-red: #dc2626;
            --hover-red: #b91c1c;
            --gold: #d4af37;
            --gold-soft: #c9a24b;
            --gold-border: rgba(212, 175, 55, 0.28);
            --bg-dark: #09090b;
            --bg-elevated: #111114;
            --card-glass: rgba(20, 20, 24, 0.92);
            --text-primary: #f4f4f5;
            --text-secondary: #a1a1aa;
            --text-muted: #71717a;
            --border-dark: rgba(255, 255, 255, 0.08);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            background-image:
                radial-gradient(ellipse 80% 50% at 50% -10%, rgba(212, 175, 55, 0.06), transparent),
                radial-gradient(ellipse 60% 40% at 100% 20%, rgba(220, 38, 38, 0.04), transparent);
            color: var(--text-primary);
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main.site-main {
            flex: 1 0 auto;
        }

        h1, h2, h3, h4, h5, h6, .brand-logo-txt {
            font-family: 'Outfit', sans-serif;
        }

        /* Subtle custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #09090b;
        }
        ::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--gold-soft);
        }

        /* --- Header Navigation Bar --- */
        .navbar-custom {
            background-color: rgba(9, 9, 11, 0.88) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-dark);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1040;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.35);
        }

        .brand-logo-img {
            max-height: 46px;
            width: auto;
            transition: transform 0.25s ease;
        }

        .navbar-brand:hover .brand-logo-img {
            transform: scale(1.02);
        }

        .nav-link-custom {
            font-family: 'Outfit', sans-serif;
            color: var(--text-secondary) !important;
            font-weight: 500;
            font-size: 15px;
            letter-spacing: 0.4px;
            padding: 8px 18px !important;
            position: relative;
            transition: color 0.25s ease;
        }

        .nav-link-custom:hover {
            color: var(--text-primary) !important;
        }

        .nav-link-custom.active {
            color: var(--gold) !important;
            font-weight: 600;
        }

        .nav-link-custom.active::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 18px;
            right: 18px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            border-radius: 2px;
        }

        /* Touch Targets */
        .btn-target-size {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-dark);
            color: var(--text-primary);
            transition: all 0.25s ease;
            position: relative;
            cursor: pointer;
        }

        .btn-target-size:hover {
            border-color: var(--gold);
            color: var(--gold);
            background-color: rgba(212, 175, 55, 0.08);
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--primary-red);
            color: white;
            font-size: 10px;
            font-weight: 700;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50px;
            border: 2px solid var(--bg-dark);
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.4);
        }

        /* --- User Dropdown --- */
        .user-dropdown-btn {
            background-color: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-dark);
            color: var(--text-primary);
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px 6px 8px;
            border-radius: 999px;
            transition: all 0.25s;
            height: 44px;
        }

        .user-dropdown-btn:hover, .user-dropdown-btn:focus {
            border-color: var(--gold);
            color: var(--text-primary);
            background-color: rgba(255, 255, 255, 0.08);
        }

        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid var(--gold);
        }

        .user-avatar-placeholder {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-red), #991b1b);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
        }

        .dropdown-menu-custom {
            background-color: #141418;
            backdrop-filter: blur(16px);
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            margin-top: 10px !important;
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.75);
            padding: 8px;
            min-width: 220px;
        }

        .dropdown-item-custom {
            color: var(--text-secondary) !important;
            padding: 10px 14px;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dropdown-item-custom:hover {
            background-color: rgba(255, 255, 255, 0.06) !important;
            color: var(--text-primary) !important;
        }

        .dropdown-item-custom.text-danger:hover {
            background-color: rgba(220, 38, 38, 0.12) !important;
            color: #f87171 !important;
        }

        .login-btn-custom {
            background: linear-gradient(135deg, var(--primary-red), var(--hover-red));
            color: white !important;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 13.5px;
            padding: 0 22px;
            border-radius: 10px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.25);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 44px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .login-btn-custom:hover {
            background: linear-gradient(135deg, #ef4444, var(--primary-red));
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
            transform: translateY(-1px);
        }

        /* --- Right Slide-in Cart Drawer --- */
        .cart-drawer {
            position: fixed;
            top: 0;
            right: -440px;
            width: 400px;
            max-width: 100vw;
            height: 100vh;
            height: 100dvh;
            background-color: #121216;
            border-left: 1px solid var(--gold-border);
            box-shadow: -12px 0 40px rgba(0, 0, 0, 0.75);
            z-index: 1250;
            transition: right 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }

        .cart-drawer.open {
            right: 0;
        }

        .cart-drawer-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(4px);
            z-index: 1240;
            display: none;
        }

        .cart-drawer-overlay.open {
            display: block;
        }

        .cart-drawer-header {
            padding: 20px 22px;
            border-bottom: 1px solid var(--border-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-drawer-title {
            font-size: 19px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .cart-drawer-close {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-dark);
            color: var(--text-secondary);
            font-size: 18px;
            cursor: pointer;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.25s;
        }

        .cart-drawer-close:hover {
            color: var(--text-primary);
            border-color: var(--gold);
            background-color: rgba(255, 255, 255, 0.08);
        }

        .cart-drawer-body {
            padding: 18px 22px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .cart-drawer-footer {
            padding: 18px 22px calc(18px + env(safe-area-inset-bottom));
            border-top: 1px solid var(--border-dark);
            background-color: rgba(9, 9, 11, 0.85);
        }

        /* --- Full Screen Mobile Menu --- */
        .mobile-menu-drawer {
            position: fixed;
            top: 0;
            left: -100%;
            width: 100vw;
            height: 100vh;
            height: 100dvh;
            background-color: var(--bg-dark);
            z-index: 1260;
            transition: left 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            padding: 24px;
            display: flex;
            flex-direction: column;
        }

        .mobile-menu-drawer.open {
            left: 0;
        }

        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .mobile-menu-links {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 32px;
        }

        .mobile-menu-link {
            font-family: 'Outfit', sans-serif;
            font-size: 22px;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            padding: 8px 0;
            border-bottom: 1px solid var(--border-dark);
            transition: color 0.25s;
        }

        .mobile-menu-link:hover, .mobile-menu-link.active {
            color: var(--gold);
        }

        /* --- Shared Glassmorphic Cards --- */
        .glass-card {
            background-color: var(--card-glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-dark);
            border-radius: 14px;
            padding: 24px;
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            border-color: var(--gold-border);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        .gold-glow {
            border-color: var(--gold-border) !important;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.12) !important;
        }

        .hover-red:hover {
            color: var(--primary-red) !important;
        }

        /* Shared Product Card Aesthetics across Home, Products, Category */
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(255px, 1fr));
            gap: 22px;
        }

        .store-product-card {
            background: linear-gradient(180deg, rgba(24, 24, 29, 0.95) 0%, rgba(15, 15, 19, 0.98) 100%);
            border: 1px solid var(--border-dark);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s, box-shadow 0.3s;
        }

        .store-product-card:hover {
            border-color: var(--gold-border);
            transform: translateY(-5px);
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.45);
        }

        .store-product-img-wrap {
            position: relative;
            padding-top: 100%;
            background-color: #0d0d10;
            overflow: hidden;
            border-bottom: 1px solid var(--border-dark);
            display: block;
        }

        .store-product-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s ease;
        }

        .store-product-card:hover .store-product-img {
            transform: scale(1.06);
        }

        .product-discount-pill {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 4;
            background: rgba(22, 163, 74, 0.92);
            color: #fff;
            font-size: 10.5px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 6px;
            letter-spacing: 0.4px;
            backdrop-filter: blur(4px);
        }

        .product-stock-pill {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 4;
            background: rgba(9, 9, 11, 0.85);
            color: #f87171;
            border: 1px solid rgba(220, 38, 38, 0.4);
            font-size: 10.5px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 6px;
            backdrop-filter: blur(4px);
        }

        .store-product-body {
            padding: 16px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }

        .store-product-cat {
            font-size: 11px;
            color: var(--gold);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
            display: block;
        }

        .store-product-title {
            font-family: 'Outfit', sans-serif;
            font-size: 15.5px;
            font-weight: 600;
            line-height: 1.38;
            margin: 0 0 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .store-product-title a {
            color: var(--text-primary);
            text-decoration: none;
            transition: color 0.2s;
        }

        .store-product-title a:hover {
            color: var(--gold);
        }

        .store-price-row {
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 8px;
        }

        .store-price {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }

        .store-mrp {
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: line-through;
        }

        .btn-store-cart {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-dark);
            color: var(--text-primary);
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s;
            cursor: pointer;
        }

        .btn-store-cart:hover:not(:disabled) {
            background: var(--primary-red);
            border-color: var(--primary-red);
            color: #fff;
            box-shadow: 0 4px 16px rgba(220, 38, 38, 0.35);
        }

        .btn-store-cart:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Sticky Bottom Nav Bar for Mobile Screens */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: calc(64px + env(safe-area-inset-bottom));
            padding-bottom: env(safe-area-inset-bottom);
            background-color: rgba(12, 12, 16, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-top: 1px solid var(--border-dark);
            display: none;
            justify-content: space-around;
            align-items: center;
            z-index: 1099;
            box-shadow: 0 -6px 24px rgba(0, 0, 0, 0.45);
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            transition: color 0.2s ease, transform 0.15s ease;
            flex: 1;
            padding: 6px 0;
            position: relative;
        }

        .mobile-nav-item i {
            font-size: 18px;
            margin-bottom: 3px;
        }

        .mobile-nav-item.active {
            color: var(--gold) !important;
        }

        .mobile-nav-item.active::before {
            content: '';
            position: absolute;
            top: 0;
            width: 28px;
            height: 2.5px;
            border-radius: 0 0 3px 3px;
            background-color: var(--gold);
        }

        .mobile-nav-item:active {
            transform: scale(0.94);
        }

        @media (max-width: 767.98px) {
            .navbar-custom {
                padding: 10px 0;
            }
            .brand-logo-img {
                max-height: 36px;
            }
            .mobile-bottom-nav {
                display: flex;
            }
            body.has-mobile-bottom-nav {
                padding-bottom: calc(68px + env(safe-area-inset-bottom)) !important;
            }
            .user-dropdown-btn {
                padding: 4px !important;
                background: rgba(255, 255, 255, 0.04) !important;
                border: 1px solid var(--border-dark) !important;
                height: 40px !important;
                width: 40px !important;
                justify-content: center;
                gap: 0 !important;
            }
            .user-dropdown-btn span,
            .user-dropdown-btn::after {
                display: none !important;
            }
            .btn-target-size {
                width: 40px;
                height: 40px;
                border-radius: 10px;
            }
            .catalog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }
            .store-product-card {
                border-radius: 12px;
            }
            .store-product-body {
                padding: 12px;
                gap: 8px;
            }
            .store-product-title {
                font-size: 13.5px;
                margin-bottom: 4px;
            }
            .store-price {
                font-size: 15px;
            }
            .store-mrp {
                font-size: 11.5px;
            }
            .btn-store-cart {
                padding: 9px 10px;
                font-size: 12.5px;
                border-radius: 8px;
            }
        }
    </style>
</head>
<?php
$seg1 = $this->uri->segment(1);
$is_home = ($seg1 == '' || $seg1 == 'home');
$is_category = ($seg1 == 'categories');
$is_product = ($seg1 == 'products');
$is_profile = ($seg1 == 'profile');
$is_login = ($seg1 == 'login');
$hide_bottom_nav = !empty($is_product_detail);
?>
<body class="<?php echo $hide_bottom_nav ? '' : 'has-mobile-bottom-nav'; ?>">

    <?php if (!$hide_bottom_nav): ?>
    <!-- Mobile Sticky Bottom Navigation -->
    <div class="mobile-bottom-nav">
        <a href="<?php echo site_url('/'); ?>" class="mobile-nav-item <?php echo $is_home ? 'active' : ''; ?>">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>
        <a href="<?php echo site_url('categories'); ?>" class="mobile-nav-item <?php echo $is_category ? 'active' : ''; ?>">
            <i class="fa-solid fa-layer-group"></i>
            <span>Categories</span>
        </a>
        <a href="<?php echo site_url('products'); ?>" class="mobile-nav-item <?php echo $is_product ? 'active' : ''; ?>">
            <i class="fa-solid fa-store"></i>
            <span>Products</span>
        </a>
        <?php if ($this->session->userdata('retail_logged_in')): ?>
            <a href="<?php echo site_url('profile'); ?>" class="mobile-nav-item <?php echo $is_profile ? 'active' : ''; ?>">
                <i class="fa-solid fa-user"></i>
                <span>Profile</span>
            </a>
        <?php else: ?>
            <a href="<?php echo site_url('login'); ?>" class="mobile-nav-item <?php echo $is_login ? 'active' : ''; ?>">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Login</span>
            </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo site_url('/'); ?>">
                <img src="<?php echo base_url('uploads/ghanshyam-murti-logo-dark-bg.png'); ?>" alt="Ghanshyam Murti Bhandar" class="brand-logo-img">
            </a>

            <!-- Desktop links (Hidden on mobile) -->
            <div class="collapse navbar-collapse d-none d-lg-block" id="desktopNavbarContent">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php echo $is_home ? 'active' : ''; ?>" href="<?php echo site_url('/'); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php echo $is_category ? 'active' : ''; ?>" href="<?php echo site_url('categories'); ?>">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php echo $is_product ? 'active' : ''; ?>" href="<?php echo site_url('products'); ?>">Products</a>
                    </li>
                </ul>
            </div>

            <!-- Navigation Controls -->
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <!-- Cart Icon Button -->
                <button type="button" class="btn-target-size" onclick="openCartDrawer()" aria-label="Open Cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-badge" id="headerCartCount"><?php echo isset($cart_count) ? $cart_count : 0; ?></span>
                </button>

                <!-- User Dropdown / Login -->
                <?php if ($this->session->userdata('retail_logged_in')): ?>
                    <div class="dropdown">
                        <button class="user-dropdown-btn dropdown-toggle" type="button" id="userMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php if ($this->session->userdata('retail_image')): ?>
                                <img src="<?php echo base_url('uploads/profile/' . $this->session->userdata('retail_image')); ?>" class="user-avatar" alt="Profile">
                            <?php else: ?>
                                <div class="user-avatar-placeholder">
                                    <?php echo strtoupper(substr($this->session->userdata('retail_name'), 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <span><?php echo htmlspecialchars($this->session->userdata('retail_name')); ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom" aria-labelledby="userMenuButton">
                            <li class="px-3 py-2 text-white border-bottom border-secondary border-opacity-25 mb-2" style="font-family: 'Outfit', sans-serif;">
                                <div class="fw-bold" style="font-size: 14.5px;"><?php echo htmlspecialchars($this->session->userdata('retail_name')); ?></div>
                                <div class="text-secondary small" style="font-size: 12px;"><?php echo htmlspecialchars($this->session->userdata('retail_email')); ?></div>
                            </li>
                            <li>
                                <a class="dropdown-item dropdown-item-custom" href="<?php echo site_url('profile'); ?>">
                                    <i class="fa-solid fa-user text-secondary"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item dropdown-item-custom" href="<?php echo site_url('profile?tab=orders'); ?>">
                                    <i class="fa-solid fa-box text-secondary"></i> My Orders
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider bg-secondary opacity-25">
                            </li>
                            <li>
                                <a class="dropdown-item dropdown-item-custom text-danger" href="<?php echo site_url('logout'); ?>">
                                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="d-none d-lg-block">
                        <a href="<?php echo site_url('login'); ?>" class="login-btn-custom">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Mobile Hamburger for quick links/policies -->
                <button type="button" class="btn-target-size d-lg-none" onclick="toggleMobileMenu()" aria-label="Menu">
                    <i class="fa-solid fa-bars" id="hamburgerIcon"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- RIGHT SLIDE-IN CART DRAWER -->
    <div id="cartDrawer" class="cart-drawer">
        <div class="cart-drawer-header">
            <h3 class="cart-drawer-title"><i class="fa-solid fa-cart-shopping me-2 text-danger"></i> My Cart</h3>
            <button onclick="closeCartDrawer()" class="cart-drawer-close" aria-label="Close Cart"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div class="cart-drawer-body" id="drawerCartItems">
            <div class="text-center py-5">
                <div class="spinner-border text-danger" role="status"></div>
            </div>
        </div>

        <div class="cart-drawer-footer d-none" id="drawerCartFooter">
            <div class="d-flex justify-content-between mb-2 text-secondary small">
                <span>Subtotal (Excl. GST):</span>
                <span id="drawerSubtotal" class="text-white fw-semibold">₹0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-2 text-secondary small">
                <span>Estimated GST:</span>
                <span id="drawerGST" class="text-white fw-semibold">₹0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-3 text-secondary small">
                <span>Delivery:</span>
                <span id="drawerDelivery" class="text-white fw-semibold">FREE</span>
            </div>
            <div class="d-flex justify-content-between mb-3 border-top border-secondary border-opacity-25 pt-3 fs-5 fw-bold">
                <span class="text-white">Total:</span>
                <span id="drawerGrandTotal" class="text-danger">₹0.00</span>
            </div>
            <a href="<?php echo site_url('cart'); ?>" class="btn btn-outline-light border-secondary w-100 mb-2 py-2 fw-semibold" style="border-radius: 10px;"><i class="fa-solid fa-expand me-1"></i> View Full Cart</a>
            <a href="<?php echo site_url('checkout'); ?>" class="btn btn-danger w-100 py-2 fw-bold" style="background-color: var(--primary-red); border-radius: 10px;"><i class="fa-solid fa-shield-halved me-1"></i> Secure Checkout</a>
        </div>
    </div>
    <div id="cartDrawerOverlay" class="cart-drawer-overlay" onclick="closeCartDrawer()"></div>

    <!-- FULL SCREEN MOBILE DRAWER MENU -->
    <div id="mobileMenuDrawer" class="mobile-menu-drawer">
        <div class="mobile-menu-header">
            <img src="<?php echo base_url('uploads/ghanshyam-murti-logo-dark-bg.png'); ?>" alt="Ghanshyam Murti Bhandar" style="max-height: 38px;">
            <button onclick="toggleMobileMenu()" class="cart-drawer-close" aria-label="Close Menu"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div class="mobile-menu-links">
            <a href="<?php echo site_url('/'); ?>" class="mobile-menu-link <?php echo $is_home ? 'active' : ''; ?>" onclick="toggleMobileMenu()">Home</a>
            <a href="<?php echo site_url('categories'); ?>" class="mobile-menu-link <?php echo $is_category ? 'active' : ''; ?>" onclick="toggleMobileMenu()">Categories</a>
            <a href="<?php echo site_url('products'); ?>" class="mobile-menu-link <?php echo $is_product ? 'active' : ''; ?>" onclick="toggleMobileMenu()">Products</a>
            <a href="<?php echo site_url('cart'); ?>" class="mobile-menu-link" onclick="toggleMobileMenu()">Shopping Cart</a>
            <?php if ($this->session->userdata('retail_logged_in')): ?>
                <a href="<?php echo site_url('profile'); ?>" class="mobile-menu-link <?php echo $is_profile ? 'active' : ''; ?>" onclick="toggleMobileMenu()">My Profile & Orders</a>
            <?php endif; ?>
        </div>

        <div class="mt-auto border-top border-secondary border-opacity-25 pt-4">
            <?php if ($this->session->userdata('retail_logged_in')): ?>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <?php if ($this->session->userdata('retail_image')): ?>
                        <img src="<?php echo base_url('uploads/profile/' . $this->session->userdata('retail_image')); ?>" class="user-avatar" style="width:42px; height:42px;" alt="Profile">
                    <?php else: ?>
                        <div class="user-avatar-placeholder" style="width:42px; height:42px; font-size:16px;">
                            <?php echo strtoupper(substr($this->session->userdata('retail_name'), 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="fw-bold text-white"><?php echo htmlspecialchars($this->session->userdata('retail_name')); ?></div>
                        <div class="text-secondary small"><?php echo htmlspecialchars($this->session->userdata('retail_email')); ?></div>
                    </div>
                </div>
                <a href="<?php echo site_url('logout'); ?>" class="btn btn-outline-danger w-100 py-2" style="border-radius: 10px;"><i class="fa-solid fa-right-from-bracket me-1"></i> Sign Out</a>
            <?php else: ?>
                <a href="<?php echo site_url('login'); ?>" class="login-btn-custom w-100 py-3" onclick="toggleMobileMenu()"><i class="fa-solid fa-right-to-bracket me-1"></i> Login / Register</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Script Orchestration for global drawer components -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenuDrawer');
            menu.classList.toggle('open');
        }

        async function openCartDrawer() {
            document.getElementById('cartDrawer').classList.add('open');
            document.getElementById('cartDrawerOverlay').classList.add('open');
            document.body.style.overflow = 'hidden';

            try {
                const response = await fetch("<?php echo site_url('cart/get_drawer_data'); ?>");
                const data = await response.json();
                renderCartDrawer(data.items, data.totals);
            } catch (e) {
                console.error(e);
            }
        }

        function closeCartDrawer() {
            document.getElementById('cartDrawer').classList.remove('open');
            document.getElementById('cartDrawerOverlay').classList.remove('open');
            document.body.style.overflow = '';
        }

        function renderCartDrawer(items, totals) {
            const container = document.getElementById('drawerCartItems');
            const footer = document.getElementById('drawerCartFooter');

            if (!items || items.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-cart-shopping mb-3 text-muted" style="font-size: 42px;"></i>
                        <p class="fs-6 m-0">Your shopping cart is empty.</p>
                        <a href="<?php echo site_url('products'); ?>" onclick="closeCartDrawer()" class="btn btn-sm btn-danger mt-3 px-4 py-2" style="background-color: var(--primary-red); border-radius: 8px;">Browse Collections</a>
                    </div>`;
                footer.classList.add('d-none');
                return;
            }

            footer.classList.remove('d-none');
            let html = '';
            items.forEach(item => {
                html += `
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3" style="border-bottom: 1px solid var(--border-dark); gap: 10px;">
                        <div class="d-flex align-items-center gap-3 min-width-0" style="min-width:0;">
                            <img src="${item.image_url}" style="width: 56px; height: 56px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-dark); flex-shrink:0;">
                            <div style="min-width:0;">
                                <h5 class="fs-6 mb-1 text-white text-truncate" style="font-weight:600; max-width:170px;">${item.name}</h5>
                                <span class="text-secondary" style="font-size: 12px;">Qty: ${item.quantity} &middot; ${parseFloat(item.weight)} kg</span>
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <span class="fw-bold d-block text-white" style="font-size:14px;">₹${parseFloat(item.line_subtotal).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                            <button onclick="removeDrawerItem(${item.product_id})" class="btn p-0 border-0 text-secondary hover-red mt-1" style="font-size: 11.5px;"><i class="fa-regular fa-trash-can"></i> Remove</button>
                        </div>
                    </div>`;
            });
            container.innerHTML = html;

            document.getElementById('drawerSubtotal').innerText = '₹' + parseFloat(totals.subtotal).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('drawerGST').innerText = '+ ₹' + parseFloat(totals.total_gst).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            if (!totals.has_address || !totals.delivery_charge_calculated) {
                document.getElementById('drawerDelivery').innerHTML = '<span class="text-warning fw-semibold">As per address</span>';
            } else if (totals.delivery_charge == 0) {
                document.getElementById('drawerDelivery').innerHTML = '<span class="text-success fw-semibold">FREE</span>';
            } else {
                document.getElementById('drawerDelivery').innerText = '₹' + parseFloat(totals.delivery_charge).toFixed(2);
            }
            document.getElementById('drawerGrandTotal').innerText = '₹' + parseFloat(totals.grand_total).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        async function removeDrawerItem(productId) {
            try {
                const response = await fetch("<?php echo site_url('cart/remove'); ?>/" + productId);
                const data = await response.json();
                if (data.success) {
                    document.getElementById('headerCartCount').innerText = data.cart_count;
                    openCartDrawer();

                    if (window.location.pathname.includes('/cart') || window.location.pathname.includes('/checkout')) {
                        location.reload();
                    }
                }
            } catch (e) {
                console.error(e);
            }
        }
    </script>
    <main class="site-main">
