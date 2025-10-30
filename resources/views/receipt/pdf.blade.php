<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $recipient ?? 'Customer' }}</title>
    <style>
        /* === GLOBAL STYLES === */
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        .receipt-container {
            width: 90%;
            margin: 30px auto;
            padding: 25px 35px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fafafa;
        }

        /* === HEADER === */
        .header {
            text-align: center;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .header img {
            max-width: 120px;
            height: auto;
            margin-bottom: 10px;
        }

        .header h1 {
            margin: 5px 0;
            font-size: 22px;
            text-transform: uppercase;
            color: #2c3e50;
            letter-spacing: 1px;
        }

        .company-details {
            font-size: 11px;
            color: #555;
        }

        /* === SECTION BOXES === */
        .details-box {
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 15px 20px;
            margin-bottom: 20px;
            background-color: #fff;
        }

        .details-box p {
            margin: 6px 0;
        }

        .label {
            display: inline-block;
            width: 150px;
            font-weight: bold;
            color: #2c3e50;
        }

        /* === DESCRIPTION === */
        .description {
            border: 1px solid #eee;
            border-radius: 6px;
            background-color: #fdfdfd;
            padding: 15px 20px;
            margin-bottom: 25px;
        }

        .description h3 {
            margin-top: 0;
            font-size: 14px;
            color: #2c3e50;
            border-bottom: 1px solid #ddd;
            padding-bottom: 6px;
        }

        /* === AMOUNT SECTION === */
        .amount-section {
            text-align: right;
            font-size: 13px;
        }

        .amount-section p {
            margin: 5px 0;
        }

        .total-amount {
            font-size: 15px;
            font-weight: bold;
            color: #000;
            border-top: 1px solid #aaa;
            padding-top: 8px;
            margin-top: 10px;
        }
        /* SIGNATURE AREA */
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .signature-box {
            width: 45%;
            border-top: 1px solid #333;
            text-align: center;
            padding-top: 5px;
            font-size: 11px;
            color: #555;
        }

        .stamp-box {
            width: 45%;
            height: 80px;
            border: 1px dashed #aaa;
            text-align: center;
            line-height: 80px;
            font-size: 11px;
            color: #aaa;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .stamp-image {
            width: 70px;
            height: auto;
            padding-top:5px;
            opacity: 0.8;
        }

        /* === FOOTER === */
        .footer {
            text-align: center;
            font-size: 10px;
            color: #777;
            margin-top: 40px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .footer p {
            margin: 2px 0;
        }

        /* === UTILITIES === */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

<div class="receipt-container">

    {{-- HEADER --}}
    <div class="header"> 
        <h1>Weasman Holdings Limited</h1>
        <div class="company-details">
            <p>P.O BOX 26632-00054, Nairobi</p>
            <p>Email: skylaneplaza@gmail.com | Tel: +254 715 777 155</p>
        </div>
    </div>

    {{-- RECEIPT INFO --}}
    <div class="details-box">
        <p><span class="label">Payment Date:</span> {{ $date }}</p>
        @if($recipient)
            <p><span class="label">Received From:</span> {{ $recipient }}</p>
        @endif
        @if($house_number)
            <p><span class="label">House Number:</span> {{ $house_number }}</p>
        @endif
        <p><span class="label">Transaction Code:</span> {{ $code }}</p>
        @if($apartment)
            <p><span class="label">Apartment:</span> {{ $apartment }}</p>
        @endif
    </div>

    {{-- DESCRIPTION --}}
    <div class="description">
        <h3>Payment Description</h3>
        <p>{{ $description }}</p>
    </div>

    {{-- AMOUNT DETAILS --}}
    <div class="amount-section">
        <p>Amount Due: <strong>Ksh {{ $acc_amount }}</strong></p>
        <p>Amount Paid: <strong>Ksh {{ $amount }}</strong></p>
        <p class="total-amount">Balance: Ksh {{ $balance }}</p>
    </div>
    
    {{-- SIGNATURE & STAMP --}}
    <div class="signature-section">
        <div class="signature-box">Official Receipt</div>
        <div class="stamp-box">
            <img src="{{ public_path('images/black_logo.png') }}" class="stamp-image" alt="Company Logo">
        </div>
    </div>
    {{-- FOOTER --}}
    <div class="footer">
        <p>Thank you for your payment!</p>
        <p>For inquiries, contact our office or email: skylaneplaza@gmail.com</p>
    </div>

</div>

</body>
</html>
