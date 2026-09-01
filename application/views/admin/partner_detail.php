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

<div class="page-header mb-3">
    <div>
        <h4 class="text-white fw-bold mb-1">Partner Application Details</h4>
        <p class="text-muted-custom mb-0">Review profile information, discuss investments, draft agreements, and manage status</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url('admin/partners/delete/' . $partner->id) ?>" class="btn-clear text-danger" onclick="return confirm('Are you sure you want to delete this partner application and all associated records?')" title="Delete Partner" style="border-color: rgba(224, 16, 32, 0.4) !important;">
            <i class="fas fa-trash-alt me-1"></i> Delete
        </a>
        <a href="<?= site_url('admin/partners') ?>" class="btn-clear">
            <i class="fas fa-arrow-left me-1"></i> Back to List
        </a>
    </div>
</div>

<?php
// Precompute a few display values used across the summary strip
$status_map = [
    'pending'  => ['label' => 'Pending',  'class' => 'status-pending',  'icon' => 'fa-clock'],
    'approved' => ['label' => 'Approved', 'class' => 'status-approved', 'icon' => 'fa-check-circle'],
    'rejected' => ['label' => 'Rejected', 'class' => 'status-rejected', 'icon' => 'fa-times-circle'],
];
$cur_status = $status_map[$partner->status] ?? $status_map['pending'];
$initial = strtoupper(substr(trim($partner->partner_name), 0, 1));
?>

