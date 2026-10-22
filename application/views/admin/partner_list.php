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
        <h4 class="text-white fw-bold">Partners & Investors</h4>
        <p class="text-muted-custom mb-0" style="font-size: 13.5px;">Manage and review partner applications, investments, and agreements</p>
    </div>
</div>

<!-- Filters Card -->
<div class="card-dark mb-4 border-0 shadow-sm" style="background: var(--card-bg); border-radius: 12px;">
    <div class="card-body-dark p-4">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-md-5 col-lg-5">
                <div class="input-group-custom">
                    <i class="fas fa-search input-icon"></i>
                    <input type="text"
                        id="searchInput"
                        class="form-control-dark ps-5"
                        placeholder="Search partner, business, email, mobile..."
                        value=""
                        autocomplete="off">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-lg-3">
                <select id="statusFilter" class="form-control-dark">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2 col-lg-2">
                <select id="sortFilter" class="form-control-dark">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                </select>
            </div>
            <div class="col-12 col-md-2 col-lg-2 d-flex justify-content-end">
                <button id="resetFilters" class="btn-reset-custom" style="display: none;" title="Reset filters">
                    <i class="fas fa-redo me-2"></i> Reset
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Spinner -->
<div id="loadingSpinner" style="display: none; text-align: center; padding: 20px;">
    <div class="spinner-border text-danger" style="width: 2rem; height: 2rem;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="text-muted-custom mt-2 mb-0" style="font-size: 13px;">Updating list...</p>
</div>

<!-- Results counter -->
<div class="mb-3 d-flex justify-content-between align-items-center">
    <span id="resultsInfo" class="fw-medium" style="color: #d0d0d0; font-size: 13.5px;">
        Showing <?= count($partners) ?> of <?= $total_records ?> partner application(s)
    </span>
</div>

<!-- Partners Table Card -->
<div class="card-dark border-0 shadow-sm" id="partnersTableContainer" style="background: var(--card-bg); border-radius: 12px; overflow: hidden;">
    <div class="card-body-dark p-0">
        <div class="table-responsive">
            <table class="table-dark-custom mb-0 align-middle">
                <thead>
                    <tr class="border-bottom" style="border-color: var(--border-color) !important;">
                        <th class="py-3 px-4 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px; width: 60px;">#</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Partner Name</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Mobile Number</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Business Details</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Investment Details</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Status</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Created At</th>
                        <th class="py-3 px-4 text-uppercase text-muted-custom fw-bold text-end" style="font-size: 11px; letter-spacing: 0.5px; width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="partnersTableBody">
                    <?php if (!empty($partners)): ?>
                        <?php foreach ($partners as $i => $pt): ?>
                            <tr class="border-bottom transition-all" style="border-color: rgba(255, 255, 255, 0.05) !important;">
                                <td class="py-3 px-4 text-muted-custom fw-medium"><?= $i + 1 ?></td>
                                <td class="py-3 px-3">
                                    <div class="fw-bold text-white"><?= htmlspecialchars($pt->partner_name) ?></div>
                                    <div class="text-muted-custom small"><?= htmlspecialchars($pt->email) ?></div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-white fw-medium"><?= htmlspecialchars($pt->mobile_number) ?></div>
                                    <div class="mt-1">
                                        <?php if ($pt->account_active): ?>
                                            <span class="badge rounded-pill bg-success text-white px-2 py-0.5" style="font-size: 10px; font-weight: 500;"><i class="fas fa-check me-1"></i>Active</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-secondary text-white px-2 py-0.5" style="font-size: 10px; font-weight: 500;">Inactive</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-white fw-bold"><?= htmlspecialchars($pt->business_name ?? 'N/A') ?></div>
                                    <div class="text-muted-custom small"><?= ucwords(str_replace('_', ' ', $pt->partnership_type)) ?></div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-white fw-semibold">₹<?= number_format($pt->investment_amount, 2) ?></div>
                                    <div class="text-muted-custom small"><?= ucwords(str_replace('_', ' ', $pt->investment_mode)) ?></div>
                                </td>
                                <td class="py-3 px-3">
                                    <?php if ($pt->status === 'approved'): ?>
                                        <span class="badge rounded-pill bg-success text-white px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-check-circle me-1"></i>Approved</span>
                                    <?php elseif ($pt->status === 'rejected'): ?>
                                        <span class="badge rounded-pill bg-danger text-white px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-times-circle me-1"></i>Rejected</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-warning text-dark px-2.5 py-1" style="font-size:11px; font-weight: 600; letter-spacing: 0.3px;"><i class="fas fa-clock me-1"></i>Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-3 text-light-gray" style="font-size: 13px;">
                                    <?= date('Y-m-d H:i', strtotime($pt->created_at)) ?>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <?php if ($pt->status === 'approved'): ?>
                                            <button class="action-btn payment-btn" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#paymentModal"
                                                data-id="<?= $pt->id ?>"
                                                data-name="<?= htmlspecialchars($pt->partner_name) ?>"
                                                data-business="<?= htmlspecialchars($pt->business_name ?? '') ?>"
                                                data-mobile="<?= htmlspecialchars($pt->mobile_number) ?>"
                                                data-status="<?= $pt->status ?>"
                                                title="Add Payment" 
                                                style="border-color: #2e7d32; color: #2e7d32; background: rgba(46, 125, 50, 0.05);">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button class="action-btn status-btn" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#statusModal"
                                            data-id="<?= $pt->id ?>"
                                            data-name="<?= htmlspecialchars($pt->partner_name) ?>"
                                            data-status="<?= $pt->status ?>"
                                            data-active="<?= $pt->account_active ?>"
                                            data-remarks="<?= htmlspecialchars($pt->admin_remarks ?? '') ?>"
                                            title="Quick status change" 
                                            style="border-color: #ff9800; color: #ff9800; background: rgba(255, 152, 0, 0.05);">
                                            <i class="fas fa-tasks"></i>
                                        </button>
                                        <a href="<?= site_url('admin/partners/view/' . $pt->id) ?>" class="action-btn view" title="View details & logs" style="border-color: #2196f3; color: #2196f3; background: rgba(33, 150, 243, 0.05);">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= site_url('admin/partners/delete/' . $pt->id) ?>" class="action-btn delete" title="Delete Partner" onclick="return confirm('Are you sure you want to delete this partner application and all associated records?')" style="border-color: var(--primary-red); color: var(--primary-red); background: rgba(224, 16, 32, 0.05);">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding:70px 20px; color:#666;">
                                <i class="fas fa-users-cog" style="font-size:48px; margin-bottom:16px; display:block; opacity:0.3; color: var(--primary-red);"></i>
                                <p class="fw-bold text-white mb-1" style="font-size:15px;">No partner applications found</p>
                                <p style="font-size:13px; color:#999; margin:0;">Try adjusting your search query or filters.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<div id="paginationContainer" class="mt-4">
    <?= $pagination ?>
