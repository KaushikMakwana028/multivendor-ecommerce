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

<div id="ajaxAlertContainer"></div>

<div class="page-header mb-4">
    <div>
        <h4 class="text-white fw-bold">Customer List</h4>
        <p class="text-muted-custom mb-0" style="font-size: 13.5px;">View and manage registered retail customers and their purchases</p>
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
                        placeholder="Search name, mobile, email, shop, GST..."
                        value=""
                        autocomplete="off">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3 col-lg-3">
                <select id="statusFilter" class="form-control-dark">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2 col-lg-2">
                <select id="sortFilter" class="form-control-dark">
                    <option value="newest">Newest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="most_orders">Most Orders</option>
                    <option value="highest_spent">Highest Spent</option>
                    <option value="name_asc">Name (A-Z)</option>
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

<!-- Results counter & Bulk Actions -->
<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span id="resultsInfo" class="fw-medium" style="color: #d0d0d0; font-size: 13.5px;">
        <?php if (!empty($total_records) && $total_records > 0): ?>
            Showing <?= ($offset ?? 0) + 1 ?>-<?= min(($offset ?? 0) + 10, $total_records) ?> of <?= $total_records ?> customer(s)
        <?php else: ?>
            No customers found
        <?php endif; ?>
    </span>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="deleteSelectedBtn" class="btn btn-sm btn-outline-danger d-none" style="border-radius: 8px; font-weight: 600; font-size: 13px; padding: 6px 14px; border-color: rgba(224, 16, 32, 0.6); color: #ff6b6b; background: rgba(224, 16, 32, 0.1);">
            <i class="fas fa-trash-alt me-1.5"></i> Delete Selected (<span id="selectedCount">0</span>)
        </button>
        <button type="button" id="deleteAllBtn" class="btn btn-sm btn-danger" style="background: rgba(224, 16, 32, 0.2); border: 1px solid rgba(224, 16, 32, 0.5); color: #ff6b6b; border-radius: 8px; font-weight: 600; font-size: 13px; padding: 6px 14px;">
            <i class="fas fa-trash me-1.5"></i> Delete All Customers
        </button>
    </div>
</div>

