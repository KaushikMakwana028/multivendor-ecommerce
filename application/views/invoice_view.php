<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?php echo htmlspecialchars($order->order_number); ?></title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
            color: #333;
            background-color: #fff;
            padding: 30px;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #ddd;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .invoice-header {
            border-bottom: 2px solid #dc2626;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .logo-img {
            max-height: 55px;
            width: auto;
        }

        .meta-row {
            background-color: #f8f9fa;
            border: 1px solid #eef0f2;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 12.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #555;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #eee;
            padding-bottom: 4px;
        }

        .table-products th {
            background-color: #f8f9fa;
            font-weight: 700;
            color: #444;
            border-color: #dee2e6;
        }

        .table-products td {
            vertical-align: middle;
            border-color: #dee2e6;
        }

        .summary-box {
            float: right;
            width: 300px;
            margin-top: 15px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #eee;
        }

        .summary-row.grand-total {
            border-bottom: 2px double #333;
            font-weight: 700;
            font-size: 15px;
            color: #dc2626;
        }

        .invoice-footer {
            clear: both;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            text-align: center;
            color: #888;
            font-style: italic;
            font-size: 12px;
        }

        /* Mobile responsiveness */
        @media (max-width: 767.98px) {
            body {
                padding: 12px;
            }
            .invoice-box {
                padding: 16px;
            }
            .summary-box {
                float: none;
                width: 100%;
            }
        }

        /* Print styles optimization */
        @media print {
            body {
                padding: 0;
                background-color: #fff;
            }
            .invoice-box {
                border: none;
                padding: 0;
                box-shadow: none;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Printable container -->
    <div class="invoice-box">
        
        <!-- Header: Logo & Shop Details -->
        <div class="invoice-header">
            <div class="row align-items-center">
                <div class="col-6">
                    <img src="<?php echo base_url('uploads/ghanshyam-murti-logo-dark-bg.png'); ?>" class="logo-img filter-dark-logo" alt="Ghanshyam Murti Bhandar" style="background-color: #111; padding: 6px; border-radius: 4px;">
                </div>
                <div class="col-6 text-end" style="line-height: 1.5;">
                    <h5 class="fw-bold m-0" style="color: #dc2626;">Ghanshyam Murti Bhandar</h5>
                    <p class="m-0 text-secondary" style="font-size: 12px;">
                        Jaipur-302001, Rajasthan, India<br>
                        Phone: +91 81603 48894<br>
                        Email: billing@ghanshyammurtibhandar.com
                    </p>
                </div>
            </div>
        </div>

        <!-- Meta Row & Bill To details -->
        <div class="row g-4 mb-4">
            <div class="col-12 col-md-6">
                <div class="section-title">Bill To</div>
                <strong style="font-size: 14px;"><?php echo htmlspecialchars($address->full_name ?? $user->name); ?></strong><br>
                <?php if (!empty($user->shop_name)): ?>
                    <span>Shop: <strong><?php echo htmlspecialchars($user->shop_name); ?></strong></span><br>
                <?php endif; ?>
                <?php if (!empty($user->gst_number)): ?>
                    <span>GSTIN: <strong><?php echo htmlspecialchars($user->gst_number); ?></strong></span><br>
                <?php endif; ?>
                <span class="text-secondary" style="line-height: 1.6;">
                    <?php echo htmlspecialchars($address->address_line1); ?><?php echo !empty($address->address_line2) ? ', ' . htmlspecialchars($address->address_line2) : ''; ?><br>
                    <?php echo !empty($address->landmark) ? 'Landmark: ' . htmlspecialchars($address->landmark) . '<br>' : ''; ?>
                    <?php echo htmlspecialchars($address->city); ?>, <?php echo htmlspecialchars($address->state); ?> - <?php echo htmlspecialchars($address->pincode); ?><br>
                    Mobile: <?php echo htmlspecialchars($address->mobile ?? $user->mobile); ?>
                </span>
            </div>
            
            <div class="col-12 col-md-6">
                <div class="section-title">Invoice Information</div>
                <table class="table table-sm table-borderless m-0" style="font-size: 12.5px;">
                    <tbody>
                        <tr>
                            <td class="p-1 text-secondary" style="width: 130px;">Invoice Date:</td>
                            <td class="p-1 fw-semibold"><?php echo date('d M Y', strtotime($order->created_at)); ?></td>
                        </tr>
                        <tr>
                            <td class="p-1 text-secondary">Order ID:</td>
                            <td class="p-1 fw-semibold text-danger"><?php echo htmlspecialchars($order->order_number); ?></td>
                        </tr>
                        <tr>
                            <td class="p-1 text-secondary">Payment Mode:</td>
                            <td class="p-1 fw-semibold"><?php echo strtoupper($order->payment_method); ?></td>
                        </tr>
                        <tr>
                            <td class="p-1 text-secondary">Payment Status:</td>
                            <td class="p-1 fw-semibold"><span class="badge bg-success"><?php echo strtoupper($order->payment_status); ?></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Products table list -->
        <div class="table-responsive">
        <table class="table table-bordered table-products mt-4">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">Sr#</th>
                    <th>Item Description</th>
                    <th class="text-center" style="width: 100px;">HSN</th>
                    <th class="text-end" style="width: 100px;">Rate</th>
                    <th class="text-center" style="width: 70px;">Qty</th>
                    <th class="text-center" style="width: 80px;">GST%</th>
                    <th class="text-end" style="width: 100px;">GST Amount</th>
                    <th class="text-end" style="width: 120px;">Line Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $index => $item): ?>
                        <tr>
                            <td class="text-center"><?php echo $index + 1; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($item->product_name); ?></strong>
                            </td>
                            <td class="text-center text-secondary"><?php echo htmlspecialchars($item->hsn_code ?? '9602'); ?></td>
                            <td class="text-end">₹<?php echo number_format($item->price, 2); ?></td>
                            <td class="text-center"><?php echo $item->quantity; ?></td>
                            <td class="text-center"><?php echo $item->gst_percent; ?>%</td>
                            <td class="text-end">₹<?php echo number_format($item->gst_amount * $item->quantity, 2); ?></td>
                            <td class="text-end fw-semibold">₹<?php echo number_format($item->subtotal, 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        </div>

        <!-- Summary details block -->
        <div class="row mt-4 g-3">
            <div class="col-12 col-md-6 order-2 order-md-1">
                <div class="no-print mt-3">
                    <button onclick="window.print()" class="btn btn-danger btn-sm" style="background-color: #dc2626;"><i class="fas fa-print me-1"></i> Print Invoice</button>
                    <button onclick="window.close()" class="btn btn-secondary btn-sm ms-2">Close Page</button>
                </div>
            </div>
            <div class="col-12 col-md-6 order-1 order-md-2">
                <div class="summary-box">
                    <div class="summary-row">
                        <span class="text-secondary">Subtotal (Excl. GST):</span>
                        <span>₹<?php echo number_format($order->subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="text-secondary">Total Tax (GST):</span>
                        <span>₹<?php echo number_format($order->gst_amount, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="text-secondary">Shipping & Handling:</span>
                        <span>₹<?php echo number_format($order->delivery_charge, 2); ?></span>
                    </div>
                    <?php if ($order->discount > 0): ?>
                        <div class="summary-row text-success">
                            <span>Discount:</span>
                            <span>-₹<?php echo number_format($order->discount, 2); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="summary-row grand-total">
                        <span>Grand Total:</span>
                        <span>₹<?php echo number_format($order->total_amount, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            Thank you for buying from Ghanshyam Murti Bhandar!
        </div>

    </div>

    <!-- Auto trigger printing on load -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Auto trigger window.print() after rendering
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
