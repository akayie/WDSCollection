@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<div class="container py-5 mt-4">
    {{-- Collection Header --}}
    <div class="header-box text-center mb-5 pb-3">
        <span class="text-uppercase tracking-luxury text-muted mb-2 d-block">The 2026 Elite Collection</span>
        <h2 class="section-title display-5 fw-bold mb-3">
            {{ $category->name ?? 'Premium Wedding Packages' }}
        </h2>
        <div class="divider-rose mx-auto mb-3"></div>
        <p class="text-muted fst-italic">သင်၏ အဖိုးတန်ဆုံး အခိုက်အတန့်များအတွက် အဆင့်မြင့် ဝန်ဆောင်မှုများကို စုစည်းပေးထားပါသည်။</p>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse($packages as $package)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="product-card">
                    <div class="image-box position-relative overflow-hidden shadow-sm">

                        {{-- Sold Out Overlay --}}
                        @if($package->qty <= 0)
                            <div class="sold-out-overlay">
                                <span class="sold-out-text">SOLD OUT</span>
                            </div>
                        @endif

                        {{-- Discount Badge --}}
                        @if($package->discount > 0 && $package->qty > 0)
                            @php $percent = round($package->discount_percentage); @endphp
                            <span class="badge-sale">{{ $percent }}% အထူးလျှော့စျေး</span>
                        @endif

                        {{-- Unified Image Size --}}
                        <img src="{{ asset($package->image1) }}"
                             class="img-fluid main-img {{ $package->qty <= 0 ? 'grayscale' : '' }}"
                             alt="{{ $package->name }}"
                             loading="lazy">

                        {{-- Hover Action --}}
                        <div class="image-overlay">
                            <a href="{{ route('front.package_detail', $package->id) }}" class="btn-view-luxury">
                                <span>{{ $package->qty > 0 ? 'အသေးစိတ်ကြည့်မည်' : 'Details' }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="product-info pt-4 px-2 text-center">
                        <small class="category-label text-uppercase text-muted" style="letter-spacing: 2px;">
                            {{ $package->category->name ?? 'Wedding Service' }}
                        </small>

                        <a href="{{ route('front.package_detail', $package->id) }}" class="text-decoration-none">
                            <h6 class="product-title mt-1 mb-2">{{ $package->name }}</h6>
                        </a>

                        <div class="price-box">
                            @if($package->discount > 0)
                                <span class="new-price fw-bold text-dark">{{ number_format($package->price - $package->discount) }} MMK</span>
                                <span class="old-price text-decoration-line-through text-muted ms-2 small">{{ number_format($package->price) }}</span>
                            @else
                                <span class="new-price fw-bold text-dark">{{ number_format($package->price) }} MMK</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="py-5 bg-light rounded-3">
                    <i class="bi bi-calendar-x text-muted mb-3" style="font-size: 3rem;"></i>
                    <p class="text-muted">လောလောဆယ်တွင် ဝန်ဆောင်မှုအသစ်များ မရှိသေးပါရှင်။</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* Global Styling */
    body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; background-color: #fff; }
    .tracking-luxury { letter-spacing: 5px; font-size: 0.75rem; color: #b76e79 !important; font-weight: 600; }
    .divider-rose { width: 40px; height: 1px; background: #b76e79; margin: 0 auto; }

    /* Card & Image Symmetry */
    .product-card { transition: all 0.4s ease; }

    .image-box {
        background-color: #f8f8f8;
        border-radius: 0; /* Sharp edges for luxury feel */
    }

    .main-img {
        width: 100%;
        height: 380px; /* Forces all images to be the same height */
        object-fit: cover;
        transition: transform 1.5s cubic-bezier(0.15, 0, 0.15, 1);
    }

    /* Status Visuals */
    .grayscale { filter: grayscale(100%); opacity: 0.6; }

    .sold-out-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center;
        z-index: 4;
    }

    .sold-out-text {
        background: #2d2d2d;
        color: white;
        padding: 8px 20px;
        font-size: 0.7rem;
        letter-spacing: 2px;
        font-weight: 600;
    }

    .badge-sale {
        position: absolute;
        top: 15px; left: 15px;
        background: #b76e79; /* Elegant Rose Gold Tint */
        color: white;
        padding: 5px 12px;
        font-size: 0.65rem;
        z-index: 5;
        font-weight: 600;
        letter-spacing: 1px;
    }

    /* Hover State */
    .image-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(183, 110, 121, 0.1); /* Soft Rose Tint */
        backdrop-filter: blur(3px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: 0.5s;
    }

    .product-card:hover .image-overlay { opacity: 1; }
    .product-card:hover .main-img { transform: scale(1.1); }

    /* Modern Luxury Button */
    .btn-view-luxury {
        background: #2d2d2d;
        color: #fff;
        padding: 12px 25px;
        text-decoration: none;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        transition: 0.3s;
        border: 1px solid #2d2d2d;
    }

    .btn-view-luxury:hover {
        background: #fff;
        color: #2d2d2d;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    /* Typography */
    .product-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem;
        color: #1a1a1a;
        font-weight: 600;
        transition: 0.3s;
    }
    .product-title:hover { color: #b76e79; }

    .new-price { font-size: 0.95rem; }
</style>
@endsection
