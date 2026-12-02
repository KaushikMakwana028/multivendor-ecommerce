<style>
    /* --- Cart Page Styling --- */
    .cart-bg {
        background-color: transparent !important;
        color: var(--text-primary) !important;
        min-height: 75vh;
        padding-top: 28px;
        padding-bottom: 50px;
    }

    .cart-card {
        background-color: var(--card-glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border-dark);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .cart-item-row {
        background-color: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        transition: all 0.25s;
    }

    .cart-item-row:last-child {
        margin-bottom: 0;
    }

    .cart-item-row:hover {
        border-color: var(--gold-border);
    }

    .cart-item-product {
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1 1 260px;
        min-width: 0;
    }

    .cart-item-controls {
        display: flex;
        align-items: center;
        gap: 14px;
        justify-content: space-between;
    }

    @media (max-width: 575.98px) {
        .cart-card {
            padding: 14px;
            border-radius: 14px;
        }
        .cart-item-row {
            padding: 14px;
        }
        .cart-item-controls {
            width: 100%;
            padding-top: 12px;
            border-top: 1px solid var(--border-dark);
        }
        .cart-main-heading {
            font-size: 24px !important;
        }
    }

    .cart-item-img-wrap {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #27272a;
        background-color: #18181b;
        flex-shrink: 0;
        position: relative;
    }

    .cart-item-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cart-item-details {
        flex-grow: 1;
    }

    .cart-item-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 16px;
        color: #f4f4f5;
        margin: 0 0 6px 0;
    }

    .cart-item-weight {
        font-size: 12px;
        color: #a1a1aa;
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 8px;
    }

    .cart-item-unit-price {
        font-size: 13.5px;
        color: #a1a1aa;
    }

    .cart-item-unit-price span {
        color: #f4f4f5;
        font-weight: 600;
    }

    .cart-item-price-col {
        text-align: right;
        min-width: 110px;
    }

    .cart-item-line-total {
        font-size: 18px;
        font-weight: 700;
        color: #f4f4f5;
    }

    /* Qty Selector inside Cart */
    .cart-qty-group {
        display: inline-flex;
        align-items: center;
        border: 1px solid #27272a;
        border-radius: 8px;
        background-color: #18181b;
        overflow: hidden;
    }

    .cart-qty-btn {
        background: none;
        border: none;
        color: #a1a1aa;
        width: 36px;
        height: 36px;
        font-size: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s, color 0.2s;
    }

    .cart-qty-btn:hover {
        background-color: #27272a;
        color: #f4f4f5;
    }

    .cart-qty-input {
        width: 44px;
        height: 36px;
        border: none;
        border-left: 1px solid #27272a;
        border-right: 1px solid #27272a;
        background-color: transparent;
        text-align: center;
        color: #f4f4f5;
        font-weight: 600;
        font-size: 14.5px;
        outline: none;
    }

    .cart-qty-input::-webkit-outer-spin-button,
    .cart-qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .btn-cart-remove {
        background: none;
        border: none;
        color: #52525b;
        font-size: 16px;
        padding: 10px;
        cursor: pointer;
        transition: color 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-cart-remove:hover {
        color: #dc2626;
    }

    .btn-clear-cart-link {
        background: none;
        border: none;
        color: #a1a1aa;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        padding: 0;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s;
    }

    .btn-clear-cart-link:hover {
        color: #dc2626;
        text-decoration: underline;
    }

    /* Glassmorphism Sidebar */
    .summary-sidebar {
        background-color: #18181b;
        border: 1px solid #27272a;
        border-radius: 12px;
        padding: 24px;
        position: sticky;
        top: 100px;
    }

    .summary-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 18px;
        color: #f4f4f5;
        margin-bottom: 20px;
        border-bottom: 1px solid #27272a;
        padding-bottom: 12px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        color: #a1a1aa;
        margin-bottom: 14px;
    }

    .summary-row.discount-row {
        color: #2ecc71;
    }

    .summary-row.grand-total-row {
        border-top: 1px solid #27272a;
        padding-top: 16px;
        margin-top: 10px;
        font-size: 17px;
        font-weight: 700;
        color: #f4f4f5;
    }

    .btn-checkout-proceed {
        background-color: #dc2626;
        color: white !important;
        font-weight: 700;
        font-size: 14.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        width: 100%;
        padding: 15px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.2);
        transition: all 0.3s;
        text-decoration: none;
        margin-top: 10px;
    }

    .btn-checkout-proceed:hover {
        background-color: #b91c1c;
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.35);
        transform: translateY(-1px);
    }

    .btn-checkout-proceed:active {
        transform: translateY(0);
    }

    .checkout-footer-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 11px;
        color: #71717a;
        margin-top: 16px;
    }

    .checkout-footer-badge i {
        color: #27ae60;
    }

    .breadcrumb-custom {
        display: flex;
        gap: 8px;
        font-size: 13px;
        color: #a1a1aa;
        margin-bottom: 24px;
    }

    .breadcrumb-custom a {
        color: #a1a1aa;
        text-decoration: none;
    }

    .breadcrumb-custom a:hover {
        color: #f4f4f5;
    }

    .cart-title-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 30px;
    }

    .cart-main-heading {
        font-family: 'Rozha One', serif;
        font-size: 32px;
        color: #f4f4f5;
        margin: 0;
    }

    .cart-count-badge {
        background-color: #27272a;
        color: #a1a1aa;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        margin-left: 10px;
        vertical-align: middle;
    }
