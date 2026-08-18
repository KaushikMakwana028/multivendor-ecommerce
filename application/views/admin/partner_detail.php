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
        <h4 class="text-white fw-bold">Partner Application Details</h4>
        <p class="text-muted-custom mb-0" style="font-size: 13.5px;">Review partner profile information, discuss investments, draft agreements, and manage application status</p>
    </div>
    <a href="<?= site_url('admin/partners') ?>" class="btn-clear py-2 px-3 border transition-all">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row g-4">
    <!-- Left Column: Details -->
    <div class="col-12 col-lg-8">
        <!-- Personal and Contact Information -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-user text-danger me-2"></i> Partner Information</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Partner Name</span>
                            <span class="info-val text-white fw-bold" style="font-size: 15.5px;"><?= htmlspecialchars($partner->partner_name) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Mobile Number</span>
                            <span class="info-val text-white fw-semibold"><?= htmlspecialchars($partner->mobile_number) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Email Address</span>
                            <span class="info-val text-white"><?= htmlspecialchars($partner->email) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Business Name</span>
                            <span class="info-val text-white fw-semibold"><?= htmlspecialchars($partner->business_name ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">City</span>
                            <span class="info-val text-white"><?= htmlspecialchars($partner->city ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">State</span>
                            <span class="info-val text-white"><?= htmlspecialchars($partner->state ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">PAN Number</span>
                            <span class="info-val text-white fw-bold fw-mono"><?= htmlspecialchars($partner->pan_number ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">GST Number</span>
                            <span class="info-val text-white fw-semibold fw-mono"><?= htmlspecialchars($partner->gst_number ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-group">
                            <span class="info-label">Address</span>
                            <span class="info-val text-white" style="line-height: 1.6;"><?= nl2br(htmlspecialchars($partner->address ?? 'N/A')) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Partnership & Contribution Info -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-handshake text-danger me-2"></i> Partnership Specifications</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Partnership Type</span>
                            <span class="info-val text-white fw-medium"><?= ucwords(str_replace('_', ' ', $partner->partnership_type)) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Expected Role</span>
                            <span class="info-val text-white"><?= htmlspecialchars($partner->expected_role ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">Investment Amount</span>
                            <span class="info-val text-white fw-bold">₹<?= number_format($partner->investment_amount, 2) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">Investment Mode</span>
                            <span class="info-val text-white"><?= ucwords(str_replace('_', ' ', $partner->investment_mode)) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">Expected Equity / Profit Share</span>
                            <span class="info-val text-white fw-semibold">
                                E: <?= $partner->expected_equity_percent !== null ? floatval($partner->expected_equity_percent) . '%' : 'N/A' ?> 
                                / P: <?= $partner->expected_profit_share_percent !== null ? floatval($partner->expected_profit_share_percent) . '%' : 'N/A' ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-group">
                            <span class="info-label">Experience & Qualifications</span>
                            <div class="info-val text-white p-3 rounded" style="background: var(--light-gray); border: 1px solid var(--border-color); font-size: 13.5px; line-height: 1.5;">
                                <?= !empty($partner->experience) ? nl2br(htmlspecialchars($partner->experience)) : '<span class="text-muted-custom" style="font-style: italic;">Not Provided</span>' ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="info-group">
                            <span class="info-label">Key Contribution Details</span>
                            <div class="info-val text-white p-3 rounded" style="background: var(--light-gray); border: 1px solid var(--border-color); font-size: 13.5px; line-height: 1.5;">
                                <?= !empty($partner->contribution) ? nl2br(htmlspecialchars($partner->contribution)) : '<span class="text-muted-custom" style="font-style: italic;">Not Provided</span>' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-file-pdf text-danger me-2"></i> Verification Documents</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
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
                        <div class="col-md-4">
                            <div class="p-3 rounded text-center d-flex flex-column justify-content-between" style="background: var(--light-gray); border: 1px solid var(--border-color); min-height: 180px; height: 100%;">
                                <div class="info-label mb-2 fw-bold" style="font-size: 11px; letter-spacing: 0.5px;"><?= $label ?></div>
                                <?php if (!empty($filename)): 
                                    $ext = pathinfo($filename, PATHINFO_EXTENSION);
                                    $is_image = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']);
                                    $file_url = base_url('uploads/partners/' . basename($filename));
                                ?>
                                    <?php if ($is_image): ?>
                                        <div class="mb-3 d-flex align-items-center justify-content-center overflow-hidden rounded border" style="height:90px; border-color: rgba(255,255,255,0.08) !important; background: #000;">
                                            <img src="<?= $file_url ?>" style="max-height:100%; max-width:100%; object-fit:contain; width:auto; height:auto;">
                                        </div>
                                    <?php else: ?>
                                        <div class="mb-3 d-flex align-items-center justify-content-center" style="height:90px; font-size:36px; color:#ff3d00;">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                    <?php endif; ?>
                                    <a href="<?= $file_url ?>" target="_blank" class="btn-clear w-100 py-1.5 fw-semibold" style="font-size: 12px;">
                                        <i class="fas fa-external-link-alt me-1"></i> View File
                                    </a>
                                <?php else: ?>
                                    <div class="mb-3 d-flex align-items-center justify-content-center text-muted-custom" style="height:90px; opacity: 0.25;">
                                        <i class="fas fa-ban" style="font-size:32px;"></i>
                                    </div>
                                    <span class="text-muted-custom small" style="font-style: italic;">Not Uploaded</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Agreement Drafting & Settings -->
        <div class="card-dark border-0 shadow-sm mb-4">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-file-contract text-danger me-2"></i> Partnership Agreement Discussion</h6>
            </div>
            <div class="card-body-dark p-4">
                <form method="POST" enctype="multipart/form-data" action="<?= site_url('admin/partners/update_agreement/' . $partner->id) ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="agrStatus" class="form-label info-label">Agreement Status</label>
                            <select name="agreement_status" id="agrStatus" class="form-control-dark font-medium">
                                <option value="draft" <?= ($agreement && $agreement->agreement_status === 'draft') ? 'selected' : '' ?>>Draft</option>
                                <option value="sent" <?= ($agreement && $agreement->agreement_status === 'sent') ? 'selected' : '' ?>>Sent to Partner</option>
                                <option value="signed" <?= ($agreement && $agreement->agreement_status === 'signed') ? 'selected' : '' ?>>Signed / Completed</option>
                                <option value="rejected" <?= ($agreement && $agreement->agreement_status === 'rejected') ? 'selected' : '' ?>>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="agrFile" class="form-label info-label">Upload Agreement PDF / Copy</label>
                            <input type="file" name="agreement_file" id="agrFile" class="form-control-dark">
                            <?php if ($agreement && !empty($agreement->agreement_file_url)): ?>
                                <div class="mt-2 text-white small">
                                    <i class="fas fa-file-pdf text-danger me-1"></i> Current copy: 
                                    <a href="<?= base_url('uploads/partners/' . $agreement->agreement_file_url) ?>" target="_blank" class="text-danger fw-semibold">View Agreement Copy</a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label for="agrEquity" class="form-label info-label">Final Equity Share (%)</label>
                            <input type="number" step="0.01" name="equity_percent" id="agrEquity" class="form-control-dark" value="<?= $agreement ? floatval($agreement->equity_percent) : '' ?>" placeholder="e.g. 10.00">
                        </div>
                        <div class="col-md-4">
                            <label for="agrProfit" class="form-label info-label">Final Profit Share (%)</label>
                            <input type="number" step="0.01" name="profit_share_percent" id="agrProfit" class="form-control-dark" value="<?= $agreement ? floatval($agreement->profit_share_percent) : '' ?>" placeholder="e.g. 15.00">
                        </div>
                        <div class="col-md-4">
                            <label for="agrSignDate" class="form-label info-label">Signed Date</label>
                            <input type="date" name="signed_date" id="agrSignDate" class="form-control-dark" value="<?= ($agreement && $agreement->signed_date) ? $agreement->signed_date : '' ?>">
                        </div>
                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn-red py-2 px-4 fw-semibold transition-all">
                                <i class="fas fa-check-double me-1"></i> Update Agreement Specifications
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Status Form & Investment Form -->
    <div class="col-12 col-lg-4">
        <!-- Verification Card -->
        <div class="card-dark border-0 shadow-sm mb-4">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-tasks text-danger me-2"></i> Application status</h6>
            </div>
            <div class="card-body-dark p-4">
                <form method="POST" action="<?= site_url('admin/partners/update_status/' . $partner->id) ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    
                    <div class="mb-3">
                        <span class="info-label">Created Date</span>
                        <div class="text-white fw-medium mt-0.5" style="font-size: 13.5px;"><?= date('Y-m-d H:i:s', strtotime($partner->created_at)) ?></div>
                    </div>
                    
                    <div class="mb-3">
                        <span class="info-label">Last Updated</span>
                        <div class="text-white fw-medium mt-0.5" style="font-size: 13.5px;"><?= date('Y-m-d H:i:s', strtotime($partner->updated_at)) ?></div>
                    </div>
                    
                    <hr style="border-color: var(--border-color); margin: 20px 0;">

                    <div class="mb-3">
                        <label for="statusSelect" class="form-label info-label">Application Status</label>
                        <select name="status" id="statusSelect" class="form-control-dark font-medium">
                            <option value="pending" <?= $partner->status === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= $partner->status === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= $partner->status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>

                    <div class="mb-3 form-check-custom p-3 rounded mb-4" style="background: var(--light-gray); border: 1px solid var(--border-color);">
                        <div class="form-check form-switch m-0 d-flex align-items-center justify-content-between">
                            <label class="form-check-label text-white fw-semibold small text-uppercase" for="activeToggle" style="font-size: 11.5px; letter-spacing: 0.3px;">Account Active</label>
                            <input class="form-check-input" type="checkbox" name="account_active" value="1" id="activeToggle" <?= $partner->account_active ? 'checked' : '' ?> style="width: 40px; height: 20px; cursor: pointer;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="remarkInput" class="form-label info-label">Admin Remarks</label>
                        <textarea name="admin_remarks" id="remarkInput" class="form-control-dark" rows="4" placeholder="Enter reason or feedback for status change..."><?= htmlspecialchars($partner->admin_remarks ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn-red w-100 py-2.5 fw-semibold transition-all">
                        <i class="fas fa-save me-1"></i> Save Status Settings
                    </button>
                </form>
            </div>
        </div>

        <!-- Investment Discussion Card -->
        <div class="card-dark border-0 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-money-bill-wave text-danger me-2"></i> Investment Tracking</h6>
            </div>
            <div class="card-body-dark p-4">
                <form method="POST" action="<?= site_url('admin/partners/update_investment/' . $partner->id) ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    
                    <div class="mb-3">
                        <label for="invProposed" class="form-label info-label">Proposed Investment (₹)</label>
                        <input type="number" step="0.01" name="proposed_investment" id="invProposed" class="form-control-dark" value="<?= $investment ? floatval($investment->proposed_investment) : floatval($partner->investment_amount) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="invDate" class="form-label info-label">Investment Date</label>
                        <input type="date" name="investment_date" id="invDate" class="form-control-dark" value="<?= ($investment && $investment->investment_date) ? $investment->investment_date : date('Y-m-d') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="invMode" class="form-label info-label">Payment Mode</label>
                        <select name="payment_mode" id="invMode" class="form-control-dark">
                            <option value="bank_transfer" <?= ($investment && $investment->payment_mode === 'bank_transfer') ? 'selected' : '' ?>>Bank Transfer</option>
                            <option value="upi" <?= ($investment && $investment->payment_mode === 'upi') ? 'selected' : '' ?>>UPI</option>
                            <option value="cash" <?= ($investment && $investment->payment_mode === 'cash') ? 'selected' : '' ?>>Cash</option>
                            <option value="cheque" <?= ($investment && $investment->payment_mode === 'cheque') ? 'selected' : '' ?>>Cheque</option>
                            <option value="other" <?= ($investment && $investment->payment_mode === 'other') ? 'selected' : '' ?>>Other Mode</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="invSource" class="form-label info-label">Source of Funds</label>
                        <input type="text" name="source_of_funds" id="invSource" class="form-control-dark" value="<?= $investment ? htmlspecialchars($investment->source_of_funds) : 'Personal Savings' ?>" placeholder="e.g. Business savings">
                    </div>

                    <div class="mb-4">
                        <label for="invStatus" class="form-label info-label">Investment Status</label>
                        <select name="investment_status" id="invStatus" class="form-control-dark font-medium">
                            <option value="pending" <?= ($investment && $investment->investment_status === 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="received" <?= ($investment && $investment->investment_status === 'received') ? 'selected' : '' ?>>Received</option>
                            <option value="partial" <?= ($investment && $investment->investment_status === 'partial') ? 'selected' : '' ?>>Partially Received</option>
                            <option value="failed" <?= ($investment && $investment->investment_status === 'failed') ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-red w-100 py-2.5 fw-semibold transition-all" style="background: #2e7d32; border-color: #2e7d32;">
                        <i class="fas fa-piggy-bank me-1"></i> Update Investment Log
                    </button>
                </form>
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
    .btn-red {
        background: var(--primary-red);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13.5px;
        transition: all 0.2s ease-in-out;
        text-align: center;
        text-decoration: none;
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
    .fw-mono {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    }
    .text-muted-custom {
        color: #a0a0a0 !important;
    }
    .info-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .info-label {
        color: #a0a0a0;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .info-val {
        font-size: 14.5px;
        color: #fff;
        word-break: break-word;
    }
    .transition-all {
        transition: all 0.2s ease-in-out;
    }
</style>
