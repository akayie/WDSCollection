@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<div class="container py-5 mt-4">
    {{-- Section Header --}}
    <div class="header-box text-center mb-5 pb-3">
        <span class="text-uppercase tracking-luxury text-muted mb-2 d-block">၂၀၂၆ ခုနှစ်၏ အထူးသီးသန့် ဒီဇိုင်းများ</span>

        <h2 class="section-title display-5 fw-bold mb-3">
            {{ $category->name ?? 'အဆင့်မြင့် မင်္ဂလာပက်ကေ့ချ်များ' }}
        </h2>

        <div class="divider-rose mx-auto mb-3"></div>
        <p class="text-muted fst-italic">လူကြီးမင်းတို့၏ ဘဝမှတ်တိုင်တစ်ခုကို ခမ်းနားထည်ဝါစွာ ဆင်နွှဲနိုင်ရန် အကောင်းဆုံးဝန်ဆောင်မှုများ စုစည်းမှု။</p>
    </div>

    {{-- Package Grid --}}
    <div class="row g-4 justify-content-center">
        @forelse($packages as $package)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="product-card">
                    <div class="image-box position-relative overflow-hidden shadow-sm">

                        {{-- Booked Out Badge --}}
                        @if($package->qty <= 0)
                            <div class="booked-out-overlay">
                                <span class="badge bg-dark text-white sold-out-badge">ဘိုကင်ပြည့်သွားပါပြီ</span>
                            </div>
                        @endif

                        {{-- Sale Badge --}}
                        @if($package->discount > 0 && $package->qty > 0)
                            @php $percent = round($package->discount_percentage); @endphp
                            <span class="badge-sale">{{ $percent }}% အထူးလျှော့စျေး</span>
                        @endif

                        {{-- Uniform Image Sizing --}}
                        <img src="{{ asset($package->image1) }}"
                             class="img-fluid main-img {{ $package->qty <= 0 ? 'grayscale' : '' }}"
                             alt="{{ $package->name }}"
                             loading="lazy">

                        {{-- Hover Overlay --}}
                        <div class="image-overlay">
                            <a href="{{ route('front.package_detail', $package->id) }}" class="btn-view-luxury">
                                <span>{{ $package->qty > 0 ? 'အသေးစိတ်ကြည့်မည်' : 'အချက်အလက်များကြည့်မည်' }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="product-info pt-4 px-2 text-center">
                        <small class="category-label text-uppercase text-muted" style="letter-spacing: 1.5px; font-size: 0.7rem;">
                            {{ $package->category->name ?? 'မင်္ဂလာဝန်ဆောင်မှု' }}
                        </small>

                        <a href="{{ route('front.package_detail', $package->id) }}" class="text-decoration-none">
                            <h6 class="product-title mt-1 mb-2">{{ $package->name }}</h6>
                        </a>

                        <div class="price-box">
                            @if($package->discount > 0)
                                <span class="new-price fw-bold text-dark">{{ number_format($package->price - $package->discount) }} ကျပ်</span>
                                <span class="old-price text-decoration-line-through text-muted ms-2 small">{{ number_format($package->price) }}</span>
                            @else
                                <span class="new-price fw-bold text-dark">{{ number_format($package->price) }} ကျပ်</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="py-5 bg-light rounded-4 border-0 shadow-sm">
                    <i class="bi bi-calendar2-heart text-muted fs-1"></i>
                    <p class="text-muted mt-3 fw-light">{{ $category->name ?? 'ဤကဏ္ဍ' }} အတွက် ဝန်ဆောင်မှုများ မကြာမီလာပါမည်။</p>
                    <a href="{{ url('/') }}" class="btn btn-outline-dark btn-sm px-4 rounded-0 mt-2">ပင်မစာမျက်နှာသို့</a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* Branding & Typography */
    body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; background-color: #fff; }
    .tracking-luxury { letter-spacing: 4px; font-size: 0.8rem; font-weight: 500; }

    .product-title {
        font-family: 'Playfair Display', serif;
        color: #1a1a1a;
        transition: 0.3s;
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.4;
    }
    .product-title:hover { color: #b76e79; }

    /* Card Layout */
    .product-card { transition: all 0.4s ease; }
    .image-box { border-radius: 0; background-color: #fcfcfc; }

    /* Badges */
    .booked-out-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(255,255,255,0.1); z-index: 4;
        display: flex; align-items: center; justify-content: center;
    }
    .sold-out-badge {
        padding: 10px 18px; font-size: 0.75rem; border-radius: 0;
        letter-spacing: 0.5px; font-weight: 600; background: #2d2d2d !important;
    }
    .badge-sale {
        position: absolute; top: 15px; left: 15px;
        background: #b76e79; color: white;
        padding: 6px 14px; font-size: 0.7rem;
        z-index: 5; font-weight: 600; letter-spacing: 1px;
    }

    /* Image Control */
    .main-img {
        transition: transform 1.5s cubic-bezier(0.15, 0, 0.15, 1);
        width: 100%; height: 420px; object-fit: cover;
    }
    .grayscale { filter: grayscale(100%); opacity: 0.5; }

    /* Hover Effects */
    .image-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(183, 110, 121, 0.15); /* Soft Rose Tint */
        backdrop-filter: blur(3px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: 0.5s ease;
    }

    .product-card:hover .image-overlay { opacity: 1; }
    .product-card:hover .main-img { transform: scale(1.1); }

    /* Luxury Button */
    .btn-view-luxury {
        text-transform: uppercase; text-decoration: none;
        background: #fff; padding: 14px 30px;
        color: #1a1a1a; font-size: 0.7rem;
        font-weight: 600; letter-spacing: 2px;
        transition: 0.4s; border: none;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .btn-view-luxury:hover {
        background: #1a1a1a; color: #fff;
        transform: translateY(-3px);
    }

    .divider-rose { width: 40px; height: 1px; background: #b76e79; }
    .new-price { font-size: 1rem; color: #1a1a1a; }
    .old-price { font-size: 0.85rem; }
</style>
@endsection
