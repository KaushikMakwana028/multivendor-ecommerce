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
        <h4 class="text-white fw-bold">Distributor Details</h4>
        <p class="text-muted-custom mb-0" style="font-size: 13.5px;">Review distributor profile information and manage application status</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url('admin/distributors/delete/' . $distributor->id) ?>" class="btn-clear py-2 px-3 border transition-all text-danger" onclick="return confirm('Are you sure you want to delete this distributor application?')" title="Delete Distributor" style="border-color: rgba(224, 16, 32, 0.4) !important;">
            <i class="fas fa-trash-alt me-1"></i> Delete
        </a>
        <a href="<?= site_url('admin/distributors') ?>" class="btn-clear py-2 px-3 border transition-all">
            <i class="fas fa-arrow-left me-1"></i> Back to List
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Details -->
    <div class="col-12 col-lg-8">
        <!-- Personal and Mobile Information -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-user text-danger me-2"></i> Personal & Contact Info</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Distributor Name</span>
                            <span class="info-val text-white fw-bold" style="font-size: 15.5px;"><?= htmlspecialchars($distributor->distributor_name) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Email Address</span>
                            <span class="info-val text-white"><?= htmlspecialchars($distributor->email) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Mobile Number</span>
                            <span class="info-val text-white fw-semibold">
                                <?= htmlspecialchars($distributor->mobile_number) ?>
                                <?php if ($distributor->mobile_verified): ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-0.5 ms-2" style="font-size: 10px; font-weight: 500;">Verified</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2 py-0.5 ms-2" style="font-size: 10px; font-weight: 500;">Unverified</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Terms Acceptance</span>
                            <span class="info-val">
                                <?php if ($distributor->terms_accepted): ?>
                                    <span class="text-success fw-medium"><i class="fas fa-check-circle me-1"></i> Terms & Conditions Accepted</span>
                                <?php else: ?>
                                    <span class="text-danger fw-medium"><i class="fas fa-times-circle me-1"></i> Terms Not Accepted</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Business Information -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-briefcase text-danger me-2"></i> Business & Financial Details</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Business Name</span>
                            <span class="info-val text-white fw-bold" style="font-size: 15.5px;"><?= htmlspecialchars($distributor->business_name) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Business Type</span>
                            <span class="info-val text-white"><?= htmlspecialchars($distributor->business_type) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">GST Number</span>
                            <span class="info-val fw-mono text-white"><?= !empty($distributor->gst_number) ? htmlspecialchars($distributor->gst_number) : '<span class="text-muted-custom" style="font-style:italic;">Not Provided</span>' ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">PAN Number</span>
                            <span class="info-val fw-mono text-white fw-bold"><?= htmlspecialchars($distributor->pan_number) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Years of Experience</span>
                            <span class="info-val text-white"><?= $distributor->experience_years !== null ? floatval($distributor->experience_years) . ' Years' : '<span class="text-muted-custom">Not Provided</span>' ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Expected Monthly Business</span>
                            <span class="info-val text-white fw-semibold"><?= $distributor->expected_monthly_business !== null ? '₹ ' . number_format($distributor->expected_monthly_business, 2) : '<span class="text-muted-custom">Not Provided</span>' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Address and Territory -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-map-marker-alt text-danger me-2"></i> Address & Territory</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="info-group">
                            <span class="info-label">Full Address</span>
                            <span class="info-val text-white" style="line-height: 1.6;"><?= nl2br(htmlspecialchars($distributor->full_address)) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">City</span>
                            <span class="info-val text-white"><?= htmlspecialchars($distributor->city) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">State</span>
                            <span class="info-val text-white"><?= htmlspecialchars($distributor->state) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">Pincode</span>
                            <span class="info-val fw-semibold text-white"><?= htmlspecialchars($distributor->pincode) ?></span>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="info-group">
                            <span class="info-label">Territory (Target Market Areas)</span>
                            <div class="info-val text-white p-3 rounded" style="background: var(--light-gray); border: 1px solid var(--border-color); font-size: 13.5px; line-height: 1.5; font-weight: 500;">
                                <?= nl2br(htmlspecialchars($distributor->territory)) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bank Details -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-university text-danger me-2"></i> Bank Account Information</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <?php if (!empty($distributor->bank_account_holder) || !empty($distributor->bank_account_number) || !empty($distributor->bank_ifsc)): ?>
                        <div class="col-md-4">
                            <div class="info-group">
                                <span class="info-label">Account Holder Name</span>
                                <span class="info-val text-white fw-medium"><?= htmlspecialchars($distributor->bank_account_holder ?? 'N/A') ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-group">
                                <span class="info-label">Account Number</span>
                                <span class="info-val fw-mono text-white"><?= htmlspecialchars($distributor->bank_account_number ?? 'N/A') ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-group">
                                <span class="info-label">Bank IFSC Code</span>
                                <span class="info-val fw-mono text-white fw-semibold"><?= htmlspecialchars($distributor->bank_ifsc ?? 'N/A') ?></span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="col-12">
                            <span class="text-muted-custom" style="font-style: italic;">No bank account details provided.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="card-dark border-0 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-file-pdf text-danger me-2"></i> Uploaded Documents</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <?php 
                    $docs = [
                        'Shop/Office Photo' => $distributor->shop_office_photo,
                        'GST Certificate'   => $distributor->gst_certificate,
                        'PAN Card'          => $distributor->pan_card,
                    ];
                    foreach ($docs as $label => $filename): 
                    ?>
                        <div class="col-md-4">
                            <div class="p-3 rounded text-center d-flex flex-column justify-content-between" style="background: var(--light-gray); border: 1px solid var(--border-color); min-height: 180px; height: 100%;">
                                <div class="info-label mb-2 fw-bold" style="font-size: 11px; letter-spacing: 0.5px;"><?= $label ?></div>
                                <?php if (!empty($filename)): 
                                    $clean_filename = strtok($filename, '?');
                                    $ext = pathinfo($clean_filename, PATHINFO_EXTENSION);
                                    $is_image = (strtolower($ext) !== 'pdf');
                                    $file_url = (strpos($filename, 'http://') === 0 || strpos($filename, 'https://') === 0) 
                                        ? $filename 
                                        : base_url('uploads/distributors/' . $filename);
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
    </div>

    <!-- Right Column: Status Form -->
    <div class="col-12 col-lg-4">
        <div class="card-dark border-0 shadow-sm sticky-lg-top" style="top: 85px;">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-tasks text-danger me-2"></i> Application Management</h6>
            </div>
            <div class="card-body-dark p-4">
                <form method="POST" action="<?= site_url('admin/distributors/update_status/' . $distributor->id) ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    
                    <div class="mb-3">
                        <span class="info-label">Created Date</span>
                        <div class="text-white fw-medium mt-0.5" style="font-size: 13.5px;"><?= date('Y-m-d H:i:s', strtotime($distributor->created_at)) ?></div>
                    </div>
                    
                    <div class="mb-3">
                        <span class="info-label">Last Updated</span>
                        <div class="text-white fw-medium mt-0.5" style="font-size: 13.5px;"><?= date('Y-m-d H:i:s', strtotime($distributor->updated_at)) ?></div>
                    </div>
                    
                    <hr style="border-color: var(--border-color); margin: 20px 0;">

                    <div class="mb-3">
                        <label for="statusSelect" class="form-label info-label">Application Status</label>
                        <select name="application_status" id="statusSelect" class="form-control-dark font-medium">
                            <option value="pending" <?= $distributor->application_status === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= $distributor->application_status === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= $distributor->application_status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="remarkInput" class="form-label info-label">Admin Remark</label>
                        <textarea name="admin_remark" id="remarkInput" class="form-control-dark" rows="5" placeholder="Enter reason or feedback for status change..."><?= htmlspecialchars($distributor->admin_remark ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn-red w-100 py-2.5 fw-semibold transition-all">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling elements specifically matching premium dashboard rules */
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
    
    /* Layout fields high contrast */
    .info-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .text-muted-custom {
        color: #a0a0a0 !important;
    }
    .info-label {
        color: #a0a0a0; /* readable high contrast secondary text */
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
