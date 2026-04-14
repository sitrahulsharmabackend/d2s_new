<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

body {
    font-family: 'Poppins', sans-serif;
    background: #f5f7fa;
    margin: 0;
    padding: 20px 0;
    font-weight: bold;
}

/* SCREEN VIEW */
.screen-wrapper {
    max-width: 1000px;
    margin: auto;
    display: flex;
    gap: 15px;
}

/* CONTAINER */
.copy-container {
    width: 50%;
    background: #fff;
    border: 1px solid #333;
    border-radius: 6px;
    padding: 10px 15px 15px;
    position: relative;
    box-sizing: border-box;
    overflow: hidden;
}

/* WATERMARK */
.watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    opacity: 0.05;
}
.watermark img {
    width: 260px;
}

/* HEADER */
.top-bar {
    display: flex;
    justify-content: space-between;
}
.copy-type {
    font-size: 12px;
    color: #444;
}

/* SCHOOL NAME */
.school-name {
    text-align: center;
    font-size: 22px;
    color: #c40000;
    margin: 5px 0;
}

/* HEADER ROW */
.header-row {
    display: flex;
    gap: 8px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 6px;
    margin-bottom: 8px;
}
.header-row img {
    width: 55px;
}
.address {
    font-size: 11px;
    line-height: 1.4;
}

/* TITLE */
.title {
    text-align: center;
    font-size: 16px;
    color: #d00000;
    margin: 8px 0;
    border-bottom: 2px solid #000;
}

/* DETAILS */
table.details {
    width: 100%;
    font-size: 11px;
}
table.details td {
    padding: 3px 0;
}
.right {
    text-align: right;
}

/* FEES TABLE */
table.fees {
    width: 100%;
    border-collapse: collapse;
    margin-top: 6px;
}
table.fees th, table.fees td {
    border: 1px solid #bbb;
    padding: 5px;
    font-size: 11px;
    text-align: left;
}
table.fees th {
    background: #f0f0f0;
}

/* PAYMENT */
.payment {
    display: flex;
    justify-content: space-between;
    background: #f8f8f8;
    padding: 6px;
    border: 1px dashed #aaa;
    margin-top: 6px;
    font-size: 11px;
}
.total {
    color: #c40000;
    font-size: 13px;
}

/* WORDS */
.words {
    margin-top: 5px;
    font-size: 11px;
}

/* FOOTER */
.footer {
    border-top: 1px solid #ddd;
    margin-top: 15px;
    padding-top: 6px;
    display: flex;
    justify-content: space-between;
    font-size: 11px;
}

/* PRINT SETTINGS */
@media print {

    @page {
        size: A4 landscape;
        margin: 5mm;
    }

    body {
        background: #fff;
        margin: 0;
        padding: 0;
    }

    .screen-wrapper {
        display: flex;
        gap: 5mm;
        width: 100%;
    }

    .copy-container {
        width: 50%;
        border: 1px solid #000;
        page-break-inside: avoid;
    }
}

</style>
</head>

<body>

<div class="screen-wrapper">

@for ($i = 1; $i <= 2; $i++)
<div class="copy-container">

    <!-- Watermark -->
    <div class="watermark">
        <img src="{{ $data['logo'] }}">
    </div>

    <!-- Copy Type -->
    <div class="top-bar">
        <div></div>
        <div class="copy-type">
            {{ $i == 1 ? 'School Copy' : 'Student Copy' }}
        </div>
    </div>

    <!-- School Name -->
    <div class="school-name">{{ $data['school_name'] }}</div>

    <!-- Header -->
    <div class="header-row">
        <img src="{{ $data['logo'] }}">
        <div class="address">
            {{ $data['school_address'] }}, {{ $data['school_city'] }}<br>
            MOB: {{ $data['school_contact_no'] }}<br>
            Email: {{ $data['school_email'] }}
        </div>
    </div>

    <!-- Title -->
    <div class="title">{{ (($data['formal_type'] ? count($data['formal_type']) : '') == true) ? 'Formal' : '' }} FEES RECEIPT</div>

    <!-- Details -->
    <table class="details">
        <tr>
            <td>SR No.: {{ $data['sr_no'] }}</td>
            <td class="right">
                <span style="border:1px solid #000; padding:2px 6px;">
                    Receipt No.: {{ $data['receipt_no'] }}
                </span>
            </td>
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

    <!-- Fees -->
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
                <td>₹ {{ number_format($fee['amount'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Payment -->
    <div class="payment">
        <div>Payment Mode: {{ $data['payment_mode'] }}</div>
        <div class="total">
            Total: ₹{{ number_format($data['total'], 2) }}
        </div>
    </div>

    <!-- Words -->
    <div class="words">
        Rupees in words: {{ $data['amount_words'] }}
    </div>

    <!-- Space Fix -->

    @if($data['description'])
        <div class="words">
           description :  
        {{ $data['description'] }}</div>
    @endif

    @if(isset($data['late_fee']) && $data['late_fee'] > 0 )
        <div class="words">
           Late Fees :  
       ₹ {{ $data['late_fee'] }}</div>
    @endif

    @if(count($data['fees_details']) == 1)
        <div style="height: 150px;"></div>
    @endif


    <!-- Footer -->
    <div class="footer">
        <div>Date: {{ $data['print_date'] }}</div>
        <div>Authorised Signatory</div>
    </div>

</div>
@endfor

</div>

</body>
</html>