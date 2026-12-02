<?php
$is_in_stock = !isset($product->stock) || (int)$product->stock > 0;
$stock_qty   = isset($product->stock) ? (int)$product->stock : 0;
$is_active   = !isset($product->is_active) || (int)$product->is_active === 1;
$discount_pct = ($product->mrp > $product->price && $product->mrp > 0)
    ? round((($product->mrp - $product->price) / $product->mrp) * 100)
    : 0;
$savings_amt = ($product->mrp > $product->price) ? ($product->mrp - $product->price) : 0;

$all_images = array();
if (!empty($product->image)) {
    $all_images[] = base_url('uploads/products/' . $product->image);
}
if (!empty($gallery_images)) {
    foreach ($gallery_images as $gimg) {
        if (!empty($gimg->image)) {
            $url = base_url('uploads/products/' . $gimg->image);
            if (!in_array($url, $all_images, true)) {
                $all_images[] = $url;
            }
        }
    }
}
if (empty($all_images)) {
    $all_images[] = base_url('uploads/product_placeholder.png');
}
?>

<style>
    /* --- Product Details View Styles --- */
    .detail-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--text-secondary);
        margin-bottom: 20px;
    }

    .detail-breadcrumb a {
        color: var(--text-secondary);
        text-decoration: none;
        transition: color 0.2s;
    }

    .detail-breadcrumb a:hover {
        color: var(--gold);
    }

    .detail-card {
        background-color: var(--card-glass);
        backdrop-filter: blur(14px);
        border: 1px solid var(--border-dark);
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 12px 36px rgba(0, 0, 0, 0.38);
    }

    .detail-img-wrap {
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid var(--border-dark);
        background-color: #0d0d10;
        position: relative;
        padding-top: 100%;
    }

    .detail-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .detail-thumb-strip {
        display: flex;
        gap: 10px;
        margin-top: 12px;
        overflow-x: auto;
        padding-bottom: 4px;
    }

    .detail-thumb-btn {
        width: 66px;
        height: 66px;
        flex-shrink: 0;
        padding: 0;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid var(--border-dark);
        background: #0d0d10;
        cursor: pointer;
        transition: all 0.2s;
    }

    .detail-thumb-btn.active,
    .detail-thumb-btn:hover {
        border-color: var(--gold);
        box-shadow: 0 0 12px rgba(212, 175, 55, 0.25);
    }

    .detail-thumb-btn img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-cat-pill {
        font-size: 11.5px;
        color: var(--gold);
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid var(--gold-border);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1.2px;
        padding: 5px 12px;
        border-radius: 999px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .detail-cat-pill:hover {
        background: rgba(212, 175, 55, 0.18);
        color: #f5d77f;
    }

    .detail-status-pill {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 5px 11px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .detail-status-active {
        background: rgba(22, 163, 74, 0.12);
        color: #4ade80;
        border: 1px solid rgba(22, 163, 74, 0.35);
    }

    .detail-status-inactive {
        background: rgba(220, 38, 38, 0.12);
        color: #f87171;
        border: 1px solid rgba(220, 38, 38, 0.35);
    }

    .detail-title {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1.5rem, 3vw, 2.15rem);
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.22;
        margin: 12px 0;
    }

    .meta-chips-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }

    .meta-chip {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-dark);
        border-radius: 8px;
        padding: 6px 11px;
        font-size: 12.5px;
        color: var(--text-secondary);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .meta-chip strong {
        color: var(--text-primary);
        font-weight: 600;
    }

    .color-swatch-dot {
        width: 13px;
        height: 13px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.35);
        display: inline-block;
        flex-shrink: 0;
    }

    .detail-price-box {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.03), rgba(212, 175, 55, 0.04));
        border: 1px solid var(--border-dark);
        border-left: 4px solid var(--gold);
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 18px;
    }

    .detail-price {
        font-size: clamp(1.5rem, 2.8vw, 2rem);
        font-weight: 800;
        color: #fff;
        font-family: 'Outfit', sans-serif;
    }

    .detail-mrp {
        font-size: 15px;
        color: var(--text-muted);
        text-decoration: line-through;
        margin-left: 8px;
    }

    .detail-discount-badge {
        background-color: #16a34a;
        color: white;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        margin-left: 8px;
        vertical-align: middle;
    }

    .availability-banner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 22px;
        font-size: 13.5px;
    }

    .availability-banner.instock {
        background: rgba(22, 163, 74, 0.08);
        border: 1px solid rgba(22, 163, 74, 0.25);
        color: #4ade80;
    }

    .availability-banner.outofstock {
        background: rgba(220, 38, 38, 0.08);
        border: 1px solid rgba(220, 38, 38, 0.28);
        color: #f87171;
    }

    .detail-section-heading {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 14px;
        color: var(--gold);
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-desc-box {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 16px 18px;
        font-size: 14px;
        line-height: 1.75;
        color: var(--text-secondary);
        margin-bottom: 24px;
    }

    /* Product Information Grid */
    .product-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 26px;
    }

    .info-spec-item {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border-dark);
        border-radius: 10px;
        padding: 11px 14px;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .info-spec-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-muted);
    }

    .info-spec-value {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text-primary);
        display: inline-flex;
        align-items: center;
        gap: 7px;
        word-break: break-word;
    }

    /* Qty Selector */
    .qty-input-group {
        display: inline-flex;
        align-items: center;
        border: 1px solid var(--border-dark);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.02);
        overflow: hidden;
    }

    .qty-btn {
        background-color: rgba(255, 255, 255, 0.04);
        border: none;
        width: 44px;
        height: 44px;
        font-size: 15px;
        font-weight: 600;
        color: var(--text-primary);
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .qty-btn:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }

    .qty-val {
        width: 58px;
        height: 44px;
        border: none;
        background-color: transparent;
        color: var(--text-primary);
        border-left: 1px solid var(--border-dark);
        border-right: 1px solid var(--border-dark);
        text-align: center;
        font-weight: 700;
        font-size: 15.5px;
        outline: none;
    }

    .qty-val::-webkit-outer-spin-button,
    .qty-val::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-detail-addcart {
        background-color: rgba(255, 255, 255, 0.04);
        color: var(--text-primary) !important;
        border: 1px solid var(--border-dark);
        font-weight: 700;
        font-size: 14.5px;
        padding: 14px 28px;
        border-radius: 10px;
        flex: 1 1 180px;
        max-width: 240px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        transition: all 0.25s;
        cursor: pointer;
    }

    .btn-detail-addcart:hover:not(:disabled) {
        border-color: var(--gold);
        color: var(--gold) !important;
        background-color: rgba(212, 175, 55, 0.08);
    }

    .btn-detail-buynow {
        background: linear-gradient(135deg, var(--primary-red), var(--hover-red));
        color: white !important;
        border: none;
        font-weight: 700;
        font-size: 14.5px;
        padding: 14px 28px;
        border-radius: 10px;
        flex: 1 1 180px;
        max-width: 240px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        transition: all 0.25s;
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.3);
        cursor: pointer;
    }

    .btn-detail-buynow:hover:not(:disabled) {
        box-shadow: 0 8px 24px rgba(220, 38, 38, 0.45);
        transform: translateY(-1px);
    }

    .btn-detail-addcart:disabled,
    .btn-detail-buynow:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    /* Pinned Bottom Actions Bar for mobile viewports */
    .mobile-pinned-actions {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100vw;
        background-color: rgba(12, 12, 16, 0.96);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-top: 1px solid var(--border-dark);
        padding: 10px 14px calc(10px + env(safe-area-inset-bottom));
        z-index: 1100;
        box-shadow: 0 -8px 30px rgba(0, 0, 0, 0.55);
    }

    @media (max-width: 767.98px) {
        .detail-card {
            padding: 16px;
            border-radius: 14px;
        }
        .product-detail-container {
            padding-bottom: 88px !important;
        }
        .product-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }
        .info-spec-item {
            padding: 10px 11px;
        }
    }
