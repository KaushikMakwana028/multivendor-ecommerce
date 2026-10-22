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

<div class="page-header">
    <div>
        <a href="<?= site_url('admin/damage_refund') ?>" class="btn-outline-light-custom" style="margin-bottom: 10px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #999;">
            <i class="fas fa-arrow-left"></i> Back to Requests
        </a>
        <h4 style="margin-top: 10px;">Request Details</h4>
        <p><?= htmlspecialchars($request['request_number']) ?> - Raised on <?= date('d M Y, h:i A', strtotime($request['created_at'])) ?></p>
    </div>
    <div>
        <?php
        $status_badges = [
            'pending'           => 'badge-pending',
            'under_review'      => 'badge-processing',
            'approved'          => 'badge-confirmed',
            'refund_processing' => 'badge-shipped',
            'refunded'          => 'badge-delivered',
            'rejected'          => 'badge-cancelled'
        ];
        $status_labels = [
            'pending'           => 'Pending',
            'under_review'      => 'Under Review',
            'approved'          => 'Approved',
            'refund_processing' => 'Refund Processing',
            'refunded'          => 'Refunded',
            'rejected'          => 'Rejected'
        ];
        $status_class = $status_badges[$request['status']] ?? 'badge-pending';
        $status_label = $status_labels[$request['status']] ?? ucfirst($request['status']);
        ?>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <a href="<?= site_url('admin/damage_refund/delete/' . $request['id']) ?>" class="btn-outline-light-custom text-danger" style="border-color: rgba(224, 16, 32, 0.4); padding: 8px 16px; font-size: 13px;" onclick="return confirm('Are you sure you want to delete this damage / refund request and all uploaded evidence?')" title="Delete Request">
                <i class="fas fa-trash-alt me-1"></i> Delete Request
            </a>
            <span class="order-status-badge <?= $status_class ?>" style="font-size: 14px; padding: 8px 16px;">
                <?= $status_label ?>
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Damage Info & Evidence -->
    <div class="col-lg-8">
        
        <!-- Damage Information -->
        <div class="card-dark mb-4">
            <div class="card-header-dark">
                <h6><i class="fas fa-exclamation-triangle"></i> Damage / Refund Information</h6>
            </div>
            <div class="card-body-dark">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-label" style="color: #666; font-size: 12px; margin-bottom: 4px;">Request Type</div>
                        <div style="font-weight: 600; font-size: 15px;">
                            <?php if ($request['request_type'] === 'refund'): ?>
                                <span style="color: #e57373;"><i class="fas fa-undo"></i> Refund</span>
                            <?php else: ?>
                                <span style="color: #42a5f5;"><i class="fas fa-exchange-alt"></i> Replacement</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label" style="color: #666; font-size: 12px; margin-bottom: 4px;">Calculated Refund Value</div>
                        <div style="font-weight: 700; font-size: 15px; color: #81c784;">₹<?= number_format((float)$request['refund_amount'], 2) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label" style="color: #666; font-size: 12px; margin-bottom: 4px;">Damage Reason</div>
                        <div style="font-weight: 500;"><?= htmlspecialchars($request['damage_reason']) ?></div>
                    </div>
                    <?php if ($request['damage_reason'] === 'Other' && !empty($request['other_damage_reason'])): ?>
                        <div class="col-md-6">
                            <div class="info-label" style="color: #666; font-size: 12px; margin-bottom: 4px;">Other Reason Explanation</div>
                            <div style="font-weight: 500; font-style: italic; color: #ffb74d;"><?= htmlspecialchars($request['other_damage_reason']) ?></div>
                        </div>
                    <?php endif; ?>
                    <div class="col-12">
                        <div class="info-label" style="color: #666; font-size: 12px; margin-bottom: 4px;">Customer Remark</div>
                        <div style="padding: 10px; background: rgba(255,255,255,0.02); border-radius: 6px; border: 1px solid var(--border-color); color: #ccc;">
                            <?= !empty($request['customer_remark']) ? nl2br(htmlspecialchars($request['customer_remark'])) : '<em>No remarks provided by customer.</em>' ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Evidence -->
        <div class="card-dark mb-4">
            <div class="card-header-dark">
                <h6><i class="fas fa-file-image"></i> Customer Evidence</h6>
            </div>
            <div class="card-body-dark">
                <?php
                $images = [];
                $video = null;
                foreach ($request['files'] as $f) {
                    if ($f['file_type'] === 'image') {
                        $images[] = $f;
                    } elseif ($f['file_type'] === 'video') {
                        $video = $f;
                    }
                }
                ?>

                <!-- Images Proofs -->
                <div class="mb-4">
                    <h6 style="color: #999; margin-bottom: 15px; font-size: 13.5px;"><i class="fas fa-images"></i> Uploaded Photo Proofs (<?= count($images) ?>)</h6>
                    <?php if (empty($images)): ?>
                        <p style="color:#666;">No images uploaded.</p>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($images as $img): ?>
                                <div class="col-md-4 col-sm-6">
                                    <a href="<?= base_url($img['file_path']) ?>" target="_blank" class="d-block" style="border: 1px solid var(--border-color); border-radius: 8px; overflow: hidden; background: #0c0c0c; text-align: center; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.02)'" onmouseout="this.style.transform='scale(1)'">
                                        <img src="<?= base_url($img['file_path']) ?>" style="max-width: 100%; max-height: 200px; width: auto; height: 200px; object-fit: contain; display: block; margin: 0 auto;" alt="Damage Photo proof">
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Video Proof -->
                <?php if ($video): ?>
                    <div class="mb-2">
                        <h6 style="color: #999; margin-bottom: 12px; font-size: 13.5px;"><i class="fas fa-video"></i> Uploaded Video Proof (Playable)</h6>
                        <div style="background: #000; border-radius: 8px; overflow: hidden; max-width: 500px; border: 1px solid var(--border-color);">
                            <video width="100%" height="auto" controls style="display: block; outline: none;">
                                <source src="<?= base_url($video['file_path']) ?>" type="<?= $video['mime_type'] ?>">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        <div style="font-size: 11px; color:#666; margin-top:6px;">
                            Size: <?= number_format($video['file_size'] / (1024 * 1024), 2) ?> MB | Format: <?= strtoupper(pathinfo($video['file_name'], PATHINFO_EXTENSION)) ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div>
                        <h6 style="color: #999; font-size: 13.5px;"><i class="fas fa-video"></i> Uploaded Video Proof</h6>
                        <p style="color:#666; font-style: italic;">No video proof uploaded.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Right Column: Customer Info & Order details & Actions -->
    <div class="col-lg-4">
        
        <!-- Customer Information -->
        <div class="card-dark mb-4">
            <div class="card-header-dark">
                <h6><i class="fas fa-user"></i> Customer Information</h6>
            </div>
            <div class="card-body-dark">
                <div style="margin-bottom: 12px;">
                    <div style="color: #666; font-size: 11px;">Customer Name</div>
                    <div style="font-weight: 600; color: #fff;"><?= htmlspecialchars($request['customer_name'] ?? 'N/A') ?></div>
                </div>
                <div style="margin-bottom: 12px;">
                    <div style="color: #666; font-size: 11px;">Mobile Number</div>
                    <div style="font-weight: 500;"><?= htmlspecialchars($request['customer_phone'] ?? 'N/A') ?></div>
                </div>
                <div>
                    <div style="color: #666; font-size: 11px;">Email Address</div>
                    <div style="font-weight: 500;"><a href="mailto:<?= htmlspecialchars($request['customer_email']) ?>" style="color: var(--primary-red); text-decoration: none;"><?= htmlspecialchars($request['customer_email'] ?? 'N/A') ?></a></div>
                </div>
            </div>
        </div>

        <!-- Order & Product Information -->
        <div class="card-dark mb-4">
            <div class="card-header-dark">
                <h6><i class="fas fa-shopping-bag"></i> Order & Product Details</h6>
            </div>
            <div class="card-body-dark">
                <div style="margin-bottom: 15px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                    <div style="color: #666; font-size: 11px;">Order ID / Number</div>
                    <div style="font-weight: 600; font-size: 14px;">
                        <a href="<?= site_url('admin/order/view/' . $request['order_id']) ?>" style="color: var(--primary-red); text-decoration: none;">
                            #<?= htmlspecialchars($request['order_number'] ?? $request['order_id']) ?> <i class="fas fa-external-link-alt" style="font-size: 10px;"></i>
                        </a>
                    </div>
                    <div style="color: #666; font-size: 11px; margin-top: 4px;">Order Date</div>
                    <div style="font-weight: 500; font-size: 13px;"><?= !empty($request['order_created_at']) ? date('d M Y, h:i A', strtotime($request['order_created_at'])) : 'N/A' ?></div>
                </div>
                
                <div style="display: flex; gap: 12px; align-items: flex-start;">
                    <?php if (!empty($request['product_image'])): ?>
                        <div style="width: 60px; height: 60px; border-radius: 6px; border: 1px solid var(--border-color); overflow: hidden; background: #000; flex-shrink: 0;">
                            <img src="<?= base_url('uploads/products/' . basename($request['product_image'])) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                    <div>
                        <div style="font-weight: 600; color: #fff; font-size: 13.5px;"><?= htmlspecialchars($request['product_name'] ?? 'N/A') ?></div>
                        <div style="font-size: 12px; color: #999; margin-top: 2px;">
                            Price: ₹<?= number_format((float)($request['product_price'] ?? 0), 2) ?> | Qty: <?= (int)($request['order_quantity'] ?? 1) ?>
                        </div>
                        <div style="font-size: 12px; font-weight: 600; color: #fff; margin-top: 4px;">
                            Total: ₹<?= number_format((float)($request['product_price'] * $request['order_quantity']), 2) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Workflow / Actions Panel -->
        <div class="card-dark mb-4">
            <div class="card-header-dark">
                <h6><i class="fas fa-cogs"></i> Action Center</h6>
            </div>
            <div class="card-body-dark">
                
                <!-- Pending state actions -->
                <?php if ($request['status'] === 'pending'): ?>
                    <form action="<?= site_url('admin/damage_refund/update_status/' . $request['id']) ?>" method="POST" style="display:flex; flex-direction:column; gap:12px;">
                        <input type="hidden" name="action" value="mark_under_review">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        <button type="submit" class="btn-red w-100" style="padding:10px;"><i class="fas fa-search"></i> Mark Under Review</button>
                    </form>
                    
                    <hr style="border-color: var(--border-color); margin: 15px 0;">

                    <form action="<?= site_url('admin/damage_refund/update_status/' . $request['id']) ?>" method="POST" style="display:flex; flex-direction:column; gap:10px;">
                        <input type="hidden" name="action" value="reject">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        <div class="mb-2">
                            <label class="form-label" style="font-size: 12px; color: #999;">Rejection Remark (Required)</label>
                            <textarea name="admin_remark" class="form-control-dark" style="height: 70px; font-size:13px;" placeholder="Explain reason for rejection..." required></textarea>
                        </div>
                        <button type="submit" class="btn-clear w-100" style="background:#e57373; border-color:#e57373; color:#fff; padding:10px;"><i class="fas fa-times-circle"></i> Reject Request</button>
                    </form>

                <!-- Under Review state actions -->
                <?php elseif ($request['status'] === 'under_review'): ?>
                    <form action="<?= site_url('admin/damage_refund/update_status/' . $request['id']) ?>" method="POST" style="display:flex; flex-direction:column; gap:15px;">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        
                        <div class="mb-2">
                            <label class="form-label" style="font-size: 12px; color: #999;">Admin Remark (Optional for Approval, Required for Rejection)</label>
                            <textarea name="admin_remark" id="adminRemarkArea" class="form-control-dark" style="height: 80px; font-size:13px;" placeholder="Add details or decision remarks..."><?= htmlspecialchars($request['admin_remark'] ?? '') ?></textarea>
                        </div>
                        
                        <div style="display:flex; gap:10px;">
                            <button type="submit" name="action" value="approve" class="btn-red flex-fill" style="padding:10px;"><i class="fas fa-check-circle"></i> Approve</button>
                            <button type="submit" name="action" value="reject" onclick="return validateRejectionRemark();" class="btn-clear flex-fill" style="background:#e57373; border-color:#e57373; color:#fff; padding:10px;"><i class="fas fa-times-circle"></i> Reject</button>
                        </div>
                    </form>
                    
                    <script>
                        function validateRejectionRemark() {
                            const remark = document.getElementById('adminRemarkArea').value.trim();
                            if (remark === '') {
                                alert('Rejection remark is required when rejecting a request.');
                                return false;
                            }
                            return true;
                        }
                    </script>

                <!-- Approved state actions -->
                <?php elseif ($request['status'] === 'approved'): ?>
                    <?php if ($request['request_type'] === 'refund'): ?>
                        <form action="<?= site_url('admin/damage_refund/update_status/' . $request['id']) ?>" method="POST" style="display:flex; flex-direction:column; gap:12px;">
                            <input type="hidden" name="action" value="start_refund_processing">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            
                            <div>
                                <label class="form-label" style="font-size: 12px; color: #999;">Refund Method</label>
                                <select name="refund_method" class="form-control-dark" style="font-size:13px;" required>
                                    <option value="Original Payment Method">Original Payment Method</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="UPI / Wallet">UPI / Wallet</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="form-label" style="font-size: 12px; color: #999;">Refund Amount (₹)</label>
                                <input type="number" step="0.01" name="refund_amount" class="form-control-dark" value="<?= (float)$request['refund_amount'] ?>" style="font-size:13px;" required>
                            </div>

                            <button type="submit" class="btn-red w-100" style="padding:10px; margin-top:5px;"><i class="fas fa-spinner fa-spin"></i> Process Refund</button>
                        </form>
                    <?php else: ?>
                        <div style="text-align: center; padding: 15px; border: 1px dashed rgba(76, 175, 80, 0.4); border-radius: 8px; background: rgba(76, 175, 80, 0.05);">
                            <i class="fas fa-check-circle" style="font-size: 28px; color: #81c784; margin-bottom: 8px;"></i>
                            <h6 style="color: #fff; margin-bottom: 4px;">Approved (Replacement)</h6>
                            <p style="font-size: 12px; color: #999; margin: 0;">This is a Replacement Request. Please complete fulfillment manually outside of this system.</p>
                        </div>
                    <?php endif; ?>

                <!-- Refund Processing state actions -->
                <?php elseif ($request['status'] === 'refund_processing'): ?>
                    <form action="<?= site_url('admin/damage_refund/update_status/' . $request['id']) ?>" method="POST" style="display:flex; flex-direction:column; gap:12px;">
                        <input type="hidden" name="action" value="complete_refund">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                        
                        <div>
                            <label class="form-label" style="font-size: 12px; color: #999;">Transaction / Reference ID (Required)</label>
                            <input type="text" name="refund_transaction_id" class="form-control-dark" style="font-size:13px;" placeholder="Enter bank/UPI tx ID..." required>
                        </div>
                        
                        <div>
                            <label class="form-label" style="font-size: 12px; color: #999;">Completion Remark (Optional)</label>
                            <textarea name="completion_remark" class="form-control-dark" style="height: 60px; font-size:13px;" placeholder="Add transaction or completion notes..."></textarea>
                        </div>

                        <button type="submit" class="btn-red w-100" style="background:#4caf50; border-color:#4caf50; padding:10px;"><i class="fas fa-check-double"></i> Complete Refund (Refunded)</button>
                    </form>

                <!-- Finalized states (Refunded / Rejected / Approved Replacement) -->
                <?php else: ?>
                    <div style="background: rgba(255,255,255,0.02); border: 1px solid var(--border-color); border-radius: 8px; padding: 15px;">
                        <div style="font-weight: 600; color: #fff; margin-bottom: 12px; display:flex; align-items:center; gap:6px;">
                            <i class="fas fa-info-circle" style="color: var(--primary-red);"></i> Resolution Log
                        </div>
                        
                        <?php if (!empty($request['approved_by'])): ?>
                            <div style="margin-bottom: 8px; font-size: 12.5px;">
                                <span style="color:#666;">Approved by:</span> <strong><?= htmlspecialchars($request['approved_by_name'] ?? 'Admin') ?></strong>
                            </div>
                            <div style="margin-bottom: 12px; font-size: 12px; color:#999;">
                                <?= date('d M Y, h:i A', strtotime($request['approved_at'])) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($request['rejected_by'])): ?>
                            <div style="margin-bottom: 8px; font-size: 12.5px;">
                                <span style="color:#666;">Rejected by:</span> <strong><?= htmlspecialchars($request['rejected_by_name'] ?? 'Admin') ?></strong>
                            </div>
                            <div style="margin-bottom: 12px; font-size: 12px; color:#999;">
                                <?= date('d M Y, h:i A', strtotime($request['rejected_at'])) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($request['refund_processed_by'])): ?>
                            <div style="margin-bottom: 8px; font-size: 12.5px;">
                                <span style="color:#666;">Processed by:</span> <strong><?= htmlspecialchars($request['refund_processed_by_name'] ?? 'Admin') ?></strong>
                            </div>
                            <div style="margin-bottom: 8px; font-size: 12px; color:#999;">
                                <?= date('d M Y, h:i A', strtotime($request['refund_processed_at'])) ?>
                            </div>
                            <div style="margin-bottom: 8px; font-size: 12.5px;">
                                <span style="color:#666;">Method:</span> <strong><?= htmlspecialchars($request['refund_method']) ?></strong>
                            </div>
                            <div style="margin-bottom: 12px; font-size: 12.5px;">
                                <span style="color:#666;">Amount:</span> <strong style="color: #81c784;">₹<?= number_format((float)$request['refund_amount'], 2) ?></strong>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($request['refund_transaction_id'])): ?>
                            <div style="margin-bottom: 12px; font-size: 12.5px; padding: 6px 10px; background: rgba(0,0,0,0.2); border-radius: 4px; border: 1px solid var(--border-color);">
                                <span style="color:#999; font-size: 11px; display:block;">Transaction ID:</span>
                                <strong style="color: #ffa726; font-family: monospace; font-size: 13px;"><?= htmlspecialchars($request['refund_transaction_id']) ?></strong>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($request['admin_remark'])): ?>
                            <div>
                                <span style="color:#666; font-size: 12.5px; display:block; margin-bottom:4px;">Admin Remark / Log:</span>
                                <div style="font-size:12px; color:#ccc; background: rgba(0,0,0,0.1); padding: 8px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.03);">
                                    <?= nl2br(htmlspecialchars($request['admin_remark'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<style>
    .info-label {
        font-weight: 500;
    }
    
    .form-control-dark {
        background: var(--light-gray);
        border: 1px solid var(--border-color);
        color: var(--white-text);
        padding: 8px 12px;
        border-radius: 6px;
        width: 100%;
    }

    .form-control-dark:focus {
        outline: none;
        border-color: var(--primary-red);
        background: var(--card-bg);
    }
    
    .btn-outline-light-custom {
        display: inline-flex;
        align-items: center;
        background: transparent;
        border: 1px solid var(--border-color);
        color: #999;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.2s;
        font-size: 13px;
        font-weight: 500;
    }
    
    .btn-outline-light-custom:hover {
        color: #fff;
        border-color: #555;
        background: rgba(255,255,255,0.02);
    }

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

    .badge-processing {
        background: rgba(156, 39, 176, 0.15);
        color: #ab47bc;
        border: 1px solid rgba(156, 39, 176, 0.3);
    }

    .badge-confirmed {
        background: rgba(33, 150, 243, 0.15);
        color: #42a5f5;
        border: 1px solid rgba(33, 150, 243, 0.3);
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
</style>
