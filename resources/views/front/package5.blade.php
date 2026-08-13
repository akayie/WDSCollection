@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<div class="container py-5 mt-4">
    {{-- Header Section --}}
    <div class="header-box text-center mb-5 pb-3">
        <span class="text-uppercase tracking-luxury text-muted mb-2 d-block">၂၀၂၆ ခုနှစ်၏ အထူးသီးသန့် ဒီဇိုင်းများ</span>
        <h2 class="section-title display-5 fw-bold mb-3">
            {{ $category->name ?? 'အဆင့်မြင့် မင်္ဂလာဝန်ဆောင်မှုများ' }}
        </h2>
        <div class="divider-gold mx-auto mb-3"></div>
        <p class="text-muted fst-italic">လူကြီးမင်းတို့၏ တန်ဖိုးရှိလှသော အမှတ်တရများအတွက် အနုပညာဆန်စွာ ဖန်တီးထားသော လက်ရာများ။</p>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse($packages as $package)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="product-card">
                    <div class="image-box position-relative overflow-hidden shadow-sm">

                        {{-- Fully Booked Badge --}}
                        @if($package->qty <= 0)
                            <div class="sold-out-overlay">
                                <span class="badge bg-dark text-white sold-out-badge">ဘိုကင်ပြည့်သွားပါပြီ</span>
                            </div>
                        @endif

                        {{-- Elite Discount Badge --}}
                        @if($package->discount > 0 && $package->qty > 0)
                            @php
                                $percent = round($package->discount_percentage);
                            @endphp
                            <span class="badge-elite-sale">{{ $percent }}% အထူးလျှော့စျေး</span>
                        @endif

                        <img src="{{ asset($package->image1) }}"
                             class="img-fluid main-img {{ $package->qty <= 0 ? 'grayscale' : '' }}"
                             alt="{{ $package->name }}"
                             loading="lazy">

                        {{-- Soft Gold Hover Overlay --}}
                        <div class="image-overlay-gold">
                            <a href="{{ route('front.package_detail', $package->id) }}" class="btn-explore">
                                <span>{{ $package->qty > 0 ? 'အသေးစိတ်ကြည့်မည်' : 'အချက်အလက်များ' }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="product-info pt-4 px-2 text-center">
                        <small class="category-label text-uppercase text-muted" style="letter-spacing: 2px; font-size: 0.65rem;">
                            {{ $category->name ?? 'Service Package' }}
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
                <div class="py-5 border-0 rounded-0 bg-light shadow-sm">
                    <i class="bi bi-stars text-muted fs-1"></i>
                    <p class="text-muted mt-3">ကျွန်ုပ်တို့၏ Elite Collection ဒီဇိုင်းသစ်များကို မကြာမီတွင် ထပ်မံတင်ဆက်ပေးပါမည်။</p>
                    <a href="{{ url('/') }}" class="btn btn-outline-dark btn-sm px-4 rounded-0">ပင်မစာမျက်နှာသို့</a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* Branding & Typography */
    body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; background-color: #fff; }
    .tracking-luxury { letter-spacing: 4px; font-size: 0.75rem; color: #b0935a !important; font-weight: 500; }

    .product-title {
        font-family: 'Playfair Display', serif;
        color: #1a1a1a;
        transition: 0.3s;
        font-size: 1.15rem;
        font-weight: 600;
        line-height: 1.4;
    }
    .product-title:hover { color: #b0935a; }

    /* Card Aesthetics */
    .product-card { transition: all 0.4s ease-in-out; }
    .image-box { border-radius: 0; background: #fcfcfc; }

    /* Elite Badges */
    .sold-out-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(255,255,255,0.1); z-index: 4;
        display: flex; align-items: center; justify-content: center;
    }
    .sold-out-badge {
        padding: 10px 20px; font-size: 0.7rem; border-radius: 0;
        background: #1a1a1a !important; letter-spacing: 1px;
    }

    .badge-elite-sale {
        position: absolute; top: 15px; left: 0;
        background: #b0935a; color: white;
        padding: 5px 15px; font-size: 0.7rem;
        z-index: 5; font-weight: 600; letter-spacing: 1px;
    }

    /* Cinematic Imaging */
    .main-img {
        transition: transform 2s cubic-bezier(0.15, 0, 0.15, 1);
        width: 100%; height: 400px; object-fit: cover;
    }
    /* Muted Sepia for Sold Out */
    .grayscale { filter: sepia(20%) grayscale(90%); opacity: 0.6; }

    /* Gold Tint Overlay */
    .image-overlay-gold {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(176, 147, 90, 0.15);
        backdrop-filter: blur(2px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    .product-card:hover .image-overlay-gold { opacity: 1; }
    .product-card:hover .main-img { transform: scale(1.1); }

    /* Elite Button */
    .btn-explore {
        text-transform: uppercase; text-decoration: none;
        background: rgba(255, 255, 255, 0.95);
        padding: 14px 32px; color: #1a1a1a;
        font-size: 0.75rem; font-weight: 600;
        letter-spacing: 2px; transition: 0.3s;
        border: 1px solid #b0935a;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .btn-explore:hover {
        background: #b0935a; color: #fff;
        transform: translateY(-3px);
    }

    .divider-gold { width: 40px; height: 1px; background: #b0935a; }
    .new-price { font-size: 1rem; color: #1a1a1a; }
</style>
@endsection