</style>

<div class="cart-bg">
    <div class="container">
        
        <!-- Breadcrumbs -->
        <div class="breadcrumb-custom">
            <a href="<?php echo site_url('/'); ?>">Home</a>
            <span>&gt;</span>
            <span class="text-white">Shopping Cart</span>
        </div>

        <div class="cart-title-row">
            <h1 class="cart-main-heading">
                Shopping Cart 
                <span class="cart-count-badge" id="cartTitleCount"><?php echo count($items); ?> items</span>
            </h1>
            <?php if (!empty($items)): ?>
                <button onclick="confirmClearCart()" class="btn-clear-cart-link">
                    <i class="fa-solid fa-trash-can"></i> Clear Cart
                </button>
            <?php endif; ?>
        </div>

        <!-- Main Layout Row -->
        <div class="row g-4" id="cartMainContainer">
            <?php if (!empty($items)): ?>
                <!-- LEFT COLUMN: CART ITEMS LIST -->
                <div class="col-lg-8" id="cartItemsColumn">
                    <div class="cart-card">
                        <div id="cartItemsList">
                            <?php foreach ($items as $item): ?>
                                <div class="cart-item-row" id="cart-row-<?php echo $item->product_id; ?>">
                                    
                                    <!-- Image and details -->
                                    <div class="cart-item-product">
                                        <a href="<?php echo site_url('products/' . $item->product_id); ?>" class="cart-item-img-wrap">
                                            <?php if (!empty($item->image)): ?>
                                                <img src="<?php echo base_url('uploads/products/' . $item->image); ?>" class="cart-item-img" alt="<?php echo htmlspecialchars($item->name); ?>" onerror="this.src='<?php echo base_url('uploads/product_placeholder.png'); ?>'">
                                            <?php else: ?>
                                                <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" class="cart-item-img" alt="Placeholder">
                                            <?php endif; ?>
                                        </a>
                                        <div class="cart-item-details" style="min-width: 0;">
                                            <h4 class="cart-item-name">
                                                <a href="<?php echo site_url('products/' . $item->product_id); ?>" class="text-white text-decoration-none">
                                                    <?php echo htmlspecialchars($item->name); ?>
                                                </a>
                                            </h4>
                                            <div class="cart-item-weight">
                                                <i class="fa-solid fa-scale-balanced text-secondary" style="font-size: 11px;"></i>
                                                <span><?php echo floatval($item->weight); ?> kg</span>
                                            </div>
                                            <div class="cart-item-unit-price">
                                                Unit Price: <span>₹<?php echo number_format($item->price, 2); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Quantity Input Controls -->
                                    <div class="cart-item-controls">
                                        <div class="cart-qty-group">
                                            <button type="button" onclick="changeQty(<?php echo $item->product_id; ?>, -1)" class="cart-qty-btn"><i class="fa-solid fa-minus"></i></button>
                                            <input type="number" 
                                                   id="qty-input-<?php echo $item->product_id; ?>" 
                                                   class="cart-qty-input" 
                                                   value="<?php echo $item->quantity; ?>" 
                                                   min="1" 
                                                   max="<?php echo $item->stock_quantity; ?>"
                                                   onchange="updateCartQuantity(<?php echo $item->product_id; ?>, this.value)">
                                            <button type="button" onclick="changeQty(<?php echo $item->product_id; ?>, 1)" class="cart-qty-btn"><i class="fa-solid fa-plus"></i></button>
                                        </div>
                                        
                                        <!-- Line Total -->
                                        <div class="cart-item-price-col">
                                            <span class="cart-item-line-total" id="line-total-<?php echo $item->product_id; ?>">
                                                ₹<?php echo number_format($item->line_subtotal, 2); ?>
                                            </span>
                                        </div>

                                        <!-- Trash Action -->
                                        <button onclick="confirmRemoveItem(<?php echo $item->product_id; ?>)" class="btn-cart-remove">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: GLASSMORPHISM INVOICE SUMMARY -->
                <div class="col-lg-4" id="cartSummaryColumn">
                    <div class="summary-sidebar">
                        <h3 class="summary-title">Order Summary</h3>

                        <div class="summary-row">
                            <span>Total MRP (Items):</span>
                            <span id="summaryTotalMRP">₹<?php echo number_format($totals->total_mrp, 2); ?></span>
                        </div>

                        <?php if ($totals->discount > 0): ?>
                            <div class="summary-row discount-row" id="summaryDiscountRow">
                                <span>Product Discount:</span>
                                <span id="summaryDiscount">-₹<?php echo number_format($totals->discount, 2); ?></span>
                            </div>
                        <?php else: ?>
                            <div class="summary-row discount-row d-none" id="summaryDiscountRow">
                                <span>Product Discount:</span>
                                <span id="summaryDiscount">-₹0.00</span>
                            </div>
                        <?php endif; ?>

                        <div class="summary-row">
                            <span>Subtotal (Excl. GST):</span>
                            <span id="summarySubtotal">₹<?php echo number_format($totals->subtotal, 2); ?></span>
                        </div>

                        <div class="summary-row">
                            <span>Estimated GST:</span>
                            <span id="summaryTotalGST">+ ₹<?php echo number_format($totals->total_gst, 2); ?></span>
                        </div>

                        <div class="summary-row">
                            <span>Total Weight:</span>
                            <span id="summaryTotalWeight"><?php echo number_format($totals->total_weight, 2); ?> kg</span>
                        </div>

                        <?php if ($this->session->userdata('retail_logged_in')): ?>
                            <div class="mb-3 p-2 rounded-3" style="background: rgba(255,255,255,0.02); border: 1px solid var(--border-dark);">
                                <?php if (!empty($addresses)): ?>
                                    <label for="cartAddressSelect" class="d-block text-secondary mb-1" style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px;">
                                        <i class="fa-solid fa-location-dot text-danger me-1"></i> Estimate Delivery For
                                    </label>
                                    <select id="cartAddressSelect" class="form-select form-select-sm bg-dark text-white border-secondary" style="font-size: 12.5px;" onchange="changeCartDeliveryAddress(this.value)">
                                        <?php foreach ($addresses as $addr): ?>
                                            <option value="<?php echo $addr->id; ?>" <?php echo ((int)$totals->selected_address_id === (int)$addr->id) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($addr->full_name . ' - ' . $addr->city . ' (' . $addr->pincode . ')'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php else: ?>
                                    <div class="d-flex justify-content-between align-items-center" style="font-size: 12px;">
                                        <span class="text-secondary"><i class="fa-solid fa-location-dot text-warning me-1"></i> No delivery address saved</span>
                                        <a href="<?php echo site_url('profile?tab=addresses'); ?>" class="text-decoration-none fw-semibold" style="color: var(--gold);">Add Address</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="summary-row">
                            <span>Delivery Charge (Shiprocket):</span>
                            <span id="summaryDeliveryCharge">
                                <?php if (empty($totals->has_address) || empty($totals->delivery_charge_calculated)): ?>
                                    <span class="text-warning fw-semibold">As per address</span>
                                <?php elseif ($totals->delivery_charge == 0): ?>
                                    <span class="text-success fw-semibold">FREE</span>
                                <?php else: ?>
                                    ₹<?php echo number_format($totals->delivery_charge, 2); ?>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="summary-row grand-total-row">
                            <span>Grand Total:</span>
                            <span id="summaryGrandTotal" class="text-danger">₹<?php echo number_format($totals->grand_total, 2); ?></span>
                        </div>

                        <!-- Proceed Button -->
                        <?php if ($this->session->userdata('retail_logged_in')): ?>
                            <a href="<?php echo site_url('checkout'); ?>" class="btn-checkout-proceed">
                                Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo site_url('login?redirect=checkout'); ?>" class="btn-checkout-proceed">
                                Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>

                        <div class="checkout-footer-badge">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>100% Safe and Secure Checkout</span>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- EMPTY CART FALLBACK STATE -->
                <div class="col-12 text-center py-5">
                    <div class="p-5" style="background-color: #18181b; border: 1px solid #27272a; border-radius: 12px;">
                        <i class="fa-solid fa-cart-arrow-down text-muted mb-4" style="font-size: 64px;"></i>
                        <h2 class="fs-4 fw-bold mb-3 text-white">Your Shopping Cart is Empty</h2>
                        <p class="text-secondary mb-4">Add products to your cart from our handcrafted collections to place an order.</p>
                        <a href="<?php echo site_url('/'); ?>" class="btn btn-danger px-4 py-2" style="background-color: #dc2626; border-radius: 8px;">
                            <i class="fa-solid fa-arrow-left me-2"></i> Browse Collections
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- AJAX and Quantity controls JS Script -->
<script>
    // Global CSRF definitions
    const csrfName = "<?php echo $this->security->get_csrf_token_name(); ?>";
    let csrfHash = "<?php echo $this->security->get_csrf_hash(); ?>";

    // Front-end change quantity wrapper
    function changeQty(productId, increment) {
        const input = document.getElementById('qty-input-' + productId);
        let val = parseInt(input.value) || 1;
        val += increment;

        // If trying to go below 1, prompt removal confirmation
        if (val < 1) {
            confirmRemoveItem(productId);
        } else {
            // Check stock boundary
            const maxVal = parseInt(input.getAttribute('max'));
            if (val > maxVal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Stock Limit Reached',
                    text: 'Only ' + maxVal + ' units are available in stock.',
                    background: '#18181b',
                    color: '#f4f4f5',
                    confirmButtonColor: '#dc2626'
                });
                return;
            }
            input.value = val;
            updateCartQuantity(productId, val);
        }
    }

    // AJAX cart quantity update
    async function updateCartQuantity(productId, newQty) {
        newQty = parseInt(newQty);
        const input = document.getElementById('qty-input-' + productId);
        
        if (isNaN(newQty) || newQty <= 0) {
            input.value = 1;
            updateCartQuantity(productId, 1);
            return;
        }

        try {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', newQty);
            formData.append(csrfName, csrfHash);

            const response = await fetch("<?php echo site_url('cart/update'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            // Refresh dynamic token reference
            csrfHash = data.csrf_hash;
            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(inp => {
                inp.value = data.csrf_hash;
            });

            if (data.success) {
                // Update lines and summaries dynamically
                const item = data.totals; 
                
                // Fetch unit price dynamically from card label
                const lineTotalSpan = document.getElementById('line-total-' + productId);
                const formatter = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' });
                
                // Quick page refresh totals update
                updateSummaryLabels(data.totals);
                
                // Let's recompute local line subtotal to avoid additional queries
                const price = parseFloat(document.getElementById('cart-row-' + productId).querySelector('.cart-item-unit-price span').innerText.replace(/[^\d.]/g, ''));
                lineTotalSpan.innerText = formatter.format(price * newQty);

                // Update header counts
                document.getElementById('headerCartCount').innerText = data.cart_count;

            } else {
                // Flash stock warning alert
                Swal.fire({
                    icon: 'error',
                    title: 'Quantity Warning',
                    text: data.message,
                    background: '#18181b',
                    color: '#f4f4f5',
                    confirmButtonColor: '#dc2626'
                });
                // Revert input field value to response or original
                location.reload();
            }
        } catch (e) {
            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please refresh.',
                background: '#18181b',
                color: '#f4f4f5',
                confirmButtonColor: '#dc2626'
            });
        }
    }

    function updateSummaryLabels(totals) {
        const formatter = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' });
        
        document.getElementById('summaryTotalMRP').innerText = formatter.format(totals.total_mrp);
        document.getElementById('summarySubtotal').innerText = formatter.format(totals.subtotal);
        document.getElementById('summaryTotalGST').innerText = '+ ' + formatter.format(totals.total_gst);
        document.getElementById('summaryTotalWeight').innerText = parseFloat(totals.total_weight).toFixed(2) + ' kg';
        document.getElementById('summaryGrandTotal').innerText = formatter.format(totals.grand_total);
        
        const deliveryChargeSpan = document.getElementById('summaryDeliveryCharge');
        if (!totals.has_address || !totals.delivery_charge_calculated) {
            deliveryChargeSpan.innerHTML = '<span class="text-warning fw-semibold">As per address</span>';
        } else if (totals.delivery_charge == 0) {
            deliveryChargeSpan.innerHTML = '<span class="text-success fw-semibold">FREE</span>';
        } else {
            deliveryChargeSpan.innerText = formatter.format(totals.delivery_charge);
        }

        const discountRow = document.getElementById('summaryDiscountRow');
        if (totals.discount > 0) {
            discountRow.classList.remove('d-none');
            document.getElementById('summaryDiscount').innerText = '-' + formatter.format(totals.discount);
        } else {
            discountRow.classList.add('d-none');
        }
    }

    async function changeCartDeliveryAddress(addressId) {
        try {
            const formData = new FormData();
            formData.append('address_id', addressId);
            formData.append(csrfName, csrfHash);

            const response = await fetch("<?php echo site_url('cart/set_delivery_address'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.csrf_hash) {
                csrfHash = data.csrf_hash;
                document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(inp => {
                    inp.value = data.csrf_hash;
                });
            }

            if (data.success && data.totals) {
                updateSummaryLabels(data.totals);
            }
        } catch (e) {
            console.error(e);
        }
    }

    // Confirm Item Removal Dialog
    function confirmRemoveItem(productId) {
        Swal.fire({
            title: 'Remove Item?',
            text: 'Are you sure you want to remove this product from your shopping cart?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#27272a',
            confirmButtonText: 'Yes, Remove It',
            background: '#18181b',
            color: '#f4f4f5'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch("<?php echo site_url('cart/remove'); ?>/" + productId);
                    const data = await response.json();

                    if (data.success) {
                        const row = document.getElementById('cart-row-' + productId);
                        row.style.opacity = '0';
                        row.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            row.remove();
                            // Update items counter
                            const itemsLeft = document.querySelectorAll('.cart-item-row').length;
                            document.getElementById('cartTitleCount').innerText = itemsLeft + ' items';
                            document.getElementById('headerCartCount').innerText = data.cart_count;

                            if (itemsLeft === 0) {
                                location.reload(); // Refresh to empty state
                            } else {
                                updateSummaryLabels(data.totals);
                            }
                        }, 300);
                    }
                } catch (e) {
                    console.error(e);
                }
            } else {
                // Revert value in input if it was triggered via decrementing to 0
                const input = document.getElementById('qty-input-' + productId);
                if (input) input.value = 1;
            }
        });
    }

    // Confirm Clear Cart Dialog
    function confirmClearCart() {
        Swal.fire({
            title: 'Clear Shopping Cart?',
            text: 'Are you sure you want to remove all items from your cart?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#27272a',
            confirmButtonText: 'Yes, Clear Cart',
            background: '#18181b',
            color: '#f4f4f5'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch("<?php echo site_url('cart/clear'); ?>");
                    const data = await response.json();
                    if (data.success) {
                        location.reload();
                    }
                } catch (e) {
                    console.error(e);
                }
            }
        });
    }
</script>