<!-- Customers Table Card -->
<div class="card-dark border-0 shadow-sm" id="customersTableContainer" style="background: var(--card-bg); border-radius: 12px; overflow: hidden;">
    <div class="card-body-dark p-0">
        <div class="table-responsive">
            <table class="table-dark-custom mb-0 align-middle">
                <thead>
                    <tr class="border-bottom" style="border-color: var(--border-color) !important;">
                        <th class="py-3 px-3 text-center" style="width: 45px;">
                            <input type="checkbox" id="selectAllCheckbox" class="custom-checkbox" title="Select All">
                        </th>
                        <th class="py-3 px-4 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px; width: 60px;">#</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Customer</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Contact Info</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Address</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Orders</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Total Spent</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Status</th>
                        <th class="py-3 px-3 text-uppercase text-muted-custom fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Joined Date</th>
                        <th class="py-3 px-4 text-uppercase text-muted-custom fw-bold text-end" style="font-size: 11px; letter-spacing: 0.5px; width: 95px;">Action</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody">
                    <?php if (!empty($customers)): ?>
                        <?php foreach ($customers as $i => $cust): ?>
                            <?php 
                                $avatar_initial = strtoupper(substr($cust->name ?: 'C', 0, 1));
                                $orders_count = (int)$cust->total_orders;
                                $spent_amount = '₹ ' . number_format((float)$cust->total_spent, 2);
                                $joined_date  = !empty($cust->created_at) ? date('d M Y', strtotime($cust->created_at)) : 'N/A';
                            ?>
                            <tr class="border-bottom transition-all" style="border-color: rgba(255, 255, 255, 0.05) !important;">
                                <td class="py-3 px-3 text-center">
                                    <input type="checkbox" class="customer-checkbox custom-checkbox" value="<?= $cust->id ?>">
                                </td>
                                <td class="py-3 px-4 text-muted-custom fw-medium"><?= ($offset ?? 0) + $i + 1 ?></td>
                                <td class="py-3 px-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if (!empty($cust->image)): ?>
                                            <?php $avatar_url = (strpos($cust->image, 'http') === 0) ? $cust->image : base_url('uploads/profile/' . $cust->image); ?>
                                            <img src="<?= $avatar_url ?>" alt="<?= htmlspecialchars($cust->name) ?>" style="width:36px; height:36px; border-radius:50%; object-fit:cover; border:1px solid var(--border-color);">
                                        <?php else: ?>
                                            <div style="width:36px; height:36px; border-radius:50%; background:rgba(224, 16, 32, 0.15); color:var(--primary-red); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; border:1px solid rgba(224,16,32,0.3);">
                                                <?= $avatar_initial ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-bold text-white"><?= htmlspecialchars($cust->name ?: 'N/A') ?></div>
                                            <?php if (!empty($cust->shop_name)): ?>
                                                <div class="text-white small fw-semibold mt-0.5">
                                                    <i class="fas fa-store text-muted me-1"></i><?= htmlspecialchars($cust->shop_name) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-white fw-medium"><i class="fas fa-phone text-muted me-1" style="font-size:11px;"></i><?= htmlspecialchars($cust->mobile ?: 'N/A') ?></div>
                                    <div class="text-muted-custom small mt-0.5"><i class="fas fa-envelope text-muted me-1" style="font-size:11px;"></i><?= htmlspecialchars($cust->email ?: 'N/A') ?></div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-white" style="font-size:13px; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="<?= htmlspecialchars($cust->address ?? '') ?>">
                                        <?= !empty($cust->address) ? htmlspecialchars($cust->address) : '<span class="text-muted-custom" style="font-style:italic;">No address</span>' ?>
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge" style="background:rgba(255,255,255,0.06); color:#fff; font-size:12px; padding:6px 10px; border-radius:6px; font-weight:600;">
                                        <i class="fas fa-shopping-bag me-1 text-muted"></i><?= $orders_count ?> order<?= $orders_count != 1 ? 's' : '' ?>
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-bold" style="color:#4caf50; font-size:14px;"><?= $spent_amount ?></div>
                                </td>
                                <td class="py-3 px-3">
                                    <?php if ($cust->is_active == 1): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-size:11px; font-weight:600;"><i class="fas fa-check-circle me-1"></i>Active</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1" style="font-size:11px; font-weight:600;"><i class="fas fa-ban me-1"></i>Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-3 text-light-gray" style="font-size: 13px;"><?= $joined_date ?></td>
                                <td class="py-3 px-4 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="<?= site_url('retail/admin/customers/view/' . $cust->id) ?>" class="action-btn view" title="View Customer Details" style="border-color: #2196f3; color: #2196f3; background: rgba(33, 150, 243, 0.05);">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="action-btn delete delete-single-btn" data-id="<?= $cust->id ?>" data-name="<?= htmlspecialchars($cust->name ?: 'Customer') ?>" title="Delete Customer" style="border-color: #e01020; color: #e01020; background: rgba(224, 16, 32, 0.05);">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" style="text-align:center; padding:70px 20px; color:#666;">
                                <i class="fas fa-users" style="font-size:48px; margin-bottom:16px; display:block; opacity:0.3; color: var(--primary-red);"></i>
                                <p class="fw-bold text-white mb-1" style="font-size:15px;">No customers found</p>
                                <p style="font-size:13px; color:#8fa0c2; margin:0;">Try adjusting your search query or filters.</p>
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
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
    const selectedCountEl = document.getElementById('selectedCount');
    const deleteAllBtn = document.getElementById('deleteAllBtn');
    const customersTableBody = document.getElementById('customersTableBody');

    // Parse initial state from URL query parameters (Indexing)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('page')) {
        currentPage = parseInt(urlParams.get('page')) || 1;
    }
    if (urlParams.has('search')) {
        searchQuery = urlParams.get('search') || '';
        searchInput.value = searchQuery;
    }
    if (urlParams.has('status')) {
        statusFilter = urlParams.get('status') || '';
        statusFilterEl.value = statusFilter;
    }
    if (urlParams.has('sort')) {
        sortFilter = urlParams.get('sort') || 'newest';
        sortFilterEl.value = sortFilter;
    }
    updateResetButton();

    // SweetAlert Toast helper
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        background: '#18181b',
        color: '#ffffff',
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    // Update URL indexing without page reload
    function syncUrlParams() {
        const url = new URL(window.location.href);
        if (currentPage > 1) {
            url.searchParams.set('page', currentPage);
        } else {
            url.searchParams.delete('page');
        }
        if (searchQuery !== '') {
            url.searchParams.set('search', searchQuery);
        } else {
            url.searchParams.delete('search');
        }
        if (statusFilter !== '') {
            url.searchParams.set('status', statusFilter);
        } else {
            url.searchParams.delete('status');
        }
        if (sortFilter !== 'newest') {
            url.searchParams.set('sort', sortFilter);
        } else {
            url.searchParams.delete('sort');
        }
        window.history.pushState({ page: currentPage }, '', url.toString());
    }

    // Support browser Back/Forward navigation with AJAX
    window.addEventListener('popstate', function () {
        const params = new URLSearchParams(window.location.search);
        currentPage = parseInt(params.get('page')) || 1;
        searchQuery = params.get('search') || '';
        statusFilter = params.get('status') || '';
        sortFilter = params.get('sort') || 'newest';

        searchInput.value = searchQuery;
        statusFilterEl.value = statusFilter;
        sortFilterEl.value = sortFilter;
        updateResetButton();
        loadCustomers();
    });

    // Debounce timer for search
    let searchTimeout;
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function () {
            searchQuery = searchInput.value.trim();
            currentPage = 1;
            syncUrlParams();
            updateResetButton();
            loadCustomers();
        }, 300);
    });

    statusFilterEl.addEventListener('change', function () {
        statusFilter = statusFilterEl.value;
        currentPage = 1;
        syncUrlParams();
        updateResetButton();
        loadCustomers();
    });

    sortFilterEl.addEventListener('change', function () {
        sortFilter = sortFilterEl.value;
        currentPage = 1;
        syncUrlParams();
        updateResetButton();
        loadCustomers();
    });

    resetFiltersBtn.addEventListener('click', function () {
        searchInput.value = '';
        statusFilterEl.value = '';
        sortFilterEl.value = 'newest';
        
        searchQuery = '';
        statusFilter = '';
        sortFilter = 'newest';
        currentPage = 1;

        syncUrlParams();
        updateResetButton();
        loadCustomers();
    });

    // Delegated click handler for Pagination (Pure AJAX, never reloads page)
    document.addEventListener('click', function (event) {
        const paginationBtn = event.target.closest('.pagination-btn');
        if (paginationBtn && !paginationBtn.classList.contains('disabled')) {
            event.preventDefault();
            const page = paginationBtn.getAttribute('data-page');
            if (page) {
                currentPage = parseInt(page);
                syncUrlParams();
                loadCustomers();
                const tableContainer = document.getElementById('customersTableContainer');
                if (tableContainer) {
                    window.scrollTo({
                        top: tableContainer.getBoundingClientRect().top + window.scrollY - 100,
                        behavior: 'smooth'
                    });
                }
            }
        }
    });

    // Checkbox selection management
    function updateSelectionState() {
        const checkboxes = document.querySelectorAll('.customer-checkbox');
        const checkedBoxes = document.querySelectorAll('.customer-checkbox:checked');
        const count = checkedBoxes.length;

        if (selectedCountEl) {
            selectedCountEl.textContent = count;
        }

        if (deleteSelectedBtn) {
            if (count > 0) {
                deleteSelectedBtn.classList.remove('d-none');
            } else {
                deleteSelectedBtn.classList.add('d-none');
            }
        }

        if (selectAllCheckbox) {
            if (checkboxes.length > 0 && count === checkboxes.length) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
            } else if (count > 0) {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = false;
            }
        }
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            const checked = this.checked;
            document.querySelectorAll('.customer-checkbox').forEach(cb => {
                cb.checked = checked;
            });
            updateSelectionState();
        });
    }

    // Listen for row checkbox changes via event delegation
    if (customersTableBody) {
        customersTableBody.addEventListener('change', function (e) {
            if (e.target.classList.contains('customer-checkbox')) {
                updateSelectionState();
            }
        });

        // Single customer delete button with SweetAlert2
        customersTableBody.addEventListener('click', function (e) {
            const btn = e.target.closest('.delete-single-btn');
            if (!btn) return;

            const customerId = btn.getAttribute('data-id');
            const customerName = btn.getAttribute('data-name') || 'Customer';

            Swal.fire({
                title: 'Delete Customer?',
                html: `Are you sure you want to delete retail customer <strong>${customerName}</strong>?<br><span style="color:#a0a0a0; font-size:13px; display:inline-block; margin-top:6px;">This will remove their addresses, cart items, order history, and account.</span>`,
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
                    const formData = new FormData();
                    formData.append('id', customerId);
                    formData.append(csrfName, csrfToken);

                    executeDeleteAction('<?= site_url("retail/admin/customers/delete") ?>', formData, btn);
                }
            });
        });
    }

    // Delete selected button with SweetAlert2
    if (deleteSelectedBtn) {
        deleteSelectedBtn.addEventListener('click', function () {
            const checkedBoxes = document.querySelectorAll('.customer-checkbox:checked');
            const ids = Array.from(checkedBoxes).map(cb => cb.value);

            if (ids.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Selection',
                    text: 'Please select at least one customer using the checkboxes first.',
                    background: '#18181b',
                    color: '#ffffff',
                    confirmButtonColor: '#E01020',
                    customClass: {
                        popup: 'custom-swal-popup',
                        title: 'custom-swal-title',
                        htmlContainer: 'custom-swal-html',
                        confirmButton: 'btn-swal-confirm'
                    }
                });
                return;
            }

            Swal.fire({
                title: 'Delete Selected Customers?',
                html: `Are you sure you want to delete the <strong>${ids.length} selected retail customer(s)</strong>?<br><span style="color:#a0a0a0; font-size:13px; display:inline-block; margin-top:6px;">All associated records will be permanently removed. This action cannot be undone.</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E01020',
                cancelButtonColor: '#252528',
                confirmButtonText: `<i class="fas fa-trash-alt me-1.5"></i> Delete ${ids.length} Customer(s)`,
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
                    const formData = new FormData();
                    ids.forEach(id => formData.append('ids[]', id));
                    formData.append(csrfName, csrfToken);

                    executeDeleteAction('<?= site_url("retail/admin/customers/delete_selected") ?>', formData, deleteSelectedBtn);
                }
            });
        });
    }

    // Delete all button with SweetAlert2
    if (deleteAllBtn) {
        deleteAllBtn.addEventListener('click', function () {
            Swal.fire({
                title: 'Delete ALL Customers?',
                html: `<div style="color:#ff6b6b; font-weight:600; margin-bottom:6px;"><i class="fas fa-exclamation-triangle me-1"></i> Warning: Permanent Action</div>Are you sure you want to delete <strong>ALL registered retail customers</strong>?<br><span style="color:#a0a0a0; font-size:13px; display:inline-block; margin-top:6px;">Retailer admin accounts will not be affected.</span>`,
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#E01020',
                cancelButtonColor: '#252528',
                confirmButtonText: '<i class="fas fa-trash me-1.5"></i> Delete All Customers',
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
                    const formData = new FormData();
                    formData.append(csrfName, csrfToken);

                    executeDeleteAction('<?= site_url("retail/admin/customers/delete_all") ?>', formData, deleteAllBtn);
                }
            });
        });
    }

    function executeDeleteAction(url, formData, triggerBtn) {
        let originalContent = '';
        if (triggerBtn) {
            triggerBtn.disabled = true;
            originalContent = triggerBtn.innerHTML;
            triggerBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Deleting...';
        }

        showLoading();

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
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
                Toast.fire({
                    icon: 'success',
                    title: response.message || 'Deleted successfully.'
                });
                showAlert(response.message || 'Customer(s) deleted successfully.', 'success');
                loadCustomers();
            } else {
                Toast.fire({
                    icon: 'error',
                    title: response.message || 'Failed to delete.'
                });
                showAlert(response.message || 'Failed to delete customer(s).', 'error');
                hideLoading();
            }
        })
        .catch(err => {
            console.error('Delete error:', err);
            Toast.fire({
                icon: 'error',
                title: 'An unexpected error occurred.'
            });
            showAlert('An unexpected error occurred while deleting.', 'error');
            hideLoading();
        })
        .finally(() => {
            if (triggerBtn) {
                triggerBtn.disabled = false;
                triggerBtn.innerHTML = originalContent;
            }
        });
    }

    function showAlert(message, type) {
        const container = document.getElementById('ajaxAlertContainer');
        if (!container) return;

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert-custom ${type === 'success' ? 'alert-success-custom' : 'alert-danger-custom'} mb-3`;
        alertDiv.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
            <span>${message}</span>
        `;
        container.innerHTML = '';
        container.appendChild(alertDiv);

        setTimeout(() => {
            alertDiv.style.opacity = '0';
            alertDiv.style.transition = 'opacity 0.5s';
            setTimeout(() => { alertDiv.remove(); }, 500);
        }, 4000);
    }

    // Core Fetch call for dynamic update
    function loadCustomers() {
        showLoading();

        const formData = new FormData();
        formData.append('page', currentPage);
        formData.append('search', searchQuery);
        formData.append('status', statusFilter);
        formData.append('sort', sortFilter);
        formData.append(csrfName, csrfToken);

        fetch('<?= site_url("retail/admin/customers/get_customers") ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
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
                document.getElementById('customersTableBody').innerHTML = response.html;
                document.getElementById('paginationContainer').innerHTML = response.pagination;

                // Update Results Counter with correct pagination range
                if (response.total_records > 0) {
                    const start = ((response.current_page - 1) * 10) + 1;
                    const end = Math.min(response.current_page * 10, response.total_records);
                    let info = `Showing ${start}-${end} of ${response.total_records} customer(s)`;
                    document.getElementById('resultsInfo').textContent = info;
                } else {
                    document.getElementById('resultsInfo').textContent = 'No customers found';
                }

                // Reset selection
                updateSelectionState();
            } else {
                showError('Failed to load customers.');
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            showError('Something went wrong loading customers.');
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

    function showLoading() {
        document.getElementById('loadingSpinner').style.display = 'block';
        document.getElementById('customersTableContainer').style.opacity = '0.4';
    }

    function hideLoading() {
        document.getElementById('loadingSpinner').style.display = 'none';
        document.getElementById('customersTableContainer').style.opacity = '1';
    }

    function showError(msg) {
        document.getElementById('customersTableBody').innerHTML = `
            <tr>
                <td colspan="10" style="text-align:center; padding:70px 20px; color:#E01020;">
                    <i class="fas fa-exclamation-triangle" style="font-size:48px; margin-bottom:16px; display:block;"></i>
                    <p class="fw-bold text-white mb-1">${msg}</p>
                </td>
            </tr>
        `;
        document.getElementById('paginationContainer').innerHTML = '';
        document.getElementById('resultsInfo').textContent = 'Error loading data';
        updateSelectionState();
    }
});
</script>

<style>
    .text-muted-custom {
        color: #8fa0c2 !important;
    }
    .text-light-gray {
        color: #e0e0e0 !important;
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
        color: #8fa0c2;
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
        text-decoration: none;
    }
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .action-btn.view:hover {
        background: #2196f3 !important;
        color: #fff !important;
        border-color: #2196f3 !important;
    }
    .action-btn.delete:hover {
        background: #e01020 !important;
        color: #fff !important;
        border-color: #e01020 !important;
    }

    .custom-checkbox {
        width: 17px;
        height: 17px;
        accent-color: var(--primary-red);
        cursor: pointer;
        border-radius: 4px;
        vertical-align: middle;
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
        color: #8fa0c2;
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