</div>

<!-- Quick Update Modal (Status Modal) -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background: var(--card-bg); border-radius: 12px; border: 1px solid var(--border-color) !important;">
            <div class="modal-header border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="modal-title text-white fw-bold" id="statusModalLabel">Update Application Status</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="font-size: 12px;"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted-custom small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Partner</label>
                        <div class="text-white fw-bold" id="modalDistName" style="font-size: 16px;"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="modalStatusSelect" class="form-label text-muted-custom small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Application Status</label>
                        <select name="status" id="modalStatusSelect" class="form-control-dark">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>

                    <div class="mb-3 form-check-custom p-3 rounded" style="background: var(--light-gray); border: 1px solid var(--border-color);">
                        <div class="form-check form-switch m-0 d-flex align-items-center justify-content-between">
                            <label class="form-check-label text-white fw-semibold small text-uppercase" for="modalActiveToggle" style="font-size: 11.5px; letter-spacing: 0.3px;">Account Active</label>
                            <input class="form-check-input" type="checkbox" name="account_active" value="1" id="modalActiveToggle" style="width: 40px; height: 20px; cursor: pointer;">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="modalRemarkInput" class="form-label text-muted-custom small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Admin Remarks</label>
                        <textarea name="admin_remarks" id="modalRemarkInput" class="form-control-dark" rows="4" placeholder="Enter reason or feedback for status change..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top p-3" style="border-color: var(--border-color) !important;">
                    <button type="button" class="btn-clear py-2 px-3 border transition-all" data-bs-dismiss="modal" style="font-size: 13px;">Cancel</button>
                    <button type="submit" class="btn-red py-2 px-4 fw-semibold transition-all" style="font-size: 13px;">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Payment Creation Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="background: var(--card-bg); border-radius: 12px; border: 1px solid var(--border-color) !important;">
            <div class="modal-header border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="modal-title text-white fw-bold" id="paymentModalLabel"><i class="fas fa-money-bill-wave text-success me-2"></i>Record Partner Payment</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="font-size: 12px;"></button>
            </div>
            <form method="POST" action="" id="paymentForm">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <div class="modal-body p-4">
                    <!-- Partner Info Header Summary -->
                    <div class="row g-3 mb-4 p-3 rounded" style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color);">
                        <div class="col-6 col-md-3">
                            <span class="info-label text-muted-custom small text-uppercase" style="font-size: 10px;">Partner ID</span>
                            <div class="text-white fw-bold mt-0.5" id="payModalPartnerId" style="font-size: 14px;"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="info-label text-muted-custom small text-uppercase" style="font-size: 10px;">Partner Name</span>
                            <div class="text-white fw-bold mt-0.5" id="payModalPartnerName" style="font-size: 14px;"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="info-label text-muted-custom small text-uppercase" style="font-size: 10px;">Business Name</span>
                            <div class="text-white fw-bold mt-0.5" id="payModalBusinessName" style="font-size: 14px;"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <span class="info-label text-muted-custom small text-uppercase" style="font-size: 10px;">Mobile & Status</span>
                            <div class="text-white fw-semibold mt-0.5" style="font-size: 13px;">
                                <span id="payModalMobile"></span>
                                <span class="badge bg-success text-white ms-1" style="font-size: 9px; vertical-align: middle;">Approved</span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Entry Fields -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="payAmount" class="form-label text-muted-custom small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Amount (₹) *</label>
                            <input type="number" step="0.01" name="amount" id="payAmount" class="form-control-dark" placeholder="e.g. 50000.00" required>
                        </div>
                        <div class="col-md-6">
                            <label for="payDate" class="form-label text-muted-custom small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Payment Date *</label>
                            <input type="date" name="payment_date" id="payDate" class="form-control-dark" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="payMode" class="form-label text-muted-custom small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Payment Mode *</label>
                            <select name="payment_mode" id="payMode" class="form-control-dark" required>
                                <option value="cash">Cash</option>
                                <option value="upi">UPI</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="cheque">Cheque</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="payType" class="form-label text-muted-custom small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Payment Type *</label>
                            <select name="payment_type" id="payType" class="form-control-dark" required>
                                <option value="investment">Investment</option>
                                <option value="refund">Refund</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="txRefContainer">
                            <label for="payTxRef" class="form-label text-muted-custom small text-uppercase fw-bold" id="txRefLabel" style="font-size: 11px; letter-spacing: 0.5px;">Transaction Reference *</label>
                            <input type="text" name="transaction_ref" id="payTxRef" class="form-control-dark" placeholder="Enter reference number">
                        </div>
                        <div class="col-md-6">
                            <label for="payStatus" class="form-label text-muted-custom small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Payment Status *</label>
                            <select name="status" id="payStatus" class="form-control-dark" required>
                                <option value="success">Success</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3" style="border-color: var(--border-color) !important;">
                    <button type="button" class="btn-clear py-2 px-3 border transition-all" data-bs-dismiss="modal" style="font-size: 13px;">Cancel</button>
                    <button type="submit" class="btn-red py-2 px-4 fw-semibold transition-all" style="font-size: 13px;">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentPage = 1;
    let searchQuery = '';
    let statusFilter = '';
    let sortFilter = 'newest';
    let csrfToken = '<?= $this->security->get_csrf_hash() ?>';
    const csrfName = '<?= $this->security->get_csrf_token_name() ?>';

    // Elements
    const searchInput = document.getElementById('searchInput');
    const statusFilterEl = document.getElementById('statusFilter');
    const sortFilterEl = document.getElementById('sortFilter');
    const resetFiltersBtn = document.getElementById('resetFilters');

    // Debounce timer for search
    let searchTimeout;
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function () {
            searchQuery = searchInput.value.trim();
            currentPage = 1;
            updateResetButton();
            loadPartners();
        }, 300);
    });

    statusFilterEl.addEventListener('change', function () {
        statusFilter = statusFilterEl.value;
        currentPage = 1;
        updateResetButton();
        loadPartners();
    });

    sortFilterEl.addEventListener('change', function () {
        sortFilter = sortFilterEl.value;
        currentPage = 1;
        updateResetButton();
        loadPartners();
    });

    resetFiltersBtn.addEventListener('click', function () {
        searchInput.value = '';
        statusFilterEl.value = '';
        sortFilterEl.value = 'newest';
        
        searchQuery = '';
        statusFilter = '';
        sortFilter = 'newest';
        currentPage = 1;

        updateResetButton();
        loadPartners();
    });

    // Delegated click handler for Pagination and Quick status modals
    document.addEventListener('click', function (event) {
        // Pagination
        const paginationBtn = event.target.closest('.pagination-btn:not(.disabled)');
        if (paginationBtn) {
            const page = paginationBtn.getAttribute('data-page');
            if (page) {
                currentPage = parseInt(page);
                loadPartners();
                const tableContainer = document.getElementById('partnersTableContainer');
                if (tableContainer) {
                    window.scrollTo({
                        top: tableContainer.getBoundingClientRect().top + window.scrollY - 100,
                        behavior: 'smooth'
                    });
                }
            }
        }

        // Quick Modal populate status-btn
        const statusBtn = event.target.closest('.status-btn');
        if (statusBtn) {
            const id = statusBtn.getAttribute('data-id');
            const name = statusBtn.getAttribute('data-name');
            const status = statusBtn.getAttribute('data-status');
            const active = parseInt(statusBtn.getAttribute('data-active'));
            const remarks = statusBtn.getAttribute('data-remarks');
            
            const modal = document.getElementById('statusModal');
            if (modal) {
                modal.querySelector('.modal-title').textContent = 'Update Status: ' + name;
                modal.querySelector('#modalDistName').textContent = name;
                modal.querySelector('form').setAttribute('action', '<?= site_url("admin/partners/update_status/") ?>' + id);
                modal.querySelector('#modalStatusSelect').value = status;
                modal.querySelector('#modalActiveToggle').checked = active === 1;
                modal.querySelector('#modalRemarkInput').value = remarks || '';
            }
        }

        // Payment modal trigger
        const paymentBtn = event.target.closest('.payment-btn');
        if (paymentBtn) {
            const id = paymentBtn.getAttribute('data-id');
            const name = paymentBtn.getAttribute('data-name');
            const business = paymentBtn.getAttribute('data-business');
            const mobile = paymentBtn.getAttribute('data-mobile');
            
            const modal = document.getElementById('paymentModal');
            if (modal) {
                modal.querySelector('#payModalPartnerId').textContent = '#' + id;
                modal.querySelector('#payModalPartnerName').textContent = name;
                modal.querySelector('#payModalBusinessName').textContent = business || 'N/A';
                modal.querySelector('#payModalMobile').textContent = mobile;
                modal.querySelector('form').setAttribute('action', '<?= site_url("admin/partners/add_payment/") ?>' + id);
                
                // Reset form values
                document.getElementById('paymentForm').reset();
                updateTxRefValidation();
            }
        }
    });

    function loadPartners() {
        showLoading();

        const formData = new FormData();
        formData.append('page', currentPage);
        formData.append('search', searchQuery);
        formData.append('status', statusFilter);
        formData.append('sort', sortFilter);
        formData.append(csrfName, csrfToken);

        fetch('<?= site_url("admin/partners/get_partners") ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(response => {
            if (response.csrf_hash) {
                csrfToken = response.csrf_hash;
                document.querySelectorAll('input[name="' + csrfName + '"]').forEach(input => {
                    input.value = csrfToken;
                });
            }
            if (response.status) {
                document.getElementById('partnersTableBody').innerHTML = response.html;
                document.getElementById('paginationContainer').innerHTML = response.pagination;

                // Update Results Counter
                if (response.total_records > 0) {
                    const start = ((response.current_page - 1) * 10) + 1;
                    const end = Math.min(response.current_page * 10, response.total_records);
                    let info = `Showing ${start}-${end} of ${response.total_records} partner application(s)`;
                    document.getElementById('resultsInfo').textContent = info;
                } else {
                    document.getElementById('resultsInfo').textContent = 'No partner applications found';
                }
            } else {
                showError('Failed to load partners.');
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            showError('Something went wrong loading partners.');
        })
        .finally(() => {
            hideLoading();
        });
    }

    function updateResetButton() {
        if (searchQuery !== '' || statusFilter !== '' || sortFilter !== 'newest') {
            resetFiltersBtn.style.display = 'inline-flex';
        } else {
            resetFiltersBtn.style.display = 'none';
        }
    }

    // Toggle transaction reference container based on payment mode
    const payModeSelect = document.getElementById('payMode');
    const txRefContainer = document.getElementById('txRefContainer');
    const payTxRefInput = document.getElementById('payTxRef');
    const txRefLabel = document.getElementById('txRefLabel');

    function updateTxRefValidation() {
        if (!payModeSelect) return;
        const mode = payModeSelect.value;
        if (mode === 'cash') {
            txRefContainer.style.display = 'none';
            payTxRefInput.disabled = true;
            payTxRefInput.required = false;
            payTxRefInput.value = '';
        } else {
            txRefContainer.style.display = 'block';
            payTxRefInput.disabled = false;
            if (mode === 'upi' || mode === 'bank_transfer') {
                txRefLabel.innerHTML = 'Transaction Reference <span class="text-danger">*</span>';
                payTxRefInput.required = true;
                payTxRefInput.placeholder = 'Enter Transaction/UTR Reference';
            } else if (mode === 'cheque') {
                txRefLabel.innerHTML = 'Cheque/Reference Number';
                payTxRefInput.required = false;
                payTxRefInput.placeholder = 'Enter Cheque Number (Optional)';
            } else {
                txRefLabel.innerHTML = 'Transaction Reference';
                payTxRefInput.required = false;
                payTxRefInput.placeholder = 'Enter Reference Details (Optional)';
            }
        }
    }

    if (payModeSelect) {
        payModeSelect.addEventListener('change', updateTxRefValidation);
    }

    function showLoading() {
        document.getElementById('loadingSpinner').style.display = 'block';
        document.getElementById('partnersTableContainer').style.opacity = '0.4';
    }

    function hideLoading() {
        document.getElementById('loadingSpinner').style.display = 'none';
        document.getElementById('partnersTableContainer').style.opacity = '1';
    }

    function showError(msg) {
        document.getElementById('partnersTableBody').innerHTML = `
            <tr>
                <td colspan="8" style="text-align:center; padding:70px 20px; color:#E01020;">
                    <i class="fas fa-exclamation-triangle" style="font-size:48px; margin-bottom:16px; display:block;"></i>
                    <p class="fw-bold text-white mb-1">${msg}</p>
                </td>
            </tr>
        `;
        document.getElementById('paginationContainer').innerHTML = '';
        document.getElementById('resultsInfo').textContent = 'Error loading data';
    }
});
</script>

