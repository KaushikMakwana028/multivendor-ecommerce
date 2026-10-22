<style>
    /* --- B2B Dashboard Theme Custom Styles --- */
    .dashboard-bg {
        background-color: var(--bg-dark) !important;
        color: var(--text-primary) !important;
        min-height: 80vh;
        margin-top: -24px; /* offset standard padding */
        padding-top: 40px;
        padding-bottom: 60px;
    }

    .dashboard-container {
        max-width: 1200px;
    }

    /* Sidebar Column */
    .sidebar-card {
        background-color: var(--card-glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 24px 16px;
        position: sticky;
        top: 100px;
    }

    .sidebar-avatar-section {
        text-align: center;
        margin-bottom: 30px;
    }

    .avatar-upload-container {
        position: relative;
        width: 110px;
        height: 110px;
        margin: 0 auto 12px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #27272a;
        cursor: pointer;
        background-color: #09090b;
    }

    .avatar-preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-upload-overlay {
        position: absolute;
        inset: 0;
        background-color: rgba(0,0,0,0.65);
        color: #f4f4f5;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .avatar-upload-container:hover .avatar-upload-overlay {
        opacity: 1;
    }

    .avatar-upload-overlay i {
        font-size: 20px;
        margin-bottom: 4px;
    }

    .sidebar-username {
        font-weight: 700;
        font-size: 18px;
        color: #f4f4f5;
        margin: 0;
    }

    .sidebar-userrole {
        font-size: 12px;
        color: #a1a1aa;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 4px;
    }

    /* Tab Buttons in Sidebar */
    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 20px;
    }

    .tab-btn-link {
        background: none;
        border: none;
        color: #a1a1aa;
        padding: 12px 16px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 14.5px;
        text-align: left;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.25s;
        text-decoration: none;
        cursor: pointer;
        width: 100%;
    }

    .tab-btn-link:hover {
        color: #f4f4f5;
        background-color: rgba(255,255,255,0.03);
    }

    .tab-btn-link.active {
        color: var(--text-primary) !important;
        background-color: var(--primary-red) !important;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.25);
    }

    .tab-btn-link.signout-btn {
        margin-top: 20px;
        border-top: 1px solid var(--border-dark);
        border-radius: 0;
        padding-top: 20px;
    }

    .tab-btn-link.signout-btn:hover {
        color: var(--primary-red);
        background: none;
    }

    /* Content Cards */
    .content-card {
        background-color: var(--card-glass);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border-dark);
        border-radius: 12px;
        padding: 30px;
        height: 100%;
    }

    .content-header-title {
        font-family: 'Outfit', sans-serif;
        font-size: 26px;
        color: var(--text-primary);
        margin-bottom: 24px;
        border-bottom: 1px solid var(--border-dark);
        padding-bottom: 12px;
    }

    @media (max-width: 991.98px) {
        .sidebar-card {
            position: relative;
            top: 0;
            margin-bottom: 24px;
            padding: 16px;
        }
        .sidebar-nav {
            flex-direction: row !important;
            overflow-x: auto;
            white-space: nowrap;
            gap: 12px;
            padding-bottom: 8px;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
        .tab-btn-link {
            display: inline-flex;
            width: auto !important;
            padding: 10px 18px;
            white-space: nowrap;
        }
        .tab-btn-link.signout-btn {
            margin-top: 0 !important;
            border-top: none !important;
            padding-top: 10px !important;
        }
    }

    /* Custom form styling with red focus glow */
    .dashboard-form-label {
        font-size: 12px;
        font-weight: 600;
        color: #a1a1aa;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .dashboard-input {
        background-color: #09090b !important;
        border: 1px solid #27272a !important;
        color: #f4f4f5 !important;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
    }

    .dashboard-input:focus {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.25) !important;
        outline: none;
    }

    .dashboard-input[readonly] {
        opacity: 0.6;
    }

    .btn-dashboard-save {
        background-color: #dc2626;
        color: white;
        font-weight: 600;
        font-size: 14.5px;
        padding: 12px 30px;
        border-radius: 8px;
        border: none;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.2);
    }

    .btn-dashboard-save:hover {
        background-color: #b91c1c;
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.35);
    }

    /* Addresses Tab styling */
    .address-card {
        background-color: #09090b;
        border: 1px solid #27272a;
        border-radius: 10px;
        padding: 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s;
    }

    .address-card:hover {
        border-color: #dc2626;
    }

    .address-name {
        font-weight: 600;
        font-size: 16px;
        color: #f4f4f5;
        margin-bottom: 6px;
    }

    .address-details {
        font-size: 13.5px;
        color: #a1a1aa;
        line-height: 1.6;
        margin-bottom: 15px;
        flex-grow: 1;
    }

    .address-actions {
        display: flex;
        gap: 12px;
        border-top: 1px solid #27272a;
        padding-top: 12px;
        margin-top: 10px;
    }

    .btn-address-action {
        background: none;
        border: none;
        color: #a1a1aa;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        padding: 0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s;
    }

    .btn-address-action:hover {
        color: #f4f4f5;
    }

    .btn-address-action.delete:hover {
        color: #dc2626;
    }

    .btn-address-action.default:hover {
        color: #27ae60;
    }

    .badge-default-addr {
        background-color: rgba(39, 174, 96, 0.1);
        color: #2ecc71;
        border: 1px solid rgba(39, 174, 96, 0.3);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 3px 8px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 12px;
    }

    .add-address-card {
        border: 2px dashed #27272a;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        min-height: 180px;
    }

    .add-address-card:hover {
        border-color: #dc2626;
        color: #f4f4f5;
    }

    .add-address-card i {
        font-size: 28px;
        color: #a1a1aa;
        margin-bottom: 8px;
        transition: color 0.3s;
    }

    .add-address-card:hover i {
        color: #dc2626;
    }

    /* Orders Tab styling */
    .order-card {
        background-color: #09090b;
        border: 1px solid #27272a;
        border-radius: 10px;
        padding: 22px;
        margin-bottom: 20px;
        transition: all 0.3s;
    }

    .order-card:hover {
        border-color: #27272a;
    }

    .order-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 1px solid #27272a;
        padding-bottom: 12px;
        margin-bottom: 16px;
    }

    .order-number {
        font-size: 15px;
        font-weight: 700;
        color: #f4f4f5;
        margin: 0;
    }

    .order-date {
        font-size: 13px;
        color: #a1a1aa;
    }

    .order-summary-txt {
        font-size: 14px;
        color: #a1a1aa;
        margin-bottom: 16px;
    }

    .order-meta-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        background-color: rgba(255,255,255,0.01);
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
    }

    .order-total-price {
        font-weight: 700;
        font-size: 16px;
        color: #f4f4f5;
    }

    /* Order Status Pills */
    .status-pill {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-block;
    }

    .status-pending { background-color: rgba(241, 196, 15, 0.1); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.3); }
    .status-confirmed { background-color: rgba(52, 152, 219, 0.1); color: #3498db; border: 1px solid rgba(52, 152, 219, 0.3); }
    .status-processing { background-color: rgba(155, 89, 182, 0.1); color: #9b59b6; border: 1px solid rgba(155, 89, 182, 0.3); }
    .status-shipped { background-color: rgba(230, 126, 34, 0.1); color: #e67e22; border: 1px solid rgba(230, 126, 34, 0.3); }
    .status-out_for_delivery { background-color: rgba(233, 30, 99, 0.1); color: #e91e63; border: 1px solid rgba(233, 30, 99, 0.3); }
    .status-delivered { background-color: rgba(46, 204, 113, 0.1); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.3); }
    .status-cancelled { background-color: rgba(231, 76, 60, 0.1); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.3); }
    .status-canceled { background-color: rgba(231, 76, 60, 0.1); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.3); }
    .status-failed { background-color: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.3); }

    /* Payment Badges */
    .pay-badge {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 3px 8px;
        border-radius: 4px;
        display: inline-block;
    }
    .pay-method-cod { background-color: rgba(161, 161, 170, 0.15); color: #a1a1aa; border: 1px solid rgba(161, 161, 170, 0.3); }
    .pay-method-online { background-color: rgba(52, 152, 219, 0.15); color: #3498db; border: 1px solid rgba(52, 152, 219, 0.3); }
    
    .pay-status-pending { background-color: rgba(241, 196, 15, 0.15); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.3); }
    .pay-status-paid { background-color: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.3); }
    .pay-status-success { background-color: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.3); }
    .pay-status-failed { background-color: rgba(231, 76, 60, 0.15); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.3); }

    .order-actions-row {
        display: flex;
        align-items: center;
        gap: 10px;
        border-top: 1px solid #1f1f23;
        padding-top: 15px;
        margin-top: 15px;
    }

    .btn-order-action {
        font-family: 'Outfit', sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .btn-view-details {
        background-color: #27272a;
        border: 1px solid #3f3f46;
        color: #f4f4f5;
    }
    .btn-view-details:hover {
        background-color: #3f3f46;
        border-color: #52525b;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-cancel-order {
        background-color: rgba(220, 38, 38, 0.08);
        border: 1px solid rgba(220, 38, 38, 0.25);
        color: #f87171;
    }
    .btn-cancel-order:hover {
        background-color: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
    }

    .btn-delete-order {
        background-color: rgba(220, 38, 38, 0.05);
        border: 1px solid rgba(220, 38, 38, 0.15);
        color: #f87171;
    }
    .btn-delete-order:hover {
        background-color: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
    }

    .btn-track-order {
        background-color: rgba(59, 130, 246, 0.08);
        border: 1px solid rgba(59, 130, 246, 0.2);
        color: #60a5fa;
    }
    .btn-track-order:hover {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
    }

    .btn-retry-payment {
        background-color: rgba(217, 119, 6, 0.08);
        border: 1px solid rgba(217, 119, 6, 0.2);
        color: #f59e0b;
    }
    .btn-retry-payment:hover {
        background-color: #d97706;
        border-color: #d97706;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(217, 119, 6, 0.15);
    }

    /* Mobile tabs layout */
    @media (max-width: 767.98px) {
        .sidebar-card {
            position: static;
            padding: 16px;
            margin-bottom: 20px;
        }

        .sidebar-nav {
            flex-direction: row;
            overflow-x: auto;
            white-space: nowrap;
            padding-bottom: 5px;
            border-bottom: 1px solid #27272a;
        }

        .tab-btn-link {
            flex: 0 0 auto;
            padding: 8px 16px;
        }

        .tab-btn-link.signout-btn {
            margin-top: 0;
            border-top: none;
            padding-top: 8px;
            border-left: 1px solid #27272a;
            padding-left: 16px;
            margin-left: 10px;
        }
    }

    /* --- Order Details Modal Styles --- */
    .details-modal-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 16px;
        text-align: left;
    }
    @media (max-width: 768px) {
        .details-modal-grid {
            grid-template-columns: 1fr;
        }
    }
    .premium-card {
        background-color: #121214;
        border: 1px solid #1f1f23;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }
    .details-section-title {
        font-family: 'Outfit', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        color: #f4f4f5;
        border-bottom: 1px solid #27272a;
        padding-bottom: 8px;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.75px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .details-item-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px;
        background-color: #18181b;
        border: 1px solid #27272a;
        border-radius: 8px;
        margin-bottom: 8px;
        transition: border-color 0.2s, transform 0.2s;
    }
    .details-item-row:hover {
        border-color: #dc2626;
        transform: translateY(-1px);
    }
    .details-item-img {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid #27272a;
        background-color: #09090b;
    }
    .details-item-info {
        flex-grow: 1;
    }
    .details-item-name {
        font-size: 13px;
        font-weight: 600;
        color: #f4f4f5;
        margin-bottom: 2px;
        line-height: 1.3;
    }
    .details-item-meta {
        font-size: 11.5px;
        color: #a1a1aa;
    }
    .details-totals-box {
        border-top: 1px dashed #27272a;
        padding-top: 12px;
        margin-top: 12px;
    }
    .details-total-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: #a1a1aa;
        margin-bottom: 6px;
    }
    .details-total-row:last-child {
        margin-bottom: 0;
        padding-top: 8px;
        border-top: 1px solid #27272a;
        font-size: 14px;
        font-weight: 700;
        color: #f4f4f5;
    }
    .details-info-block {
        font-size: 13px;
        line-height: 1.5;
    }
    .details-info-block p {
        margin: 0 0 6px 0;
    }
    .details-info-block p:last-child {
        margin-bottom: 0;
    }
    
    /* Tracking Timeline style */
    .tracking-timeline {
        position: relative;
        padding-left: 20px;
        border-left: 2px solid #27272a;
        margin-left: 10px;
        margin-top: 15px;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 16px;
    }
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    .timeline-dot {
        position: absolute;
        left: -26px;
        top: 4px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #3f3f46;
        border: 2px solid #18181b;
        z-index: 2;
    }
    .timeline-item.active .timeline-dot {
        background-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220,38,38,0.25);
    }
    .timeline-item.completed .timeline-dot {
        background-color: #2ecc71;
    }

    /* Custom Step Timeline (B2B orders progress fallback) */
    .timeline-steps-container {
        position: relative;
        padding-left: 15px;
        margin-left: 12px;
        margin-top: 10px;
    }
    .timeline-steps-container::before {
        content: '';
        position: absolute;
        left: 14px;
        top: 15px;
        bottom: 15px;
        width: 2px;
        background-color: #27272a;
        z-index: 1;
    }
    .timeline-step-row {
        position: relative;
        z-index: 2;
    }
    .step-icon-wrapper {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: #1c1c1e;
        border: 2px solid #27272a;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #71717a;
        font-size: 12px;
        transition: all 0.3s;
    }
    .timeline-step-row.completed .step-icon-wrapper {
        background-color: rgba(34, 197, 94, 0.15);
        border-color: #22c55e;
        color: #22c55e;
    }
    .timeline-step-row.active .step-icon-wrapper {
        background-color: rgba(220, 38, 38, 0.15);
        border-color: #dc2626;
        color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220,38,38,0.15);
    }
    .timeline-step-row.upcoming .step-icon-wrapper {
        background-color: #09090b;
        border-color: #27272a;
        color: #52525b;
    }

    /* Scrollbars customization */
    .details-item-list::-webkit-scrollbar {
        width: 4px;
    }
    .details-item-list::-webkit-scrollbar-track {
        background: transparent;
    }
    .details-item-list::-webkit-scrollbar-thumb {
        background: #27272a;
        border-radius: 2px;
    }
    .details-item-list::-webkit-scrollbar-thumb:hover {
        background: #dc2626;
    }

    /* SweetAlert2 Popup Overrides for Premium Layout */
    .swal2-popup .swal2-html-container {
        max-height: 75vh !important;
        overflow-y: auto !important;
        margin: 1.25rem 1.25rem 0 !important;
        padding-right: 4px !important;
    }
    .swal2-popup .swal2-html-container::-webkit-scrollbar {
        width: 6px;
    }
    .swal2-popup .swal2-html-container::-webkit-scrollbar-track {
        background: #18181b;
        border-radius: 4px;
    }
    .swal2-popup .swal2-html-container::-webkit-scrollbar-thumb {
        background: #27272a;
        border-radius: 4px;
    }
    .swal2-popup .swal2-html-container::-webkit-scrollbar-thumb:hover {
        background: #dc2626;
    }
    .swal2-popup .swal2-actions {
        margin-top: 20px !important;
        border-top: 1px solid #27272a;
        padding-top: 15px;
        width: calc(100% - 2.5rem) !important;
        margin-left: 1.25rem !important;
        margin-right: 1.25rem !important;
        justify-content: flex-end;
        gap: 10px;
    }
    .swal2-popup .swal2-styled {
        padding: 10px 24px !important;
        font-family: 'Outfit', sans-serif !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        border-radius: 8px !important;
        margin: 0 !important;
        box-shadow: none !important;
        transition: all 0.25s !important;
    }
    .swal2-popup .swal2-confirm {
        background-color: #27272a !important;
        color: #f4f4f5 !important;
        border: 1px solid #3f3f46 !important;
    }
    .swal2-popup .swal2-confirm:hover {
        background-color: #3f3f46 !important;
        color: #ffffff !important;
    }
    .swal2-popup .swal2-cancel {
        background-color: #dc2626 !important;
        color: #ffffff !important;
        border: 1px solid #dc2626 !important;
    }
    .swal2-popup .swal2-cancel:hover {
        background-color: #b91c1c !important;
        border-color: #b91c1c !important;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2) !important;
    }