</style>

<div class="container py-4 py-md-5 product-detail-container">
    <!-- Breadcrumb -->
    <div class="detail-breadcrumb">
        <a href="<?php echo site_url('/'); ?>">Home</a>
        <span>/</span>
        <a href="<?php echo site_url('products'); ?>">Products</a>
        <?php if (!empty($product->category_name)): ?>
            <span>/</span>
            <a href="<?php echo site_url('categories/' . $product->category_id); ?>"><?php echo htmlspecialchars($product->category_name); ?></a>
        <?php endif; ?>
        <span>/</span>
        <span class="text-white text-truncate" style="max-width: 220px;"><?php echo htmlspecialchars($product->name); ?></span>
    </div>

    <!-- Product Details Card Wrapper -->
    <div class="detail-card">
        <div class="row g-4 g-lg-5">
            <!-- Left Column: Product Image Gallery -->
            <div class="col-md-5">
                <div class="detail-img-wrap">
                    <?php if ($discount_pct > 0): ?>
                        <span class="product-discount-pill" style="top: 14px; left: 14px; font-size: 12px;"><?php echo $discount_pct; ?>% OFF</span>
                    <?php endif; ?>
                    <?php if (!$is_in_stock): ?>
                        <span class="product-stock-pill" style="top: 14px; right: 14px; font-size: 12px;">Out of Stock</span>
                    <?php endif; ?>
                    <img id="mainProductImg" src="<?php echo $all_images[0]; ?>" alt="<?php echo htmlspecialchars($product->name); ?>" class="detail-img" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                </div>

                <?php if (count($all_images) > 1): ?>
                    <div class="detail-thumb-strip">
                        <?php foreach ($all_images as $idx => $img_url): ?>
                            <button type="button" class="detail-thumb-btn <?php echo $idx === 0 ? 'active' : ''; ?>" onclick="switchMainImage(this, '<?php echo htmlspecialchars($img_url, ENT_QUOTES); ?>')">
                                <img src="<?php echo $img_url; ?>" alt="Thumbnail <?php echo $idx + 1; ?>" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Full Product Details & Specs -->
            <div class="col-md-7">
                <!-- Category & Status Header -->
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="<?php echo !empty($product->category_id) ? site_url('categories/' . $product->category_id) : site_url('categories'); ?>" class="detail-cat-pill">
                        <i class="fa-solid fa-layer-group"></i>
                        <?php echo htmlspecialchars($product->category_name ?? 'Collection'); ?>
                    </a>
                    <span class="detail-status-pill <?php echo $is_active ? 'detail-status-active' : 'detail-status-inactive'; ?>">
                        <i class="fa-solid <?php echo $is_active ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                        <?php echo $is_active ? 'Active' : 'Inactive'; ?>
                    </span>
                </div>

                <h1 class="detail-title"><?php echo htmlspecialchars($product->name); ?></h1>

                <!-- Quick Identity Chips (SKU, HSN, Color) -->
                <div class="meta-chips-row">
                    <div class="meta-chip">
                        <i class="fa-solid fa-barcode text-secondary"></i>
                        <span>SKU:</span>
                        <strong><?php echo !empty($product->sku) ? htmlspecialchars($product->sku) : 'N/A'; ?></strong>
                    </div>
                    <div class="meta-chip">
                        <i class="fa-solid fa-hashtag text-secondary"></i>
                        <span>HSN Code:</span>
                        <strong><?php echo !empty($product->hsn_code) ? htmlspecialchars($product->hsn_code) : 'N/A'; ?></strong>
                    </div>
                    <div class="meta-chip">
                        <i class="fa-solid fa-palette text-secondary"></i>
                        <span>Color:</span>
                        <?php if (!empty($product->color)): ?>
                            <span class="color-swatch-dot" style="background-color: <?php echo htmlspecialchars($product->color); ?>;"></span>
                            <strong><?php echo htmlspecialchars($product->color); ?></strong>
                        <?php else: ?>
                            <strong>N/A</strong>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Price Box -->
                <div class="detail-price-box">
                    <div class="d-flex flex-wrap align-items-baseline gap-1">
                        <span class="detail-price">₹<?php echo number_format($product->price, 2); ?></span>
                        <?php if ($product->mrp > $product->price): ?>
                            <span class="detail-mrp">₹<?php echo number_format($product->mrp, 2); ?></span>
                            <span class="detail-discount-badge"><?php echo $discount_pct; ?>% OFF</span>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-2" style="font-size: 12.5px; color: var(--text-secondary);">
                        <span><i class="fa-solid fa-receipt me-1 text-warning"></i> GST: <strong class="text-white"><?php echo isset($product->gst_percent) ? (float)$product->gst_percent : 0; ?>%</strong></span>
                        <?php if ($savings_amt > 0): ?>
                            <span class="text-success fw-semibold"><i class="fa-solid fa-tag me-1"></i> You Save ₹<?php echo number_format($savings_amt, 2); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Availability & Stock Quantity Banner -->
                <div class="availability-banner <?php echo $is_in_stock ? 'instock' : 'outofstock'; ?>">
                    <div class="fw-semibold d-flex align-items-center gap-2">
                        <i class="fa-solid <?php echo $is_in_stock ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                        <span>Availability: <strong><?php echo $is_in_stock ? 'In Stock' : 'Out of Stock'; ?></strong></span>
                    </div>
                    <div class="fw-semibold">
                        <i class="fa-solid fa-cubes-stacked me-1"></i>
                        Stock Quantity: <strong><?php echo number_format($stock_qty); ?> units</strong>
                    </div>
                </div>

                <!-- Description -->
                <h5 class="detail-section-heading"><i class="fa-solid fa-align-left"></i> Description</h5>
                <div class="detail-desc-box">
                    <?php if (!empty(trim((string)$product->description))): ?>
                        <?php echo nl2br(htmlspecialchars($product->description)); ?>
                    <?php else: ?>
                        <span class="text-muted">Handcrafted devotional item by Ghanshyam Murti Bhandar. Contact us for custom sizes or finishes.</span>
                    <?php endif; ?>
                </div>

                <!-- Complete Product Information Grid -->
                <h5 class="detail-section-heading"><i class="fa-solid fa-circle-info"></i> Product Information</h5>
                <div class="product-info-grid">
                    <div class="info-spec-item">
                        <span class="info-spec-label">Category</span>
                        <span class="info-spec-value">
                            <a href="<?php echo !empty($product->category_id) ? site_url('categories/' . $product->category_id) : site_url('categories'); ?>" class="text-white text-decoration-none">
                                <?php echo htmlspecialchars($product->category_name ?? 'N/A'); ?>
                            </a>
                        </span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">Color</span>
                        <span class="info-spec-value">
                            <?php if (!empty($product->color)): ?>
                                <span class="color-swatch-dot" style="background-color: <?php echo htmlspecialchars($product->color); ?>;"></span>
                                <?php echo htmlspecialchars($product->color); ?>
                            <?php else: ?>
                                Not specified
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">SKU</span>
                        <span class="info-spec-value"><?php echo !empty($product->sku) ? htmlspecialchars($product->sku) : 'N/A'; ?></span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">HSN Code</span>
                        <span class="info-spec-value"><?php echo !empty($product->hsn_code) ? htmlspecialchars($product->hsn_code) : 'N/A'; ?></span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">Selling Price / MRP</span>
                        <span class="info-spec-value">
                            ₹<?php echo number_format($product->price, 2); ?>
                            <?php if ($product->mrp > $product->price): ?>
                                <span class="text-muted text-decoration-line-through fw-normal" style="font-size: 12px;">₹<?php echo number_format($product->mrp, 2); ?></span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">GST Rate</span>
                        <span class="info-spec-value"><?php echo isset($product->gst_percent) ? (float)$product->gst_percent . '%' : 'N/A'; ?></span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">Availability</span>
                        <span class="info-spec-value" style="color: <?php echo $is_in_stock ? '#4ade80' : '#f87171'; ?>;">
                            <?php echo $is_in_stock ? 'In Stock' : 'Out of Stock'; ?>
                        </span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">Stock Quantity</span>
                        <span class="info-spec-value"><?php echo number_format($stock_qty); ?> units</span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">Status</span>
                        <span class="info-spec-value" style="color: <?php echo $is_active ? '#4ade80' : '#f87171'; ?>;">
                            <?php echo $is_active ? 'Active' : 'Inactive'; ?>
                        </span>
                    </div>
                    <div class="info-spec-item">
                        <span class="info-spec-label">Weight</span>
                        <span class="info-spec-value"><?php echo !empty($product->weight) ? floatval($product->weight) . ' kg' : 'N/A'; ?></span>
                    </div>
                    <?php if (!empty($product->height) || !empty($product->width)): ?>
                    <div class="info-spec-item">
                        <span class="info-spec-label">Dimensions (H &times; W)</span>
                        <span class="info-spec-value">
                            <?php echo !empty($product->height) ? floatval($product->height) . ' cm' : '-'; ?>
                            &times;
                            <?php echo !empty($product->width) ? floatval($product->width) . ' cm' : '-'; ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($product->length) || !empty($product->breadth)): ?>
                    <div class="info-spec-item">
                        <span class="info-spec-label">Package Size (L &times; B)</span>
                        <span class="info-spec-value">
                            <?php echo floatval($product->length ?? 0); ?> &times; <?php echo floatval($product->breadth ?? 0); ?> cm
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Desktop Action triggers -->
                <div class="d-none d-md-block">
                    <h5 class="detail-section-heading"><i class="fa-solid fa-layer-group"></i> Select Quantity</h5>
                    <div class="mb-4">
                        <div class="qty-input-group">
                            <button type="button" onclick="decrementQty()" class="qty-btn" <?php echo !$is_in_stock ? 'disabled' : ''; ?>><i class="fa-solid fa-minus"></i></button>
                            <input type="number" id="qtyVal" class="qty-val" value="1" min="1" max="<?php echo max(1, $stock_qty); ?>" onchange="syncQty(this.value)" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                            <button type="button" onclick="incrementQty()" class="qty-btn" <?php echo !$is_in_stock ? 'disabled' : ''; ?>><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>

                    <div class="detail-actions">
                        <button onclick="addToCart(<?php echo $product->id; ?>)" class="btn-detail-addcart" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                            <i class="fa-solid fa-cart-plus"></i> <?php echo $is_in_stock ? 'Add to Cart' : 'Out of Stock'; ?>
                        </button>
                        <button onclick="buyNow(<?php echo $product->id; ?>)" class="btn-detail-buynow" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                            <i class="fa-solid fa-bolt"></i> Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products Section -->
    <?php if (!empty($related_products)): ?>
        <div class="mt-5">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 2px; color: var(--gold);">You May Also Like</span>
                    <h3 class="fw-bold m-0" style="font-family: 'Outfit', sans-serif;">Related Statues</h3>
                </div>
                <a href="<?php echo site_url('categories/' . $product->category_id); ?>" class="text-decoration-none fw-semibold small" style="color: var(--gold);">
                    View Category <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="catalog-grid">
                <?php foreach ($related_products as $rprod): ?>
                    <?php
                    $r_in_stock = !isset($rprod->stock) || (int)$rprod->stock > 0;
                    $r_discount = ($rprod->mrp > $rprod->price && $rprod->mrp > 0) ? round((($rprod->mrp - $rprod->price) / $rprod->mrp) * 100) : 0;
                    ?>
                    <div class="store-product-card">
                        <a href="<?php echo site_url('products/' . $rprod->id); ?>" class="store-product-img-wrap">
                            <?php if ($r_discount > 0): ?>
                                <span class="product-discount-pill"><?php echo $r_discount; ?>% OFF</span>
                            <?php endif; ?>
                            <?php if (!empty($rprod->image)): ?>
                                <img src="<?php echo base_url('uploads/products/' . $rprod->image); ?>" alt="<?php echo htmlspecialchars($rprod->name); ?>" class="store-product-img" loading="lazy" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                            <?php else: ?>
                                <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" alt="Placeholder" class="store-product-img" loading="lazy">
                            <?php endif; ?>
                        </a>
                        <div class="store-product-body">
                            <div>
                                <span class="store-product-cat"><?php echo htmlspecialchars($rprod->category_name ?? 'Collection'); ?></span>
                                <h4 class="store-product-title">
                                    <a href="<?php echo site_url('products/' . $rprod->id); ?>">
                                        <?php echo htmlspecialchars($rprod->name); ?>
                                    </a>
                                </h4>
                                <div class="store-price-row">
                                    <span class="store-price">₹<?php echo number_format($rprod->price, 2); ?></span>
                                    <?php if ($rprod->mrp > $rprod->price): ?>
                                        <span class="store-mrp">₹<?php echo number_format($rprod->mrp, 2); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <a href="<?php echo site_url('products/' . $rprod->id); ?>" class="btn-store-cart text-decoration-none">
                                View Details <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Sticky bottom actions bar (Mobile Only) -->
