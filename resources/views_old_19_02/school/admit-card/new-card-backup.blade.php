<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admit Card</title>

    <style>
        @page {
            size: A4;
            margin: 10px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
        }

        /* .page {
            page-break-after: auto;
        }

        .page:not(:last-child) {
            page-break-after: always;
        } */

        .page {
            height: 1122px;
        }

        .admit-card {
            height: 525px;
            box-sizing: border-box;
            border: 2px solid #000;
            padding: 6px;
            margin-bottom: 0;
            position: relative;
            overflow: hidden;
        }



        /* ONE ADMIT CARD */
        /* .admit-card {
            border: 2px solid #000;
            padding: 6px;
            margin-bottom: 8px;
            position: relative;
            overflow: hidden;
        } */

        /*
.page-break {
    page-break-after: always;
} */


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
            border-collapse: collapse;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 4px;
            vertical-align: top;
        }

        .header td {
            border: none;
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
            font-size: 17px;
            font-weight: bold;
        }

        .school-sub {
            text-align: center;
            font-size: 11px;
        }

        .right-box {
            width: 150px;
            font-size: 12px;
        }

        .title-center {
            text-align: center;
            font-weight: bold;
            padding: 4px;
            background: #f2f2f2;
        }

        /* SIGN */
        .sign-line {
            height: 35px;
        }

        .center {
            text-align: center;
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
                                <b>Exam Roll No:</b> {{ $student->roll_no }} <br>
                                <b>Class:</b> {{ $class_name }}
                            </td>
                        </tr>
                    </table>

                    <!-- STUDENT INFO -->
                    <table>
                        <tr>
                            <td><b>Name</b></td>
                            <td>{{ $student->name }}</td>
                            <td rowspan="4" style="width:100px; text-align:center;">
                                <img src="{{ $student->photo }}" class="student-photo">
                            </td>
                        </tr>
                        <tr>
                            <td><b>Father Name</b></td>
                            <td>{{ $student->father_name }}</td>
                        </tr>
                        <tr>
                            <td><b>Mother Name</b></td>
                            <td>{{ $student->mother_name }}</td>
                        </tr>
                        <tr>
                            <td><b>SR No</b></td>
                            <td>{{ $student->sr_no_auto_start }}</td>
                        </tr>

                        <tr>
                            <td colspan="3">
                                <b>Note:</b> Please deposit your dues before half yearly exam.
                                * All necessary items which related to exam is compulsory to bring.
                                * Permission later is compulsory for exam.
                            </td>
                        </tr>
                    </table>

                    <!-- TITLE -->
                    <div class="title-center">Examination Programme for {{$exam_name}}</div>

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

                        usort($examList, function($a, $b) {
    // Combine date + start time for comparison
    $dateTimeA = \Carbon\Carbon::createFromFormat('d-m-Y h:i A', $a['date'] . ' ' . explode(' - ', $a['time'])[0]);
    $dateTimeB = \Carbon\Carbon::createFromFormat('d-m-Y h:i A', $b['date'] . ' ' . explode(' - ', $b['time'])[0]);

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

                    <table>
                        <tr>
                            <th style="width:16.66%; height:10px;">Subject</th>
                            <th style="width:16.66%; height:10px;">Date</th>
                            <th style="width:16.66%; height:10px;">Time</th>
                            <th style="width:16.66%; height:10px;">Subject</th>
                            <th style="width:16.66%; height:10px;">Date</th>
                            <th style="width:16.66%; height:10px;">Time</th>
                        </tr>

                        @foreach ($pairs as $pair)
                            <tr>
                                <td style="width:16.66%; height:10px;">{{ $pair['left']['subject'] ?? '' }}</td>
                                <td style="width:16.66%; height:10px;">{{ $pair['left']['date'] ?? '' }}</td>
                                <td style="width:16.66%; height:10px;">{{ $pair['left']['time'] ?? '' }}</td>
                                <td style="width:16.66%; height:10px;">{{ $pair['right']['date'] ?? '' }}</td>
                                <td style="width:16.66%; height:10px;">{{ $pair['right']['time'] ?? '' }}</td>
                                <td style="width:16.66%; height:10px;">{{ $pair['right']['subject'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </table>



                    <!-- SIGN -->
                    <table>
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

            {{-- LAST RECORD KE BAAD KUCH NAHI --}}
            @if ($current < $total)
                @if (($i + 1) % 2 == 0)
                    <div style="page-break-after: always;"></div>
                @else
                    <div class="cut-line"></div>
                @endif
            @endif
        @endforeach


    </div>
</body>

</html>
