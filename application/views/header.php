<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghanshyam Murti Bhandar</title>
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
            --gold: #c9a24b;
            --gold-border: rgba(201, 162, 75, 0.25);
            --bg-dark: #09090b;
            --card-glass: rgba(24, 24, 27, 0.9);
            --text-primary: #f4f4f5;
            --text-secondary: #a1a1aa;
            --border-dark: #27272a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .brand-logo-txt {
            font-family: 'Outfit', sans-serif;
        }

        /* --- Header Navigation Bar --- */
        .navbar-custom {
            background-color: rgba(9, 9, 11, 0.92) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-dark);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        .nav-link-custom {
            font-family: 'Outfit', sans-serif;
            color: var(--text-secondary) !important;
            font-weight: 500;
            font-size: 15.5px;
            letter-spacing: 0.5px;
            padding: 8px 16px !important;
            position: relative;
            transition: color 0.25s ease;
        }

        .nav-link-custom:hover {
            color: var(--text-primary) !important;
        }

        .nav-link-custom.active {
            color: var(--gold) !important;
        }

        .nav-link-custom.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 16px;
            right: 16px;
            height: 2px;
            background-color: var(--gold);
        }

        /* Touch Targets >= 48px */
        .btn-target-size {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: rgba(255,255,255,0.03);
            border: 1px solid var(--border-dark);
            color: var(--text-primary);
            transition: all 0.25s ease;
            position: relative;
            cursor: pointer;
        }

        .btn-target-size:hover {
            border-color: var(--gold);
            color: var(--gold);
            background-color: rgba(255,255,255,0.08);
        }

        .cart-badge {
            position: absolute;
            top: 0;
            right: 0;
            background-color: var(--primary-red);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 50px;
            transform: translate(25%, -25%);
            border: 2px solid var(--bg-dark);
        }

        /* --- User Dropdown --- */
        .user-dropdown-btn {
            background-color: rgba(255,255,255,0.03);
            border: 1px solid var(--border-dark);
            color: var(--text-primary);
            font-size: 14.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 24px;
            transition: all 0.25s;
            height: 48px;
        }

        .user-dropdown-btn:hover, .user-dropdown-btn:focus {
            border-color: var(--gold);
            color: var(--text-primary);
            background-color: rgba(255,255,255,0.08);
        }

        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold);
        }

        .user-avatar-placeholder {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: var(--primary-red);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            border: 1px solid var(--primary-red);
        }

        .dropdown-menu-custom {
            background-color: var(--card-glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            margin-top: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.6);
            padding: 8px;
        }

        .dropdown-item-custom {
            color: var(--text-secondary) !important;
            padding: 10px 16px;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dropdown-item-custom:hover {
            background-color: rgba(255,255,255,0.05) !important;
            color: var(--text-primary) !important;
        }

        .dropdown-item-custom.text-danger:hover {
            background-color: rgba(220,38,38,0.1) !important;
            color: #ff4d4d !important;
        }

        .login-btn-custom {
            background-color: var(--primary-red);
            color: white !important;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 14px;
            padding: 12px 28px;
            border-radius: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 48px;
        }

        .login-btn-custom:hover {
            background-color: var(--hover-red);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.35);
            transform: translateY(-1px);
        }

        /* --- Right Slide-in Cart Drawer --- */
        .cart-drawer {
            position: fixed;
            top: 0;
            right: -420px;
            width: 400px;
            max-width: 100vw;
            height: 100vh;
            background-color: var(--card-glass);
            backdrop-filter: blur(16px);
            border-left: 1px solid var(--gold-border);
            box-shadow: -10px 0 35px rgba(0,0,0,0.7);
            z-index: 1100;
            transition: right 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }

        .cart-drawer.open {
            right: 0;
        }

        .cart-drawer-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 1090;
            display: none;
        }

        .cart-drawer-overlay.open {
            display: block;
        }

        .cart-drawer-header {
            padding: 24px;
            border-bottom: 1px solid var(--border-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-drawer-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .cart-drawer-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 20px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.25s;
        }

        .cart-drawer-close:hover {
            color: var(--text-primary);
            background-color: rgba(255,255,255,0.05);
        }

        .cart-drawer-body {
            padding: 24px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .cart-drawer-footer {
            padding: 24px;
            border-top: 1px solid var(--border-dark);
            background-color: rgba(9, 9, 11, 0.5);
        }

        /* --- Full Screen Mobile Menu --- */
        .mobile-menu-drawer {
            position: fixed;
            top: 0;
            left: -100%;
            width: 100vw;
            height: 100vh;
            background-color: var(--bg-dark);
            z-index: 1200;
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
            margin-bottom: 40px;
        }

        .mobile-menu-links {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 40px;
        }

        .mobile-menu-link {
            font-family: 'Outfit', sans-serif;
            font-size: 24px;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.25s;
        }

        .mobile-menu-link:hover, .mobile-menu-link.active {
            color: var(--gold);
        }

        /* --- Premium Glassmorphic Cards --- */
        .glass-card {
            background-color: var(--card-glass);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            padding: 24px;
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            border-color: var(--gold-border);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        /* Utility classes */
        .gold-glow {
            border-color: var(--gold) !important;
            box-shadow: 0 0 15px rgba(201, 162, 75, 0.15) !important;
        }

        .hover-red:hover {
            color: var(--primary-red) !important;
        }

        /* Sticky Bottom Nav Bar for Mobile Screens */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 62px;
            background-color: rgba(9, 9, 11, 0.95);
            backdrop-filter: blur(12px);
            border-top: 1px solid var(--border-dark);
            display: none; /* hidden by default on desktop */
            justify-content: space-around;
            align-items: center;
            z-index: 1099;
            padding-bottom: env(safe-area-inset-bottom);
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            transition: color 0.2s ease, transform 0.15s ease;
            flex: 1;
            padding: 6px 0;
        }

        .mobile-nav-item i {
            font-size: 19px;
            margin-bottom: 4px;
        }

        .mobile-nav-item.active {
            color: var(--gold) !important;
        }

        .mobile-nav-item:active {
            transform: scale(0.95);
        }

        /* Media query to display only on mobile */
        @media (max-width: 767.98px) {
            .mobile-bottom-nav {
                display: flex;
            }
            body {
                padding-bottom: 74px !important; /* safe spacing for sticky nav */
            }
            /* Hide hamburger toggle on mobile */
            .btn-target-size.d-lg-none {
                display: none !important;
            }
            .user-dropdown-btn {
                padding: 4px 8px !important;
                background: none !important;
                border: none !important;
                height: auto !important;
                gap: 4px !important;
            }
            .user-dropdown-btn span {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Mobile Sticky Bottom Navigation -->
    <?php
    $current_url = current_url();
    $is_home = ($current_url == site_url() || $current_url == site_url('/') || $this->uri->segment(1) == '');
    $is_category = ($this->uri->segment(1) == 'categories');
    $is_product = ($this->uri->segment(1) == 'products');
    $is_profile = ($this->uri->segment(1) == 'profile');
    $is_login = ($this->uri->segment(1) == 'login');
    ?>
    <div class="mobile-bottom-nav">
        <a href="<?php echo site_url('/'); ?>" class="mobile-nav-item <?php echo $is_home ? 'active' : ''; ?>">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>
        <a href="<?php echo site_url('categories'); ?>" class="mobile-nav-item <?php echo $is_category ? 'active' : ''; ?>">
            <i class="fa-solid fa-grip"></i>
            <span>Category</span>
        </a>
        <a href="<?php echo site_url('products'); ?>" class="mobile-nav-item <?php echo $is_product ? 'active' : ''; ?>">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>Product</span>
        </a>
        <?php if ($this->session->userdata('retail_logged_in')): ?>
            <a href="<?php echo site_url('profile'); ?>" class="mobile-nav-item <?php echo $is_profile ? 'active' : ''; ?>">
                <i class="fa-solid fa-user"></i>
                <span>Profile</span>
            </a>
        <?php else: ?>
            <a href="<?php echo site_url('login'); ?>" class="mobile-nav-item <?php echo $is_login ? 'active' : ''; ?>">
                <i class="fa-solid fa-user"></i>
                <span>Login</span>
            </a>
        <?php endif; ?>
    </div>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo site_url('/'); ?>">
                <img src="<?php echo base_url('uploads/ghanshyam-murti-logo-dark-bg.png'); ?>" alt="Ghanshyam Murti Bhandar" style="max-height: 48px;">
            </a>
            
            <!-- Desktop links (Hidden on mobile) -->
            <div class="collapse navbar-collapse d-none d-lg-block" id="desktopNavbarContent">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php echo ($this->uri->uri_string() == '') ? 'active' : ''; ?>" href="<?php echo site_url('/'); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php echo ($this->uri->uri_string() == 'categories') ? 'active' : ''; ?>" href="<?php echo site_url('categories'); ?>">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php echo ($this->uri->uri_string() == 'products') ? 'active' : ''; ?>" href="<?php echo site_url('products'); ?>">Products</a>
                    </li>
                </ul>
            </div>

            <!-- Navigation Controls -->
            <div class="d-flex align-items-center gap-3">
                <!-- Cart Icon Button -->
                <button type="button" class="btn-target-size" onclick="openCartDrawer()">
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
                            <li class="px-3 py-2 text-white border-bottom border-secondary mb-2" style="font-family: 'Outfit', sans-serif;">
                                <div class="fw-bold fs-6" style="font-size: 14.5px !important;"><?php echo htmlspecialchars($this->session->userdata('retail_name')); ?></div>
                                <div class="text-secondary small" style="font-size: 12px !important;"><?php echo htmlspecialchars($this->session->userdata('retail_email')); ?></div>
                            </li>
                            <li>
                                <a class="dropdown-item dropdown-item-custom" href="<?php echo site_url('profile'); ?>">
                                    <i class="fa-solid fa-user me-2 text-secondary"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item dropdown-item-custom" href="<?php echo site_url('profile?tab=orders'); ?>">
                                    <i class="fa-solid fa-box me-2 text-secondary"></i> My Orders
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider bg-secondary">
                            </li>
                            <li>
                                <a class="dropdown-item dropdown-item-custom text-danger" href="<?php echo site_url('logout'); ?>">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="d-none d-lg-block">
                        <a href="<?php echo site_url('login'); ?>" class="login-btn-custom">Login</a>
                    </div>
                <?php endif; ?>

                <!-- Hamburger Button (Mobile Only) -->
                <button type="button" class="btn-target-size d-lg-none" onclick="toggleMobileMenu()">
                    <i class="fa-solid fa-bars" id="hamburgerIcon"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- RIGHT SLIDE-IN CART DRAWER -->
    <div id="cartDrawer" class="cart-drawer">
        <div class="cart-drawer-header">
            <h3 class="cart-drawer-title"><i class="fa-solid fa-cart-shopping me-2 text-danger"></i> My Cart</h3>
            <button onclick="closeCartDrawer()" class="cart-drawer-close"><i class="fa-solid fa-xmark"></i></button>
        </div>
        
        <div class="cart-drawer-body" id="drawerCartItems">
            <!-- Dynamically populated via JS -->
            <div class="text-center py-5">
                <div class="spinner-border text-danger" role="status"></div>
            </div>
        </div>
        
        <div class="cart-drawer-footer d-none" id="drawerCartFooter">
            <div class="d-flex justify-content-between mb-2 text-secondary">
                <span>Subtotal (Excl. GST):</span>
                <span id="drawerSubtotal" class="text-white">₹0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-2 text-secondary">
                <span>Estimated GST:</span>
                <span id="drawerGST" class="text-white">₹0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-3 text-secondary">
                <span>Delivery:</span>
                <span id="drawerDelivery" class="text-white">FREE</span>
            </div>
            <div class="d-flex justify-content-between mb-4 border-top border-dark pt-3 fs-5 fw-bold">
                <span class="text-white">Total:</span>
                <span id="drawerGrandTotal" class="text-danger">₹0.00</span>
            </div>
            <a href="<?php echo site_url('cart'); ?>" class="btn btn-secondary w-100 mb-2 py-3 fw-bold" style="border-radius: 8px;"><i class="fa-solid fa-expand me-1"></i> Expand Full Cart</a>
            <a href="<?php echo site_url('checkout'); ?>" class="btn btn-danger w-100 py-3 fw-bold" style="background-color: var(--primary-red); border-radius: 8px;"><i class="fa-solid fa-shield-halved me-1"></i> Secure Checkout</a>
        </div>
    </div>
    <div id="cartDrawerOverlay" class="cart-drawer-overlay" onclick="closeCartDrawer()"></div>

    <!-- FULL SCREEN MOBILE DRAWER MENU -->
    <div id="mobileMenuDrawer" class="mobile-menu-drawer">
        <div class="mobile-menu-header">
            <img src="<?php echo base_url('uploads/ghanshyam-murti-logo-dark-bg.png'); ?>" alt="Ghanshyam Murti Bhandar" style="max-height: 40px;">
            <button onclick="toggleMobileMenu()" class="cart-drawer-close"><i class="fa-solid fa-xmark" style="font-size: 24px;"></i></button>
        </div>
        
        <div class="mobile-menu-links">
            <a href="<?php echo site_url('/'); ?>" class="mobile-menu-link <?php echo ($this->uri->uri_string() == '') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">Home</a>
            <a href="<?php echo site_url('categories'); ?>" class="mobile-menu-link <?php echo ($this->uri->uri_string() == 'categories') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">Categories</a>
            <a href="<?php echo site_url('products'); ?>" class="mobile-menu-link <?php echo ($this->uri->uri_string() == 'products') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">Products</a>
            <a href="<?php echo site_url('profile'); ?>" class="mobile-menu-link <?php echo ($this->uri->uri_string() == 'profile') ? 'active' : ''; ?>" onclick="toggleMobileMenu()">My Profile</a>
        </div>

        <div class="mt-auto border-top border-dark pt-4">
            <?php if ($this->session->userdata('retail_logged_in')): ?>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <?php if ($this->session->userdata('retail_image')): ?>
                        <img src="<?php echo base_url('uploads/profile/' . $this->session->userdata('retail_image')); ?>" class="user-avatar" style="width:40px; height:40px;" alt="Profile">
                    <?php else: ?>
                        <div class="user-avatar-placeholder" style="width:40px; height:40px; font-size:16px;">
                            <?php echo strtoupper(substr($this->session->userdata('retail_name'), 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="fw-bold text-white fs-5"><?php echo htmlspecialchars($this->session->userdata('retail_name')); ?></div>
                        <div class="text-secondary" style="font-size: 13px;">B2B Retail Client</div>
                    </div>
                </div>
                <a href="<?php echo site_url('logout'); ?>" class="btn btn-outline-danger w-100 py-3" style="border-radius: 8px;"><i class="fa-solid fa-right-from-bracket me-1"></i> Sign Out</a>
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
            
            if (items.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-cart-shopping mb-3 text-muted" style="font-size: 42px;"></i>
                        <p class="fs-6 m-0">Your shopping cart is empty.</p>
                        <a href="<?php echo site_url('/'); ?>" onclick="closeCartDrawer()" class="btn btn-sm btn-danger mt-3" style="background-color: var(--primary-red); border-radius: 6px;">Browse statues</a>
                    </div>`;
                footer.classList.add('d-none');
                return;
            }

            footer.classList.remove('d-none');
            let html = '';
            items.forEach(item => {
                html += `
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3" style="border-bottom: 1px solid var(--border-dark);">
                        <div class="d-flex align-items-center gap-3">
                            <img src="${item.image_url}" style="width: 55px; height: 55px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-dark);">
                            <div>
                                <h5 class="fs-6 mb-1 text-white" style="font-weight:600; max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${item.name}</h5>
                                <span class="text-secondary" style="font-size: 11.5px;">Qty: ${item.quantity} | ${parseFloat(item.weight)} kg</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold d-block text-white" style="font-size:14px;">₹${parseFloat(item.line_subtotal).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                            <button onclick="removeDrawerItem(${item.product_id})" class="btn p-0 border-0 text-secondary hover-red mt-1" style="font-size: 11.5px;"><i class="fa-regular fa-trash-can"></i> Remove</button>
                        </div>
                    </div>`;
            });
            container.innerHTML = html;

            document.getElementById('drawerSubtotal').innerText = '₹' + parseFloat(totals.subtotal).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('drawerGST').innerText = '+ ₹' + parseFloat(totals.total_gst).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            document.getElementById('drawerDelivery').innerHTML = totals.delivery_charge == 0 ? '<span class="text-success fw-semibold">FREE</span>' : '₹' + parseFloat(totals.delivery_charge).toFixed(2);
            document.getElementById('drawerGrandTotal').innerText = '₹' + parseFloat(totals.grand_total).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        async function removeDrawerItem(productId) {
            try {
                const response = await fetch("<?php echo site_url('cart/remove'); ?>/" + productId);
                const data = await response.json();
                if (data.success) {
                    document.getElementById('headerCartCount').innerText = data.cart_count;
                    // Refresh drawer list
                    openCartDrawer();
                    
                    // If we are currently on the full cart page or checkout page, reload to refresh main page lists
                    if (window.location.pathname.includes('/cart') || window.location.pathname.includes('/checkout')) {
                        location.reload();
                    }
                }
            } catch (e) {
                console.error(e);
            }
        }

        // Global SweetAlert2 premium dark theme styling wrapper
        if (typeof Swal !== 'undefined') {
            const originalFire = Swal.fire;
            Swal.fire = function(options) {
                if (typeof options === 'object') {
                    if (!options.background) options.background = '#18181b';
                    if (!options.color) options.color = '#f4f4f5';
                    if (!options.confirmButtonColor) options.confirmButtonColor = '#dc2626';
                    if (!options.cancelButtonColor) options.cancelButtonColor = '#27272a';
                    // Apply gold borders to alert boxes
                    if (!options.customClass) {
                        options.customClass = {
                            popup: 'border border-dark gold-glow'
                        };
                    }
                }
                return originalFire.call(Swal, options);
            };
        }
    </script>
