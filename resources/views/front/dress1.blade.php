@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<div class="container py-5 mt-4">
    {{-- Header Section --}}
    <div class="header-box text-center mb-5 pb-3">
        <span class="text-uppercase tracking-luxury text-muted mb-2 d-block">၂၀၂၆ ခုနှစ်၏ အထူးသီးသန့် ဒီဇိုင်းများ</span>

        <h2 class="section-title display-5 fw-bold mb-3">
            {{ $dresses->first()->category->name ?? 'အဆင့်မြင့် မင်္ဂလာဝတ်စုံများ' }}
        </h2>

        <div class="divider mx-auto mb-3"></div>

        <p class="text-muted fst-italic">
            သင်၏ အဖိုးတန်ဆုံး အခိုက်အတန့်များတွင် ထာဝရလှပကျော့ရှင်းနေစေရန် အနုပညာဆန်စွာ ဖန်တီးထားသော ဒီဇိုင်းများ။
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse($dresses as $dress)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="product-card">
                    <div class="image-box position-relative overflow-hidden shadow-sm">

                        {{-- Discount Badge --}}
                        @if($dress->discount > 0)
                            @php $percent = round(($dress->discount / $dress->rental_price) * 100); @endphp
                            <span class="badge-sale">
                                {{ $percent }}% အထူးလျှော့စျေး
                            </span>
                        @endif

                        <img src="{{ asset($dress->image) }}" class="img-fluid main-img" alt="{{ $dress->name }}" loading="lazy">

                        {{-- Hover Action --}}
                        <div class="image-overlay">
                            <a href="{{ route('front.dress_detail', $dress->id) }}" class="btn-view">
                                <span>အသေးစိတ်ကြည့်မည်</span>
                            </a>
                        </div>
                    </div>

                    <div class="product-info pt-4 px-2 text-center">
                        <small class="category-label text-uppercase text-muted" style="letter-spacing: 2px; font-size: 0.7rem;">
                            {{ $dress->category->name ?? 'မင်္ဂလာဝတ်စုံ' }}
                        </small>

                        <a href="{{ route('front.dress_detail', $dress->id) }}" class="text-decoration-none">
                            <h6 class="product-title mt-1 mb-2">{{ $dress->name }}</h6>
                        </a>

                        <div class="price-box">
                            @if($dress->discount > 0)
                                <span class="new-price fw-bold text-dark">{{ number_format($dress->rental_price - $dress->discount) }} ကျပ်</span>
                                <span class="old-price text-decoration-line-through text-muted ms-2 small">{{ number_format($dress->rental_price) }}</span>
                            @else
                                <span class="new-price fw-bold text-dark">{{ number_format($dress->rental_price) }} ကျပ်</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="py-5 bg-light rounded-4">
                    <i class="bi bi- bag-x text-muted fs-2"></i>
                    <p class="text-muted mt-3">လောလောဆယ်တွင် ဤကဏ္ဍအတွက် ဝတ်စုံသစ်များ မရှိသေးပါရှင်။</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; }

    /* Header Styles */
    .tracking-luxury { letter-spacing: 3px; font-size: 0.8rem; color: #b0935a !important; }
    .divider { width: 50px; height: 2px; background: #b0935a; }

    /* Product Card & Image Size Fix */
    .product-card { transition: all 0.4s ease; }

    .image-box {
        border-radius: 4px;
        background: #f8f8f8;
    }

    .main-img {
        width: 100%;
        height: 450px; /* Forces all images to this height */
        object-fit: cover; /* Crops image to fill the box without stretching */
        object-position: center;
        transition: transform 1.2s cubic-bezier(0.15, 0, 0.15, 1);
    }

    /* Hover Effects */
    .image-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(45, 45, 45, 0.2);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: 0.5s;
    }

    .product-card:hover .image-overlay { opacity: 1; }
    .product-card:hover .main-img { transform: scale(1.08); }

    /* Typography */
    .product-title {
        font-family: 'Playfair Display', serif;
        color: #1a1a1a;
        font-weight: 600;
        font-size: 1.1rem;
        transition: 0.3s;
    }
    .product-title:hover { color: #b0935a; }

    /* Badges & Buttons */
    .badge-sale {
        position: absolute;
        top: 15px; left: 15px;
        background: #2d2d2d; color: #fff;
        padding: 5px 15px; font-size: 0.7rem;
        z-index: 5; border-radius: 50px;
        font-weight: 500;
    }

    .btn-view {
        background: #fff;
        color: #1a1a1a;
        padding: 12px 25px;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 1px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: 0.3s;
        text-transform: uppercase;
    }

    .btn-view:hover {
        background: #1a1a1a;
        color: #fff;
        transform: translateY(-2px);
    }
</style>
@endsection
