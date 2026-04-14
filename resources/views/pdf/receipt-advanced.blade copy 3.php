<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Fees Receipt</title>
    <style>

        @page {
        size: A4;
        margin: 10mm;
    }

    @media print {
        body {
            background: #fff;
            padding: 0;
            margin: 0;
        }

        .main-container {
            gap: 20px;
        }

        .copy-container {
            box-shadow: none;
            border: 1px solid #000;
            page-break-inside: avoid;
        }

        /* Hide unnecessary things in print */
        .no-print {
            display: none !important;
        }
    }
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
        }

        .main-container {
            width: 100%;
            max-width: 1200px;
            display: flex;
            gap: 40px;
        }

        .copy-container {
            flex: 1;
            background-color: white;
            padding: 30px 40px;
            border: 1px solid #aaa;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* बैकग्राउंड वॉटरमार्क */
        .watermark-logo {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-40deg);
            opacity: 0.12;
            pointer-events: none;
            z-index: 0;
        }

        .watermark-logo img {
            width: 500px;
            height: auto;
        }

        .header {
            position: relative;
            z-index: 1;
            margin-bottom: 30px;
        }

        .school-header {
            position: relative;
            text-align: center;
            margin-bottom: 20px;
        }

        .school-name {
            font-size: 32px;
            font-weight: bold;
            color: #d00000;
            display: inline-block;
        }

        .copy-type {
            position: absolute;
            top: 0;
            right: 0;
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }

        .bottom-header {
            display: flex;
            align-items: flex-start;
        }

        .d2s-logo {
            width: 85px;
            height: auto;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .address-info {
            font-size: 15px;
            line-height: 1.6;
            color: #000;
        }

        .title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #d00000;
            margin: 30px 0 20px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #000;
            position: relative;
            z-index: 1;
        }

        table.details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        table.details td {
            padding: 7px 0;
            font-size: 16px;
        }

        table.details td.right {
            text-align: right;
        }

        table.fees {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        table.fees th,
        table.fees td {
            border: 1px solid #000;
            padding: 10px;
            font-size: 16px;
            text-align: center;
        }

        table.fees th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        table.fees td:nth-child(2) {
            text-align: left;
        }

        .payment-total {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .payment-total .total {
            margin-right: 80px;
        }

        .words {
            font-size: 16px;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .note {
            font-size: 15px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            position: relative;
            z-index: 1;
        }

        .school-copy-1 {
            position: absolute;
            top: 0;
            left: 0;
            margin: 0;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="main-container">
        <!-- School Copy -->
        @for ($i = 1; $i <= 2; $i++)
            <div class="copy-container">
                <div style="text-align:right;margin-bottom: 4px;">
                    @if ($i == 1)
                        School copy
                    @else
                        Student copy
                    @endif
                </div>
                <div class="watermark-logo">
                    <img src="{{ $data['logo'] }}" alt="Watermark">
                </div>

                <div class="header">

                    <div class="school-header">
                        <div class="school-name">{{ $data['school_name'] }}</div>
                    </div>
                    <div class="bottom-header">
                        <img src="{{ $data['logo'] }}" alt="direct2school Logo" class="d2s-logo">
                        <div class="address-info">
                            @php
                                $addressParts = [];

                                if (!empty($data['school_address'])) {
                                    $addressParts[] = $data['school_address'];
                                }
                                if (!empty($data['city_name'])) {
                                    $addressParts[] = $data['city_name'];
                                }
                                if (!empty($data['state_name'])) {
                                    $addressParts[] = $data['state_name'];
                                }
                                if (!empty($data['school_pincode'])) {
                                    $addressParts[] = $data['school_pincode'];
                                }
                            @endphp
                            @if (!empty($addressParts))
                                {{ implode(', ', $addressParts) }}
                            @endif

                            @if (!empty($data['school_pincode']))
                                - {{ $data['school_pincode'] }}
                            @endif

                            @if (!empty($data['school_address']) || !empty($data['school_pincode']))
                                <br>
                            @endif

                            @if (!empty($data['school_contact_no']))
                                MOB.: {{ $data['school_contact_no'] }}<br>
                            @endif

                            @if (!empty($data['school_email']))
                                Email id: {{ $data['school_email'] }}<br>
                            @endif

                            @if (!empty($data['school_website']))
                                Website: {{ $data['school_website'] }}
                            @endif
                        </div>

                    </div>
                </div>

                <div class="title">Fees Receipt</div>

                <table class="details">
                    <tr>
                        <td>SR No.: {{ $data['sr_no'] }}</td>
                        <td class="right">Receipt No.: {{ $data['receipt_no'] }}</td>
                    </tr>
                    <tr>
                        <td>Name: {{ $data['name'] }}</td>
                        <td class="right">Class: {{ $data['class'] }}</td>
                    </tr>
                    <tr>
                        <td>Father's Name: {{ $data['father'] }}</td>
                        <td class="right">Date: {{ $data['date'] }}</td>
                    </tr>
                    <tr>
                        <td>Mother's Name: {{ $data['mother'] }}</td>
                        <td class="right"></td>
                    </tr>
                    <tr>
                        <td colspan="2">Address: {{ $data['address'] }}</td>
                    </tr>
                </table>

                <table class="fees">
                    <thead>
                        <tr>
                            <th>S. No.</th>
                            <th>Particulars</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (collect($data['fees_details']) as $fee)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $fee['title'] }}</td>
                                <td>{{ $fee['amount'] }}</td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>

                <div class="payment-total">
                    <div>Payment Mode: {{ $data['payment_mode'] }}</div>
                    <div class="total">Total: {{ $data['total'] }}</div>
                </div>

                <div class="words">Rupees in words: {{ $data['amount_words'] }}</div>
                <div class="note">Cheque/Draft Subject to realization</div>

                <div class="footer">
                    <div>Date: {{ $data['print_date'] }}</div>
                    <div>Authorised Signatory</div>
                </div>
            </div>
        @endfor

    </div>


</body>
<script>
    window.onload = function () {
        window.print();
        window.onafterprint = function () {
            window.close();
        };
    };
</script>

</html>
