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

<div class="card-dark" style="margin-bottom: 20px;">
    <div class="card-body-dark">
        <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">

            <!-- Search -->
            <div style="flex: 2; min-width: 250px;">
                <input type="text"
                       id="searchInput"
                       class="form-control-dark"
                       placeholder="Search by req number, customer, order ID, product..."
                       autocomplete="off">
            </div>

            <!-- Request Type Filter -->
            <div>
                <select id="requestTypeFilter" class="form-control-dark" style="min-width: 140px;">
                    <option value="">All Types</option>
                    <option value="refund">Refund</option>
                    <option value="replacement">Replacement</option>
                </select>
            </div>

            <!-- Damage Reason Filter -->
            <div>
                <select id="damageReasonFilter" class="form-control-dark" style="min-width: 160px; max-width: 200px;">
                    <option value="">All Reasons</option>
                    <option value="Product Damaged">Product Damaged</option>
                    <option value="Broken Product">Broken Product</option>
                    <option value="Defective Product">Defective Product</option>
                    <option value="Damaged During Delivery">Damaged During Delivery</option>
                    <option value="Wrong Product Received">Wrong Product Received</option>
                    <option value="Missing Parts / Accessories">Missing Parts / Accessories</option>
                    <option value="Product Not Working">Product Not Working</option>
                    <option value="Packaging Damaged">Packaging Damaged</option>
                    <option value="Product Quality Issue">Product Quality Issue</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <select id="statusFilter" class="form-control-dark" style="min-width: 150px;">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="under_review">Under Review</option>
                    <option value="approved">Approved</option>
                    <option value="refund_processing">Refund Processing</option>
                    <option value="refunded">Refunded</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <!-- Date Range Filters -->
            <div style="display: flex; gap: 8px; align-items: center; min-width: 280px;">
                <input type="date" id="startDateFilter" class="form-control-dark" style="padding: 8px 10px;" title="Start Date">
                <span style="color:#666;">to</span>
                <input type="date" id="endDateFilter" class="form-control-dark" style="padding: 8px 10px;" title="End Date">
            </div>

            <!-- Clear Filters -->
            <button id="clearFilters" class="btn-clear" style="display: none;">
                <i class="fas fa-times"></i> Clear
            </button>

            <!-- Results Info -->
            <div style="margin-left: auto; color: #999; font-size: 14px;">
                <span id="resultsInfo">Loading...</span>
            </div>

        </div>
    </div>
</div>

<!-- Loading Spinner -->
<div id="loadingSpinner" style="display: none; text-align: center; padding: 50px;">
    <div class="spinner-border" style="color: var(--primary-red);" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p style="color: #999; margin-top: 15px;">Loading requests...</p>
</div>

<!-- Requests Table -->
<div class="card-dark" id="requestsTableContainer">
    <div class="card-body-dark" style="padding:0;">
        <div class="table-responsive">
            <table class="table-dark-custom">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Request Number</th>
                        <th>Customer</th>
                        <th>Order</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Type</th>
                        <th>Damage Reason</th>
                        <th>Date & Time</th>
                        <th>Refund Amount</th>
                        <th>Status</th>
                        <th style="width: 90px;">Actions</th>
                    </tr>
                </thead>
                <tbody id="requestsTableBody">
                    <!-- Loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination Container -->
<div id="paginationContainer" style="margin-top: 20px;"></div>

