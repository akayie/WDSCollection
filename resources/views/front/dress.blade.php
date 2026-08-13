@extends('layouts.front')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<div class="luxury-collection-wrapper py-5">
    <div class="container">

        {{-- Search & Filter Section --}}
        <div class="search-filter-section mb-5 px-3">
            <form action="{{ url()->current() }}" method="GET" class="row g-3 justify-content-center align-items-center">
                <div class="col-md-3">
                    <input type="text" name="search" class="luxury-input" placeholder="အမည် သို့မဟုတ် အမျိုးအစား..." value="{{ request('search') }}">
                </div>

                <div class="col-md-2 col-6">
                    <select name="gender" class="luxury-input">
                        <option value="">ကျား/မ အားလုံး</option>
                        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>အမျိုးသား (ကျား)</option>
                        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>အမျိုးသမီး (မ)</option>
                    </select>
                </div>

                <div class="col-md-2 col-6">
                    <select name="size" class="luxury-input">
                        <option value="">ဆိုဒ်အားလုံး</option>
                        @foreach(['S', 'M', 'L', 'XL'] as $size)
                            <option value="{{ $size }}" {{ request('size') == $size ? 'selected' : '' }}>{{ $size }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="text" name="color" class="luxury-input" placeholder="အရောင်..." value="{{ request('color') }}">
                </div>

                <div class="col-md-2 text-center">
                    <button type="submit" class="btn-search-gold w-100">ရှာဖွေရန်</button>
                    @if(request()->anyFilled(['search', 'gender', 'size', 'color']))
                        <a href="{{ url()->current() }}" class="clear-link d-block mt-2">အားလုံးပြန်ဖျက်ရန်</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Section Header --}}
        <div class="header-box text-center mb-5">
            <span class="luxury-subtitle">၂၀၂၆ ခုနှစ်၏ ဝတ်စုံသစ်များ</span>
            <h2 class="luxury-title">{{ $category->name ?? 'အဆင့်မြင့် မင်္ဂလာဝတ်စုံများ' }}</h2>
            <div class="luxury-divider"></div>
            <p class="luxury-text">သင်၏ အဖိုးတန်ဆုံး အခိုက်အတန့်များတွင် ထာဝရလှပကျော့ရှင်းနေစေရန် အထူးရွေးချယ်ပေးထားပါသည်။</p>
        </div>

        {{-- Grid --}}
        <div class="row g-4 justify-content-center">
            @forelse($dresses as $dress)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="organic-card">
                    <div class="organic-thumb">
                        @if($dress->discount > 0)
                            <span class="sale-pill">{{ $dress->discount_percentage }}% အထူးလျှော့စျေး</span>
                        @endif

                        <img src="{{ asset($dress->image) }}" class="organic-img" alt="{{ $dress->name }}" loading="lazy">

                        <a href="{{ route('front.dress_detail', $dress->id) }}" class="organic-hover">
                            <span class="btn-discover">အသေးစိတ်ကြည့်ရန်</span>
                        </a>
                    </div>

                    <div class="organic-info text-center mt-3">
                        <span class="organic-cat">{{ $dress->category->name ?? 'မင်္ဂလာဝတ်စုံ' }}</span>
                        <h6 class="organic-name">{{ $dress->name }}</h6>
                        <div class="organic-price">
                            @if($dress->discount > 0)
                                <span class="price-now">{{ number_format($dress->final_price) }} ကျပ်</span>
                                <del class="price-was">{{ number_format($dress->rental_price) }}</del>
                            @else
                                <span class="price-now">{{ number_format($dress->rental_price) }} ကျပ်</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-search mb-3" style="font-size: 2.5rem; color: #e8d1ca;"></i>
                    <p class="text-muted fst-italic">သင်ရှာဖွေနေသော ဝတ်စုံအမျိုးအစား မတွေ့ရှိပါရှင်။</p>
                    <a href="{{ url()->current() }}" class="text-gold fw-bold">ဝတ်စုံအားလုံး ပြန်ကြည့်ရန်</a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
/* Layout & Typography */
body { font-family: 'Poppins', 'Pyidaungsu', sans-serif; }
.luxury-collection-wrapper { background-color: #fcfaf9; }
.luxury-subtitle { display: block; letter-spacing: 4px; font-size: 0.75rem; color: #b0935a; font-weight: 600; margin-bottom: 10px; }
.luxury-title { font-family: 'Playfair Display', serif; font-weight: 700; color: #2d2d2d; }
.luxury-divider { width: 50px; height: 2px; background: linear-gradient(to right, #e8d1ca, #b0935a); margin: 15px auto; }
.luxury-text { font-style: italic; color: #888; font-family: 'Playfair Display', serif; }

/* Filter Inputs */
.luxury-input {
    width: 100%; padding: 12px 18px; border: 1px solid #e8d1ca; border-radius: 25px;
    font-size: 0.85rem; color: #555; background: #fff; transition: 0.3s;
}
.luxury-input:focus { outline: none; border-color: #b0935a; box-shadow: 0 5px 15px rgba(176,147,90,0.1); }
.btn-search-gold { background: #b0935a; color: white; border: none; padding: 12px 20px; border-radius: 25px; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; transition: 0.3s; }
.btn-search-gold:hover { background: #2d2d2d; transform: translateY(-2px); }
.clear-link { font-size: 0.7rem; color: #b0935a; text-decoration: none; font-weight: 600; text-transform: uppercase; }

/* Organic Card (The "Blob" Effect) */
.organic-card { perspective: 1000px; }

.organic-thumb {
    position: relative;
    width: 100%;
    height: 400px; /* Uniform Height */
    overflow: hidden;
    /* The unique organic shape */
    border-radius: 60% 40% 70% 30% / 30% 30% 70% 70%;
    background: #fff;
    transition: all 0.7s cubic-bezier(0.25, 1, 0.5, 1);
    box-shadow: 0 15px 35px rgba(232, 209, 202, 0.3);
}

.organic-card:hover .organic-thumb {
    border-radius: 40% 60% 30% 70% / 60% 30% 70% 40%;
    transform: translateY(-10px);
    box-shadow: 0 25px 45px rgba(176, 147, 90, 0.2);
}

.organic-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 1.2s ease;
}
.organic-card:hover .organic-img { transform: scale(1.1); }

/* Hover Overlay */
.organic-hover {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(176, 147, 90, 0.2);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: 0.5s; text-decoration: none !important;
    backdrop-filter: blur(2px);
}
.organic-card:hover .organic-hover { opacity: 1; }

.btn-discover {
    background: white; color: #2d2d2d; padding: 12px 24px;
    border-radius: 50px; font-size: 0.7rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: 1px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

/* Info Styling */
.organic-cat { font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; color: #b0935a; font-weight: 600; }
.organic-name { font-family: 'Playfair Display', serif; font-weight: 700; margin: 8px 0; color: #333; font-size: 1.1rem; }
.price-now { font-weight: 600; color: #1a1a1a; font-size: 1rem; }
.price-was { font-size: 0.85rem; color: #bbb; margin-left: 8px; text-decoration: line-through; }

/* Sale Badge */
.sale-pill {
    position: absolute; top: 25px; left: 25px;
    background: #2d2d2d; color: white; padding: 5px 15px;
    font-size: 0.65rem; border-radius: 50px; z-index: 10;
    font-weight: 600; letter-spacing: 1px;
}
</style>
@endsection
