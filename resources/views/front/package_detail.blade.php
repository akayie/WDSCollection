@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<section class="sale-section py-5 bg-light-gray">
    <div class="container py-4">
        <div class="row g-0 shadow-lg bg-white rounded-4 overflow-hidden border-0">

            {{-- Left Side: Details --}}
            <div class="col-md-6 d-flex flex-column justify-content-center p-4 p-lg-5">
                <div class="brand-header mb-4 d-flex align-items-center">
                    <div class="diamond-icon me-3"></div>
                    <div>
                        <h5 class="category-title mb-0 text-uppercase fw-bold">အထူးသီးသန့် ပက်ကေ့ချ်</h5>
                        <small class="text-muted tracking-luxury">အဆင့်မြင့် ဝန်ဆောင်မှုများ</small>
                    </div>
                </div>

                <h1 class="main-title display-4 mb-2">{{ $package->name }}</h1>
                <h6 class="sub-title text-muted mb-4">ပြီးပြည့်စုံသော အခမ်းအနားဝန်ဆောင်မှု</h6>

                <div class="price-container mb-4">
                    @php
                        $originalPrice = $package->price;
                        $discountAmount = $package->discount ?? 0;
                        $displayPrice = max(0, $originalPrice - $discountAmount);
                    @endphp

                    @if($discountAmount > 0)
                        <div class="d-flex align-items-baseline">
                            <h2 class="text-dark fw-bold mb-0 me-3">
                                {{ number_format($displayPrice) }} <small class="fs-6">ကျပ်</small>
                            </h2>
                            <span class="text-muted text-decoration-line-through small">{{ number_format($originalPrice) }} ကျပ်</span>
                        </div>
                    @else
                        <h2 class="fw-bold text-dark">{{ number_format($originalPrice) }} <small class="fs-6">ကျပ်</small></h2>
                    @endif
                </div>

                <div class="specs-ribbon mb-4">
                    <span class="spec-badge">ရရှိနိုင်မှု - <strong>{{ max(0, $package->qty) }} ခုစာကျန်</strong></span>
                    <span class="spec-badge">အခြေအနေ - <strong>{{ ($package->status == 'available' && $package->qty > 0) ? 'ရရှိနိုင်သည်' : 'မရရှိနိုင်သေးပါ' }}</strong></span>
                </div>

                <p class="description text-secondary mb-5">
                    {{ $package->description ?? 'လူကြီးမင်းတို့၏ အထူးအခမ်းအနားများအတွက် အစစအရာရာ စိတ်တိုင်းကျစေရန် အဆင့်မြင့် ဝန်ဆောင်မှုများကို တစ်နေရာတည်းတွင် ပြီးပြည့်စုံစွာ စုစည်းပေးထားပါသည်။' }}
                </p>

                <div class="action-area">
                    @if($package->qty > 0 && $package->status == 'available')
                        <a href="{{ route('front.booking', ['id' => $package->id, 'type' => 'package']) }}"
                           class="btn btn-luxury w-100 py-3 text-uppercase fw-bold shadow-sm">
                            <i class="fas fa-calendar-check me-2"></i> ယခုပဲ ဘိုကင်တင်မည်
                        </a>
                    @else
                        <button class="btn btn-outline-danger w-100 py-3 fw-bold" disabled>
                            <i class="fas fa-times-circle me-2"></i> ဘိုကင်ပြည့်သွားပါပြီ (သို့) ခေတ္တရပ်နားထားပါသည်
                        </button>
                    @endif
                </div>
            </div>

            {{-- Right Side: Gallery --}}
            <div class="col-md-6 p-3 bg-white">
                <div class="gallery-wrapper position-relative">
                    <div class="main-img-container mb-3 overflow-hidden rounded-3">
                        @php
                            $imagePath = $package->image1;
                            if ($imagePath && !str_starts_with($imagePath, 'uploads/')) {
                                $imagePath = 'uploads/packages/' . $imagePath;
                            }
                        @endphp

                        <img src="{{ asset($imagePath) }}"
                             id="currentImage"
                             class="img-fluid w-100 main-detail-img"
                             alt="{{ $package->name }}"
                             onerror="this.src='https://via.placeholder.com/800x600?text=Image+Missing'">

                        @if($discountAmount > 0)
                            @php $percent = $originalPrice > 0 ? round(($discountAmount / $originalPrice) * 100) : 0; @endphp
                            @if($percent > 0)
                                <div class="luxury-badge">{{ $percent }}% လျှော့စျေး</div>
                            @endif
                        @endif
                    </div>

                    <div class="row g-2">
                        @for($i = 1; $i <= 5; $i++)
                            @php
                                $imgField = 'image' . $i;
                                $thumbPath = $package->$imgField;
                            @endphp

                            @if($thumbPath)
                                @php
                                    if (!str_starts_with($thumbPath, 'uploads/')) {
                                        $thumbPath = 'uploads/packages/' . $thumbPath;
                                    }
                                @endphp
                                <div class="col-2">
                                    <img src="{{ asset($thumbPath) }}"
                                         class="thumb-img {{ $i == 1 ? 'active-thumb' : '' }}"
                                         onclick="swapImage('{{ asset($thumbPath) }}', this)"
                                         onerror="this.style.display='none'">
                                </div>
                            @endif
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Dresses Section --}}
<section class="related-section py-5 bg-white">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="fw-bold mb-0" style="font-family: 'Playfair Display', serif;">အလားတူ ဝတ်စုံများ</h3>
            <div class="title-divider flex-grow-1 ms-3 d-none d-md-block" style="height: 1px; background: #eee;"></div>
        </div>

        <div class="row g-4">
            @forelse($related_packages as $related)
                <div class="col-6 col-md-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden related-card">
                        <div class="position-relative overflow-hidden">
                            @php
                                $relImg = $related->image1;
                                if ($relImg && !str_starts_with($relImg, 'uploads/')) {
                                    $relImg = 'uploads/packages/' . $relImg;
                                }
                            @endphp
                            <a href="{{ route('front.package_detail', $related->id) }}">
                                <img src="{{ asset($relImg) }}" class="card-img-top" alt="{{ $related->name }}"
                                     style="height: 250px; object-fit: cover; transition: 0.5s;">
                            </a>
                        </div>
                        <div class="card-body p-3 text-center">
                            <h6 class="card-title text-truncate fw-bold mb-1">{{ $related->name }}</h6>
                            <p class="text-muted small mb-0">{{ number_format($related->price - ($related->discount ?? 0)) }} ကျပ်</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <p class="text-muted">အလားတူ ဝတ်စုံများ မရှိသေးပါ။</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<style>
    body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; }
    :root {
        --bridal-dark: #2c2c2c;
        --bridal-gold: #b0935a;
    }

    .bg-light-gray { background-color: #f9f9f9; }

    /* Typography */
    .main-title { font-family: 'Playfair Display', serif; color: var(--bridal-dark); font-weight: 700; }
    .category-title { font-size: 0.9rem; letter-spacing: 1px; }
    .tracking-luxury { letter-spacing: 1px; font-size: 0.75rem; }
    .sub-title { font-family: 'Poppins', sans-serif; letter-spacing: 2px; font-size: 0.8rem; }
    .description { font-family: 'Poppins', sans-serif; line-height: 1.8; font-weight: 300; text-align: justify; }

    /* Icons & Badges */
    .diamond-icon { width: 12px; height: 12px; background: var(--bridal-dark); transform: rotate(45deg); }
    .spec-badge {
        padding: 8px 16px; border: 1px solid #eee; margin-right: 8px;
        font-size: 0.8rem; color: #555; display: inline-block; margin-bottom: 5px;
    }

    /* Images */
    .main-detail-img { height: 500px; width: 100%; object-fit: cover; transition: all 0.5s ease; border-radius: 8px; }
    .thumb-img {
        height: 70px; width: 100%; object-fit: cover; cursor: pointer;
        border-radius: 4px; border: 2px solid transparent; transition: 0.3s; opacity: 0.6;
    }
    .thumb-img:hover { opacity: 1; }
    .active-thumb { border-color: var(--bridal-dark) !important; opacity: 1; }

    /* Related Card Hover */
    .related-card { transition: 0.3s ease; }
    .related-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .related-card:hover img { transform: scale(1.1); }

    /* Buttons & Badges */
    .btn-luxury {
        background: var(--bridal-dark); color: white; border-radius: 0;
        transition: all 0.4s; letter-spacing: 1px;
    }
    .btn-luxury:hover { background: #000; color: #fff; transform: translateY(-2px); }

    .luxury-badge {
        position: absolute; top: 15px; right: 15px; background: #d9534f;
        color: white; padding: 5px 15px; font-weight: bold; font-size: 0.85rem;
        border-radius: 2px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
</style>

<script>
    function swapImage(imgSrc, element) {
        const mainImg = document.getElementById('currentImage');
        mainImg.style.opacity = '0.5';

        setTimeout(() => {
            mainImg.src = imgSrc;
            mainImg.style.opacity = '1';
        }, 150);

        document.querySelectorAll('.thumb-img').forEach(img => img.classList.remove('active-thumb'));
        element.classList.add('active-thumb');
    }
</script>
@endsection
