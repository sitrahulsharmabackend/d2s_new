<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Fees Receipt</title>

    <style>
        /* ================= SCREEN VIEW ================= */
        @media screen {

            body {
                background: #f2f2f2;
                padding: 20px 0;
            }

            .screen-wrapper {
                max-width: 900px;
                margin: auto;
                display: flex;
                flex-direction: column;
                gap: 30px;
            }

            .copy-container {
                background: #fff;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
                min-height: auto;
                /* print height override */
            }

            .footer {
                position: static;
                /* web me absolute nahi */
                margin-top: 30px;
            }
        }

        /* ================= PAGE ================= */
        @page {
            size: A4;
            margin: 12mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        /* ================= PRINT SAFE ================= */
        @media print {
            .copy-container {
                page-break-after: always;
            }
        }

        @media print {
            .copy-container {
                min-height: 260mm;
                page-break-after: always;
            }

            .footer {
                position: absolute;
                bottom: 10mm;
            }
        }


        /* ================= CONTAINER ================= */
        .copy-container {
            width: 100%;
            min-height: 260mm;
            border: 1px solid #000;
            padding: 10mm;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
        }

        /* ================= WATERMARK ================= */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            opacity: 0.12;
            pointer-events: none;
        }

        .watermark img {
            width: 420px;
        }

        /* ================= HEADER ================= */
        .copy-type {
            text-align: right;
            font-weight: bold;
            font-size: 14px;
        }

        .school-name {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            color: #d00000;
            margin: 5px 0;
        }

        .header-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }

        .header-row img {
            width: 90px;
        }

        .address {
            font-size: 15px;
            line-height: 1.6;
        }

        .title {
            text-align: center;
            font-size: 22px;
            color: #d00000;
            font-weight: bold;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
            margin: 15px 0;
        }

        /* ================= DETAILS ================= */
        table.details {
            width: 100%;
            margin-bottom: 20px;
        }

        table.details td {
            padding: 5px 0;
            font-size: 15px;
        }

        table.details td.right {
            text-align: right;
        }

        /* ================= FEES TABLE ================= */
        table.fees {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.fees th,
        table.fees td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 15px;
            text-align: center;
        }

        table.fees td:nth-child(2) {
            text-align: left;
        }

        /* ================= TOTAL ================= */
        .payment {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .words {
            margin-bottom: 20px;
        }

        /* ================= FOOTER ================= */
        .footer {
            position: absolute;
            bottom: 10mm;
            left: 10mm;
            right: 10mm;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="screen-wrapper">
        @for ($i = 1; $i <= 2; $i++)
            <div class="copy-container">

                <div class="copy-type">
                    {{ $i == 1 ? 'School Copy' : 'Student Copy' }}
                </div>

                <div class="watermark">
                    <img src="{{ $data['logo'] }}">
                </div>

                <div class="school-name">{{ $data['school_name'] }}</div>

                <div class="header-row">
                    <img src="{{ $data['logo'] }}">
                    <div class="address">
                        {{ $data['school_address'] }}, {{ $data['school_city'] }}<br>
                        MOB.: {{ $data['school_contact_no'] }}<br>
                        Email: {{ $data['school_email'] }}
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
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2">Address: {{ $data['address'] }}</td>
                    </tr>
                </table>

                <table class="fees">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Particulars</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['fees_details'] as $fee)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $fee['title'] }}</td>
                                <td>{{ $fee['amount'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="payment">
                    <div>Payment Mode: {{ $data['payment_mode'] }}</div>
                    <div>Total: {{ $data['total'] }}</div>
                </div>

                <div class="words">
                    Rupees in words: {{ $data['amount_words'] }}
                </div>

                <div class="footer">
                    <div>Date: {{ $data['print_date'] }}</div>
                    <div>Authorised Signatory</div>
                </div>

            </div>

        @endfor
    </div>

    <script>
        window.onload = function() {
            window.print();
            // window.onafterprint = function() {
            //     window.close();
            // };
        };
    </script>

</body>

</html>
