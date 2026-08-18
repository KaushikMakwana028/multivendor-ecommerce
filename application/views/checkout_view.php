<!-- Load Razorpay Checkout SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<style>
    /* --- B2B Checkout Page Styling --- */
    .checkout-bg {
        background-color: var(--bg-dark) !important;
        color: var(--text-primary) !important;
        min-height: 85vh;
        margin-top: -24px; /* offset standard padding */
        padding-top: 40px;
        padding-bottom: 60px;
    }

    .checkout-card {
        background-color: var(--card-glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 24px;
    }

    .checkout-section-title {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 19px;
        color: #f4f4f5;
        margin-bottom: 20px;
        border-bottom: 1px solid #27272a;
        padding-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .checkout-section-title i {
        color: #dc2626;
        font-size: 17px;
    }

    /* Radio Card Address Selector */
    /* Radio Card Address Selector */
    .address-radio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .address-radio-label {
        background-color: rgba(9, 9, 11, 0.4);
        border: 1px solid var(--border-dark);
        border-radius: 10px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.25s;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

    .address-radio-input {
        position: absolute;
        top: 15px;
        right: 15px;
        accent-color: var(--primary-red);
    }

    .address-radio-label:hover {
        border-color: rgba(255,255,255,0.1);
    }

    .address-radio-input:checked + .address-radio-card-content {
        color: #fff;
    }

    /* Selected border state */
    .address-radio-label.selected {
        border-color: var(--gold) !important;
        box-shadow: 0 0 12px rgba(201, 162, 75, 0.25);
    }

    @media (max-width: 767.98px) {
        .address-radio-grid {
            grid-template-columns: 1fr !important;
        }
    }

    .address-radio-name {
        font-weight: 600;
        font-size: 15px;
        color: #f4f4f5;
        margin-bottom: 6px;
        padding-right: 25px; /* space for radio */
    }

    .address-radio-details {
        font-size: 13px;
        color: #a1a1aa;
        line-height: 1.5;
    }

    .badge-checkout-default {
        background-color: rgba(39, 174, 96, 0.1);
        color: #2ecc71;
        border: 1px solid rgba(39, 174, 96, 0.3);
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 6px;
    }

    /* Add Address Button */
    .btn-checkout-add-address {
        background-color: transparent;
        border: 1px dashed #27272a;
        color: #a1a1aa;
        font-weight: 600;
        font-size: 13.5px;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
    }

    .btn-checkout-add-address:hover {
        border-color: #dc2626;
        color: #f4f4f5;
    }

    /* Payment Method cards */
    .payment-grid {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .payment-label {
        background-color: rgba(9, 9, 11, 0.4);
        border: 1px solid var(--border-dark);
        border-radius: 10px;
        padding: 16px 24px;
        cursor: pointer;
        flex: 1 1 200px;
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.25s;
    }

    .payment-label:hover {
        border-color: rgba(255,255,255,0.1);
    }

    .payment-label.selected {
        border-color: var(--gold) !important;
        box-shadow: 0 0 12px rgba(201, 162, 75, 0.25);
    }

    .payment-input {
        accent-color: var(--primary-red);
    }

    .payment-title {
        font-weight: 600;
        font-size: 14.5px;
        color: #f4f4f5;
    }

    .payment-desc {
        font-size: 12px;
        color: #a1a1aa;
        margin-top: 2px;
    }

    /* Summary list column */
    .checkout-summary-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #27272a;
    }

    .checkout-summary-img-wrap {
        width: 50px;
        height: 50px;
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid #27272a;
        background-color: #09090b;
        flex-shrink: 0;
    }

    .checkout-summary-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .checkout-summary-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #f4f4f5;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 160px;
    }

    .checkout-summary-qty {
        font-size: 12px;
        color: #a1a1aa;
    }

    .checkout-summary-price {
        font-size: 14px;
        font-weight: 700;
        color: #f4f4f5;
        margin-left: auto;
    }

    /* Form control glows */
    .checkout-input {
        background-color: #09090b !important;
        border: 1px solid #27272a !important;
        color: #f4f4f5 !important;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .checkout-input:focus {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.25) !important;
        outline: none;
    }

    .checkout-form-label {
        font-size: 11px;
        font-weight: 700;
        color: #a1a1aa;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    /* CTA buttons */
    .btn-checkout-place {
        background-color: #dc2626;
        color: white !important;
        font-weight: 700;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        width: 100%;
        padding: 16px;
        border-radius: 8px;
        border: none;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.25);
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-checkout-place:hover {
        background-color: #b91c1c;
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        transform: translateY(-1px);
    }

    .btn-checkout-place:active {
        transform: translateY(0);
    }
</style>

<div class="checkout-bg">
    <div class="container" style="max-width: 1200px;">
        
        <!-- Breadcrumbs -->
        <div class="breadcrumb-custom mb-4" style="display: flex; gap: 8px; font-size: 13px; color: #a1a1aa;">
            <a href="<?php echo site_url('/'); ?>" style="color: #a1a1aa; text-decoration: none;">Home</a>
            <span>&gt;</span>
            <a href="<?php echo site_url('cart'); ?>" style="color: #a1a1aa; text-decoration: none;">Shopping Cart</a>
            <span>&gt;</span>
            <span class="text-white">Secure Checkout</span>
        </div>

        <div class="row g-4">
            
            <!-- LEFT COLUMN: ADDRESS SELECTOR AND PAYMENT METHOD -->
            <div class="col-lg-8">
                <form id="checkoutForm" onsubmit="handleCheckoutSubmit(event)">
                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    
                    <!-- Section 1: Shipping Address -->
                    <div class="checkout-card">
                        <h2 class="checkout-section-title">
                            <i class="fa-solid fa-map-location-dot"></i> 1. Select Shipping Address
                        </h2>

                        <!-- Addresses Grid -->
                        <div class="address-radio-grid" id="checkoutAddressesContainer">
                            <?php if (!empty($addresses)): ?>
                                <?php foreach ($addresses as $index => $addr): ?>
                                    <label class="address-radio-label <?php echo ($addr->is_default == 1 || count($addresses) == 1) ? 'selected' : ''; ?>" id="addr-label-<?php echo $addr->id; ?>">
                                        <input type="radio" 
                                               name="address_id" 
                                               value="<?php echo $addr->id; ?>" 
                                               class="address-radio-input"
                                               <?php echo ($addr->is_default == 1 || count($addresses) == 1) ? 'checked' : ''; ?>
                                               onclick="selectAddress(<?php echo $addr->id; ?>)" required>
                                        
                                        <div class="address-radio-card-content">
                                            <?php if ($addr->is_default == 1): ?>
                                                <span class="badge-checkout-default">Default</span>
                                            <?php endif; ?>
                                            <h4 class="address-radio-name"><?php echo htmlspecialchars($addr->full_name); ?></h4>
                                            <p class="address-radio-details m-0">
                                                <strong>Mobile:</strong> <?php echo htmlspecialchars($addr->mobile); ?><br>
                                                <?php echo htmlspecialchars($addr->address_line1); ?><?php echo !empty($addr->address_line2) ? ', ' . htmlspecialchars($addr->address_line2) : ''; ?><br>
                                                <?php echo htmlspecialchars($addr->city); ?>, <?php echo htmlspecialchars($addr->state); ?> - <?php echo htmlspecialchars($addr->pincode); ?>
                                            </p>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Add New Address Button -->
                        <a href="<?php echo site_url('profile?tab=addresses&redirect=checkout'); ?>" class="btn-checkout-add-address" style="text-decoration: none;">
                            <i class="fa-solid fa-circle-plus"></i> Add New Address
                        </a>
                    </div>

                    <!-- Section 2: Payment Method -->
                    <div class="checkout-card">
                        <h2 class="checkout-section-title">
                            <i class="fa-solid fa-credit-card"></i> 2. Choose Payment Method
                        </h2>

                        <div class="payment-grid">
                            <!-- Online Payment via Razorpay -->
                            <label class="payment-label selected" id="payment-online-label">
                                <input type="radio" name="payment_method" value="online" class="payment-input" checked onclick="selectPayment('online')">
                                <div>
                                    <div class="payment-title">Pay Online</div>
                                    <div class="payment-desc">UPI, Cards, Netbanking, Wallets (via Razorpay)</div>
                                </div>
                            </label>

                            <!-- Cash on Delivery (COD) -->
                            <label class="payment-label" id="payment-cod-label">
                                <input type="radio" name="payment_method" value="cod" class="payment-input" onclick="selectPayment('cod')">
                                <div>
                                    <div class="payment-title">Cash on Delivery (COD)</div>
                                    <div class="payment-desc">Pay with cash upon package receipt</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Section 3: Delivery Notes -->
                    <div class="checkout-card">
                        <h2 class="checkout-section-title">
                            <i class="fa-solid fa-message"></i> 3. Delivery Instructions / Order Notes (Optional)
                        </h2>
                        <textarea name="notes" class="form-control checkout-input" rows="3" placeholder="Enter instructions for the delivery agent (e.g. deliver after 4 PM, ring the bell)"></textarea>
                    </div>
                </form>
            </div>

            <!-- RIGHT COLUMN: ORDER SUMMARY SIDEBAR -->
            <div class="col-lg-4">
                <div class="checkout-card" style="position: sticky; top: 100px; background-color: #18181b;">
                    <h3 class="checkout-section-title" style="font-size: 17px;">Order Items (<?php echo count($items); ?>)</h3>
                    
                    <!-- Scrollable cart preview -->
                    <div class="checkout-items-preview mb-4" style="max-height: 250px; overflow-y: auto; padding-right: 5px;">
                        <?php foreach ($items as $item): ?>
                            <div class="checkout-summary-item">
                                <div class="checkout-summary-img-wrap">
                                    <?php if (!empty($item->image)): ?>
                                        <img src="<?php echo base_url('uploads/products/' . $item->image); ?>" class="checkout-summary-img" alt="<?php echo htmlspecialchars($item->name); ?>">
                                    <?php else: ?>
                                        <img src="<?php echo base_url('uploads/product_placeholder.png'); ?>" class="checkout-summary-img" alt="Placeholder">
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h4 class="checkout-summary-name"><?php echo htmlspecialchars($item->name); ?></h4>
                                    <span class="checkout-summary-qty">Qty: <?php echo $item->quantity; ?> | <?php echo floatval($item->weight); ?> kg</span>
                                </div>
                                <span class="checkout-summary-price">₹<?php echo number_format($item->line_subtotal, 2); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Price breakout rows -->
                    <div class="checkout-price-breakout" style="border-top: 1px solid #27272a; padding-top: 15px;">
                        <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 13.5px; color: #a1a1aa; margin-bottom: 10px;">
                            <span>Total MRP:</span>
                            <span>₹<?php echo number_format($totals->total_mrp, 2); ?></span>
                        </div>
                        <?php if ($totals->discount > 0): ?>
                            <div class="summary-row text-success" style="display: flex; justify-content: space-between; font-size: 13.5px; margin-bottom: 10px;">
                                <span>Discount (B2B Saving):</span>
                                <span>-₹<?php echo number_format($totals->discount, 2); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 13.5px; color: #a1a1aa; margin-bottom: 10px;">
                            <span>Subtotal (Excl. GST):</span>
                            <span>₹<?php echo number_format($totals->subtotal, 2); ?></span>
                        </div>
                        <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 13.5px; color: #a1a1aa; margin-bottom: 10px;">
                            <span>Estimated GST:</span>
                            <span>+ ₹<?php echo number_format($totals->total_gst, 2); ?></span>
                        </div>
                        <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 13.5px; color: #a1a1aa; margin-bottom: 10px;">
                            <span>Total Weight:</span>
                            <span><?php echo number_format($totals->total_weight, 2); ?> kg</span>
                        </div>
                        <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 13.5px; color: #a1a1aa; margin-bottom: 15px;">
                            <span>Delivery Charges:</span>
                            <span id="summary-delivery-charge">
                                <?php echo ($totals->delivery_charge == 0) ? '<span class="text-success fw-semibold">FREE</span>' : '₹' . number_format($totals->delivery_charge, 2); ?>
                            </span>
                        </div>
                        <div class="summary-row" id="expected-delivery-row" style="display: <?php echo !empty($totals->expected_delivery_date) ? 'flex' : 'none'; ?>; justify-content: space-between; font-size: 13.5px; color: #a1a1aa; margin-bottom: 15px;">
                            <span>Expected Delivery:</span>
                            <span id="summary-expected-delivery" class="text-white fw-semibold">
                                <?php echo !empty($totals->expected_delivery_date) ? htmlspecialchars($totals->expected_delivery_date) : ''; ?>
                            </span>
                        </div>

                        <!-- Grand Total -->
                        <div class="summary-row grand-total-row" style="display: flex; justify-content: space-between; font-size: 17px; font-weight: 700; color: #f4f4f5; border-top: 1px solid #27272a; padding-top: 15px; margin-bottom: 20px;">
                            <span>Grand Total:</span>
                            <span class="text-danger" id="summary-grand-total">₹<?php echo number_format($totals->grand_total, 2); ?></span>
                        </div>

                        <!-- Place Order Button -->
                        <button type="submit" form="checkoutForm" id="btnPlaceOrder" class="btn-checkout-place">
                            <i class="fa-solid fa-shield-halved"></i> SECURE PLACE ORDER
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Inline Add Address Form Card (Hidden modal structure) -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-hidden="true" style="color: #f4f4f5;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: #18181b; border: 1px solid #27272a; border-radius: 12px;">
            <div class="modal-header border-secondary">
                <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-plus-circle me-1 text-danger"></i> Add Shipping Address</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="checkoutAddressForm" onsubmit="submitCheckoutAddress(event)">
                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label class="checkout-form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control checkout-input" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="checkout-form-label">Mobile Number</label>
                                <input type="text" name="mobile" class="form-control checkout-input" maxlength="10" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="checkout-form-label">Address Line 1</label>
                                <input type="text" name="address_line1" class="form-control checkout-input" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="checkout-form-label">Address Line 2</label>
                                <input type="text" name="address_line2" class="form-control checkout-input">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="checkout-form-label">City</label>
                                <input type="text" name="city" class="form-control checkout-input" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="checkout-form-label">State</label>
                                <input type="text" name="state" class="form-control checkout-input" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label class="checkout-form-label">Pincode</label>
                                <input type="text" name="pincode" class="form-control checkout-input" maxlength="6" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" id="btnSaveCheckoutAddress" class="btn-checkout-place py-2 mt-2">Save Address</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Checkout JS orchestration -->
<script>
    // Radio Card highlighting controllers
    async function updateCheckoutTotals() {
        const addressRadio = document.querySelector('input[name="address_id"]:checked');
        const paymentRadio = document.querySelector('input[name="payment_method"]:checked');
        if (!addressRadio) return;

        const addressId = addressRadio.value;
        const paymentMethod = paymentRadio ? paymentRadio.value : 'online';

        const csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
        const csrfInput = document.querySelector('input[name="' + csrfName + '"]');
        const csrfHash = csrfInput ? csrfInput.value : '<?php echo $this->security->get_csrf_hash(); ?>';

        const formData = new FormData();
        formData.append('address_id', addressId);
        formData.append('payment_method', paymentMethod);
        formData.append(csrfName, csrfHash);

        try {
            const response = await fetch("<?php echo site_url('checkout/get_totals_ajax'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            // Refresh CSRF tokens
            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(inp => {
                inp.value = data.csrf_hash;
            });

            if (data.success) {
                const deliveryElement = document.getElementById('summary-delivery-charge');
                const grandElement = document.getElementById('summary-grand-total');
                if (deliveryElement) deliveryElement.innerHTML = data.delivery_charge_html;
                if (grandElement) grandElement.innerHTML = data.grand_total_html;

                const expectedDeliveryRow = document.getElementById('expected-delivery-row');
                const expectedDeliveryVal = document.getElementById('summary-expected-delivery');
                if (expectedDeliveryRow && expectedDeliveryVal) {
                    if (data.expected_delivery_date) {
                        expectedDeliveryVal.textContent = data.expected_delivery_date;
                        expectedDeliveryRow.style.display = 'flex';
                    } else {
                        expectedDeliveryRow.style.display = 'none';
                    }
                }
            }
        } catch (err) {
            console.error('Error updating checkout totals:', err);
        }
    }

    function selectAddress(id) {
        document.querySelectorAll('.address-radio-label').forEach(lbl => {
            lbl.classList.remove('selected');
        });
        document.getElementById('addr-label-' + id).classList.add('selected');
        updateCheckoutTotals();
    }

    function selectPayment(method) {
        document.querySelectorAll('.payment-label').forEach(lbl => {
            lbl.classList.remove('selected');
        });
        
        if (method === 'online') {
            document.getElementById('payment-online-label').classList.add('selected');
        } else {
            document.getElementById('payment-cod-label').classList.add('selected');
        }
        updateCheckoutTotals();
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCheckoutTotals();
    });

    // Modal Trigger
    const addressModal = new bootstrap.Modal(document.getElementById('addAddressModal'));
    function showAddAddressModal() {
        document.getElementById('checkoutAddressForm').reset();
        addressModal.show();
    }

    // Submit inline shipping address via AJAX
    async function submitCheckoutAddress(e) {
        e.preventDefault();
        const form = document.getElementById('checkoutAddressForm');
        const submitBtn = document.getElementById('btnSaveCheckoutAddress');
        const originalText = submitBtn.innerText;

        submitBtn.disabled = true;
        submitBtn.innerText = 'Saving...';

        try {
            const formData = new FormData(form);
            const response = await fetch("<?php echo site_url('profile/add_address'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            // Refresh CSRF tokens across page forms
            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(inp => {
                inp.value = data.csrf_hash;
            });

            submitBtn.disabled = false;
            submitBtn.innerText = originalText;

            if (data.success) {
                addressModal.hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Address Added',
                    text: data.message,
                    confirmButtonColor: '#dc2626'
                }).then(() => {
                    location.reload(); // Reload cleanly to fetch updated addresses grid
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html: data.message,
                    confirmButtonColor: '#dc2626'
                });
            }
        } catch (err) {
            console.error(err);
            submitBtn.disabled = false;
            submitBtn.innerText = originalText;
        }
    }

    // Place Order submission orchestration
    async function handleCheckoutSubmit(e) {
        e.preventDefault();

        // Ensure address is selected
        const addressChecked = document.querySelector('input[name="address_id"]:checked');
        if (!addressChecked) {
            Swal.fire({
                icon: 'warning',
                title: 'Address Required',
                text: 'Please select a shipping address before completing order.',
                confirmButtonColor: '#dc2626'
            });
            return;
        }

        const form = document.getElementById('checkoutForm');
        const submitBtn = document.getElementById('btnPlaceOrder');
        const originalHtml = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Securing Order...';

        try {
            const formData = new FormData(form);
            // Append notes
            formData.append('notes', form.elements['notes'].value);
            
            const response = await fetch("<?php echo site_url('checkout/place_order'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            // Refresh CSRF tokens
            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(inp => {
                inp.value = data.csrf_hash;
            });

            if (data.success) {
                if (data.payment_method === 'cod') {
                    // COD success popup redirect
                    Swal.fire({
                        title: 'Order Placed!',
                        text: 'Your order was successfully recorded. Redirecting to your orders...',
                        icon: 'success',
                        confirmButtonColor: '#dc2626',
                        timer: 4000,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    // Launch Razorpay Checkout Overlay
                    launchRazorpayOverlay(data);
                }
            } else {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
                Swal.fire({
                    icon: 'error',
                    title: 'Checkout Error',
                    text: data.message,
                    confirmButtonColor: '#dc2626'
                });
            }
        } catch (err) {
            console.error(err);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Could not process order request. Please try again.',
                confirmButtonColor: '#dc2626'
            });
        }
    }

    // Launch Razorpay popup
    function launchRazorpayOverlay(orderParams) {
        const options = {
            "key": orderParams.key_id,
            "amount": orderParams.amount,
            "currency": orderParams.currency,
            "name": orderParams.company_name,
            "description": orderParams.description,
            "order_id": orderParams.razorpay_order_id,
            "prefill": {
                "name": orderParams.prefill.name,
                "email": orderParams.prefill.email,
                "contact": orderParams.prefill.contact
            },
            "theme": {
                "color": "#dc2626"
            },
            "handler": async function (paymentResponse) {
                // Verify payment via server-side verification cURL
                const csrfName = "<?php echo $this->security->get_csrf_token_name(); ?>";
                const csrfHash = document.querySelector('input[name="' + csrfName + '"]').value;

                try {
                    const verificationData = new FormData();
                    verificationData.append('razorpay_payment_id', paymentResponse.razorpay_payment_id);
                    verificationData.append('razorpay_order_id', paymentResponse.razorpay_order_id);
                    verificationData.append('razorpay_signature', paymentResponse.razorpay_signature);
                    verificationData.append(csrfName, csrfHash);

                    const verifyResp = await fetch("<?php echo site_url('checkout/verify_payment'); ?>", {
                        method: 'POST',
                        body: verificationData
                    });
                    const verifyResult = await verifyResp.json();

                    // Refresh CSRF tokens
                    document.querySelectorAll('input[name="' + verifyResult.csrf_name + '"]').forEach(inp => {
                        inp.value = verifyResult.csrf_hash;
                    });

                    if (verifyResult.success) {
                        Swal.fire({
                            title: 'Payment Successful',
                            text: 'Your online payment was verified. Redirecting to your orders...',
                            icon: 'success',
                            confirmButtonColor: '#dc2626',
                            timer: 4000,
                            timerProgressBar: true
                        }).then(() => {
                            window.location.href = verifyResult.redirect;
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Verification Failed',
                            text: verifyResult.message,
                            confirmButtonColor: '#dc2626'
                        }).then(() => {
                            location.reload();
                        });
                    }
                } catch (e) {
                    console.error(e);
                    location.reload();
                }
            },
            "modal": {
                "ondismiss": async function() {
                    const csrfName = "<?php echo $this->security->get_csrf_token_name(); ?>";
                    const csrfHash = document.querySelector('input[name="' + csrfName + '"]').value;

                    Swal.fire({
                        title: 'Cancelling Order...',
                        text: 'Please wait while we restore your stock...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    try {
                        const cancelData = new FormData();
                        cancelData.append('order_id', orderParams.order_id);
                        cancelData.append(csrfName, csrfHash);

                        const cancelResp = await fetch("<?php echo site_url('checkout/cancel_pending_order'); ?>", {
                            method: 'POST',
                            body: cancelData
                        });
                        const cancelResult = await cancelResp.json();

                        // Refresh CSRF tokens
                        document.querySelectorAll('input[name="' + cancelResult.csrf_name + '"]').forEach(inp => {
                            inp.value = cancelResult.csrf_hash;
                        });

                        Swal.fire({
                            icon: 'info',
                            title: 'Payment Cancelled',
                            text: 'Online checkout payment flow was dismissed. Your order has not been placed.',
                            confirmButtonColor: '#dc2626'
                        }).then(() => {
                            location.reload();
                        });
                    } catch (e) {
                        console.error(e);
                        location.reload();
                    }
                }
            }
        };
        const rzp = new Razorpay(options);
        rzp.open();
    }
</script>
