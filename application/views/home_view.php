<style>
    /* --- Home Page Specific Luxury Styles --- */
    .hero-carousel {
        position: relative;
        background: radial-gradient(circle at 80% 25%, rgba(212, 175, 55, 0.12), transparent 55%),
                    radial-gradient(circle at 15% 80%, rgba(220, 38, 38, 0.08), transparent 50%),
                    #09090b;
        border-bottom: 1px solid var(--border-dark);
        overflow: hidden;
    }

    .hero-slide-inner {
        min-height: 520px;
        display: flex;
        align-items: center;
        padding: 48px 0;
        position: relative;
    }

    .hero-backdrop-blur {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        opacity: 0.14;
        filter: blur(22px) saturate(1.2);
        transform: scale(1.08);
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 5;
    }

    .badge-handcrafted {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid var(--gold-border);
        color: var(--gold);
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 18px;
    }

    .hero-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(2rem, 4.2vw, 3.35rem);
        font-weight: 800;
        line-height: 1.12;
        color: var(--text-primary);
        margin-bottom: 18px;
        letter-spacing: -0.02em;
    }

    .hero-subtitle {
        font-size: 15.5px;
        color: var(--text-secondary);
        line-height: 1.7;
        margin-bottom: 28px;
        max-width: 540px;
    }

    .hero-ctas {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    .btn-hero-primary {
        background: linear-gradient(135deg, var(--primary-red), var(--hover-red));
        color: white !important;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 13px 28px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.3);
        transition: all 0.3s;
        border: none;
    }

    .btn-hero-primary:hover {
        box-shadow: 0 8px 26px rgba(220, 38, 38, 0.45);
        transform: translateY(-2px);
    }

    .btn-hero-secondary {
        background-color: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-dark);
        color: var(--text-primary) !important;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 13px 28px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
    }

    .btn-hero-secondary:hover {
        border-color: var(--gold);
        color: var(--gold) !important;
        background-color: rgba(212, 175, 55, 0.06);
        transform: translateY(-2px);
    }

    .hero-visual-frame {
        position: relative;
        z-index: 5;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid var(--gold-border);
        background: linear-gradient(145deg, rgba(28, 28, 34, 0.9), rgba(14, 14, 18, 0.95));
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65), 0 0 40px rgba(212, 175, 55, 0.08);
        aspect-ratio: 16 / 10;
    }

    .hero-visual-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .hero-showcase-card {
        position: relative;
        z-index: 5;
        border-radius: 20px;
        padding: 28px;
        border: 1px solid var(--gold-border);
        background: linear-gradient(145deg, rgba(24, 24, 30, 0.92), rgba(13, 13, 17, 0.96));
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6), 0 0 40px rgba(212, 175, 55, 0.08);
    }

    .hero-stat-pill {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }

    /* Trust Badges Grid */
    .trust-badges-section {
        border-bottom: 1px solid var(--border-dark);
        background-color: rgba(255, 255, 255, 0.015);
    }

    .trust-badge-card {
        padding: 20px 14px;
        text-align: center;
        border-radius: 14px;
        border: 1px solid var(--border-dark);
        background: rgba(20, 20, 24, 0.65);
        height: 100%;
        transition: all 0.3s;
    }

    .trust-badge-card:hover {
        border-color: var(--gold-border);
        transform: translateY(-2px);
    }

    .trust-badge-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid var(--gold-border);
        color: var(--gold);
        font-size: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }

    .trust-badge-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 15px;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .trust-badge-desc {
        font-size: 12.5px;
        color: var(--text-secondary);
        margin: 0;
        line-height: 1.45;
    }

    /* Section Headings */
    .section-eyebrow {
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 6px;
        display: block;
    }

    .section-heading {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: clamp(1.5rem, 2.8vw, 2.1rem);
        letter-spacing: -0.01em;
        color: var(--text-primary);
        margin: 0;
    }

    /* Category circle cards */
    .category-circle-card {
        transition: all 0.25s ease;
        text-align: center;
        padding: 12px 8px;
        border-radius: 14px;
        border: 1px solid transparent;
    }
    .category-circle-card:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, 0.02);
        border-color: var(--border-dark);
    }
    .category-circle-img-wrap {
        width: 86px;
        height: 86px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto;
        border: 2px solid var(--border-dark);
        background-color: #121216;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
    }
    .category-circle-card:hover .category-circle-img-wrap {
        border-color: var(--gold);
        box-shadow: 0 0 18px rgba(212, 175, 55, 0.3);
    }
    .category-circle-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .category-circle-placeholder {
        font-size: 24px;
        font-weight: 700;
        color: var(--gold);
        font-family: 'Outfit', sans-serif;
    }
    .category-circle-title {
        font-family: 'Outfit', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-secondary);
        transition: color 0.25s ease;
        margin: 10px 0 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .category-circle-card:hover .category-circle-title {
        color: var(--text-primary);
    }

    /* Offers home cards */
    .offer-card-home {
        display: flex;
        align-items: center;
        background-color: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 14px;
        padding: 18px;
        gap: 16px;
        transition: all 0.25s;
        height: 100%;
    }
    .offer-card-home:hover {
        border-color: var(--gold-border);
        transform: translateY(-3px);
        box-shadow: 0 10px 26px rgba(0, 0, 0, 0.35);
    }
    .offer-thumb {
        width: 88px;
        height: 88px;
        overflow: hidden;
        border-radius: 10px;
        flex-shrink: 0;
        background-color: #0d0d10;
        border: 1px solid var(--border-dark);
    }

    /* Process Timeline styling */
    .artisan-process-section {
        background-color: rgba(255, 255, 255, 0.01);
        border-top: 1px solid var(--border-dark);
    }

    .process-step-card {
        background: var(--card-glass);
        border: 1px solid var(--border-dark);
        border-radius: 14px;
        padding: 24px 20px;
        height: 100%;
        position: relative;
        transition: all 0.25s ease;
    }
    .process-step-card:hover {
        border-color: var(--gold-border);
        transform: translateY(-3px);
    }
    .timeline-node {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid var(--gold-border);
        color: var(--gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 16px;
        margin-bottom: 16px;
        font-family: 'Outfit', sans-serif;
    }
    .timeline-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 16px;
        color: var(--text-primary);
        margin-bottom: 6px;
    }
    .timeline-desc {
        font-size: 13px;
        color: var(--text-secondary);
        line-height: 1.55;
        margin: 0;
    }

    /* Carousel Controls & Indicators */
    .hero-carousel .carousel-indicators {
        margin-bottom: 14px;
    }
    .hero-carousel .carousel-indicators [data-bs-target] {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.35);
        border: none;
        margin: 0 5px;
    }
    .hero-carousel .carousel-indicators .active {
        background-color: var(--gold);
        width: 24px;
        border-radius: 999px;
    }
    .hero-carousel .carousel-control-prev,
    .hero-carousel .carousel-control-next {
        width: 42px;
        height: 42px;
        background: rgba(9, 9, 11, 0.75);
        border: 1px solid var(--border-dark);
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0;
        transition: all 0.25s ease;
        z-index: 15;
    }
    .hero-carousel .carousel-control-prev { left: 16px; }
    .hero-carousel .carousel-control-next { right: 16px; }
    .hero-carousel:hover .carousel-control-prev,
    .hero-carousel:hover .carousel-control-next {
        opacity: 1;
    }
    .hero-carousel .carousel-control-prev:hover,
    .hero-carousel .carousel-control-next:hover {
        background: var(--primary-red);
        border-color: var(--primary-red);
    }

    @media (max-width: 991.98px) {
        .hero-slide-inner {
            min-height: auto;
            padding: 32px 0 42px;
        }
    }

    @media (max-width: 767.98px) {
        .hero-slide-inner {
            padding: 24px 0 36px;
        }
        .hero-subtitle {
            font-size: 14px;
            margin-bottom: 20px;
        }
        .hero-ctas {
            flex-direction: column;
            gap: 10px;
        }
        .hero-ctas a {
            width: 100%;
        }
        .category-circle-img-wrap {
            width: 70px;
            height: 70px;
        }
        .category-circle-title {
            font-size: 12px;
        }
        .offer-card-home {
            padding: 14px;
            gap: 12px;
        }
        .offer-thumb {
            width: 72px;
            height: 72px;
        }
        .trust-badge-card {
            padding: 14px 10px;
        }
        .trust-badge-title {
            font-size: 13.5px;
        }
        .trust-badge-desc {
            font-size: 11.5px;
        }
    }
