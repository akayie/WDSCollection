@extends('layouts.front')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-uppercase">မင်္ဂလာဝတ်စုံများ ငှားရမ်းရန်</h2>
        <p class="text-muted">သင်နှစ်သက်ရာ ဝတ်စုံကို ရွေးချယ်ပြီး ငှားရမ်းမှုဆိုင်ရာ အချက်အလက်များကို ဖြည့်စွက်ပေးပါ။</p>
    </div>

    <form action="{{ route('front.booking.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 1. Customer Information --}}
        <div class="card border-0 shadow-sm mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary"><i class="fas fa-user-edit me-2"></i>ဝယ်ယူသူ အချက်အလက်</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">အမည် (Full Name)</label>
                        <input type="text" name="customer_name" class="form-control" required placeholder="အမည် အပြည့်အစုံ ရေးပေးပါ">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">ဖုန်းနံပါတ် (Phone)</label>
                        <input type="text" name="customer_phone" class="form-control" required placeholder="၀၉xxxxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">အီးမေးလ် (Email)</label>
                        <input type="text" name="customer_email" class="form-control" required placeholder="အီးမေးလ် ထည့်သွင်းပေးပါ">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-primary">စုစုပေါင်း ကျသင့်ငွေ (Total Amount)</label>
                        <input type="text" id="display_price" class="form-control fw-bold border-primary bg-light" readonly value="0 MMK">
                        <input type="hidden" name="total_amount" id="hidden_price" value="0">
                    </div>

                    {{-- Payment Instruction Note --}}
                    <div class="col-12">
                        <div class="alert alert-info border-0 shadow-sm">
                            <h6 class="fw-bold"><i class="fas fa-university me-2"></i>ငွေပေးချေရန် နည်းလမ်းများ</h6>
                            <p class="small mb-1">အောက်ပါ ဖုန်းနံပါတ်များသို့ (Pre-paid) ငွေလွှဲပေးပြီးနောက် Screenshot ပေးပို့ပေးပါရန်။</p>
                            <div class="row">
                                <div class="col-sm-6"><strong>KPay / Wave:</strong> 09 123 456 789 (Aye Aye)</div>
                                <div class="col-sm-6"><strong>CB Pay:</strong> 09 987 654 321 (Aye Aye)</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">ငွေလွှဲပြေစာ (Payment Receipt)</label>
                        <input type="file" name="payment_receipt" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">ငှားရမ်းမည့်ရက် (Booking Date)</label>
                        <input type="date" name="booking_date" id="booking_date" class="form-control" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">ပြန်အပ်မည့်ရက် (Return Date)</label>
                        <input type="date" name="return_date" id="return_date" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Packages Section --}}
        <h5 class="text-uppercase border-bottom pb-2 mb-4 text-primary">မင်္ဂလာ Package များ</h5>
        <div class="row">
            @foreach($packages as $package)
                @php
                    $isRequestedPackage = (request('type') == 'package' && request('id') == $package->id);
                    $showAllPackages = (request('type') == 'dress');
                    $noRequest = !request('type');
                @endphp

                @if($isRequestedPackage || $showAllPackages || $noRequest)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center selection-card {{ $package->qty == 0 ? 'opacity-50' : '' }}" id="card-package-{{ $package->id }}">
                        <img src="{{ asset($package->image1) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $package->name }}</h6>
                            <p class="text-danger fw-bold mb-3">{{ number_format($package->price - $package->discount) }} MMK</p>

                            @if($package->qty > 0)
                                <div class="btn-group w-100">
                                    <button type="button" class="btn btn-outline-success btn-sm select-btn"
                                            data-id="{{ $package->id }}" data-type="package"
                                            data-price="{{ $package->price - $package->discount }}">ရွေးချယ်မည်</button>
                                    <button type="button" class="btn btn-outline-danger btn-sm cancel-btn d-none" data-id="{{ $package->id }}">ပယ်ဖျက်ရန်</button>
                                </div>
                            @else
                                <span class="badge bg-secondary">လက်ကျန်မရှိတော့ပါ</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        {{-- 3. Dresses Section --}}
        <h5 class="text-uppercase border-bottom pb-2 mt-5 mb-4 text-info">မင်္ဂလာ ဝတ်စုံများ</h5>
        <div class="row">
            @foreach($dresses as $dress)
                @php
                    $isRequestedDress = (request('type') == 'dress' && request('id') == $dress->id);
                    $showAllDresses = (request('type') == 'package');
                    $noRequest = !request('type');
                @endphp

                @if($isRequestedDress || $showAllDresses || $noRequest)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 text-center selection-card {{ $dress->quantity == 0 ? 'opacity-50' : '' }}" id="card-dress-{{ $dress->id }}">
                        <img src="{{ asset($dress->image) }}" class="card-img-top" style="height: 220px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $dress->name }}</h6>
                            <p class="text-danger fw-bold mb-1">{{ number_format($dress->rental_price - $dress->discount) }} MMK</p>
                            <span class="badge bg-light text-dark mb-3">အရွယ်အစား: {{ $dress->size }}</span>

                            @if($dress->quantity > 0)
                                <div class="btn-group w-100">
                                    <button type="button" class="btn btn-outline-info btn-sm select-btn"
                                            data-id="{{ $dress->id }}" data-type="dress"
                                            data-price="{{ $dress->rental_price - $dress->discount }}">ရွေးချယ်မည်</button>
                                    <button type="button" class="btn btn-outline-danger btn-sm cancel-btn d-none" data-id="{{ $dress->id }}">ပယ်ဖျက်ရန်</button>
                                </div>
                            @else
                                <span class="badge bg-secondary">လက်ကျန်မရှိတော့ပါ</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

        {{-- 4. Agreement Section --}}
        <div class="card border-0 shadow-sm mt-5 bg-light">
            <div class="card-body">
                <h6 class="fw-bold text-danger"><i class="fas fa-exclamation-triangle me-2"></i>ငှားရမ်းမှုဆိုင်ရာ စည်းကမ်းချက်များ</h6>
                <p class="small text-muted mb-3">ဝတ်စုံများ ထိခိုက်ပျက်စီးခြင်း၊ ရက်လွန်ခြင်းများနှင့် ပတ်သက်သော စည်းမျဉ်းများကို ဖတ်ရှုပေးပါ။</p>

                <div class="form-check">
                    <input class="form-check-input border-primary" type="checkbox" id="agreeTerms" required>
                    <label class="form-check-label fw-bold" for="agreeTerms">
                        ငှားရမ်းမှုဆိုင်ရာ <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#termsModal">စည်းကမ်းချက်များကို</a> သဘောတူပါသည်။
                    </label>
                    <div class="form-text text-danger">ဝတ်စုံ ပျောက်ဆုံးခြင်း (သို့မဟုတ်) ထိခိုက်ပျက်စီးခြင်းများအတွက် တာဝန်ယူပါမည်။</div>
                </div>
            </div>
        </div>

        <input type="hidden" name="item_id" id="hidden_item_id">
        <input type="hidden" name="item_type" id="hidden_item_type">

        <div class="mt-4 text-center p-4">
            <button type="submit" class="btn btn-primary btn-lg px-5 py-3 border-0 rounded-pill shadow" id="submitBtn" disabled>
                <i class="fas fa-calendar-check me-2"></i>ဘိုကင်တင်ခြင်းကို အတည်ပြုမည်
            </button>
        </div>
    </form>
