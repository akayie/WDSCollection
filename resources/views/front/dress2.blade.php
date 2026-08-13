@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<div class="container py-5 mt-4">
    {{-- Dynamic Header Section --}}
    <div class="header-box text-center mb-5 pb-3">
        <span class="text-uppercase tracking-luxury text-muted mb-2 d-block">၂၀၂၆ ခုနှစ်၏ အထူးသီးသန့် ဒီဇိုင်းများ</span>

        <h2 class="section-title display-5 fw-bold mb-3">
            {{ $category->name ?? 'ရွေးချယ်စရာ ဝတ်စုံများ' }}
        </h2>

        <div class="divider mx-auto mb-3"></div>

        <p class="text-muted fst-italic">
            @if(isset($category) && $category->id == 1)
                တန်ဖိုးရှိလှသည့် အမှတ်တရ အခိုက်အတန့်များအတွက် ထာဝရ ကျော့ရှင်းလှပစေမည့် ရွေးချယ်မှု။
            @else
                ခမ်းနားထည်ဝါသော ပွဲတက်ညစာစားပွဲများနှင့် အထူးအခမ်းအနားများအတွက် သီးသန့်ရွေးချယ်ထားသော ဒီဇိုင်းများ။
            @endif
        </p>
    </div>

    {{-- Dress Grid --}}
    <div class="row g-4 justify-content-center">
        @forelse($dresses as $dress)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="product-card">
                    <div class="image-box position-relative overflow-hidden shadow-sm">

                        {{-- Sale Badge --}}
                        @if($dress->discount > 0)
                            @php $percent = round($dress->discount_percentage); @endphp
                            <span class="badge-sale">{{ $percent }}% အထူးလျှော့စျေး</span>
                        @endif

                        {{-- All images same size; object-fit ensures perfect alignment --}}
                        <img src="{{ asset($dress->image) }}"
                             class="img-fluid main-img"
                             alt="{{ $dress->name }}"
                             loading="lazy">

                        <div class="image-overlay">
                            <a href="{{ route('front.dress_detail', $dress->id) }}" class="btn-view">
                                <span>အသေးစိတ်ကြည့်မည်</span>
                            </a>
                        </div>
                    </div>

                    <div class="product-info pt-4 px-2 text-center">
                        <small class="category-label text-uppercase text-muted" style="letter-spacing: 2px; font-size: 0.7rem;">
                            {{ $dress->category->name }}
                        </small>

                        <a href="{{ route('front.dress_detail', $dress->id) }}" class="text-decoration-none">
                            <h6 class="product-title mt-1 mb-2">{{ $dress->name }}</h6>
                        </a>

                        <div class="price-box">
                            @if($dress->discount > 0)
                                <span class="new-price fw-bold text-dark">{{ number_format($dress->rental_price - $dress->discount) }} MMK</span>
                                <span class="old-price text-decoration-line-through text-muted ms-2 small">{{ number_format($dress->rental_price) }}</span>
                            @else
                                <span class="new-price fw-bold text-dark">{{ number_format($dress->rental_price) }} MMK</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="py-5 border-0 rounded-4 bg-light shadow-sm">
                    <i class="bi bi-stars display-4 text-muted"></i>
                    <p class="text-muted mt-3">ကျွန်ုပ်တို့၏ {{ $category->name ?? 'သစ်လွင်သော' }} ဒီဇိုင်းသစ်များ မကြာမီ ရောက်ရှိပါတော့မည်။</p>
                    <a href="{{ route('home') }}" class="btn btn-dark btn-sm px-4 rounded-0">ပင်မစာမျက်နှာသို့</a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* Branding & Typography */
    body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; background-color: #fff; }
    .tracking-luxury { letter-spacing: 5px; font-size: 0.75rem; color: #888 !important; }

    .product-title {
        font-family: 'Playfair Display', serif;
        color: #1a1a1a;
        font-weight: 600;
        font-size: 1.1rem;
        transition: 0.3s;
    }
    .product-title:hover { color: #b0935a; }

    /* Image Container - Strictly Sized for Uniformity */
    .image-box {
        background-color: #fcfcfc;
        border-radius: 0; /* Luxury look usually uses sharp edges */
    }

    .main-img {
        width: 100%;
        height: 420px; /* Fixed height to keep grid perfectly aligned */
        object-fit: cover;
        transition: transform 1.5s cubic-bezier(0.15, 0, 0.15, 1);
    }

    /* Luxury Hover Effects */
    .image-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(255, 255, 255, 0.15); /* Soft light tint */
        backdrop-filter: blur(2px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: 0.5s;
    }

    .product-card:hover .image-overlay { opacity: 1; }
    .product-card:hover .main-img { transform: scale(1.1); }

    /* Buttons & Badges */
    .btn-view {
        background: #1a1a1a;
        color: #fff;
        padding: 12px 28px;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 2px;
        transition: 0.4s;
        border: none;
        text-transform: uppercase;
    }

    .btn-view:hover {
        background: #fff;
        color: #1a1a1a;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .badge-sale {
        position: absolute;
        top: 15px; left: 15px;
        background: #b0935a; /* Gold Accent */
        color: #fff;
        padding: 4px 12px;
        font-size: 0.7rem;
        font-weight: 500;
        z-index: 5;
        letter-spacing: 1px;
    }

    .divider {
        height: 1px; width: 40px;
        background-color: #b0935a;
    }

    .price-box { font-size: 1rem; }
    .new-price { color: #1a1a1a; }
</style>
@endsection
