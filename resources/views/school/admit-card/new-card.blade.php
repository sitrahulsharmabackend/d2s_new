<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admit Card</title>

    <style>
        @page {
            size: A4;
            margin: 40px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            margin: 0;
        }


        .admit-card {
            height: 525px;
            box-sizing: border-box;
            border: 2px solid #000;
            /* padding: 6px; */
            position: relative;
            overflow: hidden;
            page-break-inside: avoid;
        }



        /* CUT LINE */
        .cut-line {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        /* WATERMARK */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.07;
            z-index: 0;
            width: 100%;
            text-align: center;
        }

        .watermark img {
            width: 280px;
        }

        .content {
            position: relative;
            z-index: 2;
        }

        /* TABLE */
        table {
            width: 100%;
            padding: 0 10px;
            /* border-collapse: collapse; */
        }

        td,
        th {
            /* border: 1px solid #000; */
            /* padding: 4px; */
            /* vertical-align: top; */
        }

        .header td {
            border: none;
        }
        .admit-card .content .header {
            border-bottom: 2px solid #000;
        }

        .logo {
            width: 65px;
        }

        .student-photo {
            width: 90px;
            height: 100px;
            border: 1px solid #000;
            object-fit: cover;
        }

        /* TEXT */
        .school-title {
            text-align: center;
            font-size: 19px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .school-sub {
            text-align: center;
            font-size: 13px;
        }

        .admit-card .content .header .right-box {
            width: 150px;
            font-size: 12px;
            border-left: 2px solid #000;
            padding-left: 6px;
        }

        .title-center {
            text-align: center;
            font-weight: bold;
            padding: 6px;
            border-bottom: 2px solid #000;
            border-top: 2px solid #000;
            font-size: 16px;
            font-weight: bold;
        }

        /* SIGN */
        .sign-line {
            height: 35px;
        }

        .center {
            text-align: center;
        }
        .student-info-table tr td:first-child {
            width: 150px;
        }
        .student-info-table tr td{
            font-size: 16px;
            font-weight: normal;
        }
        .student-info-table tr td.note{
            font-size: 11px;
            font-weight: bold;
        }
        .row {
            width: 100%;
            border-bottom: 2px solid #000;
        }
        .row::after {
            content: "";
            display: block;
            clear: both;
        }
        .row .exam-table:first-child {
            border-right: 2px solid #000;
        }
        .exam-table {
            width: 50%;
            float: left;
            box-sizing: border-box;
            vertical-align: top;
            height: fit-content;
        }
        .exam-table tr{
            text-align: left;
        }
        .exam-table tr th{
            text-align: left;
            font-size: 15px;
            font-weight: bold;
            text-decoration: underline;
            padding-bottom: 5px;
        }
        .exam-table tr td{
            text-align: left;
            font-size: 13px;
            font-weight: bold;
        }
        .sign-table{
            margin-top: 20px;
        }        
    </style>
</head>

<body>

    <!-- ================== PAGE ================== -->
    <div class="page">
        @php
            $total = count($students);
        @endphp


        @foreach ($students as $i => $student)
            <!-- ================== CARD 1 ================== -->
            <div class="admit-card">

                <div class="watermark">
                    <img src="{{ $school->school_logo }}">
                </div>

                <div class="content">

                    <!-- HEADER -->
                    <table class="header">
                        <tr>
                            <td style="width:70px;">
                                <img src="{{ $school->school_logo }}" class="logo">
                            </td>
                            <td>
                                <div class="school-title">{{ $school->name ?? 'SCHOOL NAME' }}</div>
                                <div class="school-sub">
                                    Address:-
                                    {{ $school->address ?? '' }}{{ optional($school->city)->name ? ', ' . optional($school->city)->name : '' }}{{ optional($school->state)->name ? ', ' . optional($school->city)->name : '' }}{{ $school->pincode ? ', ' . $school->pincode : '' }}
                                    @if ($school->website)
                                        <br>
                                        Website - {{ $school->website ?? '' }}
                                    @endif
                                </div>
                            </td>
                            <td class="right-box">
                                <b>Exam Roll No: {{ $student->roll_no }} </b><br>
                                <b>Class: {{ $class_name }}</b>
                            </td>
                        </tr>
                    </table>

                    <!-- STUDENT INFO -->
                    <table class="student-info-table">
                        <tr>
                            <td>Name &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</td>
                            <td>{{ $student->name }}</td>
                            <td rowspan="4" style="width:100px; text-align:center;">
                                <img src="{{ $student->photo }}" class="student-photo">
                            </td>
                        </tr>
                        <tr>
                            <td>Father Name :</td>
                            <td>{{ $student->father_name }}</td>
                        </tr>
                        <tr>
                            <td>Mother Name :</td>
                            <td>{{ $student->mother_name }}</td>
                        </tr>
                        <tr>
                            <td>SR No&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</td>
                            <td>{{ $student->sr_no_auto_start }}</td>
                        </tr>

                        <tr>
                            <td colspan="3" class="note">
                                <b>Note:</b> Please deposit your dues before half yearly exam.
                                * All necessary items which related to exam is compulsory to bring.
                                * Permission later is compulsory for exam.
                            </td>
                        </tr>
                    </table>

                    <!-- TITLE -->
                    <div class="title-center">Examination Programme for {{ $exam_name }}</div>

                    @php
                        $rows = $scheduleSubjects
                            ->where('class_id', $student->class_id)
                            ->where('section_id', $student->section_id);
                    @endphp
                    @php
                        // Flatten subjects with schedule info
                        $examList = [];
                        foreach ($rows as $row) {
                            $schedule = $examSchedules[$row->exam_schedule_id] ?? null;
                            if ($schedule) {
                                $examList[] = [
                                    'subject' => $subjects[$row->subject_id] ?? '',
                                    'date' => \Carbon\Carbon::parse($schedule->exam_date)->format('d-m-Y'),
                                    'time' =>
                                        \Carbon\Carbon::parse($schedule->time_from)->format('h:i A') .
                                        ' - ' .
                                        \Carbon\Carbon::parse($schedule->time_to)->format('h:i A'),
                                ];
                            }
                        }

                        usort($examList, function ($a, $b) {
                            // Combine date + start time for comparison
                            $dateTimeA = \Carbon\Carbon::createFromFormat(
                                'd-m-Y h:i A',
                                $a['date'] . ' ' . explode(' - ', $a['time'])[0],
                            );
                            $dateTimeB = \Carbon\Carbon::createFromFormat(
                                'd-m-Y h:i A',
                                $b['date'] . ' ' . explode(' - ', $b['time'])[0],
                            );

                            return $dateTimeA->timestamp <=> $dateTimeB->timestamp;
                        });

                        // Ensure exactly 10 cells (5 left + 5 right)
                        $totalCells = 10;
                        for ($j = count($examList); $j < $totalCells; $j++) {
                            $examList[] = null;
                        }

                        // Split left/right
                        $lefts = array_slice($examList, 0, 5);
                        $rights = array_slice($examList, 5, 5);

                        // Pair row-wise
                        $pairs = [];
                        for ($j = 0; $j < 5; $j++) {
                            $pairs[] = [
                                'left' => $lefts[$j],
                                'right' => $rights[$j],
                            ];
                        }
                    @endphp

                    <div class="row">
                        <table class="exam-table">
                            <tr>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Time</th>
                                <!-- <th>Subject</th>
                                <th>Date</th>
                                <th>Time</th> -->
                            </tr>
    
                            @foreach ($pairs as $pair)
                                <tr>
                                    <td>{{ $pair['left']['subject'] ?? '' }}</td>
                                    <td>{{ $pair['left']['date'] ?? '' }}</td>
                                    <td>{{ $pair['left']['time'] ?? '' }}</td>
                                    <!-- <td>{{ $pair['right']['date'] ?? '' }}</td>
                                    <td>{{ $pair['right']['time'] ?? '' }}</td>
                                    <td>{{ $pair['right']['subject'] ?? '' }}</td> -->
                                </tr>
                            @endforeach
                        </table>
                        <table class="exam-table">
                            <tr>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Time</th>
                            </tr>
    
                            @foreach ($pairs as $pair)
                                <tr>
                                    <td>{{ $pair['right']['subject'] ?? '' }}</td>
                                    <td>{{ $pair['right']['date'] ?? '' }}</td>
                                    <td>{{ $pair['right']['time'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>



                    <!-- SIGN -->
                    <table class="sign-table">
                        <tr>
                            <td class="center">
                                <div class="sign-line"></div>
                                <div style="border-top:1px solid #000;">Signature of Student</div>
                            </td>
                            <td class="center">
                                <img src="{{ $school->exam_incharge_sign_img }}" height="40"><br>
                                <b>Controller of Examination</b>
                            </td>
                            <td class="center">
                                <img src="{{ $school->principal_sign_img }}" height="40"><br>
                                <b>Principal Signature</b>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>

            @php
                $current = $i + 1;
            @endphp

            {{-- page break / cut line --}}
            @if ($current < $total)
                @if ($current % 2 == 0)
                    <div style="page-break-after: always;"></div>
                @else
                    <div class="cut-line"></div>
                @endif
            @endif
        @endforeach


    </div>
</body>

</html>
