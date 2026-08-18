<style>
    /* --- Home Page Specific Premium Styles --- */
    .hero-carousel {
        position: relative;
        background-color: var(--bg-dark);
        border-bottom: 1px solid var(--border-dark);
    }

    .carousel-item-custom {
        height: 500px;
        display: flex;
        align-items: center;
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .carousel-item-custom::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(9,9,11,0.75) 20%, rgba(9,9,11,0.3) 65%, rgba(9,9,11,0.05) 100%);
        z-index: 2;
    }

    .hero-content {
        max-width: 600px;
        position: relative;
        z-index: 10;
        padding: 0 15px;
    }

    .badge-handcrafted {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--gold);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.15;
        color: var(--text-primary);
        margin-bottom: 20px;
    }

    .hero-subtitle {
        font-size: 16px;
        color: var(--text-secondary);
        line-height: 1.7;
        margin-bottom: 30px;
    }

    .hero-ctas {
        display: flex;
        gap: 16px;
    }

    .btn-hero-primary {
        background-color: var(--primary-red);
        color: white !important;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 14.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 32px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.25);
        transition: all 0.3s;
        border: none;
    }

    .btn-hero-primary:hover {
        background-color: var(--hover-red);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        transform: translateY(-2px);
    }

    .btn-hero-secondary {
        background-color: transparent;
        border: 1px solid var(--border-dark);
        color: var(--text-primary) !important;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 14.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 32px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }

    .btn-hero-secondary:hover {
        border-color: var(--gold);
        color: var(--gold) !important;
        transform: translateY(-2px);
    }

    /* Trust Badges Grid */
    .trust-badges-section {
        border-bottom: 1px solid var(--border-dark);
        background-color: rgba(255,255,255,0.01);
    }

    .trust-badge-card {
        padding: 24px;
        text-align: center;
        border-radius: 12px;
        border: 1px solid transparent;
        transition: all 0.3s;
    }

    .trust-badge-card:hover {
        border-color: var(--gold-border);
        background-color: rgba(255,255,255,0.02);
    }

    .trust-badge-icon {
        font-size: 28px;
        color: var(--gold);
        margin-bottom: 14px;
    }

    .trust-badge-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 15.5px;
        color: var(--text-primary);
        margin-bottom: 6px;
    }

    .trust-badge-desc {
        font-size: 13px;
        color: var(--text-secondary);
        margin: 0;
    }

    /* Categories Strip */
    .category-strip {
        background-color: var(--bg-dark);
        border-bottom: 1px solid var(--border-dark);
        padding: 16px 0;
        overflow-x: auto;
        white-space: nowrap;
    }

    .category-items-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 24px;
    }

    .category-item-link {
        font-family: 'Outfit', sans-serif;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--text-secondary);
        text-decoration: none;
        transition: color 0.25s;
    }

    .category-item-link:hover {
        color: var(--text-primary);
    }

    /* Dynamic Grid Layout */
    .fluid-product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
    }

    .product-card-home {
        background-color: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
        max-width: 280px;
        width: 100%;
        margin: 0 auto;
    }

    .product-card-home:hover {
        border-color: var(--gold-border);
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
    }

    .product-img-wrap-home {
        position: relative;
        padding-top: 100%;
        background-color: #0d0d0e;
        overflow: hidden;
    }

    .product-img-home {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card-home:hover .product-img-home {
        transform: scale(1.05);
    }

    .product-info-home {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-cat-home {
        font-size: 11px;
        color: var(--gold);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
    }

    .product-name-home {
        font-family: 'Outfit', sans-serif;
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .product-name-home a {
        color: var(--text-primary);
        text-decoration: none;
        transition: color 0.2s;
    }

    .product-name-home a:hover {
        color: var(--gold);
    }

    .product-price-row-home {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 16px;
    }

    .product-price-home {
        font-size: 18px;
        font-weight: 700;
        color: var(--primary-red);
    }

    .product-mrp-home {
        font-size: 13.5px;
        color: var(--text-secondary);
        text-decoration: line-through;
    }

    .btn-add-cart-home {
        background-color: rgba(255,255,255,0.03);
        border: 1px solid var(--border-dark);
        color: var(--text-primary);
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13.5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.25s;
    }

    .btn-add-cart-home:hover {
        background-color: var(--primary-red);
        border-color: var(--primary-red);
    }

    /* Process Timeline styling */
    .artisan-process-section {
        background-color: rgba(255,255,255,0.005);
        border-top: 1px solid var(--border-dark);
    }

    .timeline-container {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-top: 40px;
    }

    .timeline-container::before {
        content: '';
        position: absolute;
        top: 25px;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent 5%, var(--border-dark) 50%, transparent 95%);
        z-index: 1;
    }

    .timeline-step {
        flex: 1;
        text-align: center;
        padding: 0 15px;
        position: relative;
        z-index: 2;
    }

    .timeline-node {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: var(--bg-dark);
        border: 2px solid var(--gold);
        color: var(--gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 18px;
        margin: 0 auto 20px;
        box-shadow: 0 0 15px rgba(201, 162, 75, 0.2);
    }

    .timeline-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 16px;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .timeline-desc {
        font-size: 13px;
        color: var(--text-secondary);
        line-height: 1.5;
        margin: 0;
    }

    /* Responsive Adjustments */
    @media (max-width: 991.98px) {
        .carousel-item-custom {
            height: 450px;
        }
        .hero-title {
            font-size: 2.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .carousel-item-custom {
            height: 400px;
        }
        .hero-title {
            font-size: 1.85rem;
        }
        .hero-ctas {
            flex-direction: column;
            gap: 12px;
        }
        .hero-ctas a {
            width: 100%;
            text-align: center;
            justify-content: center;
        }

        /* Timeline vertical collapse */
        .timeline-container {
            flex-direction: column;
            gap: 30px;
        }
        .timeline-container::before {
            width: 2px;
            height: 100%;
            top: 0;
            left: 25px;
            background: linear-gradient(180deg, transparent 5%, var(--border-dark) 50%, transparent 95%);
        }
        .timeline-step {
            text-align: left;
            padding-left: 70px;
            padding-right: 0;
        }
        .timeline-node {
            position: absolute;
            left: 0;
            top: 0;
            margin: 0;
        }
    }

    /* Premium Category Cards */
    .category-card-premium {
        position: relative;
        background: var(--card-glass) !important;
        border: 1px solid var(--border-dark);
        border-radius: 16px;
        padding: 20px 16px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        display: block;
        overflow: hidden;
        margin-bottom: 24px;
        text-decoration: none;
    }
    .category-card-premium::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.05) 0%, transparent 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .category-card-premium:hover {
        transform: translateY(-6px);
        border-color: rgba(220, 38, 38, 0.4);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5), 0 0 15px rgba(220, 38, 38, 0.1);
    }
    .category-card-premium:hover::before {
        opacity: 1;
    }
    .category-img-wrap-premium {
        width: 80px;
        height: 80px;
        margin: 0 auto 16px;
        border-radius: 50%;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.02);
        border: 2px solid var(--border-dark);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .category-card-premium:hover .category-img-wrap-premium {
        transform: scale(1.08);
        border-color: var(--primary-red);
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.2);
    }
    .category-img-premium {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .category-circle-placeholder {
        font-size: 26px;
        font-weight: 700;
        color: var(--primary-red);
        font-family: 'Outfit', sans-serif;
    }
    .category-title-premium {
        font-family: 'Outfit', sans-serif;
        font-size: 14.5px;
        font-weight: 700;
        color: var(--text-secondary);
        margin: 0;
        transition: color 0.3s ease;
    }
    .category-card-premium:hover .category-title-premium {
        color: white;
    }

    /* Offers home cards */
    .offer-card-home:hover {
        border-color: var(--gold-border) !important;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    
    .home-cat-prod-img {
        transition: transform 0.5s ease !important;
    }
    /* Custom Carousel Controls & Indicators */
    .hero-carousel .carousel-indicators [data-bs-target] {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.4);
        border: none;
        margin: 0 5px;
        transition: all 0.3s ease;
    }
    .hero-carousel .carousel-indicators .active {
        background-color: var(--primary-red);
        transform: scale(1.2);
    }
    .hero-carousel .carousel-control-prev,
    .hero-carousel .carousel-control-next {
        width: 50px;
        height: 50px;
        background: rgba(9, 9, 11, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0;
        transition: all 0.3s ease;
        z-index: 15;
    }
    .hero-carousel .carousel-control-prev { left: 30px; }
    .hero-carousel .carousel-control-next { right: 30px; }
    
    .hero-carousel:hover .carousel-control-prev,
    .hero-carousel:hover .carousel-control-next {
        opacity: 1;
    }
    .hero-carousel .carousel-control-prev:hover,
    .hero-carousel .carousel-control-next:hover {
        background: var(--primary-red);
        border-color: var(--primary-red);
        color: #fff;
    }
</style>

<!-- Hero Slider -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5000">
    <!-- Carousel Indicators -->
    <?php if (!empty($banners) && count($banners) > 1): ?>
        <div class="carousel-indicators">
            <?php foreach ($banners as $index => $banner): ?>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo $index; ?>" class="<?php echo ($index == 0) ? 'active' : ''; ?>" aria-current="<?php echo ($index == 0) ? 'true' : 'false'; ?>" aria-label="Slide <?php echo $index + 1; ?>"></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="carousel-inner">
        <?php if (!empty($banners)): ?>
            <?php foreach ($banners as $index => $banner): ?>
                <div class="carousel-item <?php echo ($index == 0) ? 'active' : ''; ?>">
                    <?php $banner_img_path = base_url('uploads/banners/' . $banner->image); ?>
                    <div class="carousel-item-custom" style="background-image: url('<?php echo $banner_img_path; ?>');">
                        <div class="container">
                            <div class="hero-content">
                                <div class="badge-handcrafted">
                                    <i class="fa-solid fa-gem text-danger"></i> Handcrafted in Rajkot
                                </div>
                                <h1 class="hero-title"><?php echo htmlspecialchars($banner->title); ?></h1>
                                <p class="hero-subtitle"><?php echo htmlspecialchars($banner->subtitle); ?></p>
                                <div class="hero-ctas">
                                    <a href="<?php echo !empty($banner->button_link) ? site_url($banner->button_link) : '#products-section'; ?>" class="btn-hero-primary">
                                        <?php echo !empty($banner->button_text) ? htmlspecialchars($banner->button_text) : 'Shop Now'; ?> <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="carousel-item active">
                <div class="carousel-item-custom" style="background: radial-gradient(circle at 80% 50%, rgba(201, 162, 75, 0.1), transparent), #0d0d0e;">
                    <div class="container">
                        <div class="hero-content">
                            <div class="badge-handcrafted">
                                <i class="fa-solid fa-gem text-danger"></i> Handcrafted in Rajkot
                            </div>
                            <h1 class="hero-title">Divine Marble Idols & Sculptures</h1>
                            <p class="hero-subtitle">Elevate your prayer spaces with our state-of-the-art marble statues and premium devotional articles carved by master artisans.</p>
                            <div class="hero-ctas">
                                <a href="#products-section" class="btn-hero-primary">
                                    Explore Idols <i class="fa-solid fa-arrow-right"></i>
                                </a>
                                <a href="<?php echo site_url('categories'); ?>" class="btn-hero-secondary">
                                    Browse Categories
                                </a>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Carousel Controls -->
    <?php if (!empty($banners) && count($banners) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    <?php endif; ?>
</div>

<!-- Trust Badges Section -->
<section class="trust-badges-section py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="trust-badge-card">
                    <i class="fa-solid fa-hammer trust-badge-icon"></i>
                    <h4 class="trust-badge-title">Artisan Carved</h4>
                    <p class="trust-badge-desc">100% fine white Rajkot marble</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge-card">
                    <i class="fa-solid fa-truck-ramp-box trust-badge-icon"></i>
                    <h4 class="trust-badge-title">Safe Delivery</h4>
                    <p class="trust-badge-desc">Crated heavy-duty secure packaging</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge-card">
                    <i class="fa-solid fa-shield-halved trust-badge-icon"></i>
                    <h4 class="trust-badge-title">Secure Payments</h4>
                    <p class="trust-badge-desc">COD & online Razorpay gateways</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge-card">
                    <i class="fa-solid fa-heart trust-badge-icon"></i>
                    <h4 class="trust-badge-title">Devotional Craft</h4>
                    <p class="trust-badge-desc">Sculpted strictly under Vastu rules</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shop By Category Section -->
<section class="py-5 bg-black" style="border-top: 1px solid var(--border-dark);">
    <div class="container text-center">
        <h2 class="text-center fw-bold mb-5" style="font-family: 'Outfit', sans-serif; letter-spacing: 0.5px;">Shop By Category</h2>
        <div class="row g-4 justify-content-center">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="<?php echo site_url('categories/' . $cat->id); ?>" class="text-decoration-none">
                            <div class="category-card-premium">
                                <div class="category-img-wrap-premium">
                                    <?php if (!empty($cat->image)): ?>
                                        <img src="<?php echo base_url('uploads/categories/' . $cat->image); ?>" alt="<?php echo htmlspecialchars($cat->name); ?>" class="category-img-premium" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                                    <?php else: ?>
                                        <div class="category-circle-placeholder">
                                            <?php echo strtoupper(substr($cat->name, 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <h5 class="category-title-premium"><?php echo htmlspecialchars($cat->name); ?></h5>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Retail Added Offers Section -->
<?php if (!empty($offers)): ?>
<section class="py-5" style="border-top: 1px solid var(--border-dark); background: linear-gradient(180deg, transparent 0%, rgba(201,162,75,0.02) 100%);">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" style="font-family: 'Outfit', sans-serif; letter-spacing: 0.5px;">Special Offers</h2>
        <div class="row g-4">
            <?php foreach ($offers as $offer): ?>
                <div class="col-md-6 col-12">
                    <div class="offer-card-home" style="display: flex; align-items: center; background-color: var(--card-glass); border: 1px solid var(--border-dark); border-radius: 12px; padding: 20px; gap: 20px; transition: all 0.25s;">
                        <div style="width: 100px; height: 100px; overflow: hidden; border-radius: 8px; flex-shrink: 0; background-color: #0d0d0e; border: 1px solid var(--border-dark);">
                            <?php if (!empty($offer->image)): ?>
                                <img src="<?php echo base_url('uploads/offers/' . $offer->image); ?>" alt="<?php echo htmlspecialchars($offer->title); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: var(--gold); font-size: 32px;"><i class="fas fa-tags"></i></div>
                            <?php endif; ?>
                        </div>
                        <div style="flex-grow: 1;">
                            <span class="badge" style="background-color: var(--primary-red); color: white; font-size: 10px; text-transform: uppercase; margin-bottom: 6px; display: inline-block;"><?php echo htmlspecialchars($offer->offer_type ?? 'Offer'); ?></span>
                            <h4 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 6px;"><?php echo htmlspecialchars($offer->title); ?></h4>
                            <p style="font-size: 13px; color: var(--text-secondary); margin: 0 0 10px; line-height: 1.4;"><?php echo htmlspecialchars($offer->subtitle ?? ''); ?></p>
                            <?php if (!empty($offer->coupon_code)): ?>
                                <div style="font-size: 12px; color: var(--gold); font-family: monospace;">Use Coupon: <strong style="border: 1px dashed var(--gold); padding: 2px 6px; border-radius: 4px;"><?php echo htmlspecialchars($offer->coupon_code); ?></strong></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Featured Products Grid Section -->
<section class="py-5" id="products-section" style="border-top: 1px solid var(--border-dark);">
    <div class="container">
        <h2 class="text-center fw-bold mb-5" style="font-family: 'Outfit', sans-serif; letter-spacing: 0.5px;">Best Sellers</h2>
        
        <div class="fluid-product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $prod): ?>
                    <div class="product-card-home">
                        <!-- Image wrapper -->
                        <a href="<?php echo site_url('products/' . $prod->id); ?>" class="product-img-wrap-home">
                            <?php if (!empty($prod->image)): ?>
                                <img src="<?php echo base_url('uploads/products/' . $prod->image); ?>" alt="<?php echo htmlspecialchars($prod->name); ?>" class="product-img-home" loading="lazy">
                            <?php else: ?>
                                <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" alt="Placeholder" class="product-img-home" loading="lazy">
                            <?php endif; ?>
                        </a>
                        
                        <!-- Info section -->
                        <div class="product-info-home">
                            <div>
                                <span class="product-cat-home"><?php echo htmlspecialchars($prod->category_name ?? 'Statue'); ?></span>
                                <h4 class="product-name-home">
                                    <a href="<?php echo site_url('products/' . $prod->id); ?>">
                                        <?php echo htmlspecialchars($prod->name); ?>
                                    </a>
                                </h4>
                                
                                <div class="product-price-row-home">
                                    <span class="product-price-home">₹<?php echo number_format($prod->price, 2); ?></span>
                                    <?php if ($prod->mrp > $prod->price): ?>
                                        <span class="product-mrp-home">₹<?php echo number_format($prod->mrp, 2); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <button onclick="addToCart(<?php echo $prod->id; ?>)" class="btn-add-cart-home">
                                <i class="fa-solid fa-cart-plus text-danger"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fa-solid fa-box-open text-muted mb-3" style="font-size: 48px;"></i>
                    <p class="text-secondary">No statues available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Dynamic Category-Wise Products Sections -->
<?php if (!empty($category_products)): ?>
    <?php foreach ($category_products as $cat_data): ?>
        <section class="py-5" style="border-top: 1px solid var(--border-dark); background-color: rgba(255,255,255,0.002);">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <h2 class="fw-bold m-0" style="font-family: 'Outfit', sans-serif; letter-spacing: 0.5px; border-left: 4px solid var(--primary-red); padding-left: 12px; font-size: 24px;">
                        <?php echo htmlspecialchars($cat_data['category']->name); ?> Collection
                    </h2>
                    <a href="<?php echo site_url('categories/' . $cat_data['category']->id); ?>" class="text-danger fw-semibold text-decoration-none hover-underline small">
                        View All <i class="fa-solid fa-chevron-right ms-1"></i>
                    </a>
                </div>
                
                <div class="fluid-product-grid">
                    <?php foreach ($cat_data['products'] as $prod): ?>
                        <div class="product-card-home">
                            <!-- Image wrapper -->
                            <a href="<?php echo site_url('products/' . $prod->id); ?>" class="product-img-wrap-home">
                                <?php if (!empty($prod->image)): ?>
                                    <img src="<?php echo base_url('uploads/products/' . $prod->image); ?>" alt="<?php echo htmlspecialchars($prod->name); ?>" class="product-img-home home-cat-prod-img" loading="lazy">
                                <?php else: ?>
                                    <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" alt="Placeholder" class="product-img-home home-cat-prod-img" loading="lazy">
                                <?php endif; ?>
                            </a>
                            
                            <!-- Info section -->
                            <div class="product-info-home">
                                <div>
                                    <span class="product-cat-home"><?php echo htmlspecialchars($prod->category_name ?? 'Statue'); ?></span>
                                    <h4 class="product-name-home">
                                        <a href="<?php echo site_url('products/' . $prod->id); ?>">
                                            <?php echo htmlspecialchars($prod->name); ?>
                                        </a>
                                    </h4>
                                    
                                    <div class="product-price-row-home">
                                        <span class="product-price-home">₹<?php echo number_format($prod->price, 2); ?></span>
                                        <?php if ($prod->mrp > $prod->price): ?>
                                            <span class="product-mrp-home">₹<?php echo number_format($prod->mrp, 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <button onclick="addToCart(<?php echo $prod->id; ?>)" class="btn-add-cart-home">
                                    <i class="fa-solid fa-cart-plus text-danger"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Artisan Process Section -->
<section class="artisan-process-section py-5">
    <div class="container">
        <h2 class="text-center fw-bold" style="font-family: 'Outfit', sans-serif; letter-spacing: 0.5px;">The Artisan Process</h2>
        <p class="text-center text-secondary mb-5" style="max-width: 600px; margin: 0 auto 40px;">How we craft every divine idol with utmost dedication and precision in our Rajkot workshop.</p>
        
        <div class="timeline-container">
            <div class="timeline-step">
                <div class="timeline-node">1</div>
                <h4 class="timeline-title">Marble Selection</h4>
                <p class="timeline-desc">We select high-grade, flawless white marble blocks from Makrana quarry.</p>
            </div>
            <div class="timeline-step">
                <div class="timeline-node">2</div>
                <h4 class="timeline-title">Artisan Carving</h4>
                <p class="timeline-desc">Master sculptors carve the statue hand-chiselling details strictly as per Vastu rules.</p>
            </div>
            <div class="timeline-step">
                <div class="timeline-node">3</div>
                <h4 class="timeline-title">Polishing & Finishing</h4>
                <p class="timeline-desc">Statues undergo multi-step sand velvet polishing to achieve a glossy finish.</p>
            </div>
            <div class="timeline-step">
                <div class="timeline-node">4</div>
                <h4 class="timeline-title">Gold Painting</h4>
                <p class="timeline-desc">Delicate adornment paintings are added using genuine gold leaf gilding.</p>
            </div>
        </div>
    </div>
</section>

<!-- Add to Cart AJAX Script -->
<script>
    async function addToCart(productId) {
        const csrfName = "<?php echo $this->security->get_csrf_token_name(); ?>";
        const csrfHash = "<?php echo $this->security->get_csrf_hash(); ?>";

        try {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);
            formData.append(csrfName, csrfHash);

            const response = await fetch("<?php echo site_url('cart/add'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            // Refresh CSRF tokens
            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(inp => {
                inp.value = data.csrf_hash;
            });

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            if (data.success) {
                document.getElementById('headerCartCount').innerText = data.cart_count;
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });
            } else {
                Toast.fire({
                    icon: 'error',
                    title: data.message
                });
            }
        } catch (e) {
            console.error(e);
        }
    }

    // Initialize Hero Carousel
    document.addEventListener('DOMContentLoaded', () => {
        const heroCarouselEl = document.querySelector('#heroCarousel');
        if (heroCarouselEl) {
            new bootstrap.Carousel(heroCarouselEl, {
                interval: 5000,
                ride: 'carousel',
                wrap: true
            });
        }
    });
</script>