<style>
    .text-muted-custom {
        color: #a0a0a0 !important;
    }
    .text-light-gray {
        color: #e0e0e0 !important;
    }
    .btn-red {
        background: var(--primary-red);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13.5px;
        transition: all 0.2s ease-in-out;
        text-align: center;
    }
    .btn-red:hover {
        background: var(--dark-red);
        color: #fff;
        transform: translateY(-1px);
    }
    .btn-clear {
        background: rgba(255,255,255,0.03);
        color: #b0b0b0;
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
    .btn-reset-custom {
        background: rgba(255, 255, 255, 0.05);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 13.5px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        transition: all 0.2s ease-in-out;
        cursor: pointer;
        height: 42px;
    }
    .btn-reset-custom:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }
    .btn-reset-custom i {
        color: var(--primary-red);
    }
    .card-dark {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
    }
    .form-control-dark {
        background: var(--light-gray);
        border: 1px solid var(--border-color);
        color: var(--white-text);
        padding: 10px 14px;
        font-size: 13.5px;
        border-radius: 8px;
        width: 100%;
        transition: border-color 0.2s ease;
    }
    .form-control-dark:focus {
        background: var(--light-gray);
        border-color: var(--primary-red);
        color: #fff;
        box-shadow: none;
        outline: none;
    }
    .input-group-custom {
        position: relative;
        width: 100%;
    }
    .input-group-custom .input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #888;
        font-size: 14px;
        z-index: 10;
    }
    .action-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        font-size: 13px;
    }
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .action-btn.status-btn:hover {
        background: #ff9800 !important;
        color: #000 !important;
        border-color: #ff9800 !important;
    }
    .action-btn.view:hover {
        background: #2196f3 !important;
        color: #fff !important;
        border-color: #2196f3 !important;
    }
    .table-dark-custom {
        width: 100%;
        color: var(--white-text);
        border-collapse: collapse;
    }
    .table-dark-custom tbody tr {
        transition: background 0.2s ease;
    }
    .table-dark-custom tbody tr:hover td {
        background: rgba(255, 255, 255, 0.025);
    }
    .custom-pagination {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }
    .pagination-container {
        display: flex;
        gap: 6px;
    }
    .pagination-btn {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        color: #999;
        border-radius: 8px;
        font-size: 13.5px;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
    }
    .pagination-btn:hover:not(.disabled) {
        border-color: var(--primary-red);
        color: var(--primary-red);
        background: rgba(224, 16, 32, 0.05);
    }
    .pagination-btn.active {
        background: var(--primary-red);
        color: #fff;
        border-color: var(--primary-red);
    }
    .pagination-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
    .pagination-dots {
        display: flex;
        align-items: center;
        color: #666;
        padding: 0 4px;
    }
    .transition-all {
        transition: all 0.2s ease-in-out;
    }
</style>
