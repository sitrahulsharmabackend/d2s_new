<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fees Receipt</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f8f8;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 1000px;
            display: flex;
            gap: 40px;
        }
        .copy {
            flex: 1;
            background-color: white;
            padding: 30px;
            border: 1px solid #999;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        /* बैकग्राउंड वॉटरमार्क लोगो */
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
            width: 650px;
            height: auto;
        }
        .header {
            position: relative;
            z-index: 1;
            margin-bottom: 20px;
        }
        .logo {
            width: 110px;
            height: auto;
            float: left;
            margin-right: 20px;
        }
        .school-info {
            margin-left: 130px;
        }
        .school-name {
            font-size: 28px;
            font-weight: bold;
            color: #d00000;
            margin-bottom: 8px;
        }
        .address {
            font-size: 16px;
            margin: 4px 0;
        }
        .contact {
            font-size: 15px;
            margin: 4px 0;
        }
        .copy-type {
            text-align: right;
            font-weight: bold;
            font-size: 18px;
            margin: 10px 0 20px 0;
            position: relative;
            z-index: 1;
        }
        .title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #d00000;
            margin: 20px 0;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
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
        table.fees th, table.fees td {
            border: 1px solid #000;
            padding: 12px;
            font-size: 16px;
        }
        table.fees th {
            background-color: #e8e8e8;
            font-weight: bold;
            text-align: center;
        }
        table.fees td:nth-child(1), table.fees td:nth-child(3) {
            text-align: center;
            width: 15%;
        }
        table.fees td:nth-child(2) {
            text-align: left;
        }
        .total-line {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }
        .total-line div:first-child {
            margin-right: 50px;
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
        .clear {
            clear: both;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- School Copy -->
        <div class="copy">
            <div class="watermark-logo">
                <img src="https://schoolnew.direct2school.com/public/assets_new/img/logo.png" alt="Watermark">
            </div>

            <div class="header">
                <img src="https://schoolnew.direct2school.com/public/assets_new/img/logo.png" alt="Logo" class="logo">
                <div class="school-info">
                    <div class="school-name">New Kalindi Public School</div>
                    <div class="address">J-36, Saurabh Vihar, Jaitpur, Badarpur, New Delhi -110044,</div>
                    <div class="contact">MOB.:9891054268</div>
                    <div class="contact">Email id:newkalindipublic@gmail.com</div>
                    <div class="contact">Website:www.newkalindipublicschool.com</div>
                </div>
                <div class="clear"></div>
            </div>

            <div class="copy-type">School Copy</div>
            <div class="title">Fees Receipt</div>

            <table class="details">
                <tr>
                    <td>SR No.: 2420</td>
                    <td class="right">Receipt No.: 27821</td>
                </tr>
                <tr>
                    <td>Name: PALAK SINGH RAJPUT</td>
                    <td class="right">Class: Nur(B)</td>
                </tr>
                <tr>
                    <td>Father's Name: ROSHAN KUMAR SINGH</td>
                    <td class="right">Date: 13-12-2025</td>
                </tr>
                <tr>
                    <td>Mother's Name: SHIKHA</td>
                    <td class="right"></td>
                </tr>
                <tr>
                    <td colspan="2">Address: A-98, GALI NO.4, SAURABH VIHAR, JAITPUR , BADARPUR, NEW DELHI -110044</td>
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
                    <tr>
                        <td>1</td>
                        <td>December + Exam fee</td>
                        <td>1085</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>January</td>
                        <td>45</td>
                    </tr>
                </tbody>
            </table>

            <div class="total-line">
                <div>Payment Mode: Cash</div>
                <div>Total: 1130</div>
            </div>

            <div class="words">Rupees in words: One Thousand One Hundred And Thirty Rupees</div>
            <div class="note">Cheque/Draft Subject to realization</div>

            <div class="footer">
                <div>Date: 22-12-2025</div>
                <div>Authorised Signatory</div>
            </div>
        </div>

        <!-- Student Copy -->
        <div class="copy">
            <div class="watermark-logo">
                <img src="https://schoolnew.direct2school.com/public/assets_new/img/logo.png" alt="Watermark">
            </div>

            <div class="header">
                <img src="https://schoolnew.direct2school.com/public/assets_new/img/logo.png" alt="Logo" class="logo">
                <div class="school-info">
                    <div class="school-name">New Kalindi Public School</div>
                    <div class="address">J-36, Saurabh Vihar, Jaitpur, Badarpur, New Delhi -110044,</div>
                    <div class="contact">MOB.:9891054268</div>
                    <div class="contact">Email id:newkalindipublic@gmail.com</div>
                    <div class="contact">Website:www.newkalindipublicschool.com</div>
                </div>
                <div class="clear"></div>
            </div>

            <div class="copy-type">Student Copy</div>
            <div class="title">Fees Receipt</div>

            <table class="details">
                <tr>
                    <td>SR No.: 2420</td>
                    <td class="right">Receipt No.: 27821</td>
                </tr>
                <tr>
                    <td>Name: PALAK SINGH RAJPUT</td>
                    <td class="right">Class: Nur(B)</td>
                </tr>
                <tr>
                    <td>Father's Name: ROSHAN KUMAR SINGH</td>
                    <td class="right">Date: 13-12-2025</td>
                </tr>
                <tr>
                    <td>Mother's Name: SHIKHA</td>
                    <td class="right"></td>
                </tr>
                <tr>
                    <td colspan="2">Address: A-98, GALI NO.4, SAURABH VIHAR, JAITPUR , BADARPUR, NEW DELHI -110044</td>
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
                    <tr>
                        <td>1</td>
                        <td>December + Exam fee</td>
                        <td>1085</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>January</td>
                        <td>45</td>
                    </tr>
                </tbody>
            </table>

            <div class="total-line">
                <div>Payment Mode: Cash</div>
                <div>Total: 1130</div>
            </div>

            <div class="words">Rupees in words: One Thousand One Hundred And Thirty Rupees</div>
            <div class="note">Cheque/Draft Subject to realization</div>

            <div class="footer">
                <div>Date: 22-12-2025</div>
                <div>Authorised Signatory</div>
            </div>
        </div>
    </div>
</body>
</html>