</style>

<!-- Hero Slider -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5500">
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
                <?php $banner_img_path = base_url('uploads/banners/' . $banner->image); ?>
                <div class="carousel-item <?php echo ($index == 0) ? 'active' : ''; ?>">
                    <div class="hero-slide-inner">
                        <div class="hero-backdrop-blur" style="background-image: url('<?php echo $banner_img_path; ?>');"></div>
                        <div class="container position-relative">
                            <div class="row align-items-center g-4 g-lg-5">
                                <div class="col-lg-6 order-2 order-lg-1">
                                    <div class="hero-content">
                                        <div class="badge-handcrafted">
                                            <i class="fa-solid fa-gem text-danger"></i> Handcrafted in Rajkot
                                        </div>
                                        <h1 class="hero-title"><?php echo htmlspecialchars($banner->title); ?></h1>
                                        <?php if (!empty($banner->subtitle)): ?>
                                            <p class="hero-subtitle"><?php echo htmlspecialchars($banner->subtitle); ?></p>
                                        <?php endif; ?>
                                        <div class="hero-ctas">
                                            <a href="<?php echo !empty($banner->button_link) ? site_url(ltrim($banner->button_link, '/')) : site_url('products'); ?>" class="btn-hero-primary">
                                                <?php echo !empty($banner->button_text) ? htmlspecialchars($banner->button_text) : 'Explore Idols'; ?> <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                            <a href="<?php echo site_url('categories'); ?>" class="btn-hero-secondary">
                                                Browse Categories
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 order-1 order-lg-2">
                                    <div class="hero-visual-frame">
                                        <img src="<?php echo $banner_img_path; ?>" alt="<?php echo htmlspecialchars($banner->title); ?>" onerror="this.style.display='none'">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="carousel-item active">
                <div class="hero-slide-inner">
                    <div class="container position-relative">
                        <div class="row align-items-center g-4 g-lg-5">
                            <div class="col-lg-6">
                                <div class="hero-content">
                                    <div class="badge-handcrafted">
                                        <i class="fa-solid fa-gem text-danger"></i> Handcrafted in Rajkot
                                    </div>
                                    <h1 class="hero-title">Divine Marble Idols &amp; Sculptures</h1>
                                    <p class="hero-subtitle">Elevate your prayer spaces with our state-of-the-art marble statues and premium devotional articles carved by master artisans.</p>
                                    <div class="hero-ctas">
                                        <a href="<?php echo site_url('products'); ?>" class="btn-hero-primary">
                                            Explore Idols <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                        <a href="<?php echo site_url('categories'); ?>" class="btn-hero-secondary">
                                            Browse Categories
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-showcase-card">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="text-uppercase small fw-bold" style="color: var(--gold); letter-spacing: 1.5px;">Sacred Craftsmanship</span>
                                        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25">Direct Workshop</span>
                                    </div>
                                    <?php if (!empty($products[0]) && !empty($products[0]->image)): ?>
                                        <a href="<?php echo site_url('products/' . $products[0]->id); ?>" class="d-block mb-3 rounded-3 overflow-hidden border border-secondary border-opacity-25" style="max-height: 240px;">
                                            <img src="<?php echo base_url('uploads/products/' . $products[0]->image); ?>" alt="<?php echo htmlspecialchars($products[0]->name); ?>" class="w-100 h-100" style="object-fit: cover; max-height: 240px;">
                                        </a>
                                    <?php endif; ?>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <div class="hero-stat-pill">
                                                <div class="fw-bold text-white fs-5">100%</div>
                                                <div class="text-secondary" style="font-size: 11px;">Fine Marble</div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="hero-stat-pill">
                                                <div class="fw-bold text-white fs-5">Vastu</div>
                                                <div class="text-secondary" style="font-size: 11px;">Artisan Carved</div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="hero-stat-pill">
                                                <div class="fw-bold text-white fs-5">Pan-India</div>
                                                <div class="text-secondary" style="font-size: 11px;">Safe Crating</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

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
<section class="trust-badges-section py-4 py-md-5">
    <div class="container">
        <div class="row g-3 g-md-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="fa-solid fa-hammer"></i></div>
                    <h4 class="trust-badge-title">Artisan Carved</h4>
                    <p class="trust-badge-desc">100% fine white Rajkot marble</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                    <h4 class="trust-badge-title">Safe Delivery</h4>
                    <p class="trust-badge-desc">Crated heavy-duty secure packaging</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <h4 class="trust-badge-title">Secure Payments</h4>
                    <p class="trust-badge-desc">COD &amp; online Razorpay gateways</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="trust-badge-card">
                    <div class="trust-badge-icon"><i class="fa-solid fa-heart"></i></div>
                    <h4 class="trust-badge-title">Devotional Craft</h4>
                    <p class="trust-badge-desc">Sculpted strictly under Vastu rules</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shop By Category Section -->
