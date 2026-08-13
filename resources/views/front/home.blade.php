<!DOCTYPE html>
<html lang="my">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dream Wedding - စိတ်ကူးယဉ်မင်္ဂလာပွဲ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400&display=swap" rel="stylesheet">

    <style>
        /* သင့်ရဲ့ မူလ CSS Styles များအားလုံး ဒီနေရာမှာ ရှိနေပါမယ် */
        :root {
            --bg-light: #f6efe9;
            --accent-rose: #b76e79;
            --accent-gold: #c5a059;
            --text-dark: #2d2d2d;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(183, 110, 121, 0.1);
        }

        body {
            font-family: 'Pyidaungsu', 'Poppins', sans-serif; /* မြန်မာစာအတွက် Pyidaungsu ထည့်သွင်းထားသည် */
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            line-height: 1.6;
        }

        /* --- အပေါ်က CSS တွေအတိုင်း ဆက်လက်အသုံးပြုနိုင်ပါတယ် --- */
        .hero-section {
            padding: 100px 0;
            background: radial-gradient(circle at center, #ffffff 0%, var(--bg-light) 100%);
            overflow: hidden;
        }

        .content-box {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 60px;
            border-radius: 60% 40% 50% 50% / 40% 60% 40% 60%;
            box-shadow: var(--shadow);
        }

        .subtitle {
            font-size: 13px;
            letter-spacing: 2px;
            color: var(--accent-gold);
            text-transform: uppercase;
            font-weight: 600;
        }

        .title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--text-dark);
            margin-top: 10px;
        }

        .script-text {
            font-family: 'Great Vibes', cursive;
            font-size: 56px;
            color: var(--accent-rose);
            display: block;
            margin-top: -5px;
        }

        .custom-img {
            width: 100%;
            height: 480px;
            object-fit: cover;
            border-radius: 200px 200px 20px 20px;
        }

        .image-wrapper {
            position: relative;
            padding: 15px;
            background: var(--white);
            box-shadow: var(--shadow);
            transition: 0.5s;
        }

        .left-img { transform: rotate(-2deg); }
        .right-img { transform: rotate(2deg); margin-top: 40px; }

        .btn-custom {
            background-color: var(--text-dark);
            color: var(--white) !important;
            border-radius: 50px;
            padding: 14px 35px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background-color: var(--accent-rose);
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center text-center text-md-start">

            <div class="col-md-4 text-center mb-4 mb-md-0">
                <div class="image-wrapper left-img">
                    <img src="{{ asset('uploads/3.webp') }}" class="img-fluid custom-img" alt="Wedding setup">
                </div>
            </div>

            <div class="col-md-4">
                <div class="content-box text-center">
                    <h6 class="subtitle">ပြီးပြည့်စုံသော မင်္ဂလာပွဲအတွက်</h6>
                    <h2 class="title">ဖန်တီးပေးဆပ်ခြင်း</h2>
                    <h1 class="script-text">The Bridal & Groom Collective</h1>

                    <p class="mt-3">
                        ခေတ်မီဆန်းသစ်သော အနောက်တိုင်းဝတ်စုံများနှင့် ရင်သပ်ရှုမောဖွယ် အခမ်းအနားပြင်ဆင်မှုများ။
                    </p>

                    <p>
                        သင်တို့၏ ထူးခြားလှပသော အချစ်ပုံပြင်ကို အနုပညာဆန်ဆန် မှတ်တမ်းတင်ပေးမည့် ဓာတ်ပုံဝန်ဆောင်မှု။
                    </p>

                    <a href="{{ route('front.dress') }}" class="btn btn-custom mt-3">စတင်လေ့လာရန်</a>
                </div>
            </div>

            <div class="col-md-4 text-center mt-4 mt-md-0">
                <div class="image-wrapper right-img">
                    <img src="{{ asset('uploads/2.jpg') }}" class="img-fluid custom-img" alt="Couple">
                </div>
            </div>

        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
