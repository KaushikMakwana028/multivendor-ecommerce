<style>
    /* --- Product Details View Styles --- */
    .detail-card {
        background-color: var(--card-glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border-dark);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.3);
    }

    .detail-img-wrap {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border-dark);
        background-color: #0d0d0e;
        position: relative;
        padding-top: 100%; /* Square aspect */
    }

    .detail-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-cat {
        font-size: 12px;
        color: var(--gold);
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
        display: inline-block;
    }

    .detail-title {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.25;
        margin-bottom: 12px;
    }

    .detail-sku {
        font-size: 13px;
        color: var(--text-secondary);
        margin-bottom: 20px;
        font-weight: 500;
    }

    .detail-price-box {
        background-color: rgba(255,255,255,0.02);
        border-left: 4px solid var(--gold);
        padding: 16px 20px;
        border-radius: 4px;
        margin-bottom: 25px;
    }

    .detail-price {
        font-size: 28px;
        font-weight: 700;
        color: var(--primary-red);
    }

    .detail-mrp {
        font-size: 16px;
        color: var(--text-secondary);
        text-decoration: line-through;
        margin-left: 10px;
    }

    .detail-discount-badge {
        background-color: #16a34a;
        color: white;
        font-size: 12px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        margin-left: 10px;
        vertical-align: middle;
    }

    .detail-stock-status {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 25px;
    }

    .status-instock {
        color: #16a34a;
    }

    .status-outofstock {
        color: var(--primary-red);
    }

    .detail-desc-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 15.5px;
        color: var(--text-primary);
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-desc {
        font-size: 14.5px;
        line-height: 1.7;
        color: var(--text-secondary);
        margin-bottom: 30px;
    }

    /* Specs table */
    .specs-table {
        margin-bottom: 30px;
        font-size: 14px;
        border-color: var(--border-dark);
    }

    .specs-table th {
        font-weight: 600;
        color: var(--text-primary);
        background-color: rgba(255,255,255,0.02) !important;
        width: 150px;
    }

    .specs-table td {
        color: var(--text-secondary);
        background-color: transparent !important;
    }

    /* Qty Selector */
    .qty-input-group {
        display: inline-flex;
        align-items: center;
        border: 1px solid var(--border-dark);
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .qty-btn {
        background-color: rgba(255,255,255,0.03);
        border: none;
        width: 45px;
        height: 45px;
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .qty-btn:hover {
        background-color: rgba(255,255,255,0.08);
    }

    .qty-val {
        width: 60px;
        height: 45px;
        border: none;
        background-color: transparent;
        color: var(--text-primary);
        border-left: 1px solid var(--border-dark);
        border-right: 1px solid var(--border-dark);
        text-align: center;
        font-weight: 600;
        font-size: 16px;
        outline: none;
    }

    /* Remove arrows from numeric input */
    .qty-val::-webkit-outer-spin-button,
    .qty-val::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .btn-detail-addcart {
        background-color: rgba(255,255,255,0.03);
        color: var(--text-primary) !important;
        border: 1px solid var(--border-dark);
        font-weight: 700;
        font-size: 15px;
        padding: 15px 35px;
        border-radius: 8px;
        flex-grow: 1;
        max-width: 250px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
    }

    .btn-detail-addcart:hover {
        background-color: var(--primary-red);
        border-color: var(--primary-red);
    }

    .btn-detail-buynow {
        background-color: var(--primary-red);
        color: white !important;
        border: none;
        font-weight: 700;
        font-size: 15px;
        padding: 15px 35px;
        border-radius: 8px;
        flex-grow: 1;
        max-width: 250px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.25);
    }

    .btn-detail-buynow:hover {
        background-color: var(--hover-red);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.45);
    }

    .back-nav-link {
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 600;
        font-size: 15px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color 0.25s;
    }

    .back-nav-link:hover {
        color: var(--gold);
    }

    /* Pinned Bottom Actions Bar for mobile viewports */
    .mobile-pinned-actions {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100vw;
        background-color: rgba(9, 9, 11, 0.95);
        backdrop-filter: blur(16px);
        border-top: 1px solid var(--border-dark);
        padding: 12px 16px;
        z-index: 1000;
        box-shadow: 0 -8px 30px rgba(0,0,0,0.5);
    }

    @media (max-width: 767.98px) {
        .detail-card {
            padding: 20px;
            background: transparent;
            border: none;
        }
        .container {
            padding-bottom: 90px; /* Leave space for bottom bar */
        }
    }
</style>

