@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<div class="container py-5 mt-4">
    {{-- Header Section --}}
    <div class="header-box text-center mb-5 pb-3">
        <span class="text-uppercase tracking-luxury text-muted mb-2 d-block">၂၀၂၆ ခုနှစ်၏ အထူးဝန်ဆောင်မှုများ</span>
        <h2 class="section-title display-5 fw-bold mb-3">Premium Service Packages</h2>
        <div class="divider-gold mx-auto mb-3"></div>
        <p class="text-muted fst-italic">လူကြီးမင်းတို့၏ ထူးခြားသောနေ့ရက်များအတွက် အကောင်းဆုံးဝန်ဆောင်မှုများကို စုစည်းပေးထားပါသည်။</p>
    </div>

    <div class="row g-4 justify-content-center">
        @foreach($packages as $package)
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="product-card">
                <div class="image-box position-relative overflow-hidden shadow-sm">

                    {{-- Discount Badge: Uses your Model's percentage calculation --}}
                    @if($package->discount > 0)
                        <span class="badge-elite-sale">{{ $package->discount_percentage }}% အထူးလျှော့စျေး</span>
                    @endif

                    {{-- Dynamic Image --}}
                    <img src="{{ asset('uploads/packages/' . basename($package->image1)) }}"
                         class="img-fluid main-img"
                         alt="{{ $package->name }}"
                         loading="lazy">

                    {{-- Hover Overlay --}}
                    <div class="image-overlay-gold">
                        <a href="{{ route('front.package_detail', $package->id) }}" class="btn-explore">
                            <span>ကြည့်ရှုမည်</span>
                        </a>
                    </div>
                </div>

                <div class="product-info pt-4 px-2 text-center">
                    <small class="category-label text-uppercase text-muted" style="letter-spacing: 2px;">
                        {{ $package->status == 'available' ? 'Available Now' : 'Limited Slot' }}
                    </small>

                    <a href="{{ route('front.package_detail', $package->id) }}" class="text-decoration-none">
                        <h6 class="product-title mt-1 mb-2">{{ $package->name }}</h6>
                    </a>

                    <div class="price-box">
                        @if($package->discount > 0)
                            {{--
                                Fix: We calculate the final price manually here because
                                your Model's 'final_price' treats discount as a percentage
                                which causes math errors if you enter MMK values.
                            --}}
                            @php
                                $real_final_price = $package->price - $package->discount;
                            @endphp
                            <span class="new-price fw-bold text-dark">{{ number_format($real_final_price) }} MMK</span>
                            <span class="old-price text-decoration-line-through text-muted ms-2 small">{{ number_format($package->price) }}</span>
                        @else
                            <span class="new-price fw-bold text-dark">{{ number_format($package->price) }} MMK</span>
                        @endif
                    </div>

                    {{-- Low Inventory Alert --}}
                    @if($package->qty <= 3 && $package->qty > 0)
                        <div class="mt-2">
                            <span class="badge bg-soft-gold text-dark border-0 small px-3 py-1" style="font-size: 0.65rem; border-radius: 50px;">
                                <i class="bi bi-clock-history me-1"></i> နောက်ဆုံး {{ $package->qty }} ခုသာ ကျန်ပါတော့သည်
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    /* Branding & Font Alignment */
    body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; }
    .tracking-luxury { letter-spacing: 5px; font-size: 0.75rem; color: #b0935a !important; }
    .section-title { font-family: 'Playfair Display', serif; color: #1a1a1a; }
    .divider-gold { width: 50px; height: 1px; background: #b0935a; margin: 0 auto; }

    /* Product Card Base */
    .product-card { transition: all 0.4s ease; background: transparent; }

    .image-box {
        background: #fcfcfc;
        border-radius: 0;
    }

    .main-img {
        width: 100%;
        height: 420px;
        object-fit: cover;
        transition: transform 1.5s cubic-bezier(0.15, 0, 0.15, 1);
    }

    .product-card:hover .main-img { transform: scale(1.1); }

    /* Elite Badge Styles */
    .badge-elite-sale {
        position: absolute;
        top: 15px; left: 0;
        background: #b0935a;
        color: white;
        padding: 5px 15px;
        font-size: 0.65rem;
        z-index: 5;
        font-weight: 600;
        letter-spacing: 1px;
    }

    /* Gold Tint Overlay */
    .image-overlay-gold {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(176, 147, 90, 0.15);
        backdrop-filter: blur(2px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .product-card:hover .image-overlay-gold { opacity: 1; }

    /* Elite Button */
    .btn-explore {
        background: rgba(255, 255, 255, 0.95);
        color: #1a1a1a;
        padding: 12px 30px;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        text-decoration: none;
        transition: 0.3s;
        border: 1px solid #b0935a;
    }

    .btn-explore:hover { background: #b0935a; color: #fff; }

    .product-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.15rem;
        color: #1a1a1a;
        font-weight: 600;
        transition: 0.3s;
    }
    .product-title:hover { color: #b0935a; }

    .new-price { font-size: 0.95rem; }
    .bg-soft-gold { background-color: #f5f1e8; }
</style>
@endsection
