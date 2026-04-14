<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Exam Permission Card</title>

    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .page {
            width: 100%;
            height: 100%;
        }

        .card {
            width: 100%;
            height: 48%;
            border: 1px solid #000;
            padding: 10px;
            box-sizing: border-box;
            margin-bottom: 10px;
            position: relative;
            overflow: hidden;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 300px;
            opacity: 0.08;
            transform: translate(-50%, -50%);
            z-index: 0;
        }

        .content {
            position: relative;
            z-index: 1;
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }

        .logo {
            position: absolute;
            left: 10px;
            top: 10px;
            width: 60px;
        }

        .student-photo {
            position: absolute;
            right: 10px;
            top: 10px;
            width: 80px;
            height: 90px;
            border: 1px solid #000;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .info-table td {
            padding: 3px;
            border: 1px solid #000;
        }

        .exam-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 11px;
        }

        .exam-table th, .exam-table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }

        .footer {
            margin-top: 15px;
            width: 100%;
        }

        .sign-box {
            width: 45%;
            display: inline-block;
            text-align: center;
        }

        .sign-box img {
            height: 40px;
        }

    </style>
</head>
<body>

@foreach($students->chunk(2) as $pair)
    <div class="page">

        @foreach($pair as $student)

            @php
                $rows = $scheduleSubjects
                    ->where('class_id', $student->class_id)
                    ->where('section_id', $student->section_id);
            @endphp

            <div class="card">

                {{-- Watermark --}}
                @if(!empty($school->watermark))
                    <img class="watermark" src="{{ public_path('uploads/schools/'.$school->watermark) }}">
                @endif

                <div class="content">

                    {{-- Logo --}}
                    @if(!empty($school->logo))
                        <img class="logo" src="{{ public_path('uploads/schools/'.$school->logo) }}">
                    @endif

                    {{-- Student Photo --}}
                    @if(!empty($student->photo))
                        <img class="student-photo" src="{{ public_path('uploads/students/'.$student->photo) }}">
                    @endif

                    {{-- Header --}}
                    <div class="header">
                        <div class="title">{{ $school->name ?? 'SCHOOL NAME' }}</div>
                        <div>{{ $school->address ?? '' }}</div>
                        <div><strong>EXAM PERMISSION CARD</strong></div>
                    </div>

                    {{-- Student Info --}}
                    <table class="info-table">
                        <tr>
                            <td><strong>Student Name</strong></td>
                            <td>{{ $student->name }}</td>
                            <td><strong>SR No</strong></td>
                            <td>{{ $student->sr_no_auto_start }}</td>
                        </tr>
                        <tr>
                            <td><strong>Father Name</strong></td>
                            <td>{{ $student->father_name }}</td>
                            <td><strong>Mother Name</strong></td>
                            <td>{{ $student->mother_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Class</strong></td>
                            <td>{{ $student->class_id }}</td>
                            <td><strong>Section</strong></td>
                            <td>{{ $student->section_id }}</td>
                        </tr>
                    </table>

                    {{-- Exam Table --}}
                    <table class="exam-table">
                        <tr>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Time</th>
                        </tr>

                        @foreach($rows as $row)
                            @php
                                $schedule = $examSchedules[$row->exam_schedule_id] ?? null;
                            @endphp

                            @if($schedule)
                                <tr>
                                    <td>{{ $subjects[$row->subject_id] ?? '' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($schedule->exam_date)->format('d-m-Y') }}</td>
                                    <td>{{ $schedule->time_from }} - {{ $schedule->time_to }}</td>
                                </tr>
                            @endif
                        @endforeach

                    </table>

                    {{-- Footer --}}
                    <div class="footer">
                        <div class="sign-box">
                            @if(!empty($school->sign_controller))
                                <img src="{{ public_path('uploads/schools/'.$school->sign_controller) }}">
                            @endif
                            <div>Exam Controller</div>
                        </div>

                        <div class="sign-box" style="float:right;">
                            @if(!empty($school->sign_principal))
                                <img src="{{ public_path('uploads/schools/'.$school->sign_principal) }}">
                            @endif
                            <div>Principal</div>
                        </div>
                    </div>

                </div>
            </div>

        @endforeach

    </div>
@endforeach

</body>
</html>