<div class="container py-5">
    <!-- Back to Catalog link -->
    <div class="back-nav mb-4">
        <a href="<?php echo site_url('products'); ?>" class="back-nav-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Collections
        </a>
    </div>

    <!-- Mobile-First Header (Shown ONLY on mobile/tablets) -->
    <div class="d-block d-md-none mb-4 px-3">
        <span class="detail-cat"><?php echo htmlspecialchars($product->category_name ?? 'Collection'); ?></span>
        <h1 class="detail-title text-white fs-3 mb-2"><?php echo htmlspecialchars($product->name); ?></h1>
        <div class="detail-price-row mb-1">
            <span class="detail-price fs-4">₹<?php echo number_format($product->price, 2); ?></span>
            <?php if ($product->mrp > $product->price): ?>
                <span class="detail-mrp fs-6">₹<?php echo number_format($product->mrp, 2); ?></span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Product Details Card Wrapper -->
    <div class="detail-card">
        <div class="row g-5">
            <!-- Left Column: Product Showcase Image -->
            <div class="col-md-5">
                <div class="detail-img-wrap">
                    <?php if (!empty($product->image)): ?>
                        <img src="<?php echo base_url('uploads/products/' . $product->image); ?>" alt="<?php echo htmlspecialchars($product->name); ?>" class="detail-img">
                    <?php else: ?>
                        <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" alt="No image" class="detail-img">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Product Details & Specs -->
            <div class="col-md-7">
                <!-- Desktop title (Hidden on mobile) -->
                <div class="d-none d-md-block">
                    <span class="detail-cat"><?php echo htmlspecialchars($product->category_name ?? 'Collection'); ?></span>
                    <h1 class="detail-title"><?php echo htmlspecialchars($product->name); ?></h1>
                    
                    <div class="detail-sku">
                        <?php if (!empty($product->sku)): ?>
                            <span>SKU: <strong><?php echo htmlspecialchars($product->sku); ?></strong></span>
                        <?php endif; ?>
                        <?php if (!empty($product->hsn_code)): ?>
                            <span class="ms-3">HSN Code: <strong><?php echo htmlspecialchars($product->hsn_code); ?></strong></span>
                        <?php endif; ?>
                    </div>

                    <!-- Price Box -->
                    <div class="detail-price-box">
                        <span class="detail-price">₹<?php echo number_format($product->price, 2); ?></span>
                        <?php if ($product->mrp > $product->price): ?>
                            <span class="detail-mrp">₹<?php echo number_format($product->mrp, 2); ?></span>
                            <?php $discount = round((($product->mrp - $product->price) / $product->mrp) * 100); ?>
                            <span class="detail-discount-badge"><?php echo $discount; ?>% OFF</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Stock status -->
                <div class="detail-stock-status">
                    Availability: 
                    <?php if (isset($product->stock) && $product->stock <= 0): ?>
                        <span class="status-outofstock"><i class="fa-solid fa-circle-xmark"></i> Out of Stock</span>
                    <?php else: ?>
                        <span class="status-instock"><i class="fa-solid fa-circle-check"></i> In Stock</span>
                    <?php endif; ?>
                </div>

                <!-- Description -->
                <?php if (!empty($product->description)): ?>
                    <h5 class="detail-desc-title">Description</h5>
                    <div class="detail-desc">
                        <?php echo nl2br(htmlspecialchars($product->description)); ?>
                    </div>
                <?php endif; ?>

                <!-- Specifications/Dimensions -->
                <?php if (!empty($product->weight) || !empty($product->length) || !empty($product->breadth) || !empty($product->height)): ?>
                    <h5 class="detail-desc-title">Product Specifications</h5>
                    <table class="table table-bordered specs-table">
                        <tbody>
                            <?php if (!empty($product->weight)): ?>
                                <tr>
                                    <th>Weight</th>
                                    <td><?php echo floatval($product->weight); ?> kg</td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($product->length) || !empty($product->breadth) || !empty($product->height)): ?>
                                <tr>
                                    <th>Dimensions (L x B x H)</th>
                                    <td>
                                        <?php echo floatval($product->length ?? 0); ?> x 
                                        <?php echo floatval($product->breadth ?? 0); ?> x 
                                        <?php echo floatval($product->height ?? 0); ?> cm
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <!-- Desktop Action triggers (Hidden on mobile) -->
                <div class="d-none d-md-block">
                    <h5 class="detail-desc-title">Select Quantity</h5>
                    <div class="qty-input-wrap">
                        <div class="qty-input-group">
                            <button type="button" onclick="decrementQty()" class="qty-btn"><i class="fa-solid fa-minus"></i></button>
                            <input type="number" id="qtyVal" class="qty-val" value="1" min="1" max="100" onchange="syncQty(this.value)">
                            <button type="button" onclick="incrementQty()" class="qty-btn"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>

                    <div class="detail-actions">
                        <button onclick="addToCart(<?php echo $product->id; ?>)" class="btn-detail-addcart">
                            <i class="fa-solid fa-cart-plus"></i> Add to Cart
                        </button>
                        <button onclick="buyNow(<?php echo $product->id; ?>)" class="btn-detail-buynow">
                            <i class="fa-solid fa-bolt"></i> Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sticky bottom actions bar (Mobile Only) -->
<div class="mobile-pinned-actions d-md-none">
    <div class="d-flex w-100 gap-2 align-items-center">
        <!-- Qty controls -->
        <div class="qty-input-group m-0" style="height: 48px;">
            <button type="button" onclick="decrementQty()" class="qty-btn" style="width: 36px; height: 46px;"><i class="fa-solid fa-minus" style="font-size: 11px;"></i></button>
            <input type="number" id="qtyValMobile" class="qty-val" value="1" min="1" max="100" onchange="syncQty(this.value)" style="width: 44px; height: 46px; font-size: 14px;">
            <button type="button" onclick="incrementQty()" class="qty-btn" style="width: 36px; height: 46px;"><i class="fa-solid fa-plus" style="font-size: 11px;"></i></button>
        </div>
        
        <button onclick="addToCart(<?php echo $product->id; ?>)" class="btn btn-outline-light flex-grow-1 fw-bold border-secondary text-white" style="border-radius: 8px; height: 48px; font-size:13.5px;">
            Add to Cart
        </button>
        <button onclick="buyNow(<?php echo $product->id; ?>)" class="btn btn-danger flex-grow-1 fw-bold" style="background-color: var(--primary-red); border-radius: 8px; height: 48px; font-size:13.5px;">
            Buy Now
        </button>
    </div>
</div>

<!-- Scripts -->
<script>
    function getQty() {
        return parseInt(document.getElementById('qtyVal').value) || 1;
    }

    function syncQty(val) {
        let value = parseInt(val) || 1;
        if (value < 1) value = 1;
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

        // Disable buttons on tap to prevent double requests
        const btns = document.querySelectorAll('.btn-detail-addcart, .mobile-pinned-actions button');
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
                timer: 3000,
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
