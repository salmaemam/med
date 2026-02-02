<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: dejavusans;
            font-size: 12px;
            direction: rtl;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo {
            max-height: 80px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        .no-border td {
            border: none;
            text-align: right;
        }
        .qr {
            text-align: center;
            margin-top: 20px;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>

{{-- Header --}}
<div class="header">
    @if($logo)
        <img src="{{ $logo }}" class="logo">
    @endif
    <h3>فاتورة ضريبية</h3>
</div>

{{-- Invoice Info --}}
<table class="no-border">
    <tr>
        <td>رقم الفاتورة:</td>
        <td>{{ $order->id }}</td>
    </tr>
    <tr>
        <td>تاريخ الفاتورة:</td>
        <td>{{ $order?->created_at?->format('Y-m-d') }}</td>
    </tr>
    <tr>
        <td>اسم المنشأة:</td>
        <td>اسم منشأة النظام</td>
    </tr>
    <tr>
        <td>الرقم الضريبي:</td>
        <td>000000000000003</td>
    </tr>
</table>

{{-- Customer Info --}}
<h4>بيانات العميل</h4>
<table>
    <tr>
        <th>الاسم</th>
        <th>رقم الهوية / السجل التجاري</th>
    </tr>
    <tr>
        <td>{{ $user->name ?? '-' }}</td>
        <td>{{ $user->identity_number ?? '-' }}</td>
    </tr>
</table>

{{-- Transaction Details --}}
<h4>تفاصيل العملية</h4>
<table>
    <tr>
        <th>نوع العملية</th>
        <th>الوصف</th>
        <th>المبلغ قبل الضريبة</th>
        <th>قيمة الضريبة %15</th>
        <th>الإجمالي شامل الضريبة</th>
    </tr>

    <tr>
        <td>{{ $order->transaction_type }}</td>
        <td>{{ $order->item_name }}</td>
{{--         <td>{{ number_format($order->base_amount, 2) }}</td>
        <td>{{ number_format($order->vat_amount, 2) }}</td>
        <td>{{ number_format($order->total_amount, 2) }}</td> --}}
    </tr>
</table>

{{-- QR Code --}}
<div class="qr">
    <img src="{{ $qrSvg }}" width="150">
</div>

{{-- Footer --}}
<div class="footer">
    فاتورة ضريبية متوافقة مع هيئة الزكاة والضريبة والجمارك
</div>

</body>
</html>
