@extends('layouts.front')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            {{-- Success Icon --}}
            <div class="mb-4">
                <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
            </div>

            {{-- Main Message --}}
            <h1 class="fw-bold text-uppercase mb-3">Booking Successful!</h1>
            <h4 class="mb-3 text-dark">ယုံကြည်စိတ်ချစွာ ဝယ်ယူအားပေးမှုအတွက် ကျေးဇူးအထူးတင်ရှိပါတယ်။</h4>
            <p class="lead text-muted mb-5">
                သင်၏ ဝတ်စုံငှားရမ်းမှု တောင်းဆိုချက်ကို လက်ခံရရှိပြီးဖြစ်၍ လုပ်ငန်းစဉ်များ စတင်ဆောင်ရွက်နေပြီ ဖြစ်ပါသည်။
            </p>

            {{-- Summary Card --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">နောက်ထပ် အဆင့်များ (What's Next?)</h5>
                </div>
                <div class="card-body p-4 text-start">
                    <div class="d-flex mb-4">
                        <div class="me-3">
                            <span class="badge bg-primary rounded-circle p-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">1</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">စစ်ဆေးခြင်း (Verification)</h6>
                            <p class="small text-muted mb-0">ငွေပေးချေမှုပြေစာနှင့် ဝတ်စုံရရှိနိုင်မှုကို ၂၄ နာရီအတွင်း ကျွန်ုပ်တို့အဖွဲ့မှ စစ်ဆေးပေးပါမည်။</p>
                        </div>
                    </div>

                    <div class="d-flex mb-4">
                        <div class="me-3">
                            <span class="badge bg-primary rounded-circle p-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">2</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">အတည်ပြုခြင်း (Confirmation)</h6>
                            <p class="small text-muted mb-0">စစ်ဆေးပြီးပါက အတည်ပြုချက်ကို Gmail သို့မဟုတ် ဖုန်းမှတစ်ဆင့် ပြန်လည်ပေးပို့ပေးပါမည်။</p>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="me-3">
                            <span class="badge bg-primary rounded-circle p-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">3</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">ဝတ်စုံစမ်းသပ်ခြင်းနှင့် ထုတ်ယူခြင်း</h6>
                            <p class="small text-muted mb-0">သတ်မှတ်ထားသော ရက်စွဲတွင် Fitting စမ်းသပ်ရန်နှင့် ဝတ်စုံထုတ်ယူရန် Studio သို့ ကြွလှမ်းခဲ့ပါရန် ဖိတ်ခေါ်ပါသည်။</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="d-grid d-sm-flex justify-content-sm-center gap-3">
                <a href="{{ url('/') }}" class="btn btn-outline-primary btn-lg px-4 rounded-pill">
                    <i class="fas fa-home me-2"></i>ပင်မစာမျက်နှာသို့
                </a>
                <a href="{{ url('/outfits') }}" class="btn btn-primary btn-lg px-4 rounded-pill shadow">
                    နောက်ထပ်ဝတ်စုံများ ကြည့်ရန်
                </a>
            </div>

            {{-- Contact Support --}}
            <div class="mt-5 pt-4 border-top">
                <p class="text-muted small">အကူအညီလိုအပ်ပါက ဖုန်း <span class="fw-bold text-dark">09-950-378-662</span> သို့ ဆက်သွယ်နိုင်ပါသည်။</p>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Pyidaungsu', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .rounded-4 {
        border-radius: 1.5rem !important;
    }
    .fa-check-circle {
        animation: scaleUp 0.5s ease-out;
    }
    @keyframes scaleUp {
        0% { transform: scale(0); opacity: 0; }
        70% { transform: scale(1.2); }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endsection
