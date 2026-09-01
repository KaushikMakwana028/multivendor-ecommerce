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
        <h4 class="text-white fw-bold">Manufacturer Details</h4>
        <p class="text-muted-custom mb-0" style="font-size: 13.5px;">Review manufacturer profile information and manage application status</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url('admin/manufacturers/delete/' . $manufacturer->id) ?>" class="btn-clear py-2 px-3 border transition-all text-danger" onclick="return confirm('Are you sure you want to delete this manufacturer application?')" title="Delete Manufacturer" style="border-color: rgba(224, 16, 32, 0.4) !important;">
            <i class="fas fa-trash-alt me-1"></i> Delete
        </a>
        <a href="<?= site_url('admin/manufacturers') ?>" class="btn-clear py-2 px-3 border transition-all">
            <i class="fas fa-arrow-left me-1"></i> Back to List
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Details -->
    <div class="col-12 col-lg-8">
        <!-- Personal and Contact Information -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-user text-danger me-2"></i> Company & Owner Info</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Company Name</span>
                            <span class="info-val text-white fw-bold" style="font-size: 15.5px;"><?= htmlspecialchars($manufacturer->company_name) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Owner Name</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->owner_name) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Mobile Number</span>
                            <span class="info-val text-white fw-semibold">
                                <?= htmlspecialchars($manufacturer->mobile_number) ?>
                                <?php if ($manufacturer->otp_verified): ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-0.5 ms-2" style="font-size: 10px; font-weight: 500;">Verified</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2 py-0.5 ms-2" style="font-size: 10px; font-weight: 500;">Unverified</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Email Address</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->email) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Company Type</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->company_type ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Brand Name</span>
                            <span class="info-val text-white fw-semibold"><?= htmlspecialchars($manufacturer->brand_name ?? 'N/A') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Business & Category Info -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-briefcase text-danger me-2"></i> Business & Production Details</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Manufacturing Category</span>
                            <span class="info-val text-white fw-medium"><?= htmlspecialchars($manufacturer->manufacturing_category ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Products Category</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->products_category ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Minimum Order Quantity (MOQ)</span>
                            <span class="info-val text-white fw-semibold"><?= htmlspecialchars($manufacturer->moq ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Production Capacity</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->production_capacity ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Delivery Area</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->delivery_area ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Dispatch Time</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->dispatch_time ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-group">
                            <span class="info-label">Price List Details</span>
                            <div class="info-val text-white p-3 rounded" style="background: var(--light-gray); border: 1px solid var(--border-color); font-size: 13.5px; line-height: 1.5;">
                                <?= !empty($manufacturer->price_list) ? nl2br(htmlspecialchars($manufacturer->price_list)) : '<span class="text-muted-custom" style="font-style: italic;">Not Provided</span>' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Factory, Location & Warehouse Info -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-map-marker-alt text-danger me-2"></i> Factory & Warehouse Address</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="info-group">
                            <span class="info-label">Factory Address</span>
                            <span class="info-val text-white" style="line-height: 1.6;"><?= nl2br(htmlspecialchars($manufacturer->factory_address)) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">City</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->city) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">State</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->state) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-group">
                            <span class="info-label">Pincode</span>
                            <span class="info-val fw-semibold text-white"><?= htmlspecialchars($manufacturer->pincode) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">Manufacturing Location / Hub</span>
                            <span class="info-val text-white"><?= htmlspecialchars($manufacturer->manufacturing_location ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="info-group">
                            <span class="info-label">Warehouse Details</span>
                            <div class="info-val text-white p-3 rounded" style="background: var(--light-gray); border: 1px solid var(--border-color); font-size: 13.5px; line-height: 1.5;">
                                <?= !empty($manufacturer->warehouse_details) ? nl2br(htmlspecialchars($manufacturer->warehouse_details)) : '<span class="text-muted-custom" style="font-style: italic;">Not Provided</span>' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Legal Info -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-file-invoice text-danger me-2"></i> Legal & Tax Identification</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">GST Number</span>
                            <span class="info-val fw-mono text-white fw-semibold"><?= !empty($manufacturer->gst_number) ? htmlspecialchars($manufacturer->gst_number) : '<span class="text-muted-custom" style="font-style:italic;">Not Provided</span>' ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <span class="info-label">PAN Number</span>
                            <span class="info-val fw-mono text-white fw-bold"><?= htmlspecialchars($manufacturer->pan_number) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="card-dark border-0 mb-4 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-file-pdf text-danger me-2"></i> Uploaded Documents & PDF Catalogue</h6>
            </div>
            <div class="card-body-dark p-4">
                <!-- PDF Product Catalogue -->
                <div class="mb-4 p-3 rounded d-flex align-items-center justify-content-between" style="background: var(--light-gray); border: 1px solid var(--border-color);">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-file-pdf text-danger" style="font-size: 28px;"></i>
                        <div>
                            <div class="text-white fw-semibold" style="font-size: 13.5px;">Product Catalogue PDF</div>
                            <div class="text-muted-custom small">Catalogue specifications and prices</div>
                        </div>
                    </div>
                    <?php if (!empty($manufacturer->product_catalogue_pdf)): ?>
                        <a href="<?= base_url('uploads/manufacturers/' . $manufacturer->product_catalogue_pdf) ?>" target="_blank" class="btn-clear py-2 px-3 fw-semibold" style="font-size: 12.5px;">
                            <i class="fas fa-external-link-alt me-1"></i> View Catalogue
                        </a>
                    <?php else: ?>
                        <span class="text-muted-custom small" style="font-style: italic;">Not Uploaded</span>
                    <?php endif; ?>
                </div>

                <div class="row g-3">
                    <?php
                    // Document mapping
                    $doc_labels = [
                        'gst_certificate'       => 'GST Certificate',
                        'pan_document'          => 'PAN Document',
                        'business_registration' => 'Business Reg.',
                        'bank_details'          => 'Bank Details',
                        'other'                 => 'Other Attachment'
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
                                    $clean_filename = strtok($filename, '?');
                                    $ext = pathinfo($clean_filename, PATHINFO_EXTENSION);
                                    $is_image = (strtolower($ext) !== 'pdf');
                                    $file_url = (strpos($filename, 'http://') === 0 || strpos($filename, 'https://') === 0) 
                                        ? $filename 
                                        : base_url('uploads/manufacturers/' . $filename);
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

        <!-- Photos -->
        <div class="card-dark border-0 shadow-sm">
            <div class="card-header-dark border-bottom py-3 px-4" style="border-color: var(--border-color) !important;">
                <h6 class="text-white fw-bold mb-0"><i class="fas fa-images text-danger me-2"></i> Factory & Product Gallery</h6>
            </div>
            <div class="card-body-dark p-4">
                <div class="row g-3">
                    <?php
                    // Photo mapping
                    $photo_labels = [
                        'factory'   => 'Factory Photo',
                        'warehouse' => 'Warehouse Photo',
                        'product'   => 'Product Photo',
                        'other'     => 'Other Photo'
                    ];

                    $uploaded_photos = [];
                    foreach ($photos as $ph) {
                        $uploaded_photos[$ph->photo_type] = $ph->photo_url;
                    }

                    foreach ($photo_labels as $type => $label):
                        $filename = $uploaded_photos[$type] ?? null;
                    ?>
                        <div class="col-md-3">
                            <div class="p-3 rounded text-center d-flex flex-column justify-content-between" style="background: var(--light-gray); border: 1px solid var(--border-color); min-height: 180px; height: 100%;">
                                <div class="info-label mb-2 fw-bold" style="font-size: 11px; letter-spacing: 0.5px;"><?= $label ?></div>
                                <?php if (!empty($filename)): 
                                    $file_url = (strpos($filename, 'http://') === 0 || strpos($filename, 'https://') === 0) 
                                        ? $filename 
                                        : base_url('uploads/manufacturers/' . $filename);
                                ?>
                                    <div class="mb-3 d-flex align-items-center justify-content-center overflow-hidden rounded border" style="height:90px; border-color: rgba(255,255,255,0.08) !important; background: #000;">
                                        <img src="<?= $file_url ?>" style="max-height:100%; max-width:100%; object-fit:contain; width:auto; height:auto;">
                                    </div>
                                    <a href="<?= $file_url ?>" target="_blank" class="btn-clear w-100 py-1.5 fw-semibold" style="font-size: 12px;">
                                        <i class="fas fa-expand me-1"></i> View Photo
                                    </a>
                                <?php else: ?>
                                    <div class="mb-3 d-flex align-items-center justify-content-center text-muted-custom" style="height:90px; opacity: 0.25;">
                                        <i class="fas fa-image" style="font-size:32px;"></i>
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
                <form method="POST" action="<?= site_url('admin/manufacturers/update_status/' . $manufacturer->id) ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    
                    <div class="mb-3">
                        <span class="info-label">Created Date</span>
                        <div class="text-white fw-medium mt-0.5" style="font-size: 13.5px;"><?= date('Y-m-d H:i:s', strtotime($manufacturer->created_at)) ?></div>
                    </div>
                    
                    <div class="mb-3">
                        <span class="info-label">Last Updated</span>
                        <div class="text-white fw-medium mt-0.5" style="font-size: 13.5px;"><?= date('Y-m-d H:i:s', strtotime($manufacturer->updated_at)) ?></div>
                    </div>
                    
                    <hr style="border-color: var(--border-color); margin: 20px 0;">

                    <div class="mb-3">
                        <label for="statusSelect" class="form-label info-label">Application Status</label>
                        <select name="status" id="statusSelect" class="form-control-dark font-medium">
                            <option value="pending" <?= $manufacturer->status === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= $manufacturer->status === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="rejected" <?= $manufacturer->status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="remarkInput" class="form-label info-label">Admin Remarks</label>
                        <textarea name="admin_remarks" id="remarkInput" class="form-control-dark" rows="5" placeholder="Enter reason or feedback for status change..."><?= htmlspecialchars($manufacturer->admin_remarks ?? '') ?></textarea>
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
    .text-muted-custom {
        color: #a0a0a0 !important;
    }
    
    /* Layout fields high contrast */
    .info-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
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