</style>

<div class="dashboard-bg">
    <div class="container dashboard-container">
        <div class="row g-4">
            
            <!-- LEFT COLUMN: SIDEBAR -->
            <div class="col-md-3">
                <div class="sidebar-card">
                    <!-- Profile avatar edit wrapper -->
                    <div class="sidebar-avatar-section">
                        <div class="avatar-upload-container" onclick="triggerAvatarInput()">
                            <?php if (!empty($user->image)): ?>
                                <img src="<?php echo base_url('uploads/profile/' . $user->image); ?>" id="sidebarAvatarImg" class="avatar-preview-img" alt="Avatar">
                            <?php else: ?>
                                <img src="<?php echo base_url('uploads/profile_placeholder.png'); ?>" id="sidebarAvatarImg" class="avatar-preview-img" alt="Avatar">
                            <?php endif; ?>
                            <div class="avatar-upload-overlay">
                                <i class="fa-solid fa-camera"></i>
                                <span>Change</span>
                            </div>
                        </div>
                        
                        <!-- Hidden file input for avatar uploading -->
                        <form id="avatarForm" enctype="multipart/form-data" class="d-none">
                            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                            <input type="file" id="avatarInput" name="avatar" accept="image/png, image/jpeg, image/jpg" onchange="uploadAvatar()">
                        </form>

                        <h3 class="sidebar-username"><?php echo htmlspecialchars($user->name); ?></h3>
                        <p class="sidebar-userrole"><?php echo ($user->role == 1) ? 'B2B Retailer' : 'Regular Customer'; ?></p>
                    </div>

                    <!-- Sidebar Tab Switchers Navigation -->
                    <div class="sidebar-nav">
                        <button class="tab-btn-link <?php echo ($active_tab == 'profile') ? 'active' : ''; ?>" onclick="switchTab('profile')">
                            <i class="fa-solid fa-user-circle"></i> Profile Info
                        </button>
                        <button class="tab-btn-link <?php echo ($active_tab == 'addresses') ? 'active' : ''; ?>" onclick="switchTab('addresses')">
                            <i class="fa-solid fa-map-location-dot"></i> Saved Addresses
                        </button>
                        <button class="tab-btn-link <?php echo ($active_tab == 'orders') ? 'active' : ''; ?>" onclick="switchTab('orders')">
                            <i class="fa-solid fa-receipt"></i> My Orders
                        </button>
                        
                        <button class="tab-btn-link signout-btn" onclick="confirmSignout()">
                            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                        </button>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: TAB CONTENT CARDS -->
            <div class="col-md-9">
                
                <!-- 1. PROFILE INFORMATION TAB -->
                <div id="profile-tab" class="tab-content-panel <?php echo ($active_tab == 'profile') ? '' : 'd-none'; ?>">
                    <div class="content-card">
                        <h2 class="content-header-title">Profile Information</h2>
                        
                        <form id="profileForm" onsubmit="saveProfile(event)">
                            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="dashboard-form-label">Full Name</label>
                                        <input type="text" name="name" class="form-control dashboard-input" value="<?php echo htmlspecialchars($user->name); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="dashboard-form-label">Email Address</label>
                                        <input type="email" name="email" class="form-control dashboard-input" value="<?php echo htmlspecialchars($user->email); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="dashboard-form-label">Mobile Number</label>
                                        <input type="text" name="mobile" class="form-control dashboard-input" value="<?php echo htmlspecialchars($user->mobile); ?>" maxlength="10" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="dashboard-form-label">Shop Name (Optional)</label>
                                        <input type="text" name="shop_name" class="form-control dashboard-input" value="<?php echo htmlspecialchars($user->shop_name ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="dashboard-form-label">GST Number (Optional)</label>
                                        <input type="text" name="gst_number" class="form-control dashboard-input" value="<?php echo htmlspecialchars($user->gst_number ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="dashboard-form-label">Primary/Billing Address</label>
                                        <textarea name="address" class="form-control dashboard-input" rows="3" placeholder="Enter your full business billing address"><?php echo htmlspecialchars($user->address ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-12 pt-2">
                                    <button type="submit" id="saveProfileBtn" class="btn-dashboard-save">
                                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Profile
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 2. SAVED ADDRESSES TAB -->
                <div id="addresses-tab" class="tab-content-panel <?php echo ($active_tab == 'addresses') ? '' : 'd-none'; ?>">
                    <div class="content-card">
                        <h2 class="content-header-title">Saved Addresses</h2>

                        <!-- Grid container -->
                        <div class="row g-4" id="addressesGrid">
                            <!-- Add New Address Card trigger -->
                            <div class="col-md-6" id="addAddressTriggerCol">
                                <div class="address-card add-address-card" onclick="showAddressForm()">
                                    <i class="fa-solid fa-plus-circle"></i>
                                    <span class="fw-bold">Add New Address</span>
                                </div>
                            </div>

                            <!-- Rendered address list from controller data -->
                            <?php if (!empty($addresses)): ?>
                                <?php foreach ($addresses as $addr): ?>
                                    <div class="col-md-6 address-item-col" id="addr-card-<?php echo $addr->id; ?>">
                                        <div class="address-card">
                                            <div>
                                                <?php if ($addr->is_default == 1): ?>
                                                    <span class="badge-default-addr">Default</span>
                                                <?php endif; ?>
                                                <h4 class="address-name"><?php echo htmlspecialchars($addr->full_name); ?></h4>
                                                <p class="address-details">
                                                    <i class="fa-solid fa-phone me-1 text-secondary" style="font-size: 11px;"></i> <?php echo htmlspecialchars($addr->mobile); ?><br>
                                                    <?php echo htmlspecialchars($addr->address_line1); ?><?php echo !empty($addr->address_line2) ? ', ' . htmlspecialchars($addr->address_line2) : ''; ?><br>
                                                    <?php echo !empty($addr->landmark) ? 'Landmark: ' . htmlspecialchars($addr->landmark) . '<br>' : ''; ?>
                                                    <?php echo htmlspecialchars($addr->city); ?>, <?php echo htmlspecialchars($addr->state); ?> - <strong><?php echo htmlspecialchars($addr->pincode); ?></strong><br>
                                                    <?php echo htmlspecialchars($addr->country); ?>
                                                </p>
                                            </div>
                                            <div class="address-actions">
                                                <?php if ($addr->is_default != 1): ?>
                                                    <button onclick="setDefaultAddress(<?php echo $addr->id; ?>)" class="btn-address-action default text-success">
                                                        <i class="fa-solid fa-circle-check"></i> Set Default
                                                    </button>
                                                <?php endif; ?>
                                                <button onclick="openEditAddress(<?php echo $addr->id; ?>)" class="btn-address-action edit">
                                                    <i class="fa-solid fa-pen"></i> Edit
                                                </button>
                                                <button onclick="deleteAddress(<?php echo $addr->id; ?>)" class="btn-address-action delete">
                                                    <i class="fa-solid fa-trash-can"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Address Form Card container (Hidden initially) -->
                        <div class="card mt-4 d-none" id="addressFormCard" style="background-color: #09090b; border: 1px solid #27272a; border-radius: 10px;">
                            <div class="card-body p-4">
                                <h3 class="fs-5 fw-bold mb-4" id="addressFormTitle">Add New Address</h3>
                                <form id="addressForm" onsubmit="saveAddress(event)">
                                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                    <input type="hidden" name="address_id" id="form_address_id" value="">

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="dashboard-form-label">Full Name</label>
                                                <input type="text" name="full_name" id="form_full_name" class="form-control dashboard-input" placeholder="Recipient's Name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="dashboard-form-label">Mobile Number</label>
                                                <input type="text" name="mobile" id="form_mobile" class="form-control dashboard-input" placeholder="10-digit mobile" maxlength="10" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="dashboard-form-label">Address Line 1</label>
                                                <input type="text" name="address_line1" id="form_address_line1" class="form-control dashboard-input" placeholder="Flat, House no., Building, Company, Apartment" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="dashboard-form-label">Address Line 2</label>
                                                <input type="text" name="address_line2" id="form_address_line2" class="form-control dashboard-input" placeholder="Area, Street, Sector, Village">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="dashboard-form-label">Landmark</label>
                                                <input type="text" name="landmark" id="form_landmark" class="form-control dashboard-input" placeholder="E.g. near Apollo hospital">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="dashboard-form-label">Town/City</label>
                                                <input type="text" name="city" id="form_city" class="form-control dashboard-input" placeholder="City" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="dashboard-form-label">State</label>
                                                <input type="text" name="state" id="form_state" class="form-control dashboard-input" placeholder="State" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="dashboard-form-label">Pincode</label>
                                                <input type="text" name="pincode" id="form_pincode" class="form-control dashboard-input" placeholder="6-digit PIN code" maxlength="6" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check my-2">
                                                <input type="checkbox" name="is_default" value="1" id="form_is_default" class="form-check-input bg-dark border-secondary">
                                                <label class="form-check-label text-secondary fs-6" for="form_is_default">Make this my default address</label>
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex gap-2">
                                            <button type="submit" id="saveAddressBtn" class="btn-dashboard-save">Save Address</button>
                                            <button type="button" onclick="cancelAddressForm()" class="btn btn-secondary border-secondary text-white bg-transparent" style="border-radius: 8px;">Cancel</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. MY ORDERS TAB -->
                <div id="orders-tab" class="tab-content-panel <?php echo ($active_tab == 'orders') ? '' : 'd-none'; ?>">
                    <div class="content-card">
                        <h2 class="content-header-title">My Orders</h2>

                        <?php if (!empty($orders)): ?>
                            <?php foreach ($orders as $order): ?>
                                <div class="order-card">
                                    <div class="order-header-row">
                                        <div>
                                            <h4 class="order-number">Order ID: <strong><?php echo htmlspecialchars($order->order_number); ?></strong></h4>
                                            <span class="order-date"><i class="far fa-calendar-alt me-1"></i> <?php echo date('M d, Y', strtotime($order->created_at)); ?></span>
                                        </div>
                                        <div>
                                            <!-- Dynamic pill badges matching order status -->
                                            <span class="status-pill status-<?php echo strtolower($order->status); ?>">
                                                <?php echo htmlspecialchars(str_replace('_', ' ', $order->status)); ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="order-summary-txt">
                                        <strong>Items:</strong> <?php echo htmlspecialchars($order->item_summary); ?>
                                    </div>

                                    <div class="order-meta-info">
                                        <div class="order-total-price">
                                            Total: <span class="text-danger">₹<?php echo number_format($order->total_amount, 2); ?></span>
                                        </div>
                                        <div class="text-secondary" style="font-size: 13.5px;">
                                            Payment: <span class="pay-badge pay-method-<?php echo strtolower($order->payment_method); ?>"><?php echo strtoupper($order->payment_method); ?></span> | 
                                            Status: <span class="pay-badge pay-status-<?php echo strtolower($order->payment_status); ?>"><?php echo strtoupper($order->payment_status); ?></span>
                                            <?php if (!empty($order->expected_delivery_date)): ?>
                                                | <span class="text-secondary"><i class="fa-solid fa-truck-ramp-box text-danger me-1"></i>Expected Delivery: <strong class="text-white"><?php echo htmlspecialchars($order->expected_delivery_date); ?></strong></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="order-actions-row">
                                        <button onclick="showOrderDetails(<?php echo $order->id; ?>)" class="btn-order-action btn-view-details">
                                            <i class="fa-solid fa-circle-info"></i> View Details
                                        </button>

                                        <?php if (!empty($order->awb_code)): ?>
                                            <button onclick="trackOrder('<?php echo htmlspecialchars($order->awb_code); ?>', '<?php echo htmlspecialchars($order->courier_name); ?>')" class="btn-order-action btn-track-order">
                                                <i class="fa-solid fa-truck"></i> Track Order
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($order->payment_method === 'online' && $order->status === 'pending'): ?>
                                            <button onclick="retryOrderPayment(<?php echo $order->id; ?>)" class="btn-order-action btn-retry-payment">
                                                <i class="fa-solid fa-rotate-right"></i> Retry Payment
                                            </button>
                                        <?php endif; ?>

                                        <?php if (in_array($order->status, array('pending', 'processing'))): ?>
                                            <button onclick="confirmCancelOrder(<?php echo $order->id; ?>)" class="btn-order-action btn-cancel-order">
                                                <i class="fa-solid fa-xmark"></i> Cancel Order
                                            </button>
                                        <?php endif; ?>

                                        <button onclick="confirmDeleteOrder(<?php echo $order->id; ?>)" class="btn-order-action btn-delete-order ms-auto">
                                            <i class="fa-solid fa-trash-can"></i> Delete Order
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <!-- Pagination block links -->
                            <div class="mt-4">
                                <?php echo $this->pagination->create_links(); ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fa-solid fa-box-open text-muted mb-3" style="font-size: 48px;"></i>
                                <p class="text-secondary fs-5">You haven't placed any orders yet.</p>
                                <a href="<?php echo site_url('/'); ?>" class="btn btn-sm btn-danger mt-2" style="border-radius: 8px; background-color:#dc2626;"><i class="fa-solid fa-shopping-bag me-1"></i> Browse Products</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 + Tab Switch + Forms handling JS -->
<script>
    // Tab switching controller
    function switchTab(tabId) {
        // Toggle view containers
        document.querySelectorAll('.tab-content-panel').forEach(panel => {
            panel.classList.add('d-none');
        });
        document.getElementById(tabId + '-tab').classList.remove('d-none');

        // Toggle active nav styling
        document.querySelectorAll('.tab-btn-link').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Find click trigger button
        event.currentTarget.classList.add('active');

        // Push state parameter to URL without reloading to support back button
        const url = new URL(window.location);
        url.searchParams.set('tab', tabId);
        window.history.pushState({}, '', url);
    }

    // Sign out confirmation modal
    function confirmSignout() {
        Swal.fire({
            title: 'Sign Out?',
            text: 'Are you sure you want to end your retailer session?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#27272a',
            confirmButtonText: 'Yes, Sign Out'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?php echo site_url('logout'); ?>";
            }
        });
    }

    // Profile photo upload trigger
    function triggerAvatarInput() {
        document.getElementById('avatarInput').click();
    }

    async function uploadAvatar() {
        const fileInput = document.getElementById('avatarInput');
        if (fileInput.files.length === 0) return;

        const file = fileInput.files[0];
        // Client-side validation: Max 2MB (2048 KB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'Limit Exceeded',
                text: 'The profile image size must not exceed 2MB.',
                confirmButtonColor: '#dc2626'
            });
            fileInput.value = '';
            return;
        }

        // Validate types
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid File Format',
                text: 'Only JPG, JPEG, and PNG images are allowed.',
                confirmButtonColor: '#dc2626'
            });
            fileInput.value = '';
            return;
        }

        const formData = new FormData(document.getElementById('avatarForm'));
        formData.append('avatar', file);

        try {
            const response = await fetch("<?php echo site_url('profile/upload_avatar'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            // Always update CSRF token
            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(input => {
                input.value = data.csrf_hash;
            });

            if (data.success) {
                document.getElementById('sidebarAvatarImg').src = data.image_url;
                
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    text: data.message,
                    confirmButtonColor: '#dc2626'
                });
            }
        } catch (e) {
            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred during file upload. Please try again.',
                confirmButtonColor: '#dc2626'
            });
        }

        fileInput.value = ''; // Reset input
    }

    // Save Profile Form submission
    async function saveProfile(e) {
        e.preventDefault();
        
        const form = document.getElementById('profileForm');
        const submitBtn = document.getElementById('saveProfileBtn');
        const originalHtml = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Saving...';

        try {
            const formData = new FormData(form);
            const response = await fetch("<?php echo site_url('profile/update_profile'); ?>", {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            // Update CSRF token
            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(input => {
                input.value = data.csrf_hash;
            });

            submitBtn.disabled = false;
            submitBtn.innerHTML = originalHtml;

            if (data.success) {
                // Update sidebar username
                document.querySelector('.sidebar-username').innerText = form.elements['name'].value;

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: data.message,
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
                text: 'Could not update profile information. Please try again.',
                confirmButtonColor: '#dc2626'
            });
        }
    }

    // --- Address Form CRUD Handling ---
    function showAddressForm(title = "Add New Address") {
        document.getElementById('addressFormTitle').innerText = title;
        document.getElementById('addressFormCard').classList.remove('d-none');
        document.getElementById('addAddressTriggerCol').classList.add('d-none');
        document.getElementById('addressForm').reset();
        document.getElementById('form_address_id').value = '';
    }

    function cancelAddressForm() {
        document.getElementById('addressFormCard').classList.add('d-none');
        document.getElementById('addAddressTriggerCol').classList.remove('d-none');
        document.getElementById('addressForm').reset();
        document.getElementById('form_address_id').value = '';
    }

    async function saveAddress(e) {
        e.preventDefault();

        const form = document.getElementById('addressForm');
        const submitBtn = document.getElementById('saveAddressBtn');
        const originalText = submitBtn.innerText;
        
        const addressId = document.getElementById('form_address_id').value;
        const targetUrl = addressId ? "<?php echo site_url('profile/edit_address'); ?>/" + addressId : "<?php echo site_url('profile/add_address'); ?>";

        submitBtn.disabled = true;
        submitBtn.innerText = 'Saving...';

        try {
            const formData = new FormData(form);
            const response = await fetch(targetUrl, {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            // Update CSRF token
            document.querySelectorAll('input[name="' + data.csrf_name + '"]').forEach(input => {
                input.value = data.csrf_hash;
            });

            submitBtn.disabled = false;
            submitBtn.innerText = originalText;

            if (data.success) {
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.get('redirect') === 'checkout') {
                    window.location.href = "<?php echo site_url('checkout'); ?>";
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.message,
                        confirmButtonColor: '#dc2626'
                    }).then(() => {
                        location.reload(); // Reload to refresh grid list cleanly
                    });
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: data.message,
                    confirmButtonColor: '#dc2626'
                });
            }
        } catch (err) {
            console.error(err);
            submitBtn.disabled = false;
            submitBtn.innerText = originalText;
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred while saving the address. Please try again.',
                confirmButtonColor: '#dc2626'
            });
        }
    }

    async function openEditAddress(id) {
        showAddressForm("Edit Address");
        
        try {
            const response = await fetch("<?php echo site_url('profile/edit_address'); ?>/" + id);
            const data = await response.json();
            
            if (data.success) {
                const addr = data.address;
                document.getElementById('form_address_id').value = addr.id;
                document.getElementById('form_full_name').value = addr.full_name;
                document.getElementById('form_mobile').value = addr.mobile;
                document.getElementById('form_address_line1').value = addr.address_line1;
                document.getElementById('form_address_line2').value = addr.address_line2 || '';
                document.getElementById('form_landmark').value = addr.landmark || '';
                document.getElementById('form_city').value = addr.city;
                document.getElementById('form_state').value = addr.state;
                document.getElementById('form_pincode').value = addr.pincode;
                document.getElementById('form_is_default').checked = (addr.is_default == 1);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    confirmButtonColor: '#dc2626'
                });
                cancelAddressForm();
            }
        } catch (err) {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Could not fetch address details.',
                confirmButtonColor: '#dc2626'
            });
            cancelAddressForm();
        }
    }

    function deleteAddress(id) {
        Swal.fire({
            title: 'Delete Address?',
            text: 'Are you sure you want to delete this address? This cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#27272a',
            confirmButtonText: 'Yes, Delete It'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch("<?php echo site_url('profile/delete_address'); ?>/" + id);
                    const data = await response.json();

                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message,
                            confirmButtonColor: '#dc2626'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                            confirmButtonColor: '#dc2626'
                        });
                    }
                } catch (e) {
                    console.error(e);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred during deletion.',
                        confirmButtonColor: '#dc2626'
                    });
                }
            }
        });
    }

    async function setDefaultAddress(id) {
        try {
            const response = await fetch("<?php echo site_url('profile/set_default_address'); ?>/" + id);
            const data = await response.json();

            if (data.success) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: data.message
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    confirmButtonColor: '#dc2626'
                });
            }
        } catch (e) {
            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred.',
                confirmButtonColor: '#dc2626'
            });
        }
    }

    // Track order helper popup
    function trackOrder(awb, courier) {
        Swal.fire({
            title: 'Track Shipment',
            html: `<div class="text-start fs-6 p-2">
                     <p>Courier Partner: <strong>${courier}</strong></p>
                     <p>Tracking ID (AWB): <strong class="text-danger">${awb}</strong></p>
                     <p class="text-secondary" style="font-size: 13px;">Estimated delivery status is synced automatically via Shiprocket.</p>
                   </div>`,
            icon: 'info',
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Close'
        });
    }

    // Cancel Order Handler
    function confirmCancelOrder(orderId) {
        Swal.fire({
            title: 'Cancel Order?',
            text: 'Are you sure you want to cancel this order? This will restore product stock.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#27272a',
            confirmButtonText: 'Yes, Cancel Order'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch("<?php echo site_url('profile/cancel_order'); ?>/" + orderId);
                    const data = await response.json();

                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Order Cancelled',
                            text: data.message,
                            confirmButtonColor: '#dc2626'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                            confirmButtonColor: '#dc2626'
                        });
                    }
                } catch (e) {
                    console.error(e);
                }
            }
        });
    }

    // Delete Order Handler (Soft delete for customer)
    function confirmDeleteOrder(orderId) {
        Swal.fire({
            title: 'Delete Order?',
            text: 'Are you sure you want to remove this order from your profile? This action will not affect the vendor\'s records.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#27272a',
            confirmButtonText: 'Yes, Delete Order'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch("<?php echo site_url('profile/delete_order'); ?>/" + orderId);
                    const data = await response.json();

                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Order Deleted',
                            text: data.message,
                            confirmButtonColor: '#dc2626'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                            confirmButtonColor: '#dc2626'
                        });
                    }
                } catch (e) {
                    console.error(e);
                }
            }
        });
    }

    // Retry Payment Handler
    async function retryOrderPayment(orderId) {
        // Load Razorpay checkout.js dynamically if not already loaded
        if (typeof Razorpay === 'undefined') {
            await new Promise((resolve) => {
                const script = document.createElement('script');
                script.src = "https://checkout.razorpay.com/v1/checkout.js";
                script.onload = resolve;
                document.head.appendChild(script);
            });
        }

        Swal.fire({
            title: 'Initiating Payment...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const response = await fetch("<?php echo site_url('checkout/retry_payment'); ?>/" + orderId);
            const data = await response.json();

            Swal.close();

            if (data.success) {
                const options = {
                    "key": data.key_id,
                    "amount": data.amount,
                    "currency": data.currency,
                    "name": data.company_name,
                    "description": data.description,
                    "order_id": data.razorpay_order_id,
                    "prefill": {
                        "name": data.prefill.name,
                        "email": data.prefill.email,
                        "contact": data.prefill.contact
                    },
                    "theme": {
                        "color": "#dc2626"
                    },
                    "handler": async function (paymentResponse) {
                        // Verify payment via checkout/verify_payment
                        const csrfName = "<?php echo $this->security->get_csrf_token_name(); ?>";
                        const csrfHash = "<?php echo $this->security->get_csrf_hash(); ?>";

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

                            if (verifyResult.success) {
                                Swal.fire({
                                    title: 'Payment Successful',
                                    text: 'Your payment was verified successfully!',
                                    icon: 'success',
                                    confirmButtonColor: '#dc2626'
                                }).then(() => {
                                    window.location.href = verifyResult.redirect;
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Verification Failed',
                                    text: verifyResult.message,
                                    confirmButtonColor: '#dc2626'
                                });
                            }
                        } catch (e) {
                            console.error(e);
                        }
                    }
                };
                const rzp = new Razorpay(options);
                rzp.open();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Error',
                    text: data.message,
                    confirmButtonColor: '#dc2626'
                });
            }
        } catch (e) {
            console.error(e);
            Swal.close();
        }
    }

    // Show Order Details Modal (including tracking & invoice action)
    async function showOrderDetails(orderId) {
        Swal.fire({
            title: '',
            html: `
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin text-danger mb-3" style="font-size: 40px;"></i>
                    <h5 class="text-white fw-bold mb-1">Loading Details...</h5>
                    <p class="text-secondary small mb-0">Fetching real-time tracking from Shiprocket</p>
                </div>`,
            showConfirmButton: false,
            allowOutsideClick: false,
            width: '320px',
            customClass: {
                popup: 'border border-dark gold-glow'
            }
        });

        try {
            const response = await fetch("<?php echo site_url('profile/get_order_details'); ?>/" + orderId);
            const data = await response.json();

            Swal.close();

            if (!data.success) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    confirmButtonColor: '#dc2626'
                });
                return;
            }

            const order = data.order;
            const address = data.address;
            const items = data.items;
            const tracking = data.tracking;

            // 1. Build Items HTML
            let itemsHtml = '';
            const baseUrl = "<?php echo base_url(); ?>";
            items.forEach(item => {
                const itemImg = item.product_image ? `${baseUrl}uploads/products/${item.product_image}` : `${baseUrl}uploads/product_placeholder.png`;
                itemsHtml += `
                    <div class="details-item-row">
                        <img src="${itemImg}" class="details-item-img" alt="${item.product_name || 'Product'}">
                        <div class="details-item-info">
                            <div class="details-item-name">${item.product_name || 'Product'}</div>
                            <div class="details-item-meta">Qty: ${item.quantity} × ₹${parseFloat(item.price).toFixed(2)}</div>
                        </div>
                        <div class="text-white fw-bold" style="font-size: 13.5px;">₹${parseFloat(item.subtotal).toFixed(2)}</div>
                    </div>`;
            });

            // 2. Build Totals box HTML
            let totalsHtml = `
                <div class="details-totals-box">
                    <div class="details-total-row">
                        <span>Subtotal</span>
                        <span>₹${parseFloat(order.subtotal).toFixed(2)}</span>
                    </div>
                    <div class="details-total-row">
                        <span>GST (Tax)</span>
                        <span>₹${parseFloat(order.gst_amount).toFixed(2)}</span>
                    </div>
                    <div class="details-total-row">
                        <span>Delivery Charges</span>
                        <span>₹${parseFloat(order.delivery_charge).toFixed(2)}</span>
                    </div>
                    ${parseFloat(order.discount) > 0 ? `
                    <div class="details-total-row text-success">
                        <span>Discount</span>
                        <span>-₹${parseFloat(order.discount).toFixed(2)}</span>
                    </div>` : ''}
                    <div class="details-total-row">
                        <span>Grand Total</span>
                        <span class="text-danger">₹${parseFloat(order.total_amount).toFixed(2)}</span>
                    </div>
                </div>`;

            // 3. Build Shipping address block
            let addressHtml = '';
            if (address) {
                addressHtml = `
                    <div class="details-info-block text-start">
                        <p class="fw-bold text-white mb-2" style="font-size: 13.5px;"><i class="fa-solid fa-user text-muted me-1"></i> ${address.full_name}</p>
                        <p class="text-secondary mb-1" style="font-size:12.5px;"><i class="fa-solid fa-location-dot text-muted me-1"></i> ${address.address_line1}</p>
                        ${address.address_line2 ? `<p class="text-secondary mb-1 ms-3" style="font-size:12.5px;">${address.address_line2}</p>` : ''}
                        <p class="text-secondary mb-2 ms-3" style="font-size:12.5px;">${address.city}, ${address.state} - <strong>${address.pincode}</strong></p>
                        <p class="text-secondary mb-0" style="font-size:12.5px;"><i class="fa-solid fa-phone text-muted me-1"></i> Phone: <strong>${address.mobile}</strong></p>
                    </div>`;
            } else {
                addressHtml = `<div class="details-info-block text-center text-secondary py-3">Address details unavailable.</div>`;
            }

            // 4. Build Payment info block
            const payMethodClass = order.payment_method.toLowerCase() === 'cod' ? 'pay-method-cod' : 'pay-method-online';
            const payStatusClass = ['paid', 'success'].includes(order.payment_status.toLowerCase()) ? 'pay-status-paid' : 'pay-status-pending';
            let paymentHtml = `
                <div class="details-info-block text-start d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-2 text-secondary" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Method</p>
                        <span class="pay-badge ${payMethodClass}">${order.payment_method.toUpperCase()}</span>
                    </div>
                    <div class="text-end">
                        <p class="mb-2 text-secondary" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Status</p>
                        <span class="pay-badge ${payStatusClass}">${order.payment_status.toUpperCase()}</span>
                    </div>
                </div>`;

            // 5. Build Timeline / Live tracking timeline including ETD
            let etdText = '';
            let timelineHtml = '';

            let displayEtd = null;
            if (tracking && tracking.tracking_data && tracking.tracking_data.shipment_track && tracking.tracking_data.shipment_track[0] && tracking.tracking_data.shipment_track[0].etd) {
                displayEtd = tracking.tracking_data.shipment_track[0].etd;
            } else if (order.expected_delivery_date) {
                displayEtd = order.expected_delivery_date;
            }

            if (displayEtd) {
                etdText = `
                    <div class="alert alert-info py-2 px-3 mb-3 text-start small border-0 d-flex align-items-center gap-2" style="background-color: rgba(52, 152, 219, 0.12); color: #3498db; border-radius: 8px;">
                        <i class="fa-solid fa-calendar-check fs-6"></i>
                        <div>Expected Delivery: <strong>${displayEtd}</strong></div>
                    </div>`;
            }

            if (tracking && tracking.tracking_data && tracking.tracking_data.shipment_track && tracking.tracking_data.shipment_track[0]) {
                const track = tracking.tracking_data.shipment_track[0];

                const scans = track.scans || [];
                if (scans.length > 0) {
                    timelineHtml += '<div class="tracking-timeline mt-2">';
                    scans.forEach((scan, index) => {
                        const isActive = index === 0 ? 'active' : '';
                        const isCompleted = index > 0 ? 'completed' : '';
                        timelineHtml += `
                            <div class="timeline-item d-flex gap-3 mb-3 ${isActive} ${isCompleted}">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="fw-bold text-white small">${scan.activity}</div>
                                    <div class="text-secondary" style="font-size:11px; margin-top: 2px;">
                                        ${scan.location ? `<i class="fa-solid fa-location-dot me-1"></i>${scan.location} | ` : ''}
                                        <i class="fa-solid fa-clock me-1"></i>${scan.date}
                                    </div>
                                </div>
                            </div>`;
                    });
                    timelineHtml += '</div>';
                } else {
                    timelineHtml += `
                        <div class="details-info-block text-start">
                            <p class="mb-2">Courier Partner: <strong class="text-white">${track.courier_name || order.courier_name || 'N/A'}</strong></p>
                            <p class="mb-2">Tracking ID (AWB): <strong class="text-danger">${track.awb_code || order.awb_code || 'N/A'}</strong></p>
                            <p class="mb-0 text-secondary">Status: <span class="status-pill status-processing">${track.current_status || order.tracking_status || 'AWB Assigned'}</span></p>
                        </div>`;
                }
            } else if (order.awb_code) {
                // local fallback timeline
                timelineHtml += `
                    <div class="details-info-block text-start mb-3">
                        <p class="mb-2">Courier Partner: <strong class="text-white">${order.courier_name}</strong></p>
                        <p class="mb-2">Tracking ID (AWB): <strong class="text-danger">${order.awb_code}</strong></p>
                        <p class="mb-0">Status: <span class="status-pill status-${order.tracking_status ? order.tracking_status.toLowerCase().replace(' ', '_') : 'pending'}">${order.tracking_status || 'AWB Assigned'}</span></p>
                    </div>
                    <div class="tracking-timeline mt-2">
                        <div class="timeline-item d-flex gap-3 mb-3 active">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="fw-bold text-white small">${order.tracking_status || 'AWB Code Assigned'}</div>
                                <div class="text-secondary" style="font-size:11px; margin-top: 2px;">Waiting for courier scan update.</div>
                            </div>
                        </div>
                        <div class="timeline-item d-flex gap-3 mb-3 completed">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="fw-bold text-white small">AWB Generated</div>
                                <div class="text-secondary" style="font-size:11px; margin-top: 2px;">AWB Code ${order.awb_code} was linked to order.</div>
                            </div>
                        </div>
                    </div>`;
            } else {
                // Step progress timeline for non-shipped status (local delivery or pending/processing)
                const currentStatus = order.status.toLowerCase();
                const steps = [
                    { key: 'pending', label: 'Order Placed', icon: 'fa-shopping-basket' },
                    { key: 'confirmed', label: 'Confirmed', icon: 'fa-check-circle' },
                    { key: 'shipped', label: 'Shipped', icon: 'fa-truck-fast' },
                    { key: 'delivered', label: 'Delivered', icon: 'fa-house-circle-check' }
                ];

                let activeIndex = 0;
                if (['confirmed', 'processing'].includes(currentStatus)) activeIndex = 1;
                else if (currentStatus === 'shipped') activeIndex = 2;
                else if (currentStatus === 'delivered') activeIndex = 3;

                timelineHtml += '<div class="timeline-steps-container">';
                steps.forEach((step, idx) => {
                    let stepClass = 'upcoming';
                    if (idx < activeIndex) stepClass = 'completed';
                    else if (idx === activeIndex) stepClass = 'active';

                    timelineHtml += `
                        <div class="timeline-step-row d-flex align-items-center gap-3 mb-3 ${stepClass}">
                            <div class="step-icon-wrapper">
                                <i class="fa-solid ${step.icon}"></i>
                            </div>
                            <div class="step-info">
                                <div class="step-label text-white fw-bold small">${step.label}</div>
                                <div class="step-status text-secondary" style="font-size:11px;">
                                    ${idx < activeIndex ? 'Completed' : (idx === activeIndex ? 'In Progress' : 'Pending')}
                                </div>
                            </div>
                        </div>`;
                });
                timelineHtml += '</div>';
            }

            // 6. Build Grid Layout
            const modalContent = `
                <div class="details-modal-grid">
                    <!-- LEFT COLUMN: Items and Billing -->
                    <div>
                        <div class="premium-card mb-3">
                            <div class="details-section-title"><i class="fa-solid fa-box text-danger me-1"></i> Ordered Items</div>
                            <div class="details-item-list" style="max-height: 220px; overflow-y: auto; padding-right: 5px;">
                                ${itemsHtml}
                            </div>
                            ${totalsHtml}
                        </div>
                    </div>
                    
                    <!-- RIGHT COLUMN: Shipping and Tracking -->
                    <div>
                        <div class="premium-card mb-3">
                            <div class="details-section-title"><i class="fa-solid fa-map-location-dot text-danger me-1"></i> Delivery Address</div>
                            ${addressHtml}
                        </div>
                        
                        <div class="premium-card mb-3">
                            <div class="details-section-title"><i class="fa-solid fa-credit-card text-danger me-1"></i> Payment Info</div>
                            ${paymentHtml}
                        </div>
                        
                        <div class="premium-card">
                            <div class="details-section-title"><i class="fa-solid fa-truck text-danger me-1"></i> Tracking Timeline</div>
                            ${etdText}
                            ${timelineHtml}
                        </div>
                    </div>
                </div>`;

            // 7. Show Modal using SweetAlert2
            Swal.fire({
                title: `<div class="text-start fs-5 fw-bold text-white border-bottom border-dark pb-2" style="font-family: 'Outfit', sans-serif; letter-spacing: 0.5px;"><i class="fa-solid fa-receipt text-danger me-2"></i>Order Details: ${order.order_number}</div>`,
                html: modalContent,
                width: '850px',
                showCancelButton: true,
                confirmButtonColor: '#27272a',
                confirmButtonText: '<i class="fa-solid fa-xmark me-1"></i> Close',
                cancelButtonColor: '#dc2626',
                cancelButtonText: '<i class="fa-solid fa-file-invoice-dollar me-1"></i> View Invoice',
                reverseButtons: false,
                customClass: {
                    popup: 'border border-dark gold-glow'
                },
                didOpen: () => {
                    const container = Swal.getHtmlContainer();
                    if (container) {
                        container.scrollTop = 0;
                    }
                }
            }).then((result) => {
                if (result.dismiss === Swal.DismissReason.cancel) {
                    // Open Invoice in a new tab
                    window.open("<?php echo site_url('invoice/'); ?>" + order.id, '_blank');
                }
            });

        } catch (e) {
            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Could not fetch order details. Please try again.',
                confirmButtonColor: '#dc2626'
            });
        }
    }

    // Auto-open address form if redirected from checkout context
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('redirect') === 'checkout') {
            showAddressForm();
        }
    });
</script>
