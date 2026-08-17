<style>
    .success-bg {
        background-color: #09090b !important;
        color: #f4f4f5 !important;
        min-height: 80vh;
        margin-top: -24px;
        padding-top: 60px;
        padding-bottom: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .success-card {
        background-color: #18181b;
        border: 1px solid #27272a;
        border-radius: 12px;
        padding: 45px 30px;
        max-width: 600px;
        width: 100%;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .success-icon-wrap {
        margin-bottom: 25px;
        display: inline-block;
        animation: pulseCheck 1s ease-in-out infinite alternate;
    }

    @keyframes pulseCheck {
        0% { transform: scale(1); }
        100% { transform: scale(1.08); }
    }

    .success-heading {
        font-family: 'Rozha One', serif;
        font-size: 32px;
        color: #f4f4f5;
        margin-bottom: 12px;
    }

    .order-details-box {
        background-color: #09090b;
        border: 1px solid #27272a;
        border-radius: 8px;
        padding: 20px;
        margin: 25px 0;
        text-align: left;
    }

    .details-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 14.5px;
    }

    .details-row:last-child {
        margin-bottom: 0;
        border-top: 1px solid #27272a;
        padding-top: 8px;
        margin-top: 8px;
    }

    .btn-success-action {
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 600;
        font-size: 14.5px;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
    }

    .btn-success-primary {
        background-color: #dc2626;
        color: white !important;
        box-shadow: 0 4px 15px rgba(220,38,38,0.2);
    }

    .btn-success-primary:hover {
        background-color: #b91c1c;
        box-shadow: 0 6px 20px rgba(220,38,38,0.35);
    }

    .btn-success-secondary {
        background-color: transparent;
        border: 1px solid #27272a;
        color: #a1a1aa !important;
        margin-left: 12px;
    }

    .btn-success-secondary:hover {
        border-color: #3f3f46;
        color: #f4f4f5 !important;
    }
</style>

<div class="success-bg">
    <div class="success-card">
        <div class="success-icon-wrap">
            <i class="fa-solid fa-circle-check text-success" style="font-size: 72px;"></i>
        </div>
        
        <h1 class="success-heading">Order Confirmed!</h1>
        <p class="text-secondary" style="font-size: 15px;">Thank you for shopping with Ghanshyam Murti Bhandar. Your B2B order has been recorded and is currently being processed.</p>

        <!-- Order Information Box -->
        <div class="order-details-box">
            <div class="details-row">
                <span class="text-secondary">Order Number:</span>
                <strong class="text-white"><?php echo htmlspecialchars($order->order_number); ?></strong>
            </div>
            <div class="details-row">
                <span class="text-secondary">Delivery Estimate:</span>
                <span class="text-white">5-7 Business Days (Shiprocket)</span>
            </div>
            <div class="details-row">
                <span class="text-secondary">Payment Method:</span>
                <span class="text-white"><?php echo strtoupper($order->payment_method); ?></span>
            </div>
            <div class="details-row">
                <span class="text-secondary">Grand Total:</span>
                <strong class="text-danger">₹<?php echo number_format($order->total_amount, 2); ?></strong>
            </div>
        </div>

        <div class="d-flex justify-content-center align-items-center mt-4">
            <a href="<?php echo site_url('profile?tab=orders'); ?>" class="btn-success-action btn-success-primary">
                <i class="fa-solid fa-receipt"></i> View My Orders
            </a>
            <button onclick="window.open('<?php echo site_url("invoice/" . $order->id); ?>', '_blank')" class="btn-success-action btn-success-secondary">
                <i class="fa-solid fa-print"></i> Print Invoice
            </button>
        </div>
    </div>
</div>
