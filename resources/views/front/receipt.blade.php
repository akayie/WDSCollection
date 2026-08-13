<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>အဝယ်ပြေစာ အမှတ် #{{ $booking->id }}</title>
    <style>
        /* Note: Ensure your PDF generator has the 'Pyidaungsu' font loaded */
        body { font-family: 'Pyidaungsu', sans-serif; color: #333; font-size: 14px; }
        .header-table { width: 100%; border-bottom: 2px solid #d63384; padding-bottom: 20px; }
        .text-pink { color: #d63384; }
        .invoice-title { font-size: 24px; font-weight: bold; }
        .item-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .item-table th { background: #fdf2f7; color: #d63384; padding: 10px; text-align: left; border-bottom: 1px solid #d63384; }
        .item-table td { padding: 10px; border-bottom: 1px solid #eee; }
        .total-section { text-align: right; margin-top: 30px; }
        .total-amount { font-size: 20px; color: #d63384; font-weight: bold; border-bottom: 3px double #d63384; }
        .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <h1 class="text-pink" style="margin:0;">The Bridal & Groom Collective</h1>
                <p style="margin:5px 0;">Yangon | <br>ဖုန်း - ၀၉ 950378662</p>
            </td>
            <td style="text-align: right;">
                <div class="invoice-title">အဝယ်ပြေစာ (INVOICE)</div>
                <p>နေ့စွဲ - <strong>{{ $booking->created_at->format('d M Y') }}</strong><br>
                နံပါတ် - <strong>#BK-{{ $booking->id }}</strong></p>
            </td>
        </tr>
    </table>

    <table style="width: 100%; margin-top: 20px;">
        <tr>
            <td style="width: 50%;">
                <h4 class="text-pink">ဝယ်ယူသူအမည်</h4>
                <strong>{{ $booking->customer_name }}</strong><br>
                ဖုန်း - {{ $booking->customer_phone }}
            </td>
            <td style="width: 50%; text-align: right;">
                <h4 class="text-pink">ငှားရမ်းမှု အစီအစဉ်</h4>
                ယူမည့်ရက် - <strong>{{ $booking->booking_date->format('d M Y') }}</strong><br>
                ပြန်အပ်မည့်ရက် - <strong>{{ $booking->return_date ? $booking->return_date->format('d M Y') : '---' }}</strong>
            </td>
        </tr>
    </table>

    <table class="item-table">
        <thead>
            <tr>
                <th>အမျိုးအမည်</th>
                <th style="text-align: right;">ကျသင့်ငွေ</th>
            </tr>
        </thead>
        <tbody>
            @if($booking->dress)
            <tr>
                <td>
                    <strong>{{ $booking->dress->name }}</strong><br>
                    <small>အမျိုးအစား: မင်္ဂလာဝတ်စုံ | ဆိုဒ်: {{ $booking->dress->size }}</small>
                </td>
                <td style="text-align: right;">{{ number_format($booking->total_amount) }} ကျပ်</td>
            </tr>
            @endif
            @if($booking->package)
            <tr>
                <td>
                    <strong>{{ $booking->package->name }}</strong><br>
                    <small>ဝန်ဆောင်မှု: ပက်ကေ့ချ် (Full Package)</small>
                </td>
                <td style="text-align: right;">{{ number_format($booking->total_amount) }} ကျပ်</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="total-section">
        <p style="margin-bottom:5px;">စုစုပေါင်း ကျသင့်ငွေ</p>
        <span class="total-amount">{{ number_format($booking->total_amount) }} ကျပ်</span>
    </div>

    <div class="footer">
        <p>The Bridal & Groom Collective ကို ရွေးချယ်ပေးသည့်အတွက် ကျေးဇူးတင်ရှိပါသည်။<br>ဤသည်မှာ ကွန်ပျူတာဖြင့် ထုတ်ပေးထားသော ပြေစာဖြစ်ပါသည်။</p>
    </div>
</body>
</html>
