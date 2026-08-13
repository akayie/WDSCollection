@extends('layouts.admin')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');

    /* Elegant Receipt Styling */
    .receipt-content {
        background: #fff;
        position: relative;
        padding: 40px;
        border: 1px solid #f0f0f0;
        border-radius: 12px;
        font-family: 'Pyidaungsu', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .receipt-header {
        display: flex;
        justify-content: space-between;
        border-bottom: 3px solid #d63384;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }
    .receipt-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
    .receipt-table th {
        background: #fdf2f7;
        border-bottom: 2px solid #d63384;
        padding: 15px;
        text-align: left;
        color: #d63384;
        text-transform: uppercase;
        font-size: 0.85rem;
    }
    .receipt-table td { border-bottom: 1px solid #eee; padding: 15px; vertical-align: middle; }
    .total-amount-text {
        color: #d63384;
        font-weight: 800;
        font-size: 1.8rem;
        border-bottom: 3px double #d63384;
        display: inline-block;
    }

    /* Status Stamp */
    .paid-stamp {
        position: absolute;
        top: 180px;
        left: 50%;
        transform: rotate(-20deg) translateX(-50%);
        border: 5px solid #28a745;
        color: #28a745;
        padding: 10px 40px;
        font-size: 2.5rem;
        font-weight: bold;
        text-transform: uppercase;
        border-radius: 15px;
        opacity: 0.12;
        z-index: 1;
        pointer-events: none;
    }

    .hover-zoom {
        transition: transform 0.3s ease;
    }
    .hover-zoom:hover {
        transform: scale(1.02);
    }

    @media print {
        .d-print-none { display: none !important; }
        .receipt-content { border: none !important; padding: 0 !important; width: 100% !important; box-shadow: none !important; }
        body { background: white !important; margin: 0; padding: 0; }
        .card { box-shadow: none !important; border: none !important; }
    }
</style>

{{-- Action Header --}}
<div class="my-4 d-flex justify-content-between align-items-center d-print-none">
    <div>
        <h4 class="fw-bold mb-0">
            <span class="text-muted">Booking</span> #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
        </h4>
    </div>
    <div class="btn-group shadow-sm">
        <a href="{{ route('backend.bookings.download', $booking->id) }}" class="btn btn-danger">
            <i class="fas fa-file-pdf me-1"></i> PDF
        </a>
        <button onclick="window.print()" class="btn btn-dark">
            <i class="fas fa-print me-1"></i> Print
        </button>
        <a href="{{ route('backend.bookings.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Left Column: The Receipt --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm receipt-content">
            @if(in_array($booking->status, ['confirmed', 'completed']))
                <div class="paid-stamp">ငွေပေးချေပြီး</div>
            @endif

            <div class="receipt-header">
                <div>
                    <h1 style="margin:0; color: #d63384; font-family: 'Playfair Display', serif; font-weight: 700;">The Bridal & Groom</h1>
                    <p style="margin:5px 0; color: #666;" class="small">
                        <i class="fas fa-map-marker-alt me-1"></i> Yangon, Myanmar | <i class="fas fa-phone me-1"></i> 09- 950378662
                    </p>
                </div>
                <div class="text-end">
                    <h2 style="margin:0; letter-spacing: 2px; font-weight: 300; color: #aaa;">INVOICE</h2>
                    <p style="margin:5px 0;" class="small">
                        နေ့စွဲ - <strong>{{ $booking->created_at->format('d-m-Y') }}</strong><br>
                        နံပါတ် - <strong style="color: #d63384;">#BK-{{ $booking->id }}</strong>
                    </p>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-6">
                    <h6 class="text-uppercase small fw-bold mb-2" style="color:#d63384">Customer Info</h6>
                    <p class="mb-0"><strong>{{ $booking->customer_name }}</strong></p>
                    <p class="text-muted small mb-0">{{ $booking->customer_phone }}</p>
                </div>
                <div class="col-6 text-end">
                    <h6 class="text-uppercase small fw-bold mb-2" style="color:#d63384">Rental Period</h6>
                    <div class="small">
                        ယူမည့်ရက်: <strong>{{ $booking->booking_date->format('d M Y') }}</strong><br>
                        ပြန်အပ်မည့်ရက်: <strong>{{ $booking->return_date ? $booking->return_date->format('d M Y') : '---' }}</strong>
                    </div>
                </div>
            </div>

            <table class="receipt-table">
                <thead>
                    <tr>
                        <th>Item Description</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $item = $booking->dress ?? $booking->package;
                        $type = $booking->dress ? 'Wedding Dress' : 'Full Package';
                    @endphp

                    @if($item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                {{-- Thumbnail added for better UI --}}
                                @php $imgPath = $booking->dress ? 'uploads/dresses/' : 'uploads/packages/'; @endphp
                                <img src="{{ asset($imgPath . ($item->image ?? 'default.jpg')) }}"
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" class="me-3 border">
                                <div>
                                    <strong class="d-block">{{ $item->name }}</strong>
                                    <small class="text-muted">{{ $type }} | Size: {{ $item->size ?? 'N/A' }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-end fw-bold">{{ number_format($booking->total_amount) }} Ks</td>
                    </tr>
                    @endif
                </tbody>
            </table>

            <div class="text-end mb-5">
                <p class="mb-1 small text-muted">Total Amount (Net)</p>
                <span class="total-amount-text">{{ number_format($booking->total_amount) }} Ks</span>
            </div>

            <div class="mt-5 pt-4 border-top text-center text-muted small">
                <p class="mb-1">Thank you for choosing <strong>The Bridal & Groom Collective</strong>!</p>
                <p>Please present this receipt during dress collection or returns.</p>
            </div>
        </div>
    </div>

    {{-- Right Column: Management Tools --}}
    <div class="col-lg-4 d-print-none">
        {{-- Screenshot Verification --}}
        <div class="card border-0 shadow-sm mb-4 overflow-hidden">
            <div class="card-header bg-white fw-bold py-3 border-bottom">
                <i class="fas fa-camera me-2 text-primary"></i> Payment Proof
            </div>
            <div class="card-body text-center bg-light">
                @if($booking->payment_receipt)
                    <a href="{{ asset('uploads/receipts/'.$booking->payment_receipt) }}" target="_blank">
                        <img src="{{ asset('uploads/receipts/'.$booking->payment_receipt) }}"
                             class="img-fluid rounded shadow-sm hover-zoom mb-3"
                             style="max-height: 450px; width: 100%; object-fit: contain; background: #fff;">
                    </a>
                    <div class="alert alert-secondary py-2 mb-0">
                        <small class="d-block text-uppercase fw-bold">Transaction ID</small>
                        <span class="text-primary fw-bold">{{ $booking->transaction_id ?? 'No TXID' }}</span>
                    </div>
                @else
                    <div class="py-5 text-muted">
                        <i class="fas fa-receipt fa-4x mb-3 opacity-25"></i>
                        <p class="small">No receipt uploaded yet.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Status Controls --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3 border-bottom">
                <i class="fas fa-sync-alt me-2 text-primary"></i> Admin Actions
            </div>
            <div class="card-body">
                <form action="{{ route('backend.bookings.status', $booking->id) }}" method="post">
                    @csrf @method('PATCH')

                    @if($booking->status == 'pending')
                        <input type="hidden" name="status" value="confirmed">
                        <button class="btn btn-primary w-100 py-3 fw-bold mb-3 shadow-sm" type="submit">
                            <i class="fas fa-check-circle me-2"></i> Confirm Payment
                        </button>
                        <p class="small text-muted text-center italic"><i class="fas fa-info-circle"></i> This will notify the customer via email.</p>

                    @elseif($booking->status == 'confirmed')
                        <input type="hidden" name="status" value="completed">
                        <button class="btn btn-success w-100 py-3 fw-bold shadow-sm" type="submit">
                            <i class="fas fa-hand-holding-heart me-2"></i> Mark as Returned
                        </button>
                        <p class="small text-muted text-center mt-3 italic"><i class="fas fa-history"></i> This will restore items back to stock.</p>

                    @else
                        <div class="text-center py-2">
                            <div class="badge bg-success-soft text-success p-3 rounded-pill mb-2">
                                <i class="fas fa-check-double fa-2x"></i>
                            </div>
                            <h6 class="fw-bold text-success">Process Completed</h6>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