<!-- Profile Summary Strip -->
<div class="profile-strip mb-3">
    <div class="profile-strip-left">
        <div class="avatar-circle"><?= htmlspecialchars($initial) ?></div>
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h5 class="text-white fw-bold mb-0"><?= htmlspecialchars($partner->partner_name) ?></h5>
                <span class="status-pill <?= $cur_status['class'] ?>"><i class="fas <?= $cur_status['icon'] ?>"></i> <?= $cur_status['label'] ?></span>
                <?php if ($partner->account_active): ?>
                    <span class="status-pill status-active-pill"><i class="fas fa-bolt"></i> Active</span>
                <?php else: ?>
                    <span class="status-pill status-inactive-pill"><i class="fas fa-moon"></i> Inactive</span>
                <?php endif; ?>
            </div>
            <div class="profile-strip-meta">
                <span><i class="fas fa-briefcase"></i> <?= htmlspecialchars($partner->business_name ?? 'N/A') ?></span>
                <span class="dot">&bull;</span>
                <span><i class="fas fa-envelope"></i> <?= htmlspecialchars($partner->email) ?></span>
                <span class="dot">&bull;</span>
                <span><i class="fas fa-phone"></i> <?= htmlspecialchars($partner->mobile_number) ?></span>
            </div>
        </div>
    </div>
    <div class="profile-strip-right">
        <div class="mini-stat">
            <span class="mini-stat-label">Investment Amount</span>
            <span class="mini-stat-val">&#8377;<?= number_format($partner->investment_amount, 0) ?></span>
        </div>
        <div class="mini-stat">
            <span class="mini-stat-label">Total Received</span>
            <span class="mini-stat-val text-success-custom">&#8377;<?= number_format($total_successful_payments, 0) ?></span>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Main Tabbed Content (full width) -->
    <div class="col-12">
        <div class="card-dark border-0 shadow-sm main-card">
            <!-- Tab Nav -->
            <div class="tab-nav-wrap">
                <ul class="nav tab-nav" id="partnerTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="tab-btn active" id="tab-overview-btn" data-bs-toggle="tab" data-bs-target="#tab-overview" type="button" role="tab">
                            <i class="fas fa-user"></i> Overview
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="tab-btn" id="tab-docs-btn" data-bs-toggle="tab" data-bs-target="#tab-docs" type="button" role="tab">
                            <i class="fas fa-file-pdf"></i> Documents
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="tab-btn" id="tab-agreement-btn" data-bs-toggle="tab" data-bs-target="#tab-agreement" type="button" role="tab">
                            <i class="fas fa-file-contract"></i> Agreement
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="tab-btn" id="tab-payments-btn" data-bs-toggle="tab" data-bs-target="#tab-payments" type="button" role="tab">
                            <i class="fas fa-history"></i> Payments
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="tab-btn" id="tab-profit-btn" data-bs-toggle="tab" data-bs-target="#tab-profit" type="button" role="tab">
                            <i class="fas fa-chart-line"></i> Profit
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content p-3 p-md-4">

                <!-- OVERVIEW TAB -->
                <div class="tab-pane fade show active" id="tab-overview" role="tabpanel">

                    <div class="section-label"><i class="fas fa-id-card"></i> Personal &amp; Contact Information</div>
                    <div class="info-grid mb-4">
                        <div class="info-group">
                            <span class="info-label">Partner Name</span>
                            <span class="info-val fw-bold"><?= htmlspecialchars($partner->partner_name) ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">Mobile Number</span>
                            <span class="info-val"><?= htmlspecialchars($partner->mobile_number) ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">Email Address</span>
                            <span class="info-val"><?= htmlspecialchars($partner->email) ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">Business Name</span>
                            <span class="info-val"><?= htmlspecialchars($partner->business_name ?? 'N/A') ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">City</span>
                            <span class="info-val"><?= htmlspecialchars($partner->city ?? 'N/A') ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">State</span>
                            <span class="info-val"><?= htmlspecialchars($partner->state ?? 'N/A') ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">PAN Number</span>
                            <span class="info-val fw-mono"><?= htmlspecialchars($partner->pan_number ?? 'N/A') ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">GST Number</span>
                            <span class="info-val fw-mono"><?= htmlspecialchars($partner->gst_number ?? 'N/A') ?></span>
                        </div>
                        <div class="info-group info-group-full">
                            <span class="info-label">Address</span>
                            <span class="info-val"><?= nl2br(htmlspecialchars($partner->address ?? 'N/A')) ?></span>
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    <div class="section-label mt-4"><i class="fas fa-handshake"></i> Partnership Specifications</div>
                    <div class="info-grid mb-4">
                        <div class="info-group">
                            <span class="info-label">Partnership Type</span>
                            <span class="info-val"><?= ucwords(str_replace('_', ' ', $partner->partnership_type)) ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">Expected Role</span>
                            <span class="info-val"><?= htmlspecialchars($partner->expected_role ?? 'N/A') ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">Investment Amount</span>
                            <span class="info-val fw-bold">&#8377;<?= number_format($partner->investment_amount, 2) ?></span>
                        </div>
                        <div class="info-group">
                            <span class="info-label">Investment Mode</span>
                            <span class="info-val"><?= ucwords(str_replace('_', ' ', $partner->investment_mode)) ?></span>
                        </div>
                        <div class="info-group info-group-full">
                            <span class="info-label">Expected Equity / Profit Share</span>
                            <div class="d-flex gap-2 flex-wrap mt-1">
                                <span class="share-chip">Equity: <strong><?= $partner->expected_equity_percent !== null ? floatval($partner->expected_equity_percent) . '%' : 'N/A' ?></strong></span>
                                <span class="share-chip">Profit: <strong><?= $partner->expected_profit_share_percent !== null ? floatval($partner->expected_profit_share_percent) . '%' : 'N/A' ?></strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="info-group mb-3">
                        <span class="info-label">Experience &amp; Qualifications</span>
                        <div class="text-block mt-1">
                            <?= !empty($partner->experience) ? nl2br(htmlspecialchars($partner->experience)) : '<span class="text-muted-custom fst-italic">Not Provided</span>' ?>
                        </div>
                    </div>

                    <div class="info-group">
                        <span class="info-label">Key Contribution Details</span>
                        <div class="text-block mt-1">
                            <?= !empty($partner->contribution) ? nl2br(htmlspecialchars($partner->contribution)) : '<span class="text-muted-custom fst-italic">Not Provided</span>' ?>
                        </div>
                    </div>

                </div>

                <!-- DOCUMENTS TAB -->
                <div class="tab-pane fade" id="tab-docs" role="tabpanel">
                    <div class="section-label"><i class="fas fa-file-pdf"></i> Verification Documents</div>
                    <div class="doc-grid mt-3">
                        <?php
                        $doc_labels = [
                            'pan'           => 'PAN Document',
                            'gst'           => 'GST Certificate',
                            'id_proof'      => 'ID Proof',
                            'address_proof' => 'Address Proof',
                            'agreement'     => 'Partnership Agreement',
                            'other'         => 'Other Document'
                        ];

                        $uploaded_docs = [];
                        foreach ($documents as $doc) {
                            $uploaded_docs[$doc->document_type] = $doc->document_url;
                        }

                        foreach ($doc_labels as $type => $label):
                            $filename = $uploaded_docs[$type] ?? null;
                        ?>
                            <div class="doc-card <?= empty($filename) ? 'doc-card-empty' : '' ?>">
                                <div class="doc-card-label"><?= $label ?></div>
                                <?php if (!empty($filename)):
                                    $clean_filename = strtok($filename, '?');
                                    $ext = pathinfo($clean_filename, PATHINFO_EXTENSION);
                                    $is_image = (strtolower($ext) !== 'pdf');
                                    $file_url = (strpos($filename, 'http://') === 0 || strpos($filename, 'https://') === 0)
                                        ? $filename
                                        : base_url('uploads/partners/' . $filename);
                                ?>
                                    <?php if ($is_image): ?>
                                        <div class="doc-card-preview">
                                            <img src="<?= $file_url ?>" alt="<?= $label ?>">
                                        </div>
                                    <?php else: ?>
                                        <div class="doc-card-preview doc-card-preview-pdf">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                    <?php endif; ?>
                                    <a href="<?= $file_url ?>" target="_blank" class="btn-clear w-100 btn-sm-custom">
                                        <i class="fas fa-external-link-alt"></i> View File
                                    </a>
                                <?php else: ?>
                                    <div class="doc-card-preview doc-card-preview-empty">
                                        <i class="fas fa-ban"></i>
                                    </div>
                                    <span class="text-muted-custom small fst-italic text-center d-block">Not Uploaded</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- AGREEMENT TAB -->
                <div class="tab-pane fade" id="tab-agreement" role="tabpanel">
                    <div class="section-label"><i class="fas fa-file-contract"></i> Partnership Agreement Discussion</div>
                    <form method="POST" enctype="multipart/form-data" action="<?= site_url('admin/partners/update_agreement/' . $partner->id) ?>" class="mt-3">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        <div class="form-grid">
                            <div class="field-col-6">
                                <label for="agrStatus" class="form-label info-label">Agreement Status</label>
                                <select name="agreement_status" id="agrStatus" class="form-control-dark">
                                    <option value="draft" <?= ($agreement && $agreement->agreement_status === 'draft') ? 'selected' : '' ?>>Draft</option>
                                    <option value="sent" <?= ($agreement && $agreement->agreement_status === 'sent') ? 'selected' : '' ?>>Sent to Partner</option>
                                    <option value="signed" <?= ($agreement && $agreement->agreement_status === 'signed') ? 'selected' : '' ?>>Signed / Completed</option>
                                    <option value="rejected" <?= ($agreement && $agreement->agreement_status === 'rejected') ? 'selected' : '' ?>>Rejected</option>
                                </select>
                            </div>
                            <div class="field-col-6">
                                <label for="agrFile" class="form-label info-label">Upload Agreement PDF / Copy</label>
                                <input type="file" name="agreement_file" id="agrFile" class="form-control-dark">
                                <?php if ($agreement && !empty($agreement->agreement_file_url)): ?>
                                    <div class="mt-2 small">
                                        <i class="fas fa-file-pdf text-danger-custom"></i>
                                        <a href="<?= base_url('uploads/partners/' . $agreement->agreement_file_url) ?>" target="_blank" class="link-red">View current agreement copy</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="field-col-4">
                                <label for="agrEquity" class="form-label info-label">Final Equity Share (%)</label>
                                <input type="number" step="0.01" name="equity_percent" id="agrEquity" class="form-control-dark" value="<?= $agreement ? floatval($agreement->equity_percent) : '' ?>" placeholder="e.g. 10.00">
                            </div>
                            <div class="field-col-4">
                                <label for="agrProfit" class="form-label info-label">Final Profit Share (%)</label>
                                <input type="number" step="0.01" name="profit_share_percent" id="agrProfit" class="form-control-dark" value="<?= $agreement ? floatval($agreement->profit_share_percent) : '' ?>" placeholder="e.g. 15.00">
                            </div>
                            <div class="field-col-4">
                                <label for="agrSignDate" class="form-label info-label">Signed Date</label>
                                <input type="date" name="signed_date" id="agrSignDate" class="form-control-dark" value="<?= ($agreement && $agreement->signed_date) ? $agreement->signed_date : '' ?>">
                            </div>
                        </div>
                        <div class="text-end mt-4">
                            <button type="submit" class="btn-red">
                                <i class="fas fa-check-double"></i> Update Agreement Specifications
                            </button>
                        </div>
                    </form>
                </div>

                <!-- PAYMENTS TAB -->
                <div class="tab-pane fade" id="tab-payments" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div class="section-label mb-0"><i class="fas fa-history"></i> Payment History</div>
                        <div class="d-flex gap-3">
                            <div class="totals-chip">
                                <span class="text-muted-custom">Total Successful</span>
                                <strong class="text-success-custom">&#8377;<?= number_format($total_successful_payments, 2) ?></strong>
                            </div>
                            <div class="totals-chip">
                                <span class="text-muted-custom">Successful Investments</span>
                                <strong class="text-success-custom">&#8377;<?= number_format($total_successful_investments, 2) ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="table-wrap-custom">
                        <table class="table-dark-custom mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Mode</th>
                                    <th>Transaction Ref</th>
                                    <th>Type</th>
                                    <th class="text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($payments)): ?>
                                    <?php foreach ($payments as $idx => $pay): ?>
                                        <tr>
                                            <td data-label="#" class="text-muted-custom"><?= $idx + 1 ?></td>
                                            <td data-label="Amount" class="fw-bold">&#8377;<?= number_format($pay->amount, 2) ?></td>
                                            <td data-label="Date"><?= date('Y-m-d', strtotime($pay->payment_date)) ?></td>
                                            <td data-label="Mode">
                                                <?php
                                                $mode_labels = [
                                                    'cash'          => 'Cash',
                                                    'upi'           => 'UPI',
                                                    'bank_transfer' => 'Bank Transfer',
                                                    'cheque'        => 'Cheque',
                                                    'other'         => 'Other'
                                                ];
                                                echo $mode_labels[$pay->payment_mode] ?? ucwords($pay->payment_mode);
                                                ?>
                                            </td>
                                            <td data-label="Transaction Ref" class="fw-mono small">
                                                <?= !empty($pay->transaction_ref) ? htmlspecialchars($pay->transaction_ref) : '<span class="text-muted-custom">&mdash;</span>' ?>
                                            </td>
                                            <td data-label="Type"><?= ucwords($pay->payment_type) ?></td>
                                            <td data-label="Status" class="text-end">
                                                <?php if ($pay->status === 'success'): ?>
                                                    <span class="badge-custom badge-success-custom"><i class="fas fa-check-circle"></i> Success</span>
                                                <?php elseif ($pay->status === 'failed'): ?>
                                                    <span class="badge-custom badge-danger-custom"><i class="fas fa-times-circle"></i> Failed</span>
                                                <?php else: ?>
                                                    <span class="badge-custom badge-warning-custom"><i class="fas fa-clock"></i> Pending</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr class="empty-row">
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <i class="fas fa-receipt"></i>
                                                <span>No payment history available.</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PROFIT TAB -->
                <div class="tab-pane fade" id="tab-profit" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div class="section-label mb-0"><i class="fas fa-chart-line"></i> Profit &amp; Commission History</div>
                        <?php if ($partner->status === 'approved'): ?>
                            <button class="btn-red btn-sm-custom" data-bs-toggle="modal" data-bs-target="#profitModal">
                                <i class="fas fa-plus"></i> Add Profit
                            </button>
                        <?php endif; ?>
                    </div>

                    <div class="table-wrap-custom">
                        <table class="table-dark-custom mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>Period</th>
                                    <th>Profit</th>
                                    <th>Commission</th>
                                    <th>Payout Status</th>
                                    <th class="text-end">Payout Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($profits)): ?>
                                    <?php foreach ($profits as $idx => $prof): ?>
                                        <tr>
                                            <td data-label="#" class="text-muted-custom"><?= $idx + 1 ?></td>
                                            <td data-label="Period" class="fw-semibold"><?= htmlspecialchars($prof->period_month) ?> <?= intval($prof->period_year) ?></td>
                                            <td data-label="Profit">&#8377;<?= number_format($prof->profit_amount, 2) ?></td>
                                            <td data-label="Commission">&#8377;<?= number_format($prof->commission_amount, 2) ?></td>
                                            <td data-label="Payout Status">
                                                <?php if ($prof->payout_status === 'paid'): ?>
                                                    <span class="badge-custom badge-success-custom"><i class="fas fa-check-circle"></i> Paid</span>
                                                <?php elseif ($prof->payout_status === 'hold'): ?>
                                                    <span class="badge-custom badge-danger-custom"><i class="fas fa-pause-circle"></i> Hold</span>
                                                <?php else: ?>
                                                    <span class="badge-custom badge-warning-custom"><i class="fas fa-clock"></i> Pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td data-label="Payout Date" class="text-end">
                                                <?= !empty($prof->payout_date) ? date('Y-m-d', strtotime($prof->payout_date)) : '<span class="text-muted-custom">&mdash;</span>' ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr class="empty-row">
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fas fa-chart-line"></i>
                                                <span>No profit/commission history available.</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- Application Status & Investment Tracking (below main content, side-by-side on tablet+) -->