<style>
    /* Status Badges */
    .order-status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
        letter-spacing: 0.3px;
    }

    .badge-pending {
        background: rgba(255, 193, 7, 0.15);
        color: #ffc107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .badge-confirmed {
        background: rgba(33, 150, 243, 0.15);
        color: #42a5f5;
        border: 1px solid rgba(33, 150, 243, 0.3);
    }

    .badge-processing {
        background: rgba(156, 39, 176, 0.15);
        color: #ab47bc;
        border: 1px solid rgba(156, 39, 176, 0.3);
    }

    .badge-shipped {
        background: rgba(255, 152, 0, 0.15);
        color: #ffa726;
        border: 1px solid rgba(255, 152, 0, 0.3);
    }

    .badge-delivered {
        background: rgba(76, 175, 80, 0.15);
        color: #81c784;
        border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .badge-cancelled {
        background: rgba(244, 67, 54, 0.15);
        color: #e57373;
        border: 1px solid rgba(244, 67, 54, 0.3);
    }

    /* Form Dark Elements */
    .form-control-dark {
        background: var(--light-gray);
        border: 1px solid var(--border-color);
        color: var(--white-text);
        padding: 10px 15px;
        border-radius: 6px;
        width: 100%;
    }

    .form-control-dark:focus {
        outline: none;
        border-color: var(--primary-red);
        background: var(--card-bg);
    }

    .btn-clear {
        background: var(--light-gray);
        border: 1px solid var(--border-color);
        color: var(--white-text);
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-clear:hover {
        background: var(--primary-red);
        border-color: var(--primary-red);
    }

    #requestsTableContainer {
        min-height: 400px;
        transition: opacity 0.3s;
    }

    .spinner-border {
        width: 3rem;
        height: 3rem;
        border: 0.3em solid currentColor;
        border-right-color: transparent;
        border-radius: 50%;
        animation: spinner-border 0.75s linear infinite;
        display: inline-block;
    }

    @keyframes spinner-border {
        to {
            transform: rotate(360deg);
        }
    }

    .custom-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 20px 0;
    }

    .pagination-container {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .pagination-btn {
        min-width: 40px;
        height: 40px;
        border: 1px solid var(--border-color);
        background: var(--card-bg);
        color: var(--white-text);
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 12px;
    }

    .pagination-btn:hover:not(.disabled) {
        background: var(--primary-red);
        border-color: var(--primary-red);
        transform: translateY(-2px);
    }

    .pagination-btn.active {
        background: var(--primary-red);
        border-color: var(--primary-red);
        font-weight: 600;
    }

    .pagination-btn.disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }

    .pagination-dots {
        color: #666;
        padding: 0 8px;
        font-weight: 600;
    }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    var csrfToken = '<?= $this->security->get_csrf_hash(); ?>';

    $(document).ready(function() {
        let currentPage = 1;
        let searchQuery = '';
        let requestType = '';
        let damageReason = '';
        let statusFilter = '';
        let startDate = '';
        let endDate = '';
        let searchTimeout = null;

        // Initial load
        loadRequests();

        // Search with debounce
        $('#searchInput').on('keyup', function() {
            clearTimeout(searchTimeout);
            const value = $(this).val().trim();
            searchTimeout = setTimeout(function() {
                searchQuery = value;
                currentPage = 1;
                loadRequests();
                updateClearButton();
            }, 500);
        });

        // Request Type filter
        $('#requestTypeFilter').on('change', function() {
            requestType = $(this).val();
            currentPage = 1;
            loadRequests();
            updateClearButton();
        });

        // Damage Reason filter
        $('#damageReasonFilter').on('change', function() {
            damageReason = $(this).val();
            currentPage = 1;
            loadRequests();
            updateClearButton();
        });

        // Status filter
        $('#statusFilter').on('change', function() {
            statusFilter = $(this).val();
            currentPage = 1;
            loadRequests();
            updateClearButton();
        });

        // Start Date filter
        $('#startDateFilter').on('change', function() {
            startDate = $(this).val();
            currentPage = 1;
            loadRequests();
            updateClearButton();
        });

        // End Date filter
        $('#endDateFilter').on('change', function() {
            endDate = $(this).val();
            currentPage = 1;
            loadRequests();
            updateClearButton();
        });

        // Clear filters
        $('#clearFilters').on('click', function() {
            $('#searchInput').val('');
            $('#requestTypeFilter').val('');
            $('#damageReasonFilter').val('');
            $('#statusFilter').val('');
            $('#startDateFilter').val('');
            $('#endDateFilter').val('');
            searchQuery = '';
            requestType = '';
            damageReason = '';
            statusFilter = '';
            startDate = '';
            endDate = '';
            currentPage = 1;
            $(this).hide();
            loadRequests();
        });

        // Pagination click
        $(document).on('click', '.pagination-btn:not(.disabled)', function() {
            const page = $(this).data('page');
            if (page) {
                currentPage = page;
                loadRequests();
                $('html, body').animate({
                    scrollTop: $('#requestsTableContainer').offset().top - 100
                }, 300);
            }
        });

        // Load requests function
        function loadRequests() {
            showLoading();

            $.ajax({
                url: '<?= site_url("admin/damage_refund/get_requests") ?>',
                type: 'POST',
                data: {
                    page: currentPage,
                    search: searchQuery,
                    request_type: requestType,
                    damage_reason: damageReason,
                    status: statusFilter,
                    start_date: startDate,
                    end_date: endDate,
                    csrf_test_name: csrfToken
                },
                dataType: 'json',
                success: function(response) {
                    if (response.csrf_hash) {
                        csrfToken = response.csrf_hash;
                    }
                    
                    if (response.status) {
                        $('#requestsTableBody').html(response.html);
                        $('#paginationContainer').html(response.pagination);
                        
                        // Update result count
                        const count = response.total_records;
                        $('#resultsInfo').text(`${count} request${count !== 1 ? 's' : ''} found`);
                    } else {
                        $('#requestsTableBody').html('<tr><td colspan="12" class="text-center text-danger">Failed to load data.</td></tr>');
                        $('#paginationContainer').html('');
                        $('#resultsInfo').text('Error');
                    }
                    hideLoading();
                },
                error: function() {
                    $('#requestsTableBody').html('<tr><td colspan="12" class="text-center text-danger">Server communication error.</td></tr>');
                    $('#paginationContainer').html('');
                    $('#resultsInfo').text('Error');
                    hideLoading();
                }
            });
        }

        function showLoading() {
            $('#requestsTableContainer').css('opacity', '0.4');
            $('#loadingSpinner').show();
        }

        function hideLoading() {
            $('#requestsTableContainer').css('opacity', '1');
            $('#loadingSpinner').hide();
        }

        function updateClearButton() {
            if (searchQuery !== '' || requestType !== '' || damageReason !== '' || statusFilter !== '' || startDate !== '' || endDate !== '') {
                $('#clearFilters').show();
            } else {
                $('#clearFilters').hide();
            }
        }
    });
</script>
