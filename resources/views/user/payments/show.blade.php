@extends('layouts.user')
 
@section('title', 'Payment')
 
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.parcels.index') }}">My Parcels</a></li>
    <li class="breadcrumb-item active">Payment</li>
@endsection
 
@push('styles')
<style>
    .payment-wrap {
        max-width: 620px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
 

    .pay-panel {
        background: #161616;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        overflow: hidden;
    }
    .pay-panel-head {
        padding: 14px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .pay-panel-icon {
        width: 32px; height: 32px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.2);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        color: #f97316;
        font-size: 15px;
        flex-shrink: 0;
    }
    .pay-panel-title {
        font-family: 'Syne', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #f0f0f0;
        margin: 0;
    }
    .pay-panel-body { padding: 20px; }
 

    .parcel-summary {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1px;
        background: rgba(255,255,255,0.06);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .summary-cell {
        background: #1a1a1a;
        padding: 14px 16px;
    }
    .summary-cell-label {
        font-size: 10px;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }
    .summary-cell-val {
        font-family: 'Syne', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #f0f0f0;
    }
 
    
    .amount-display {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(249,115,22,0.06);
        border: 1px solid rgba(249,115,22,0.18);
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 6px;
    }
    .amount-label {
        font-size: 12px;
        color: #888;
        margin-bottom: 3px;
    }
    .amount-value {
        font-family: 'Syne', sans-serif;
        font-size: 26px;
        font-weight: 700;
        color: #f97316;
        line-height: 1;
    }
    .amount-icon {
        width: 48px; height: 48px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        color: #f97316;
    }

    .method-label {
        font-size: 11px;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 12px;
        margin-top: 20px;
    }
    .methods-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    @media (max-width: 480px) { .methods-grid { grid-template-columns: 1fr; } }
 
    .method-card {
        background: #1a1a1a;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px;
        padding: 18px 16px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
        position: relative;
        overflow: hidden;
    }
    .method-card:hover { border-color: rgba(255,255,255,0.14); background: #1e1e1e; }
    .method-card.cod-card:hover  { border-color: rgba(251,191,36,0.4); }
    .method-card.online-card:hover { border-color: rgba(249,115,22,0.4); }
 
    .method-card-icon {
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        margin-bottom: 12px;
    }
    .cod-card .method-card-icon   { background: rgba(251,191,36,0.1);  color: #fbbf24; border: 1px solid rgba(251,191,36,0.2); }
    .online-card .method-card-icon { background: rgba(249,115,22,0.1); color: #f97316; border: 1px solid rgba(249,115,22,0.2); }
 
    .method-card-title {
        font-family: 'Syne', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #f0f0f0;
        margin-bottom: 4px;
    }
    .method-card-desc {
        font-size: 11px;
        color: #555;
        line-height: 1.4;
        margin-bottom: 14px;
    }
 
    .btn-cod {
        width: 100%;
        background: rgba(251,191,36,0.1);
        border: 1px solid rgba(251,191,36,0.3);
        color: #fbbf24;
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: 500;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 6px;
        transition: background .2s, border-color .2s;
    }
    .btn-cod:hover { background: rgba(251,191,36,0.18); border-color: rgba(251,191,36,0.5); }
 
    .btn-online {
        width: 100%;
        background: #f97316;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: 500;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 6px;
        transition: background .2s, transform .15s;
    }
    .btn-online:hover { background: #ea580c; transform: translateY(-1px); }
    .btn-online:active { transform: scale(0.98); }
 

    .demo-badge {
        position: absolute;
        top: 10px; right: 10px;
        background: rgba(249,115,22,0.15);
        border: 1px solid rgba(249,115,22,0.25);
        color: #f97316;
        font-size: 9px;
        font-weight: 600;
        font-family: 'Syne', sans-serif;
        padding: 2px 7px;
        border-radius: 20px;
        letter-spacing: 0.4px;
    }
 
    .secure-note {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        background: rgba(74,222,128,0.05);
        border: 1px solid rgba(74,222,128,0.1);
        border-radius: 10px;
        margin-top: 14px;
    }
    .secure-note i { color: #4ade80; font-size: 14px; flex-shrink: 0; }
    .secure-note span { font-size: 11px; color: #555; }
</style>
@endpush
 
@section('content')
 
<div class="payment-wrap">
 
 
    <div class="pay-panel">
        <div class="pay-panel-head">
            <div class="pay-panel-icon"><i class="bi bi-box2"></i></div>
            <h6 class="pay-panel-title">Parcel Details</h6>
        </div>
        <div class="pay-panel-body">
            <div class="parcel-summary">
                <div class="summary-cell">
                    <div class="summary-cell-label">Parcel ID</div>
                    <div class="summary-cell-val">#{{ $parcel->id }}</div>
                </div>
                <div class="summary-cell">
                    <div class="summary-cell-label">Tracking ID</div>
                    <div class="summary-cell-val">{{ $parcel->tracking_id }}</div>
                </div>
                <div class="summary-cell">
                    <div class="summary-cell-label">Route</div>
                    <div class="summary-cell-val">{{ $parcel->pickup_city }} &rarr; {{ $parcel->delivery_city }}</div>
                </div>
            </div>
 
            <div class="amount-display">
                <div>
                    <div class="amount-label">Total Amount Due</div>
                    <div class="amount-value">Rs {{ number_format($parcel->total_charge, 0) }}</div>
                </div>
                <div class="amount-icon"><i class="bi bi-currency-exchange"></i></div>
            </div>
        </div>
    </div>
 
  
    <div class="pay-panel">
        <div class="pay-panel-head">
            <div class="pay-panel-icon"><i class="bi bi-credit-card"></i></div>
            <h6 class="pay-panel-title">Select Payment Method</h6>
        </div>
        <div class="pay-panel-body">
 
            <div class="method-label">Choose how you want to pay</div>
 
            <div class="methods-grid">
 
            
                <div class="method-card cod-card">
                    <div class="method-card-icon"><i class="bi bi-cash-stack"></i></div>
                    <div class="method-card-title">Cash on Delivery</div>
                    <div class="method-card-desc">Pay in cash when your parcel arrives at the destination.</div>
                    <form method="POST" action="{{ route('user.payment.cod', $parcel->id) }}">
                        @csrf
                        <button type="submit" class="btn-cod">
                            <i class="bi bi-check-lg"></i> Select COD
                        </button>
                    </form>
                </div>
 
           
                <div class="method-card online-card">
                    <div class="demo-badge">DEMO</div>
                    <div class="method-card-icon"><i class="bi bi-phone"></i></div>
                    <div class="method-card-title">Pay Online</div>
                    <div class="method-card-desc">Instant payment via debit / credit card or mobile wallet.</div>
                    <form method="GET" action="{{ route('user.payment.success', $parcel->id) }}">
                        <input type="hidden" name="transaction_id" value="TXN-DEMO-12345">
                        <button type="submit" class="btn-online">
                            <i class="bi bi-lightning-fill"></i> Pay Now
                        </button>
                    </form>
                </div>
 
            </div>
 
            <div class="secure-note">
                <i class="bi bi-shield-check"></i>
                <span>Your payment details are secure. All transactions are encrypted and processed safely.</span>
            </div>
 
        </div>
    </div>
 
</div>
 
@endsection