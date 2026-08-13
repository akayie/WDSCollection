@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<section class="dress-detail-section py-5 bg-light-gray">
    <div class="container py-4">
        <div class="row g-0 shadow-lg bg-white rounded-4 overflow-hidden border-0 mb-5">

            <div class="col-md-6 d-flex flex-column justify-content-center p-4 p-lg-5 order-2 order-md-1">
                <div class="brand-header mb-4 d-flex align-items-center">
                    <div class="diamond-icon me-3"></div>
                    <div>
                        <h5 class="category-title mb-0 text-uppercase fw-bold text-primary">{{ $dress->category->name }}</h5>
                        <small class="text-muted tracking-luxury">အဆင့်မြင့် အထူးသီးသန့်စုစည်းမှု</small>
                    </div>
                </div>

                {{-- Available in Shop Badge --}}
                @if($isReturned && $dress->quantity > 0)
                    <div class="mb-3">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                            <i class="fas fa-check-circle me-1"></i> ဆိုင်တွင် အဆင်သင့်ရှိသည်
                        </span>
                    </div>
                @endif

                <h1 class="main-title display-5 mb-2">{{ $dress->name }}</h1>
                <h6 class="sub-title text-muted mb-4">လက်ရာမြောက် အနုပညာဖန်တီးမှု</h6>

                <div class="price-container mb-4">
                    @if($dress->discount > 0)
                        <div class="d-flex align-items-baseline">
                            <h2 class="text-dark fw-bold mb-0 me-3">
                                {{ number_format($dress->rental_price - $dress->discount) }} <small class="fs-6">ကျပ်</small>
                            </h2>
                            <span class="text-muted text-decoration-line-through small">{{ number_format($dress->rental_price) }} ကျပ်</span>
                        </div>
                    @else
                        <h2 class="fw-bold text-dark">{{ number_format($dress->rental_price) }} <small class="fs-6">ကျပ်</small></h2>
                    @endif
                    <small class="text-muted italic">* (၃) ရက်စာ ငှားရမ်းခနှုန်းထားဖြစ်သည်</small>
                </div>

                <div class="specs-ribbon mb-4 d-flex gap-2">
                    <div class="spec-badge">ဆိုဒ် - <strong>{{ $dress->size }}</strong></div>
                    <div class="spec-badge">အရောင် - <strong>{{ $dress->color ?? 'နို့နှစ်ရောင်' }}</strong></div>
                </div>

                <p class="description text-secondary mb-5">
                    {{ $dress->description ?? 'သင်၏ အမှတ်တရ အခိုက်အတန့်များတွင် အချိန်မရွေး ကျော့ရှင်းလှပနေစေရန် လက်ရာမြောက်စွာ ဖန်တီးထားသော ဒီဇိုင်းဖြစ်သည်။' }}
                </p>

                <div class="action-area mt-auto">
                    {{-- Status Badge --}}
                    <div class="mb-3">
                        @if($dress->quantity > 0 && $isReturned)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                <i class="fas fa-check-circle me-1"></i> ယခု ငှားရမ်းနိုင်သည်
                            </span>
                        @elseif($dress->quantity > 0 && !$isReturned)
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-pill">
                                <i class="fas fa-clock me-1"></i> {{ \Carbon\Carbon::parse($latestBooking->return_date)->format('d M Y') }} ထိ ငှားရမ်းထားပါသည်
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                                <i class="fas fa-times-circle me-1"></i> ခေတ္တပြတ်လပ်နေပါသည်
                            </span>
                        @endif
                    </div>

                    {{-- Buttons --}}
                    @if($dress->quantity > 0)
                        <a href="{{ route('front.booking', ['id' => $dress->id, 'type' => 'dress']) }}"
                           class="btn {{ $isReturned ? 'btn-luxury' : 'btn-outline-dark' }} w-100 py-3 text-uppercase fw-bold shadow-sm">
                            <i class="fas {{ $isReturned ? 'fa-calendar-check' : 'fa-clock' }} me-2"></i>
                            {{ $isReturned ? 'ရက်ချိန်းယူရန်' : 'ကြိုတင်စာရင်းပေးသွင်းရန်' }}
                        </a>
                    @else
                        <button class="btn btn-outline-danger w-100 py-3 fw-bold" disabled>
                            ငှားရမ်း၍မရသေးပါ
                        </button>
                    @endif
                </div>
            </div>

            <div class="col-md-6 p-3 bg-white order-1 order-md-2">
                <div class="gallery-wrapper position-relative">
                    <div class="main-img-container mb-3 overflow-hidden rounded-3 shadow-sm">
                        <img src="{{ asset($dress->image) }}" id="currentImage" class="img-fluid w-100 main-detail-img" alt="{{ $dress->name }}">
                        @if($dress->discount > 0)
                            <div class="luxury-badge">အထူးကမ်းလှမ်းချက်</div>
                        @endif
                    </div>

                    <div class="row g-2">
                        <div class="col-3">
                            <img src="{{ asset($dress->image) }}" class="thumb-img active-thumb" onclick="swapImage('{{ asset($dress->image) }}', this)">
                        </div>
                        @if($dress->detail_image1)
                        <div class="col-3">
                            <img src="{{ asset($dress->detail_image1) }}" class="thumb-img" onclick="swapImage('{{ asset($dress->detail_image1) }}', this)">
                        </div>
                        @endif
                        @if($dress->detail_image2)
                        <div class="col-3">
                            <img src="{{ asset($dress->detail_image2) }}" class="thumb-img" onclick="swapImage('{{ asset($dress->detail_image2) }}', this)">
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if($related_dresses->count() > 0)
        <div class="related-section mt-5">
            <h4 class="mb-4 fw-bold">အလားတူ ဝတ်စုံများ</h4>
            <div class="row">
                @foreach($related_dresses as $related)
                <div class="col-md-3 col-6 mb-4">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100">
                        <a href="{{ route('front.dress_detail', $related->id) }}">
                            <img src="{{ asset($related->image) }}" class="card-img-top" alt="{{ $related->name }}" style="height: 250px; object-fit: cover;">
                        </a>
                        <div class="card-body p-3">
                            <h6 class="mb-1 text-truncate">{{ $related->name }}</h6>
                            <p class="text-primary fw-bold mb-0 small">{{ number_format($related->rental_price) }} ကျပ်</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<style>
    /* Add Pyidaungsu or any clean Myanmar font to the fallback */
    body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; }
    :root { --bridal-dark: #2c2c2c; --primary-gold: #b08d57; }
    .bg-light-gray { background-color: #f4f4f4; }
    .main-title { font-family: 'Playfair Display', serif; color: var(--bridal-dark); font-weight: 700; }
    .category-title { font-size: 0.85rem; letter-spacing: 2px; }
    .tracking-luxury { letter-spacing: 1px; font-size: 0.75rem; }
    .sub-title { font-family: 'Poppins', sans-serif; letter-spacing: 2px; font-size: 0.8rem; color: #888 !important; }
    .description { line-height: 1.8; font-weight: 300; }
    .diamond-icon { width: 10px; height: 10px; background: var(--primary-gold); transform: rotate(45deg); }
    .spec-badge { padding: 8px 15px; border: 1px solid #eee; font-size: 0.85rem; border-radius: 4px; background: #fff; }
    .main-detail-img { height: 650px; width: 100%; object-fit: cover; transition: opacity 0.3s ease; }
    .thumb-img { height: 100px; width: 100%; object-fit: cover; cursor: pointer; border-radius: 8px; border: 2px solid transparent; opacity: 0.6; transition: 0.3s; }
    .thumb-img:hover { opacity: 1; }
    .active-thumb { border-color: var(--primary-gold) !important; opacity: 1; }
    .btn-luxury { background: var(--bridal-dark); color: white; border-radius: 5px; transition: 0.4s; }
    .btn-luxury:hover { background: #000; transform: translateY(-2px); color: #fff; }
    .luxury-badge { position: absolute; top: 20px; left: 20px; background: var(--primary-gold); color: white; padding: 4px 12px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; border-radius: 4px; }
</style>

<script>
    function swapImage(imgSrc, element) {
        const mainImg = document.getElementById('currentImage');
        mainImg.style.opacity = '0';
        setTimeout(() => {
            mainImg.src = imgSrc;
            mainImg.style.opacity = '1';
        }, 200);
        document.querySelectorAll('.thumb-img').forEach(img => img.classList.remove('active-thumb'));
        element.classList.add('active-thumb');
    }
</script>
@endsection
