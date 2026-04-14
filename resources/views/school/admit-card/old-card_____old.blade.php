<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Permission Cards</title>

    <style>
        @page {
            size: A4;
            margin: 3px;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
        }

        .main-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 2mm 4mm;
        }

        .main-table td {
            padding: 0;
        }

        .card {
            border: 1px solid #000;
            padding: 6px;
            box-sizing: border-box;
            position: relative;
            page-break-inside: avoid;
        }

        .card-content {
            position: relative;
            z-index: 1;
        }

        .watermark {
            position: absolute;
            top: 60px;
            left: 50%;
            margin-left: -55px;
            width: 110px;
            opacity: 0.10;
            z-index: 0;
        }

        .header-table {
            width: 100%;
            border-bottom: 1px solid #000;
            margin-bottom: 4px;
        }

        .logo {
            width: 32px;
        }

        .school {
            font-weight: bold;
            font-size: 13px;
        }

        .address {
            font-size: 9px;
        }

        .title {
            text-align: center;
            font-weight: 500;
            margin: 4px 0;
            color: #3c3c3c;
        }

        .photo {
            width: 55px;
            height: 65px;
            border: 1px solid #000;
        }

        .note {
            font-size: 9px;
            margin-top: 4px;
            width: 100%;
            padding: 0 12px;
        }

        .signs {
            width: 100%;
            font-size: 9px;
            margin-top: 6px;
            text-align: center;
        }

        .signs td {
            width: 33%;
        }

        .signs img {
            width: 40px;
            height: 16px;
        }

        .single-card {
            width: 48%;
            margin: 0;
            display: block;
        }

        .permission-card-body{
            padding: 0 12px;
        }
        .card-content .header-table tr td .school{
            text-transform: uppercase;
        }
    </style>
</head>

<body>

    @php
        $cards_per_page = 8;
        $cards_per_row = 2;
        $counter = 0;
        $total = count($students);
    @endphp

    <table class="main-table">
        <tr>

            @foreach ($students as $student)
                @php
                    $counter++;
                    $is_last_single = $counter % $cards_per_row == 1 && $counter == $total;
                    $class = $is_last_single ? 'single-card' : '';
                @endphp

                <td width="50%" valign="top" class="{{ $class }}">
                    <div class="card">
                        <img src="{{ $school->school_logo }}" class="watermark">

                        <div class="card-content">
                            <table class="header-table">
                                <tr>
                                    <td width="18%">
                                        <img src="{{ $school->school_logo }}" class="logo">
                                    </td>
                                    <td width="82%" align="center">
                                        <div class="school">{{ $school->name ?? 'SCHOOL NAME' }}</div>
                                        <div class="address">
                                            {{ $school->address ?? '' }}{{ optional($school->city)->name ? ', ' . optional($school->city)->name : '' }}{{ optional($school->state)->name ? ', ' . optional($school->state)->name : '' }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <div class="title">
                                PERMISSION CARD<br>({{ $exam_name }} Class-{{ $class_name }})
                            </div>

                            <table width="100%" class="permission-card-body">
                                <tr>
                                    <td valign="top">
                                        Roll No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $student->roll_no }} <br>
                                        Name &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $student->name }} <br>
                                        Father's Name&nbsp;: {{ $student->father_name }} <br>
                                        Mother's Name: {{ $student->mother_name }} <br>
                                        SR No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{ $student->sr_no_auto_start }}
                                    </td>
                                    <td align="right" valign="top">
                                        <img src="{{ $student->photo }}" class="photo">
                                    </td>
                                </tr>
                            </table>
                            <div class="note">
                                Note: Duplicate or loss this card is compulsory for examination entry.
                            </div>


                            <table class="signs">
                                <tr>
                                    <td><img src="{{ $school->class_teacher_sign_img }}"><br>Class Teacher</td>
                                    <td><img src="{{ $school->exam_incharge_sign_img }}"><br>Controller</td>
                                    <td><img src="{{ $school->principal_sign_img }}"><br>Principal</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </td>

                {{-- New row after 2 cards --}}
                @if ($counter % $cards_per_row == 0)
        </tr>
        <tr>
            @endif

            {{-- Page break after 8 cards --}}
            @if ($counter % $cards_per_page == 0 && $counter != $total)
        </tr>
    </table>
    <div style="page-break-after: always;"></div>
    <table class="main-table">
        <tr>
            @endif
            @endforeach

        </tr>
    </table>

</body>

</html>
