<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Exam Permission Card</title>

<style>
@page { size: A4; margin: 10mm; }
body { font-family: Arial, sans-serif; font-size: 13px; }

.card {
    border: 2px solid #000;
    padding: 8px;
    margin-bottom: 12px;
    height: 48%;
    box-sizing: border-box;
    position: relative;
}

/* Watermark */
.watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.08;
}
.watermark img { width: 350px; }

/* Tables */
.header-table, .info-table, .exam-table {
    width: 100%;
    border-collapse: collapse;
}

.header-table td {
    border: 1px solid #000;
    padding: 5px;
}

.school-name {
    font-size: 20px;
    font-weight: bold;
    text-align: center;
}

.center { text-align: center; }

.photo {
    width: 90px;
    height: 110px;
    border: 1px solid #000;
}
.photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.exam-title {
    text-align: center;
    font-weight: bold;
    border: 1px solid #000;
    padding: 5px;
    margin-top: 6px;
}

.exam-table th, .exam-table td {
    border: 1px solid #000;
    padding: 4px;
    text-align: center;
}

.note {
    font-size: 12px;
    border-top: 1px solid #000;
    margin-top: 4px;
    padding-top: 4px;
}

/* Signature */
.sign-table {
    width: 100%;
    margin-top: 20px;
    text-align: center;
}
.sign-table img { height: 40px; }
.sign-title {
    border-top: 1px solid #000;
    padding-top: 4px;
    font-weight: bold;
}

.page-break {
    page-break-after: always;
}
</style>
</head>
<body>

@foreach($students->chunk(2) as $pair)

    @foreach($pair as $student)

    <div class="card">

        <!-- Watermark -->
        <div class="watermark">
            <img src="{{ $data['logo'] }}">
        </div>

        <table class="header-table">
            <tr>
                <td width="15%" align="center">
                    <img src="{{ $data['logo'] }}" height="60">
                </td>
                <td width="65%" class="center">
                    <div class="school-name">AASHA INTERNATIONAL SCHOOL</div>
                    <div>Address:- 76/8 Shipra Path Mansarowar (Jaipur) RAJ. 302020</div>
                    <div>Website - wwwwwwww</div>
                </td>
                <td width="20%">
                    <b>SR No:</b> {{ $student->sr_no_auto_start }}<br>
                    <b>Session:</b> {{ $student->admission_year }}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td width="70%">
                    <b>Name</b> : {{ $student->name }}<br>
                    <b>Father Name</b> : {{ $student->father_name }}<br>
                    <b>Mother Name</b> : {{ $student->mother_name }}<br>
                    <b>Class ID</b> : {{ $student->class_id }}<br>
                    <b>Section ID</b> : {{ $student->section_id }}
                </td>
                <td width="30%" align="right">
                    <div class="photo">
                        <img src="{{ public_path('assets/student.png') }}">
                    </div>
                </td>
            </tr>
        </table>

        <div class="note">
            <b>Note:</b> Please deposit your dues before exam. Permission card is compulsory.
        </div>

        <div class="exam-title">Examination Programme</div>

        <table class="exam-table">
            <tr>
                <th>Subject</th><th>Date</th><th>Time</th>
                <th>Subject</th><th>Date</th><th>Time</th>
            </tr>
            <tr><td>HINDI</td><td>--</td><td>--</td><td></td><td></td><td></td></tr>
            <tr><td>ENGLISH</td><td>--</td><td>--</td><td></td><td></td><td></td></tr>
            <tr><td>MATHS</td><td>--</td><td>--</td><td></td><td></td><td></td></tr>
        </table>

        <table class="sign-table">
            <tr>
                <td>
                    <img src="{{ public_path('assets/sign1.png') }}"><br>
                    <div class="sign-title">Signature of Student</div>
                </td>
                <td>
                    <img src="{{ public_path('assets/sign1.png') }}"><br>
                    <div class="sign-title">Controller of Examination</div>
                </td>
                <td>
                    <img src="{{ public_path('assets/sign2.png') }}"><br>
                    <div class="sign-title">Principal Signature</div>
                </td>
            </tr>
        </table>

    </div>

    @endforeach

    <div class="page-break"></div>

@endforeach

</body>
</html>
