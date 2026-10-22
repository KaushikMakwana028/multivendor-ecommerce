<?php if ($this->session->flashdata('success')): ?>
    <div class="alert-custom alert-success-custom">
        <i class="fas fa-check-circle"></i>
        <?= $this->session->flashdata('success') ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert-custom alert-danger-custom">
        <i class="fas fa-exclamation-circle"></i>
        <?= $this->session->flashdata('error') ?>
    </div>
<?php endif; ?>

<div class="page-header mb-4">
    <div>
        <h4 class="text-white fw-bold">Customer Details</h4>
        <p class="text-muted-custom mb-0" style="font-size: 13.5px;">View complete customer profile, saved addresses, and order history</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" id="btnDeleteCustomer" class="btn-clear py-2 px-3 border transition-all text-danger" style="border-color: rgba(224, 16, 32, 0.4) !important; cursor: pointer;" title="Delete Customer">
            <i class="fas fa-trash-alt me-1"></i> Delete Customer
        </button>
        <a href="<?= site_url('retail/admin/customers') ?>" class="btn-clear py-2 px-3 border transition-all">
            <i class="fas fa-arrow-left me-1"></i> Back to List
        </a>
    </div>
</div>

<!-- Stats Counter Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-dark border-0 p-3 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted-custom text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Total Orders</div>
                    <div class="text-white fw-bold mt-1" style="font-size: 22px;"><?= $total_orders ?></div>
                </div>
                <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(33, 150, 243, 0.12); color: #2196f3; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-dark border-0 p-3 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted-custom text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Total Spent</div>
                    <div class="fw-bold mt-1" style="font-size: 22px; color: #4caf50;">₹ <?= number_format($total_spent, 2) ?></div>
                </div>
                <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(76, 175, 80, 0.12); color: #4caf50; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fas fa-rupee-sign"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-dark border-0 p-3 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted-custom text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Delivered</div>
                    <div class="text-white fw-bold mt-1" style="font-size: 22px; color: #81c784;"><?= $completed_orders ?></div>
                </div>
                <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(129, 199, 132, 0.12); color: #81c784; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-dark border-0 p-3 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted-custom text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Cancelled</div>
                    <div class="text-white fw-bold mt-1" style="font-size: 22px; color: #ff6b6b;"><?= $cancelled_orders ?></div>
                </div>
                <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(224, 16, 32, 0.12); color: var(--primary-red); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Details, Addresses & Orders -->
    <div class="col-12 col-lg-8">
        <!-- Personal and Contact Information -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-user text-danger me-2"></i> Personal & Profile Information</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Customer Name</span>
                            <span class="info-val text-white fw-bold" style="font-size: 15.5px;"><?= htmlspecialchars($customer->name ?: 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Mobile Number</span>
                            <span class="info-val text-white fw-semibold">
                                <a href="tel:<?= htmlspecialchars($customer->mobile) ?>" class="text-white text-decoration-none">
                                    <i class="fas fa-phone-alt text-muted-custom me-1" style="font-size:12px;"></i><?= htmlspecialchars($customer->mobile ?: 'N/A') ?>
                                </a>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Email Address</span>
                            <span class="info-val text-white">
                                <a href="mailto:<?= htmlspecialchars($customer->email) ?>" class="text-white text-decoration-none">
                                    <i class="fas fa-envelope text-muted-custom me-1" style="font-size:12px;"></i><?= htmlspecialchars($customer->email ?: 'N/A') ?>
                                </a>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Account Status</span>
                            <span class="info-val">
                                <?php if ($customer->is_active == 1): ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-size: 11px; font-weight: 600;"><i class="fas fa-check-circle me-1"></i>Active</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1" style="font-size: 11px; font-weight: 600;"><i class="fas fa-ban me-1"></i>Inactive</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Shop / Business Name</span>
                            <span class="info-val text-white fw-medium"><?= !empty($customer->shop_name) ? htmlspecialchars($customer->shop_name) : '<span class="text-muted-custom" style="font-style:italic;">Not Specified</span>' ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">GST Number</span>
                            <span class="info-val fw-mono text-white"><?= !empty($customer->gst_number) ? htmlspecialchars($customer->gst_number) : '<span class="text-muted-custom" style="font-style:italic;">Not Provided</span>' ?></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-group">
                            <span class="info-label">Profile Address</span>
                            <span class="info-val text-white" style="line-height: 1.5;"><?= !empty($customer->address) ? nl2br(htmlspecialchars($customer->address)) : '<span class="text-muted-custom" style="font-style:italic;">No profile address added</span>' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Saved Delivery Addresses -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4 d-flex justify-content-between align-items-center" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-map-marked-alt text-danger me-2"></i> Saved Addresses (<?= count($addresses) ?>)</h6>
            </div>
            <div class="card-body-dark p-4">
                <?php if (!empty($addresses)): ?>
                    <div class="row g-3">
                        <?php foreach ($addresses as $addr): ?>
                            <div class="col-md-6">
                                <div class="p-3 rounded h-100 position-relative" style="background: var(--light-gray); border: 1px solid var(--border-color);">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="fw-bold text-white" style="font-size: 14px;"><?= htmlspecialchars($addr->full_name) ?></span>
                                        <?php if ($addr->is_default): ?>
                                            <span class="badge bg-danger text-white px-2 py-0.5" style="font-size: 10px; font-weight: 600;">Default</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-muted-custom small mb-2"><i class="fas fa-phone-alt me-1" style="font-size: 10px;"></i><?= htmlspecialchars($addr->mobile) ?></div>
                                    <div class="text-light-gray small" style="line-height: 1.4;">
                                        <?= htmlspecialchars($addr->address_line1) ?><br>
                                        <?php if (!empty($addr->address_line2)): ?>
                                            <?= htmlspecialchars($addr->address_line2) ?><br>
                                        <?php endif; ?>
                                        <?php if (!empty($addr->landmark)): ?>
                                            <span class="text-muted-custom">Landmark:</span> <?= htmlspecialchars($addr->landmark) ?><br>
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($addr->city) ?></strong>, <?= htmlspecialchars($addr->state) ?> - <strong><?= htmlspecialchars($addr->pincode) ?></strong><br>
                                        <?= htmlspecialchars($addr->country ?? 'India') ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted-custom">
                        <i class="fas fa-map-marker-slash" style="font-size: 32px; opacity: 0.3; margin-bottom: 8px; display: block;"></i>
                        <p class="mb-0" style="font-style: italic;">No saved delivery addresses found for this customer.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Orders History -->
        <div class="card-dark border-0 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4 d-flex justify-content-between align-items-center" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-history text-danger me-2"></i> Order History (<?= count($orders) ?>)</h6>
            </div>
            <div class="card-body-dark p-0">
                <?php if (!empty($orders)): ?>
                    <div class="table-responsive">
                        <table class="table-dark-custom mb-0 align-middle">
                            <thead>
                                <tr class="border-bottom" style="border-color: var(--border-color) !important;">
                                    <th class="py-3 px-4 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Order #</th>
                                    <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Items</th>
                                    <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Amount</th>
                                    <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Payment</th>
                                    <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Status</th>
                                    <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Date</th>
                                    <th class="py-3 px-4 text-uppercase text-muted-custom fw-bold text-end" style="font-size: 11px; letter-spacing: 0.5px; width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $ord): ?>
                                    <?php
                                        $payment_badge = ($ord->payment_status === 'paid')
                                            ? '<span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 10px; font-weight: 600;">Paid</span>'
                                            : (($ord->payment_status === 'failed')
                                                ? '<span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5" style="font-size: 10px; font-weight: 600;">Failed</span>'
                                                : '<span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2 py-0.5" style="font-size: 10px; font-weight: 600;">Pending</span>');

                                        $status_badges = [
                                            'pending'          => '<span class="badge rounded-pill bg-warning text-dark px-2.5 py-1" style="font-size: 10.5px; font-weight: 600;">Pending</span>',
                                            'confirmed'        => '<span class="badge rounded-pill bg-info text-dark px-2.5 py-1" style="font-size: 10.5px; font-weight: 600;">Confirmed</span>',
                                            'processing'       => '<span class="badge rounded-pill bg-primary text-white px-2.5 py-1" style="font-size: 10.5px; font-weight: 600;">Processing</span>',
                                            'shipped'          => '<span class="badge rounded-pill bg-info text-white px-2.5 py-1" style="font-size: 10.5px; font-weight: 600;">Shipped</span>',
                                            'out_for_delivery' => '<span class="badge rounded-pill bg-warning text-dark px-2.5 py-1" style="font-size: 10.5px; font-weight: 600;">Out for Delivery</span>',
                                            'delivered'        => '<span class="badge rounded-pill bg-success text-white px-2.5 py-1" style="font-size: 10.5px; font-weight: 600;"><i class="fas fa-check-circle me-1"></i>Delivered</span>',
                                            'cancelled'        => '<span class="badge rounded-pill bg-danger text-white px-2.5 py-1" style="font-size: 10.5px; font-weight: 600;"><i class="fas fa-times-circle me-1"></i>Cancelled</span>',
                                        ];
                                        $status_badge = $status_badges[$ord->status] ?? '<span class="badge bg-secondary">' . ucfirst($ord->status) . '</span>';
                                    ?>
                                    <tr class="border-bottom transition-all" style="border-color: rgba(255, 255, 255, 0.05) !important;">
                                        <td class="py-3 px-4">
                                            <div class="fw-bold text-white"><?= htmlspecialchars($ord->order_number) ?></div>
                                            <div class="text-muted-custom" style="font-size: 11px; text-transform: uppercase;">
                                                <?= ($ord->payment_method === 'cod') ? 'COD' : 'Online' ?>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="badge" style="background:rgba(255,255,255,0.06); color:#fff; font-size:11px; padding:4px 8px; border-radius:6px;">
                                                <?= (int)$ord->total_items ?> item<?= (int)$ord->total_items > 1 ? 's' : '' ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <div class="fw-bold" style="color:#4caf50; font-size: 13.5px;">₹ <?= number_format($ord->total_amount, 2) ?></div>
                                        </td>
                                        <td class="py-3 px-3">
                                            <?= $payment_badge ?>
                                        </td>
                                        <td class="py-3 px-3">
                                            <?= $status_badge ?>
                                        </td>
                                        <td class="py-3 px-3 text-light-gray" style="font-size: 12.5px;">
                                            <?= date('d M Y, h:i A', strtotime($ord->created_at)) ?>
                                        </td>
                                        <td class="py-3 px-4 text-end">
                                            <a href="<?= site_url('retail/admin/order/view/' . $ord->id) ?>" class="action-btn view" title="View Order" style="border-color: #2196f3; color: #2196f3; background: rgba(33, 150, 243, 0.05);">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted-custom">
                        <i class="fas fa-shopping-bag" style="font-size: 42px; opacity: 0.25; margin-bottom: 12px; display: block;"></i>
                        <p class="mb-0 fw-medium">No orders placed by this customer yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Customer Card & Meta -->
    <div class="col-12 col-lg-4">
        <!-- Profile Card -->
        <div class="card-dark border-0 mb-4 shadow-sm text-center p-4">
            <div class="d-flex justify-content-center mb-3">
                <?php if (!empty($customer->image)): ?>
                    <?php $avatar_url = (strpos($customer->image, 'http') === 0) ? $customer->image : base_url('uploads/profile/' . $customer->image); ?>
                    <img src="<?= $avatar_url ?>" alt="<?= htmlspecialchars($customer->name) ?>" style="width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-red);">
                <?php else: ?>
                    <div style="width: 90px; height: 90px; border-radius: 50%; background: rgba(224, 16, 32, 0.15); color: var(--primary-red); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 32px; border: 3px solid var(--primary-red);">
                        <?= strtoupper(substr($customer->name ?: 'C', 0, 1)) ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <h5 class="text-white fw-bold mb-1"><?= htmlspecialchars($customer->name ?: 'Customer #' . $customer->id) ?></h5>
            <?php if (!empty($customer->shop_name)): ?>
                <p class="text-danger fw-semibold mb-2" style="font-size: 13.5px;"><i class="fas fa-store me-1"></i><?= htmlspecialchars($customer->shop_name) ?></p>
            <?php endif; ?>

            <div class="mb-3">
                <?php if ($customer->is_active == 1): ?>
                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1" style="font-size: 11px; font-weight: 600;"><i class="fas fa-check-circle me-1"></i>Active Customer</span>
                <?php else: ?>
                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-1" style="font-size: 11px; font-weight: 600;"><i class="fas fa-ban me-1"></i>Inactive</span>
                <?php endif; ?>
            </div>

            <hr style="border-color: var(--border-color); margin: 15px 0;">

            <div class="text-start">
                <div class="mb-2.5">
                    <span class="info-label">Customer ID</span>
                    <div class="text-white fw-semibold">#RCUST-<?= str_pad($customer->id, 5, '0', STR_PAD_LEFT) ?></div>
                </div>
                <div class="mb-2.5">
                    <span class="info-label">Registered On</span>
                    <div class="text-white fw-medium"><?= !empty($customer->created_at) ? date('d M Y, h:i A', strtotime($customer->created_at)) : 'N/A' ?></div>
                </div>
                <div class="mb-0">
                    <span class="info-label">Last Profile Update</span>
                    <div class="text-white fw-medium"><?= !empty($customer->updated_at) ? date('d M Y, h:i A', strtotime($customer->updated_at)) : 'N/A' ?></div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="card-dark border-0 shadow-sm p-4">
            <h6 class="text-white fw-bold mb-3"><i class="fas fa-bolt text-danger me-2"></i> Quick Communication</h6>
            <div class="d-grid gap-2">
                <?php if (!empty($customer->mobile)): ?>
                    <a href="tel:<?= htmlspecialchars($customer->mobile) ?>" class="btn-clear py-2 px-3 fw-semibold text-white text-center">
                        <i class="fas fa-phone-alt me-2 text-success"></i> Call Customer
                    </a>
                    <a href="https://wa.me/91<?= preg_replace('/[^0-9]/', '', $customer->mobile) ?>" target="_blank" class="btn-clear py-2 px-3 fw-semibold text-white text-center">
                        <i class="fab fa-whatsapp me-2 text-success"></i> WhatsApp Message
                    </a>
                <?php endif; ?>
                <?php if (!empty($customer->email)): ?>
                    <a href="mailto:<?= htmlspecialchars($customer->email) ?>" class="btn-clear py-2 px-3 fw-semibold text-white text-center">
                        <i class="fas fa-envelope me-2 text-info"></i> Send Email
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .card-dark {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
    }
    .card-header-dark {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-color);
    }
    .card-body-dark {
        padding: 20px;
    }
    .btn-clear {
        background: rgba(255,255,255,0.03);
        color: #8fa0c2;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s ease-in-out;
    }
    .btn-clear:hover {
        background: rgba(255,255,255,0.08);
        color: #fff;
        border-color: #555;
    }
    .fw-mono {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    }
    
    .info-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .text-muted-custom {
        color: #8fa0c2 !important;
    }
    .info-label {
        color: #8fa0c2;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .info-val {
        font-size: 14px;
        color: #fff;
        word-break: break-word;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: transparent;
        color: #8fa0c2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        font-size: 12px;
    }
    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .action-btn.view:hover {
        border-color: #2196f3;
        color: #fff !important;
        background: #2196f3 !important;
    }
    
    .table-dark-custom {
        width: 100%;
        color: var(--white-text);
        border-collapse: collapse;
    }
    .table-dark-custom tbody tr:hover td {
        background: rgba(255, 255, 255, 0.025);
    }

    .transition-all {
        transition: all 0.2s ease-in-out;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('btnDeleteCustomer');
    if (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Delete Customer?',
                html: `Are you sure you want to delete retail customer <strong><?= htmlspecialchars($customer->name ?: 'Customer') ?></strong>?<br><span style="color:#a0a0a0; font-size:13px; display:inline-block; margin-top:6px;">This will remove their addresses, cart items, order history, and account.</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E01020',
                cancelButtonColor: '#252528',
                confirmButtonText: '<i class="fas fa-trash-alt me-1.5"></i> Yes, Delete',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'custom-swal-popup',
                    title: 'custom-swal-title',
                    htmlContainer: 'custom-swal-html',
                    confirmButton: 'btn-swal-confirm',
                    cancelButton: 'btn-swal-cancel'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= site_url("retail/admin/customers/delete/" . $customer->id) ?>';
                }
            });
        });
    }
});
</script>