</div>

{{-- Agreement Modal --}}
<div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">ငှားရမ်းမှုဆိုင်ရာ စည်းမျဉ်းများ</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ol>
                    <li><strong>ထိခိုက်ပျက်စီးခြင်း:</strong> အစွန်းအထင်း (သို့မဟုတ်) အနည်းငယ် စုတ်ပြဲခြင်းများအတွက် လျော်ကြေးပေးဆောင်ရပါမည်။ ကြီးကြီးမားမား ပျက်စီးပါက ဝတ်စုံတန်ဖိုးအတိုင်း ပေးလျော်ရပါမည်။</li>
                    <li><strong>ရက်လွန်ကြေး:</strong> သတ်မှတ်ရက်ထက် နောက်ကျပါက တစ်ရက်လျှင် ငှားရမ်းခ၏ ၁၀% ပေးဆောင်ရပါမည်။</li>
                    <li><strong>ငှားရမ်းကာလ:</strong> ပုံမှန်အားဖြင့် (၃) ရက် သတ်မှတ်ထားပါသည်။ ရက်တိုးလိုပါက ကြိုတင်အကြောင်းကြားရပါမည်။</li>
                    <li><strong>ငွေပြန်အမ်းခြင်း:</strong> ဝတ်စုံအား ဆိုင်ပြင်ပသို့ ယူဆောင်သွားပြီးပါက ငွေပြန်အမ်းပေးမည် မဟုတ်ပါ။</li>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">နားလည်ပါပြီ</button>
            </div>
        </div>
    </div>
</div>

{{-- Script sections remain the same --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let totalAmount = 0;
    let selectedItems = [];

    const displayPrice = $('#display_price');
    const hiddenPrice = $('#hidden_price');
    const hiddenId = $('#hidden_item_id');
    const hiddenType = $('#hidden_item_type');
    const submitBtn = $('#submitBtn');
    const agreeTerms = $('#agreeTerms');

    function updateUI() {
        displayPrice.val(new Intl.NumberFormat().format(totalAmount) + ' MMK');
        hiddenPrice.val(totalAmount);
        hiddenId.val(selectedItems.map(i => i.id).join(','));
        hiddenType.val(selectedItems.map(i => i.type).join(','));

        const isReady = selectedItems.length > 0 && agreeTerms.is(':checked');
        submitBtn.prop('disabled', !isReady);
    }

    agreeTerms.on('change', function() {
        updateUI();
    });

    $(document).on('click', '.select-btn', function() {
        const btn = $(this);
        const id = btn.data('id');
        const type = btn.data('type');
        const price = parseFloat(btn.data('price'));

        btn.addClass('d-none');
        btn.siblings('.cancel-btn').removeClass('d-none');
        btn.closest('.selection-card').addClass('border-primary shadow-lg');

        totalAmount += price;
        selectedItems.push({id: id, type: type});
        updateUI();
    });

    $(document).on('click', '.cancel-btn', function() {
        const btn = $(this);
        const id = btn.data('id');
        const selectBtn = btn.siblings('.select-btn');
        const price = parseFloat(selectBtn.data('price'));

        btn.addClass('d-none');
        selectBtn.removeClass('d-none');
        btn.closest('.selection-card').removeClass('border-primary shadow-lg');

        totalAmount -= price;
        selectedItems = selectedItems.filter(item => item.id !== id);
        updateUI();
    });

    $('#booking_date').on('change', function() {
        $('#return_date').attr('min', $(this).val());
    });

    const urlParams = new URLSearchParams(window.location.search);
    const preId = urlParams.get('id');
    const preType = urlParams.get('type');

    if (preId && preType) {
        $(`.select-btn[data-id="${preId}"][data-type="${preType}"]`).click();
    }
});
</script>

<style>
    .selection-card { transition: all 0.3s ease; border: 2px solid #eee; border-radius: 15px; overflow: hidden; }
    .border-primary { border: 2px solid #0d6efd !important; }
    .opacity-50 { opacity: 0.5; pointer-events: none; }
    .selection-card:hover { transform: translateY(-5px); }
</style>
@endsection