<section class="py-4 py-md-5" style="border-bottom: 1px solid var(--border-dark); background-color: rgba(0, 0, 0, 0.35);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-eyebrow">Curated Collections</span>
                <h2 class="section-heading">Shop By Category</h2>
            </div>
            <a href="<?php echo site_url('categories'); ?>" class="text-decoration-none fw-semibold small" style="color: var(--gold);">
                View All <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-2 g-md-4 justify-content-start justify-content-md-center">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <div class="col-4 col-sm-3 col-lg-2">
                        <a href="<?php echo site_url('categories/' . $cat->id); ?>" class="text-decoration-none">
                            <div class="category-circle-card">
                                <div class="category-circle-img-wrap">
                                    <?php if (!empty($cat->image)): ?>
                                        <img src="<?php echo base_url('uploads/categories/' . $cat->image); ?>" alt="<?php echo htmlspecialchars($cat->name); ?>" class="category-circle-img" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                                    <?php else: ?>
                                        <div class="category-circle-placeholder">
                                            <?php echo strtoupper(substr($cat->name, 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <h5 class="category-circle-title"><?php echo htmlspecialchars($cat->name); ?></h5>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-4 text-secondary">No categories available yet.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Retail Added Offers Section -->
<?php if (!empty($offers)): ?>
<section class="py-4 py-md-5" style="border-bottom: 1px solid var(--border-dark); background: linear-gradient(180deg, transparent 0%, rgba(212,175,55,0.03) 100%);">
    <div class="container">
        <div class="mb-4">
            <span class="section-eyebrow">Exclusive Deals</span>
            <h2 class="section-heading">Special Offers</h2>
        </div>
        <div class="row g-3 g-md-4">
            <?php foreach ($offers as $offer): ?>
                <div class="col-md-6 col-12">
                    <div class="offer-card-home">
                        <div class="offer-thumb">
                            <?php if (!empty($offer->image)): ?>
                                <img src="<?php echo base_url('uploads/offers/' . $offer->image); ?>" alt="<?php echo htmlspecialchars($offer->title); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: var(--gold); font-size: 28px;"><i class="fas fa-tags"></i></div>
                            <?php endif; ?>
                        </div>
                        <div style="flex-grow: 1; min-width: 0;">
                            <span class="badge mb-1" style="background-color: var(--primary-red); color: white; font-size: 10px; text-transform: uppercase;"><?php echo htmlspecialchars($offer->offer_type ?? 'Offer'); ?></span>
                            <h4 style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin: 0 0 4px;"><?php echo htmlspecialchars($offer->title); ?></h4>
                            <?php if (!empty($offer->subtitle)): ?>
                                <p style="font-size: 13px; color: var(--text-secondary); margin: 0 0 8px; line-height: 1.4;"><?php echo htmlspecialchars($offer->subtitle); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($offer->coupon_code)): ?>
                                <div style="font-size: 12px; color: var(--gold); font-family: monospace;">Use Coupon: <strong style="border: 1px dashed var(--gold); padding: 2px 8px; border-radius: 4px;"><?php echo htmlspecialchars($offer->coupon_code); ?></strong></div>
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
<section class="py-4 py-md-5" id="products-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-eyebrow">Featured Statues</span>
                <h2 class="section-heading">Best Sellers</h2>
            </div>
            <a href="<?php echo site_url('products'); ?>" class="text-decoration-none fw-semibold small" style="color: var(--gold);">
                All Products <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="catalog-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $prod): ?>
                    <?php
                    $is_in_stock = !isset($prod->stock) || (int)$prod->stock > 0;
                    $discount_pct = ($prod->mrp > $prod->price && $prod->mrp > 0) ? round((($prod->mrp - $prod->price) / $prod->mrp) * 100) : 0;
                    ?>
                    <div class="store-product-card">
                        <a href="<?php echo site_url('products/' . $prod->id); ?>" class="store-product-img-wrap">
                            <?php if ($discount_pct > 0): ?>
                                <span class="product-discount-pill"><?php echo $discount_pct; ?>% OFF</span>
                            <?php endif; ?>
                            <?php if (!$is_in_stock): ?>
                                <span class="product-stock-pill">Out of Stock</span>
                            <?php endif; ?>
                            <?php if (!empty($prod->image)): ?>
                                <img src="<?php echo base_url('uploads/products/' . $prod->image); ?>" alt="<?php echo htmlspecialchars($prod->name); ?>" class="store-product-img" loading="lazy" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                            <?php else: ?>
                                <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" alt="Placeholder" class="store-product-img" loading="lazy">
                            <?php endif; ?>
                        </a>

                        <div class="store-product-body">
                            <div>
                                <span class="store-product-cat"><?php echo htmlspecialchars($prod->category_name ?? 'Statue'); ?></span>
                                <h4 class="store-product-title">
                                    <a href="<?php echo site_url('products/' . $prod->id); ?>">
                                        <?php echo htmlspecialchars($prod->name); ?>
                                    </a>
                                </h4>
                                <div class="store-price-row">
                                    <span class="store-price">₹<?php echo number_format($prod->price, 2); ?></span>
                                    <?php if ($prod->mrp > $prod->price): ?>
                                        <span class="store-mrp">₹<?php echo number_format($prod->mrp, 2); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <button onclick="addToCart(<?php echo $prod->id; ?>)" class="btn-store-cart" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                                <i class="fa-solid fa-cart-plus"></i>
                                <?php echo $is_in_stock ? 'Add to Cart' : 'Out of Stock'; ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5" style="grid-column: 1 / -1;">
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
        <section class="py-4 py-md-5" style="border-top: 1px solid var(--border-dark); background-color: rgba(255, 255, 255, 0.008);">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold m-0" style="font-family: 'Outfit', sans-serif; border-left: 4px solid var(--primary-red); padding-left: 12px; font-size: clamp(1.15rem, 2.2vw, 1.5rem);">
                        <?php echo htmlspecialchars($cat_data['category']->name); ?> Collection
                    </h2>
                    <a href="<?php echo site_url('categories/' . $cat_data['category']->id); ?>" class="fw-semibold text-decoration-none small flex-shrink-0" style="color: var(--gold);">
                        View All <i class="fa-solid fa-chevron-right ms-1"></i>
                    </a>
                </div>

                <div class="catalog-grid">
                    <?php foreach ($cat_data['products'] as $prod): ?>
                        <?php
                        $is_in_stock = !isset($prod->stock) || (int)$prod->stock > 0;
                        $discount_pct = ($prod->mrp > $prod->price && $prod->mrp > 0) ? round((($prod->mrp - $prod->price) / $prod->mrp) * 100) : 0;
                        ?>
                        <div class="store-product-card">
                            <a href="<?php echo site_url('products/' . $prod->id); ?>" class="store-product-img-wrap">
                                <?php if ($discount_pct > 0): ?>
                                    <span class="product-discount-pill"><?php echo $discount_pct; ?>% OFF</span>
                                <?php endif; ?>
                                <?php if (!$is_in_stock): ?>
                                    <span class="product-stock-pill">Out of Stock</span>
                                <?php endif; ?>
                                <?php if (!empty($prod->image)): ?>
                                    <img src="<?php echo base_url('uploads/products/' . $prod->image); ?>" alt="<?php echo htmlspecialchars($prod->name); ?>" class="store-product-img" loading="lazy" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                                <?php else: ?>
                                    <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" alt="Placeholder" class="store-product-img" loading="lazy">
                                <?php endif; ?>
                            </a>

                            <div class="store-product-body">
                                <div>
                                    <span class="store-product-cat"><?php echo htmlspecialchars($prod->category_name ?? 'Statue'); ?></span>
                                    <h4 class="store-product-title">
                                        <a href="<?php echo site_url('products/' . $prod->id); ?>">
                                            <?php echo htmlspecialchars($prod->name); ?>
                                        </a>
                                    </h4>
                                    <div class="store-price-row">
                                        <span class="store-price">₹<?php echo number_format($prod->price, 2); ?></span>
                                        <?php if ($prod->mrp > $prod->price): ?>
                                            <span class="store-mrp">₹<?php echo number_format($prod->mrp, 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <button onclick="addToCart(<?php echo $prod->id; ?>)" class="btn-store-cart" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                                    <i class="fa-solid fa-cart-plus"></i>
                                    <?php echo $is_in_stock ? 'Add to Cart' : 'Out of Stock'; ?>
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
<section class="artisan-process-section py-4 py-md-5">
    <div class="container">
        <div class="text-center mb-4 mb-md-5">
            <span class="section-eyebrow">Heritage &amp; Precision</span>
            <h2 class="section-heading">The Artisan Process</h2>
            <p class="text-secondary mt-2 mb-0 mx-auto" style="max-width: 580px; font-size: 14px;">How we craft every divine idol with utmost dedication and precision in our Rajkot workshop.</p>
        </div>

        <div class="row g-3 g-md-4">
            <div class="col-6 col-lg-3">
                <div class="process-step-card">
                    <div class="timeline-node">01</div>
                    <h4 class="timeline-title">Marble Selection</h4>
                    <p class="timeline-desc">We select high-grade, flawless white marble blocks from Makrana quarry.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="process-step-card">
                    <div class="timeline-node">02</div>
                    <h4 class="timeline-title">Artisan Carving</h4>
                    <p class="timeline-desc">Master sculptors carve each statue hand-chiselling details strictly as per Vastu rules.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="process-step-card">
                    <div class="timeline-node">03</div>
                    <h4 class="timeline-title">Polishing &amp; Finishing</h4>
                    <p class="timeline-desc">Statues undergo multi-step sand velvet polishing to achieve a luminous finish.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="process-step-card">
                    <div class="timeline-node">04</div>
                    <h4 class="timeline-title">Gold Painting</h4>
                    <p class="timeline-desc">Delicate adornment paintings are added using genuine gold leaf gilding.</p>
                </div>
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

            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(inp => {
                inp.value = data.csrf_hash;
            });

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2600,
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

    document.addEventListener('DOMContentLoaded', () => {
        const heroCarouselEl = document.querySelector('#heroCarousel');
        if (heroCarouselEl) {
            new bootstrap.Carousel(heroCarouselEl, {
                interval: 5500,
                ride: 'carousel',
                wrap: true
            });
        }
    });
</script>