<div class="mobile-pinned-actions d-md-none">
    <div class="d-flex w-100 gap-2 align-items-center">
        <div class="qty-input-group m-0" style="height: 46px;">
            <button type="button" onclick="decrementQty()" class="qty-btn" style="width: 34px; height: 44px;" <?php echo !$is_in_stock ? 'disabled' : ''; ?>><i class="fa-solid fa-minus" style="font-size: 11px;"></i></button>
            <input type="number" id="qtyValMobile" class="qty-val" value="1" min="1" max="<?php echo max(1, $stock_qty); ?>" onchange="syncQty(this.value)" style="width: 40px; height: 44px; font-size: 14px;" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
            <button type="button" onclick="incrementQty()" class="qty-btn" style="width: 34px; height: 44px;" <?php echo !$is_in_stock ? 'disabled' : ''; ?>><i class="fa-solid fa-plus" style="font-size: 11px;"></i></button>
        </div>

        <button onclick="addToCart(<?php echo $product->id; ?>)" class="btn btn-outline-light flex-grow-1 fw-bold border-secondary text-white" style="border-radius: 10px; height: 46px; font-size: 13px;" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
            <?php echo $is_in_stock ? 'Add to Cart' : 'Out of Stock'; ?>
        </button>
        <button onclick="buyNow(<?php echo $product->id; ?>)" class="btn btn-danger flex-grow-1 fw-bold" style="background-color: var(--primary-red); border-radius: 10px; height: 46px; font-size: 13px;" <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
            Buy Now
        </button>
    </div>
