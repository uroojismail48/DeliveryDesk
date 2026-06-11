<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  
    * { margin:0; padding:0; box-sizing:border-box; }
 
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
        color: #1a1c23;
        background: #ffffff;
    }
 
  
    .header {
        background: #111318;
        padding: 28px 36px 24px;
        position: relative;
        overflow: hidden;
    }
 
    
    .header-accent {
        position: absolute;
        top: 0; left: 0;
        width: 5px;
        height: 100%;
        background: #ff8c00;
    }
 
    
    .header-circle {
        position: absolute;
        top: -40px; right: -40px;
        width: 140px; height: 140px;
        border-radius: 50%;
        border: 24px solid rgba(255,140,0,0.1);
    }
 
    .header-inner {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        position: relative;
        z-index: 1;
    }
 
    .brand-name {
        font-size: 24px;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.5px;
    }
 
    .brand-dot {
        color: #ff8c00;
    }
 
    .brand-sub {
        font-size: 10px;
        color: rgba(255,255,255,0.45);
        margin-top: 3px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
 
    .header-invoice-label {
        text-align: right;
    }
 
    .invoice-word {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #ff8c00;
    }
 
    .invoice-number {
        font-size: 16px;
        font-weight: 700;
        color: #ffffff;
        margin-top: 2px;
    }
 
    .invoice-date {
        font-size: 10px;
        color: rgba(255,255,255,0.4);
        margin-top: 3px;
    }
 
  
   
    .content {
        padding: 28px 36px;
    }
 

    .meta-strip {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f7f8fa;
        border: 1px solid #e8eaee;
        border-radius: 10px;
        padding: 14px 20px;
        margin-bottom: 24px;
    }
 
    .meta-strip-item {}
 
    .meta-strip-label {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #9ca3af;
        margin-bottom: 3px;
    }
 
    .meta-strip-value {
        font-size: 13px;
        font-weight: 700;
        color: #111318;
    }
 
    .meta-strip-divider {
        width: 1px;
        height: 36px;
        background: #e5e7eb;
    }
 
    /* badges */
    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 100px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
    }
 
    .badge-paid {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
 
    .badge-unpaid {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
 
  
    .section-title {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #ff8c00;
        border-bottom: 1.5px solid #ff8c00;
        padding-bottom: 5px;
        margin-bottom: 14px;
        display: inline-block;
    }
 
    .section-wrap {
        margin-bottom: 24px;
    }
 

    .address-row {
        display: flex;
        gap: 16px;
        margin-bottom: 0;
    }
 
    .address-box {
        flex: 1;
        border-radius: 10px;
        padding: 16px 18px;
        border: 1px solid #e8eaee;
        background: #f7f8fa;
        position: relative;
        overflow: hidden;
    }
 
    
    .address-box::before {
        content: '';
        position: absolute;
        top: 0; left: 0; bottom: 0;
        width: 3px;
    }
 
    .address-box.from::before { background: #ff8c00; }
    .address-box.to::before   { background: #111318; }
 
    .address-label {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
 
    .address-box.from .address-label { color: #ff8c00; }
    .address-box.to   .address-label { color: #6b7280; }
 
    .address-name {
        font-size: 13px;
        font-weight: 700;
        color: #111318;
        margin-bottom: 3px;
    }
 
    .address-info {
        font-size: 10px;
        color: #6b7280;
        line-height: 1.6;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }
 
    .details-table th {
        background: #111318;
        color: rgba(255,255,255,0.7);
        padding: 9px 14px;
        text-align: left;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
 
    .details-table th:first-child { border-radius: 6px 0 0 6px; }
    .details-table th:last-child  { border-radius: 0 6px 6px 0; }
 
    .details-table td {
        padding: 11px 14px;
        border-bottom: 1px solid #f0f1f3;
        font-size: 11px;
        color: #374151;
    }
 
    .details-table tr:last-child td { border-bottom: none; }
 
 
    .charges-outer {
        display: flex;
        justify-content: flex-end;
    }
 
    .charges-box {
        width: 260px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e8eaee;
    }
 
    .charges-table {
        width: 100%;
        border-collapse: collapse;
    }
 
    .charges-table td {
        padding: 8px 16px;
        font-size: 11px;
        border-bottom: 1px solid #f0f1f3;
    }
 
    .charges-table tr:last-child td {
        border-bottom: none;
    }
 
    .charges-table .c-label { color: #6b7280; }
 
    .charges-table .c-value {
        text-align: right;
        font-weight: 600;
        color: #111318;
    }
 
    .charges-table .row-subtotal { background: #f7f8fa; }
 
    .charges-table .row-total {
        background: #111318;
    }
 
    .charges-table .row-total td {
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        border-bottom: none;
    }
 
    .charges-table .row-total .c-value {
        color: #ff8c00;
        font-size: 14px;
    }
 
    .footer {
        margin-top: 40px;
        padding-top: 14px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
 
    .footer-left {
        font-size: 9px;
        color: #9ca3af;
        line-height: 1.7;
    }
 
    .footer-right {
        text-align: right;
    }
 
    .footer-stamp {
        display: inline-block;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #d1d5db;
    }
 
    .footer-stamp.paid-stamp {
        border-color: #a7f3d0;
        color: #6ee7b7;
    }
</style>
</head>
<body>
 

<div class="header">
    <div class="header-accent"></div>
    <div class="header-circle"></div>
    <div class="header-inner">
        <div>
            <div class="brand-name">Delivery<span class="brand-dot">Desk</span></div>
            <div class="brand-sub">Professional Courier Services</div>
        </div>
        <div class="header-invoice-label">
            <div class="invoice-word">Invoice</div>
            <div class="invoice-number">{{ $invoice->invoice_number }}</div>
            <div class="invoice-date">{{ $invoice->created_at->format('d M Y') }}</div>
        </div>
    </div>
</div>
 
<div class="content">
 

    <div class="meta-strip">
        <div class="meta-strip-item">
            <div class="meta-strip-label">Tracking ID</div>
            <div class="meta-strip-value">{{ $parcel->tracking_id }}</div>
        </div>
        <div class="meta-strip-divider"></div>
        <div class="meta-strip-item">
            <div class="meta-strip-label">Invoice Date</div>
            <div class="meta-strip-value">{{ $invoice->created_at->format('d M Y') }}</div>
        </div>
        <div class="meta-strip-divider"></div>
        <div class="meta-strip-item">
            <div class="meta-strip-label">Payment Method</div>
            <div class="meta-strip-value">{{ strtoupper($parcel->payment_method) }}</div>
        </div>
        <div class="meta-strip-divider"></div>
        <div class="meta-strip-item">
            <div class="meta-strip-label">Status</div>
            <span class="badge {{ $parcel->payment_status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                {{ strtoupper($parcel->payment_status) }}
            </span>
        </div>
    </div>
 
    <div class="section-wrap">
        <div class="section-title">Sender &amp; Receiver</div>
        <div class="address-row">
            <div class="address-box from">
                <div class="address-label">From</div>
                <div class="address-name">{{ $parcel->sender_name }}</div>
                <div class="address-info">
                    {{ $parcel->sender_phone }}<br>
                    {{ $parcel->pickup_address }}, {{ $parcel->pickup_city }}
                </div>
            </div>
            <div class="address-box to">
                <div class="address-label">To</div>
                <div class="address-name">{{ $parcel->receiver_name }}</div>
                <div class="address-info">
                    {{ $parcel->receiver_phone }}<br>
                    {{ $parcel->delivery_address }}, {{ $parcel->delivery_city }}
                </div>
            </div>
        </div>
    </div>
 
   
    <div class="section-wrap">
        <div class="section-title">Parcel Details</div>
        <table class="details-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Weight</th>
                    <th>Delivery Type</th>
                    <th>Fragile</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $parcel->description ?: 'General Parcel' }}</td>
                    <td>{{ $parcel->parcel_type_label }}</td>
                    <td>{{ $parcel->weight }} KG</td>
                    <td>{{ $parcel->delivery_type_label }}</td>
                    <td>{{ $parcel->is_fragile ? 'Yes' : 'No' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
 
    
    <div class="section-wrap">
        <div class="section-title">Charges Breakdown</div>
        <div class="charges-outer">
            <div class="charges-box">
                <table class="charges-table">
                    <tr class="row-subtotal">
                        <td class="c-label">Base Charge</td>
                        <td class="c-value">Rs. {{ number_format($parcel->base_charge, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="c-label">Weight Charge</td>
                        <td class="c-value">Rs. {{ number_format($parcel->weight_charge, 2) }}</td>
                    </tr>
                    <tr class="row-subtotal">
                        <td class="c-label">Surcharge</td>
                        <td class="c-value">Rs. {{ number_format($parcel->type_surcharge, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="c-label">Tax</td>
                        <td class="c-value">Rs. {{ number_format($invoice->tax, 2) }}</td>
                    </tr>
                    <tr class="row-total">
                        <td class="c-label">Total</td>
                        <td class="c-value">Rs. {{ number_format($invoice->total, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
 
    
    <div class="footer">
        <div class="footer-left">
            <div>support@DeliveryDeskpro.pk &nbsp;|&nbsp; +92-300-0000000</div>
            <div>This is a computer-generated invoice and does not require a signature.</div>
        </div>
        <div class="footer-right">
            <div class="footer-stamp {{ $parcel->payment_status === 'paid' ? 'paid-stamp' : '' }}">
                {{ $parcel->payment_status === 'paid' ? 'Paid' : 'Unpaid' }}
            </div>
        </div>
    </div>
 
</div>
</body>
</html>