@extends('layouts.front')

@section('content')
<section class="hero-section text-center">
  <div class="container">
    <h2 class="display-3 fw-bold mb-3">ကျွန်ုပ်တို့၏ ရည်မှန်းချက်</h2>
    <p class="lead mx-auto text-secondary" style="max-width: 750px;">
      သင်၏ မင်္ဂလာနေ့ရက်လေးတွင် အလှပဆုံးသော အမှတ်တရများ ဖန်တီးပေးနိုင်ရန် ခေတ်မီဆန်းသစ်သည့် ဝတ်စုံဒီဇိုင်းများဖြင့် အကောင်းဆုံး ဝန်ဆောင်မှုပေးနေပါသည်။
    </p>
  </div>
</section>

<section class="py-5 bg-white">
  <div class="container mt-5 text-center">
    <h3 class="display-6 fw-bold">ကျွန်ုပ်တို့၏ ကျွမ်းကျင်ဖန်တီးရှင်များ</h3>
    <div class="mx-auto mb-4" style="width: 60px; height: 3px; background-color: #d4af37;"></div>
  </div>

  <div class="team-marquee-container">
    <div class="team-marquee-content">
      {{-- Infinite loop for faculty members --}}
      @foreach(array_merge($faculty, $faculty) as $member)
      <div class="member-card">
        <div class="member-img-circle">
          <img src="{{ asset('uploads/' . $member['img']) }}" alt="{{ $member['name'] }}">
        </div>
        <div class="member-info">
          <h5 class="name">{{ $member['name'] }}</h5>
          <span class="role">
            @if($member['role'] == 'Lead Designer') အဓိကဒီဇိုင်နာ
            @elseif($member['role'] == 'Stylist') ဝတ်စုံပညာရှင်
            @elseif($member['role'] == 'Consultant') အကြံပေးပညာရှင်
            @else {{ $member['role'] }} @endif
          </span>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<style>
  :root {
    --primary-color: #2c2c2c;
    --accent-color: #d4af37;  /* Gold Theme */
    --bg-light: #fffaf5;     /* Warm White */
  }

  body {
    font-family: 'Inter', 'Pyidaungsu', sans-serif;
    color: var(--primary-color);
    background-color: var(--bg-light);
    overflow-x: hidden;
  }

  h2, h3, .name {
    font-family: 'Playfair Display', 'Pyidaungsu', serif;
    letter-spacing: 0.5px;
  }

  /* --- Hero Section --- */
  .hero-section {
    background: linear-gradient(to bottom, #fff5ec, #ffffff);
    padding: 100px 0;
  }

  /* --- Marquee Logic --- */
  .team-marquee-container {
    width: 100%;
    overflow: hidden;
    padding: 60px 0;
    position: relative;
  }

  .team-marquee-content {
    display: flex;
    width: max-content;
    gap: 50px;
    animation: scroll-left 40s linear infinite;
  }

  .member-card {
    width: 220px;
    flex-shrink: 0;
    text-align: center;
  }

  .member-img-circle {
    width: 160px;
    height: 160px;
    margin: 0 auto 20px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #ffffff;
    box-shadow: 0 15px 30px rgba(212, 175, 55, 0.15);
    transition: transform 0.3s ease;

    /* Apply Shake Animation */
    animation: gentle-shake 0.5s ease-in-out infinite;
  }

  .member-img-circle img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  /* --- Hover Effects --- */
  .member-card:hover .member-img-circle {
    transform: scale(1.08);
    border-color: var(--accent-color);
  }

  /* Stop animation on hover */
  .team-marquee-container:hover .team-marquee-content,
  .team-marquee-container:hover .member-img-circle {
    animation-play-state: paused;
  }

  @keyframes scroll-left {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }

  /* --- Optimized Shake Animation (0.5s) --- */
  @keyframes gentle-shake {
    0%, 100% { transform: rotate(0deg) translateY(0); }
    25% { transform: rotate(0.5deg) translateY(-1px); }
    75% { transform: rotate(-0.5deg) translateY(1px); }
  }

  /* Delay variations for natural look */
  .member-card:nth-child(2n) .member-img-circle { animation-delay: 0.1s; }
  .member-card:nth-child(3n) .member-img-circle { animation-delay: 0.2s; }

  .name {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 4px;
    color: #333;
  }

  .role {
    font-size: 0.8rem;
    color: var(--accent-color);
    text-transform: uppercase;
    letter-spacing: 1.2px;
    font-weight: 600;
  }
</style>
@endsection
