<!DOCTYPE html>
<html>
<head>
    <style>
        /* Note: Use 'Pyidaungsu' or 'Noto Sans Myanmar' for Burmese text support */
        .email-container {
            font-family: 'Pyidaungsu', 'Segoe UI', Tahoma, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #eee;
            border-radius: 10px;
            overflow: hidden;
        }
        .header {
            background-color: #fdf2f7; /* Light Pink */
            padding: 30px;
            text-align: center;
            border-bottom: 3px solid #d63384;
        }
        .body {
            padding: 40px;
            color: #444;
            line-height: 1.8; /* Increased for Burmese script legibility */
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        .button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #d63384;
            color: white !important;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }
        .highlight { color: #d63384; font-weight: bold; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1 style="color: #d63384; margin: 0;">The Bridal & Groom Collective</h1>
            <p style="margin: 5px 0; letter-spacing: 1px;">သင်၏ အမှတ်တရနေ့ရက်များအတွက် အကောင်းဆုံးဝန်ဆောင်မှု</p>
        </div>

        <div class="body">
            <h2>မင်္ဂလာပါ {{ $booking->customer_name }} ခင်ဗျာ/ရှင်။</h2>
            <p>Lynn Wedding Shop မှ နွေးထွေးစွာ ကြိုဆိုပါသည်။ လူကြီးမင်း၏ ဘိုကင်နံပါတ် <span class="highlight">#BK-{{ $booking->id }}</span> ကို <strong>အတည်ပြုပြီး (Confirmed)</strong> ဖြစ်ကြောင်း ဝမ်းမြောက်စွာ အကြောင်းကြားအပ်ပါသည်။</p>

            <p>လူကြီးမင်း၏ ထူးခြားဆန်းသစ်သော နေ့ရက်လေးအတွက် ကျွန်ုပ်တို့အဖွဲ့သားများက အကောင်းဆုံး ပြင်ဆင်ပေးနေပြီ ဖြစ်ပါသည်။ ဤအီးမေးလ်တွင် <strong>အဝယ်ပြေစာ (Invoice)</strong> ကို PDF ဖိုင်ဖြင့် ပူးတွဲပေးပို့ထားပါသည်။</p>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">

            <p><strong>ချိန်းဆိုထားသည့်နေ့ရက် -</strong> {{ $booking->booking_date->format('d M Y') }}</p>
            <p><strong>စုစုပေါင်း ကျသင့်ငွေ -</strong> {{ number_format($booking->total_amount) }} ကျပ်</p>

            <p>သိရှိလိုသည်များရှိပါက ဖုန်း <span class="highlight">+95 950378662</span> သို့ ဆက်သွယ်မေးမြန်းနိုင်ပါသည်။</p>

            <center>
                <a href="{{ config('app.url') }}" class="button">ဝဘ်ဆိုဒ်သို့ သွားရန်</a>
            </center>
        </div>

        <div class="footer">
            <p>&copy; 2026 The Bridal & Groom Collective -  Yangon</p>
            <p>ဆိုင်သို့ လာရောက်သည့်အခါ ပူးတွဲပါ PDF (သို့မဟုတ်) Screen Shot ကို ပြသပေးပါရန် မေတ္တာရပ်ခံအပ်ပါသည်။</p>
        </div>
    </div>
</body>
</html>
