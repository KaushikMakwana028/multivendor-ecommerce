<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 12px; color: #222; }
    .invoice-header { display: flex; justify-content: space-between; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 15px; }
    .invoice-title { font-size: 20px; font-weight: bold; text-align: right; }
    .address-grid { display: flex; justify-content: space-between; margin-bottom: 15px; }
    .address-box { width: 48%; border: 1px solid #ccc; padding: 8px; }
    .box-title { font-weight: bold; font-size: 11px; margin-bottom: 4px; border-bottom: 1px solid #ccc; }
    .meta-grid { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 11px; }
    .meta-row { margin-bottom: 3px; }
    .meta-label { font-weight: bold; margin-right: 5px; }
    table.items-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    table.items-table th, table.items-table td { border: 1px solid #ccc; padding: 5px; font-size: 11px; }
    table.items-table th { background: #f2f2f2; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
    table.totals-table { width: 300px; margin-left: auto; border-collapse: collapse; }
    table.totals-table td { padding: 4px; font-size: 11px; }
    .grand-total td { font-weight: bold; font-size: 13px; border-top: 2px solid #000; }
    .invoice-footer { margin-top: 30px; display: flex; justify-content: space-between; font-size: 10px; }
    .signature-box { text-align: center; }
</style>
</head>
<body>

<div class="invoice-header">
    <div>
        <strong style="font-size:16px;">Ghanshyam Murti Bhandar</strong><br>
        Your Seller Address Line 1<br>
        Your City, State - Pincode<br>
        GSTIN: YOUR_GSTIN_HERE
    </div>
    <div class="invoice-title">
        TAX INVOICE<br>
        <span style="font-size:11px; font-weight:normal;">
            Invoice #: INV-<?= htmlspecialchars($order['order_number']) ?>
        </span>
    </div>
</div>

<div class="address-grid">
    <div class="address-box">
        <div class="box-title">BILLED / SOLD BY:</div>
        <strong>Ghanshyam Murti Bhandar</strong><br>
        Your Seller Address Line 1<br>
        Your City, State - Pincode<br>
        GSTIN: YOUR_GSTIN_HERE
    </div>
    <div class="address-box">
        <div class="box-title">DELIVERED TO (CUSTOMER):</div>
        <strong><?= htmlspecialchars(($order['full_name'] ?? '') ?: ($order['customer_name'] ?? 'Valued Customer')) ?></strong><br>
        <?= htmlspecialchars($order['address_line1'] ?? '') ?>
        <?php if (!empty($order['address_line2'])): ?>, <?= htmlspecialchars($order['address_line2']) ?><?php endif; ?><br>
        <?= htmlspecialchars($order['city'] ?? '') ?>, <?= htmlspecialchars($order['state'] ?? '') ?> - <?= htmlspecialchars($order['pincode'] ?? '') ?><br>
        Ph: <?= htmlspecialchars(($order['delivery_mobile'] ?? '') ?: ($order['customer_phone'] ?? '')) ?>
    </div>
</div>

<div class="meta-grid">
    <div>
        <div class="meta-row"><span class="meta-label">Invoice No.:</span> INV-<?= htmlspecialchars($order['order_number']) ?></div>
        <div class="meta-row"><span class="meta-label">Invoice Date:</span> <?= date('d/m/Y', strtotime($order['created_at'] ?? 'now')) ?></div>
        <div class="meta-row"><span class="meta-label">Order No.:</span> <?= htmlspecialchars($order['order_number']) ?></div>
    </div>
    <div>
        <div class="meta-row"><span class="meta-label">Payment:</span> <?= htmlspecialchars(strtoupper($order['payment_method'] ?? 'ONLINE')) ?> (<?= htmlspecialchars(strtoupper($order['payment_status'] ?? 'PENDING')) ?>)</div>
        <div class="meta-row"><span class="meta-label">Delivery Type:</span> Local Delivery</div>
    </div>
</div>

<table class="items-table">
<thead>
<tr>
    <th>#</th><th>Description</th><th>HSN</th><th>Qty</th>
    <th class="text-right">Unit Price</th><th class="text-right">Taxable</th>
    <th class="text-right">CGST</th><th class="text-right">SGST</th><th class="text-right">Total</th>
</tr>
</thead>
<tbody>
<?php
$calc_subtotal = 0; $total_cgst = 0; $total_sgst = 0;
foreach ($order['items'] as $i => $item):
    $item_price = floatval($item['price'] ?? 0);
    $item_qty   = intval($item['quantity'] ?? 1);
    $taxable    = floatval($item['subtotal'] ?? ($item_price * $item_qty));
    $gst_amount = floatval($item['gst_amount'] ?? 0);
    $half_gst   = $gst_amount / 2;
    $item_total = $taxable + $gst_amount;
    $calc_subtotal += $taxable;
    $total_cgst += $half_gst;
    $total_sgst += $half_gst;
?>
<tr>
    <td class="text-center"><?= $i + 1 ?></td>
    <td><?= htmlspecialchars($item['product_name'] ?? 'Product') ?></td>
    <td class="text-center"><?= htmlspecialchars($item['hsn_code'] ?? '-') ?></td>
    <td class="text-center"><?= $item_qty ?></td>
    <td class="text-right">₹<?= number_format($item_price, 2) ?></td>
    <td class="text-right">₹<?= number_format($taxable, 2) ?></td>
    <td class="text-right">₹<?= number_format($half_gst, 2) ?></td>
    <td class="text-right">₹<?= number_format($half_gst, 2) ?></td>
    <td class="text-right">₹<?= number_format($item_total, 2) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<table class="totals-table">
    <tr><td>Taxable Amount:</td><td class="text-right">₹<?= number_format($calc_subtotal, 2) ?></td></tr>
    <tr><td>CGST:</td><td class="text-right">₹<?= number_format($total_cgst, 2) ?></td></tr>
    <tr><td>SGST:</td><td class="text-right">₹<?= number_format($total_sgst, 2) ?></td></tr>
    <?php if (!empty($order['delivery_charge'])): ?>
    <tr><td>Delivery Charges:</td><td class="text-right">₹<?= number_format(floatval($order['delivery_charge']), 2) ?></td></tr>
    <?php endif; ?>
    <tr class="grand-total"><td>Grand Total:</td><td class="text-right">₹<?= number_format(floatval($order['total_amount'] ?? $calc_subtotal), 2) ?></td></tr>
</table>

<div class="invoice-footer">
    <div>
        <strong>Terms & Conditions:</strong><br>
        1. All disputes are subject to Gujarat jurisdiction only.<br>
        2. This is a computer-generated tax invoice.
    </div>
    <div class="signature-box">
        <br><br>
        ______________________<br>
        Authorised Signatory<br>
        Ghanshyam Murti Bhandar
    </div>
</div>

</body>
</html>