</div>

<!-- Scripts -->
<script>
    const maxStockLimit = <?php echo max(1, $stock_qty); ?>;

    function switchMainImage(btn, url) {
        const mainImg = document.getElementById('mainProductImg');
        if (mainImg) mainImg.src = url;
        document.querySelectorAll('.detail-thumb-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
    }

    function getQty() {
        return parseInt(document.getElementById('qtyVal').value) || 1;
    }

    function syncQty(val) {
        let value = parseInt(val) || 1;
        if (value < 1) value = 1;
        if (value > maxStockLimit) value = maxStockLimit;
        document.getElementById('qtyVal').value = value;
        document.getElementById('qtyValMobile').value = value;
    }

    function incrementQty() {
        const input = document.getElementById('qtyVal');
        const nextVal = parseInt(input.value) + 1;
        syncQty(nextVal);
    }

    function decrementQty() {
        const input = document.getElementById('qtyVal');
        const nextVal = parseInt(input.value) - 1;
        if (nextVal >= 1) {
            syncQty(nextVal);
        }
    }

    async function addToCart(productId) {
        const quantity = getQty();
        const csrfName = "<?php echo $this->security->get_csrf_token_name(); ?>";
        const csrfHash = "<?php echo $this->security->get_csrf_hash(); ?>";

        const btns = document.querySelectorAll('.btn-detail-addcart, .btn-detail-buynow, .mobile-pinned-actions button');
        btns.forEach(btn => btn.disabled = true);

        try {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', quantity);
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

            btns.forEach(btn => btn.disabled = false);

            if (data.success) {
                document.getElementById('headerCartCount').innerText = data.cart_count;
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });
                return true;
            } else {
                Toast.fire({
                    icon: 'error',
                    title: data.message
                });
                return false;
            }
        } catch (e) {
            console.error(e);
            btns.forEach(btn => btn.disabled = false);
            return false;
        }
    }

    async function buyNow(productId) {
        const added = await addToCart(productId);
        if (added) {
            <?php if ($this->session->userdata('retail_logged_in')): ?>
                window.location.href = "<?php echo site_url('checkout'); ?>";
            <?php else: ?>
                window.location.href = "<?php echo site_url('login?redirect=checkout'); ?>";
            <?php endif; ?>
        }
    }
</script>
