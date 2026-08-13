<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Lynn Wedding Shop | ထာဝရအမှတ်တရ မင်္ဂလာပွဲ</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --nude-blush: #e8d1ca;
            --warm-bg: #fcfaf9;
            --gold-muted: #b0935a;
            --dark-text: #2d2d2d;
            --accent-gradient: linear-gradient(135deg, #e8d1ca 0%, #f4dada 50%, #e0eafc 100%);
        }

        body {
            background: radial-gradient(circle at center, #ffffff 0%, var(--warm-bg) 100%);
            background-attachment: fixed;
            font-family: 'Pyidaungsu', 'Poppins', sans-serif; /* မြန်မာစာအတွက် Font ထည့်သွင်းထားသည် */
            color: var(--dark-text);
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('https://www.transparenttextures.com/patterns/linen.png');
            opacity: 0.15;
            pointer-events: none;
            z-index: -1;
        }

        /* --- Header & Navigation --- */
        header {
            border-bottom: 1px solid rgba(232, 209, 202, 0.3);
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.9rem;
            letter-spacing: 1px;
            color: var(--dark-text) !important;
            transition: 0.3s;
        }

        .nav-link:hover { color: var(--gold-muted) !important; }

        /* --- Dropdown Aesthetics --- */
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #fff;
            min-width: 240px;
            box-shadow: 0px 20px 40px rgba(232, 209, 202, 0.25);
            z-index: 1050;
            border-radius: 15px;
            padding: 15px 0;
            border: 1px solid rgba(232, 209, 202, 0.2);
        }

        .dropdown-content a {
            color: #666;
            padding: 10px 25px;
            text-decoration: none;
            display: block;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .custom-dropdown:hover .dropdown-content {
            display: block;
            animation: organicFade 0.4s ease forwards;
        }

        @keyframes organicFade {
            from { opacity: 0; transform: translateY(15px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        footer {
            background: #fff;
            border-top: 1px solid rgba(232, 209, 202, 0.3);
            padding: 80px 0 30px;
        }

        .footer-heading {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 25px;
        }

        .footer-link {
            color: #777;
            text-decoration: none;
            display: block;
            margin-bottom: 12px;
            font-size: 0.95rem;
            transition: 0.3s;
        }
    </style>
</head>
<body>

<header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light container py-2">
        <a class="navbar-brand" href="{{ route('home') }}">
<img src="{{ asset('uploads/4 (1).png') }}" alt="Lynn Logo" style="height: 55px;">        </a>

        <div class="ms-lg-4 flex-grow-1 d-none d-lg-block" style="max-width: 400px;">
            <form action="{{ route('front.dress') }}" method="GET" class="position-relative">
                <input type="text" name="search"
                       class="form-control rounded-pill border-0 bg-light px-4 shadow-none"
                       placeholder="ရှာဖွေရန် (ဥပမာ-size ၊ color ...)"
                       style="font-size: 0.85rem; height: 42px;"
                       value="{{ request('search') }}">
                <button type="submit" class="btn position-absolute top-50 end-0 translate-middle-y border-0 me-2">
                    <i class="bi bi-search text-muted"></i>
                </button>
            </form>
        </div>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="bi bi-list fs-1"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-lg-2 align-items-center">
                <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">ပင်မစာမျက်နှာ</a></li>
                <li class="nav-item"><a href="{{ route('front.about') }}" class="nav-link">ကျွန်ုပ်တို့အကြောင်း</a></li>

                <li class="nav-item custom-dropdown">
                    <a href="#" class="nav-link">ဝန်ဆောင်မှုများ <i class="bi bi-chevron-down ms-1" style="font-size: 0.7rem;"></i></a>
                    <div class="dropdown-content">
                        @php $categories = \App\Models\Category::all(); @endphp
                        @foreach($categories as $category)
                            <a href="{{ route('front.category', $category->id) }}">{{ $category->name }}</a>
                        @endforeach
                    </div>
                </li>

                <li class="nav-item"><a href="{{ route('front.dress') }}" class="nav-link">ဝတ်စုံများ</a></li>
                <li class="nav-item"><a href="{{ route('front.package') }}" class="nav-link">Packages</a></li>

                <li class="nav-item custom-dropdown">
                    <a href="#" class="nav-link"><i class="bi bi-person-circle me-1"></i> အကောင့်</a>
                    <div class="dropdown-content">
                        @auth
                            <a href="">ကျွန်ုပ်၏ ပရိုဖိုင်</a>
                            <hr class="mx-3 my-2 opacity-10">
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger">ထွက်ရန်</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        @else
                            <a href="{{ route('login') }}">ဝင်ရန် (Login)</a>
                            <a href="{{ route('register') }}">အကောင့်ဖွင့်ရန်</a>
                        @endauth
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>

<main style="min-height: 75vh;">
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <img src="{{ asset('uploads/4 (1).png') }}" alt="Lynn Logo" style="height: 70px; margin-bottom: 20px;">
                <p class="text-muted small pe-lg-5">၂၀၂၄ ခုနှစ်မှစ၍ သင်တို့၏ အမှတ်တရ မင်္ဂလာပွဲများကို ခေတ်မီဆန်းသစ်သော ဝတ်စုံဒီဇိုင်းများဖြင့် ဝန်ဆောင်မှုပေးနေပါသည်။</p>
                <div class="mt-4">
                    <a href="#" class="social-circle text-decoration-none me-2"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-circle text-decoration-none me-2"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-circle text-decoration-none"><i class="bi bi-messenger"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5 class="footer-heading">ဝန်ဆောင်မှုများ</h5>
                <a href="#" class="footer-link">မင်္ဂလာဝတ်စုံများ</a>
                <a href="#" class="footer-link">မင်္ဂလာပက်ကေ့ချ်များ</a>
                <a href="#" class="footer-link">ဒီဇိုင်းသစ်များ</a>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5 class="footer-heading">အကူအညီ</h5>
                <a href="#" class="footer-link">ဆက်သွယ်ရန်</a>
                <a href="#" class="footer-link">ဘိုကင်တင်နည်းလမ်း</a>
                <a href="#" class="footer-link">စည်းကမ်းချက်များ</a>
            </div>
            <div class="col-lg-4 col-md-4">
                <h5 class="footer-heading">သတင်းလွှာ</h5>
                <p class="text-muted small">မင်္ဂလာပွဲအတွက် အကြံပြုချက်များကို အခမဲ့ရယူရန် Email စာရင်းသွင်းထားပါ။</p>
                <div class="input-group mb-3">
                    <input type="text" class="form-control border-0 bg-light py-2 shadow-none" placeholder="အီးမေးလ်လိပ်စာ">
                    <button class="btn btn-dark px-4" type="button">စာရင်းသွင်းရန်</button>
                </div>
            </div>
        </div>
        <hr class="mt-5 mb-4 opacity-10">
        <div class="text-center text-muted small">
            &copy; {{ date('Y') }} Lynn Wedding Couture. All rights reserved.
        </div>
    </div>
</footer>

<script src="{{ asset('front-assets/js/jquery.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('script')

</body>
</html>