<div class="row g-3 mt-1">

    <!-- Application Status Card -->
    <div class="col-12 col-md-6">
        <div class="card-dark border-0 shadow-sm">
            <div class="card-header-dark">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-tasks text-danger-custom"></i> Application Status</h6>
            </div>
            <div class="card-body-dark">
                <form method="POST" action="<?= site_url('admin/partners/update_status/' . $partner->id) ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                    <div class="timestamp-row">
                        <div>
                            <span class="info-label">Created</span>
                            <div class="info-val-sm"><?= date('d M Y, H:i', strtotime($partner->created_at)) ?></div>
                        </div>
                        <div>
                            <span class="info-label">Updated</span>
                            <div class="info-val-sm"><?= date('d M Y, H:i', strtotime($partner->updated_at)) ?></div>
                        </div>
                    </div>

                    <div class="field-block">
                        <label for="statusSelect" class="form-label info-label">Application Status</label>
                        <select name="status" id="statusSelect" class="form-control-dark">
                            <option value="pending" <?= $partner->status === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= $partner->status === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= $partner->status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>

                    <div class="toggle-block field-block">
                        <label class="toggle-label" for="activeToggle">Account Active</label>
                        <label class="switch">
                            <input type="checkbox" name="account_active" value="1" id="activeToggle" <?= $partner->account_active ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                    </div>

                    <div class="field-block">
                        <label for="remarkInput" class="form-label info-label">Admin Remarks</label>
                        <textarea name="admin_remarks" id="remarkInput" class="form-control-dark" rows="3" placeholder="Enter reason or feedback for status change..."><?= htmlspecialchars($partner->admin_remarks ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn-red w-100">
                        <i class="fas fa-save"></i> Save Status Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Investment Tracking Card -->
    <div class="col-12 col-md-6">
        <div class="card-dark border-0 shadow-sm">
            <div class="card-header-dark">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-money-bill-wave text-danger-custom"></i> Investment Tracking</h6>
            </div>
            <div class="card-body-dark">
                <form method="POST" action="<?= site_url('admin/partners/update_investment/' . $partner->id) ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                    <div class="field-block">
                        <label for="invProposed" class="form-label info-label">Proposed Investment (&#8377;)</label>
                        <input type="number" step="0.01" name="proposed_investment" id="invProposed" class="form-control-dark" value="<?= $investment ? floatval($investment->proposed_investment) : floatval($partner->investment_amount) ?>" required>
                    </div>

                    <div class="field-block">
                        <label for="invDate" class="form-label info-label">Investment Date</label>
                        <input type="date" name="investment_date" id="invDate" class="form-control-dark" value="<?= ($investment && $investment->investment_date) ? $investment->investment_date : date('Y-m-d') ?>">
                    </div>

                    <div class="field-block">
                        <label for="invMode" class="form-label info-label">Payment Mode</label>
                        <select name="payment_mode" id="invMode" class="form-control-dark">
                            <option value="bank_transfer" <?= ($investment && $investment->payment_mode === 'bank_transfer') ? 'selected' : '' ?>>Bank Transfer</option>
                            <option value="upi" <?= ($investment && $investment->payment_mode === 'upi') ? 'selected' : '' ?>>UPI</option>
                            <option value="cash" <?= ($investment && $investment->payment_mode === 'cash') ? 'selected' : '' ?>>Cash</option>
                            <option value="cheque" <?= ($investment && $investment->payment_mode === 'cheque') ? 'selected' : '' ?>>Cheque</option>
                            <option value="other" <?= ($investment && $investment->payment_mode === 'other') ? 'selected' : '' ?>>Other Mode</option>
                        </select>
                    </div>

                    <div class="field-block">
                        <label for="invSource" class="form-label info-label">Source of Funds</label>
                        <input type="text" name="source_of_funds" id="invSource" class="form-control-dark" value="<?= $investment ? htmlspecialchars($investment->source_of_funds) : 'Personal Savings' ?>" placeholder="e.g. Business savings">
                    </div>

                    <div class="field-block">
                        <label for="invStatus" class="form-label info-label">Investment Status</label>
                        <select name="investment_status" id="invStatus" class="form-control-dark">
                            <option value="pending" <?= ($investment && $investment->investment_status === 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="received" <?= ($investment && $investment->investment_status === 'received') ? 'selected' : '' ?>>Received</option>
                            <option value="partial" <?= ($investment && $investment->investment_status === 'partial') ? 'selected' : '' ?>>Partially Received</option>
                            <option value="failed" <?= ($investment && $investment->investment_status === 'failed') ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-green w-100">
                        <i class="fas fa-piggy-bank"></i> Update Investment Log
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Profit Modal -->
<div class="modal fade" id="profitModal" tabindex="-1" aria-labelledby="profitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-dark">
            <div class="modal-header">
                <h6 class="modal-title text-white fw-bold" id="profitModalLabel"><i class="fas fa-chart-line text-success-custom"></i> Add Profit / Commission Record</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= site_url('admin/partners/add_profit/' . $partner->id) ?>" id="profitForm">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field-col-6">
                            <label for="profMonth" class="form-label info-label">Period Month *</label>
                            <select name="period_month" id="profMonth" class="form-control-dark" required>
                                <?php
                                $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                                $cur_month = date('F');
                                foreach ($months as $m) {
                                    $selected = ($m === $cur_month) ? 'selected' : '';
                                    echo "<option value=\"$m\" $selected>$m</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="field-col-6">
                            <label for="profYear" class="form-label info-label">Period Year *</label>
                            <select name="period_year" id="profYear" class="form-control-dark" required>
                                <?php
                                $cur_year = intval(date('Y'));
                                for ($y = $cur_year - 1; $y <= $cur_year + 1; $y++) {
                                    $selected = ($y === $cur_year) ? 'selected' : '';
                                    echo "<option value=\"$y\" $selected>$y</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="field-col-6">
                            <label for="profAmt" class="form-label info-label">Profit Amount (&#8377;) *</label>
                            <input type="number" step="0.01" min="0" name="profit_amount" id="profAmt" class="form-control-dark" placeholder="e.g. 15000.00" required>
                        </div>
                        <div class="field-col-6">
                            <label for="profComm" class="form-label info-label">Commission Amount (&#8377;) *</label>
                            <input type="number" step="0.01" min="0" name="commission_amount" id="profComm" class="form-control-dark" placeholder="e.g. 5000.00" required>
                        </div>
                        <div class="field-col-6">
                            <label for="profStatus" class="form-label info-label">Payout Status *</label>
                            <select name="payout_status" id="profStatus" class="form-control-dark" required>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="hold">Hold</option>
                            </select>
                        </div>
                        <div class="field-col-6" id="payoutDateContainer">
                            <label for="profPayoutDate" class="form-label info-label" id="payoutDateLabel">Payout Date *</label>
                            <input type="date" name="payout_date" id="profPayoutDate" class="form-control-dark" value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-clear" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-red">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle payout date validation in profit modal
        const profStatusSelect = document.getElementById('profStatus');
        const payoutDateContainer = document.getElementById('payoutDateContainer');
        const profPayoutDateInput = document.getElementById('profPayoutDate');
        const payoutDateLabel = document.getElementById('payoutDateLabel');

        function updatePayoutDateValidation() {
            if (!profStatusSelect) return;
            const status = profStatusSelect.value;
            if (status === 'paid') {
                payoutDateContainer.style.display = 'block';
                profPayoutDateInput.disabled = false;
                profPayoutDateInput.required = true;
                payoutDateLabel.innerHTML = 'Payout Date <span class="text-danger-custom">*</span>';
            } else {
                payoutDateContainer.style.display = 'none';
                profPayoutDateInput.disabled = true;
                profPayoutDateInput.required = false;
                profPayoutDateInput.value = '';
            }
        }

        if (profStatusSelect) {
            profStatusSelect.addEventListener('change', updatePayoutDateValidation);
            updatePayoutDateValidation();
        }
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-page: #0a0a0a;
        --card-bg: #141414;
        --card-bg-alt: #1a1a1a;
        --input-bg: #1c1c1c;
        --border-color: rgba(255, 255, 255, 0.08);
        --border-color-soft: rgba(255, 255, 255, 0.05);
        --white-text: #ffffff;
        --muted-text: #93938f;
        --primary-red: #e01020;
        --dark-red: #b30d1a;
        --success: #22c55e;
        --warning: #eab308;
        --danger: #ef4444;
        --gold: #c9a24b;
    }

    * {
        font-family: 'Poppins', sans-serif;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
    }

    .page-header p {
        font-size: 13px;
    }

    /* ---------- Profile Summary Strip ---------- */
    .profile-strip {
        background: linear-gradient(135deg, var(--card-bg) 0%, var(--card-bg-alt) 100%);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .profile-strip-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .avatar-circle {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 20px;
        box-shadow: 0 4px 14px rgba(224, 16, 32, 0.35);
    }

    .profile-strip-meta {
        margin-top: 4px;
        font-size: 12.5px;
        color: var(--muted-text);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .profile-strip-meta i {
        color: #6b6b68;
        margin-right: 3px;
    }

    .profile-strip-meta .dot {
        opacity: 0.4;
    }

    .profile-strip-right {
        display: flex;
        gap: 20px;
    }

    .mini-stat {
        display: flex;
        flex-direction: column;
        text-align: right;
    }

    .mini-stat-label {
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--muted-text);
        font-weight: 600;
    }

    .mini-stat-val {
        font-size: 17px;
        font-weight: 700;
        color: #fff;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2px;
    }

    .status-pending {
        background: rgba(234, 179, 8, 0.15);
        color: #eab308;
    }

    .status-approved {
        background: rgba(34, 197, 94, 0.15);
        color: #22c55e;
    }

    .status-rejected {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
    }

    .status-active-pill {
        background: rgba(34, 197, 94, 0.12);
        color: #22c55e;
    }

    .status-inactive-pill {
        background: rgba(255, 255, 255, 0.06);
        color: var(--muted-text);
    }

    /* ---------- Cards ---------- */
    .card-dark {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
        height: auto;
    }

    .main-card {
        display: flex;
        flex-direction: column;
    }

    .main-card .tab-content {
        flex: 1 1 auto;
    }

    .card-header-dark {
        padding: 14px 20px;
        border-bottom: 1px solid var(--border-color);
    }

    .card-header-dark h6 i {
        margin-right: 6px;
    }

    .card-body-dark {
        padding: 20px;
    }

    /* ---------- Tabs ---------- */
    .tab-nav-wrap {
        border-bottom: 1px solid var(--border-color);
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .tab-nav-wrap::-webkit-scrollbar {
        display: none;
    }

    .tab-nav {
        display: flex;
        flex-wrap: nowrap;
        padding: 0 12px;
        gap: 4px;
    }

    .tab-btn {
        background: transparent;
        border: none;
        color: var(--muted-text);
        padding: 14px 16px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        border-bottom: 2px solid transparent;
        transition: all 0.15s ease;
    }

    .tab-btn i {
        margin-right: 6px;
        font-size: 12px;
    }

    .tab-btn:hover {
        color: #fff;
    }

    .tab-btn.active {
        color: #fff;
        border-bottom-color: var(--primary-red);
    }

    /* ---------- Section labels / dividers ---------- */
    .section-label {
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-label i {
        color: var(--primary-red);
        font-size: 12px;
    }

    .section-divider {
        height: 1px;
        background: var(--border-color-soft);
        margin: 8px 0;
    }

    /* ---------- Info grid ---------- */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px 20px;
        margin-top: 14px;
    }

    .info-group-full {
        grid-column: 1 / -1;
    }

    @media (max-width: 767.98px) {
        .info-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 480px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
    }

    .info-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .info-label {
        color: var(--muted-text);
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-val {
        font-size: 14px;
        color: #fff;
        word-break: break-word;
        line-height: 1.5;
    }

    .info-val-sm {
        font-size: 13px;
        color: #fff;
        font-weight: 500;
        margin-top: 2px;
    }

    .fw-mono {
        font-family: 'SFMono-Regular', Menlo, Monaco, Consolas, monospace;
        letter-spacing: 0.3px;
    }

    .share-chip {
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 13px;
        color: #ddd;
    }

    .share-chip strong {
        color: #fff;
    }

    .text-block {
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 14px;
        font-size: 13.5px;
        line-height: 1.6;
        color: #ddd;
    }

    /* ---------- Documents ---------- */
    .doc-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    @media (max-width: 767.98px) {
        .doc-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .doc-card {
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .doc-card-empty {
        opacity: 0.6;
    }

    .doc-card-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        color: var(--muted-text);
        text-align: center;
    }

    .doc-card-preview {
        height: 84px;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #000;
        border: 1px solid var(--border-color-soft);
    }

    .doc-card-preview img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
    }

    .doc-card-preview-pdf {
        color: #ff3d00;
        font-size: 32px;
    }

    .doc-card-preview-empty {
        color: var(--muted-text);
        font-size: 26px;
        opacity: 0.3;
        background: transparent;
        border-style: dashed;
    }

    /* ---------- Buttons ---------- */
    .btn-red,
    .btn-green,
    .btn-clear {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border-radius: 9px;
        font-size: 13.5px;
        font-weight: 600;
        padding: 10px 18px;
        border: none;
        text-decoration: none;
        transition: all 0.15s ease-in-out;
        cursor: pointer;
    }

    .btn-red {
        background: var(--primary-red);
        color: #fff;
    }

    .btn-red:hover {
        background: var(--dark-red);
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-green {
        background: #16833f;
        color: #fff;
    }

    .btn-green:hover {
        background: #126a33;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-clear {
        background: rgba(255, 255, 255, 0.03);
        color: #b0b0b0;
        border: 1px solid var(--border-color);
    }

    .btn-clear:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        border-color: #555;
    }

    .btn-sm-custom {
        padding: 7px 12px;
        font-size: 12px;
    }

    /* ---------- Forms ---------- */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 16px;
        margin-top: 14px;
    }

    .field-col-6 {
        grid-column: span 6;
    }

    .field-col-4 {
        grid-column: span 4;
    }

    @media (max-width: 575.98px) {

        .field-col-6,
        .field-col-4 {
            grid-column: span 12;
        }
    }

    .field-block {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        margin-bottom: 6px;
    }

    .form-control-dark {
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        color: var(--white-text);
        padding: 10px 14px;
        font-size: 13.5px;
        border-radius: 9px;
        width: 100%;
        transition: border-color 0.2s ease;
    }

    .form-control-dark:focus {
        background: var(--input-bg);
        border-color: var(--primary-red);
        color: #fff;
        box-shadow: 0 0 0 3px rgba(224, 16, 32, 0.15);
        outline: none;
    }

    textarea.form-control-dark {
        resize: vertical;
    }

    .timestamp-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        background: var(--input-bg);
        border: 1px solid var(--border-color-soft);
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 18px;
    }

    /* Toggle switch */
    .toggle-block {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 12px 14px;
    }

    .toggle-label {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: #fff;
        margin: 0;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 22px;
        flex-shrink: 0;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #3a3a3a;
        border-radius: 22px;
        transition: 0.2s;
    }

    .slider::before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: #fff;
        border-radius: 50%;
        transition: 0.2s;
    }

    input:checked+.slider {
        background-color: var(--primary-red);
    }

    input:checked+.slider::before {
        transform: translateX(20px);
    }

    /* ---------- Tables ---------- */
    .table-wrap-custom {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
    }

    .table-dark-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .table-dark-custom thead tr {
        background: rgba(255, 255, 255, 0.02);
        border-bottom: 1px solid var(--border-color);
    }

    .table-dark-custom th {
        padding: 11px 14px;
        text-transform: uppercase;
        color: var(--muted-text);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-align: left;
    }

    .table-dark-custom td {
        padding: 12px 14px;
        font-size: 13px;
        color: #ddd;
        border-bottom: 1px solid var(--border-color-soft);
    }

    .table-dark-custom tbody tr:last-child td {
        border-bottom: none;
    }

    .table-dark-custom tbody tr:hover {
        background: rgba(255, 255, 255, 0.015);
    }

    .totals-chip {
        display: flex;
        flex-direction: column;
        font-size: 12px;
        background: var(--input-bg);
        border: 1px solid var(--border-color-soft);
        border-radius: 8px;
        padding: 6px 12px;
    }

    .totals-chip strong {
        font-size: 14px;
    }

    .badge-custom {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10.5px;
        font-weight: 600;
    }

    .badge-success-custom {
        background: rgba(34, 197, 94, 0.15);
        color: #22c55e;
    }

    .badge-danger-custom {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
    }

    .badge-warning-custom {
        background: rgba(234, 179, 8, 0.15);
        color: #eab308;
    }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 46px 14px;
        color: var(--muted-text);
        font-size: 13px;
    }

    .empty-state i {
        font-size: 26px;
        opacity: 0.3;
    }

    /* Mobile stacked tables */
    @media (max-width: 640px) {
        .table-dark-custom thead {
            display: none;
        }

        .table-dark-custom,
        .table-dark-custom tbody,
        .table-dark-custom tr,
        .table-dark-custom td {
            display: block;
            width: 100%;
        }

        .table-dark-custom tr {
            border-bottom: 1px solid var(--border-color);
            padding: 12px 14px;
        }

        .table-dark-custom tr.empty-row {
            border-bottom: none;
            padding: 0;
        }

        .table-dark-custom td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 5px 0;
            border-bottom: none;
            text-align: right;
        }

        .table-dark-custom td[data-label]::before {
            content: attr(data-label);
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--muted-text);
            text-align: left;
        }
    }

    /* ---------- Misc ---------- */
    .text-muted-custom {
        color: var(--muted-text) !important;
    }

    .text-success-custom {
        color: var(--success) !important;
    }

    .text-danger-custom {
        color: var(--danger) !important;
    }

    .link-red {
        color: var(--primary-red);
        font-weight: 600;
        text-decoration: none;
    }

    .link-red:hover {
        text-decoration: underline;
    }

    .modal-content-dark {
        background: var(--card-bg);
        border-radius: 14px;
        border: 1px solid var(--border-color);
    }

    .modal-content-dark .modal-header,
    .modal-content-dark .modal-footer {
        border-color: var(--border-color);
        padding: 16px 22px;
    }

    .modal-content-dark .modal-body {
        padding: 22px;
    }

    .modal-title i {
        margin-right: 6px;
    }

    .alert-custom {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13.5px;
        margin-bottom: 16px;
    }

    .alert-success-custom {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.25);
    }

    .alert-danger-custom {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }

    @media (max-width: 575.98px) {
        .profile-strip {
            flex-direction: column;
            align-items: flex-start;
        }

        .profile-strip-right {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>