@if ($students)
   
    @php
        $student = collect($students) ?? null;
        $assignments = $student['fee_assignments'] ?? collect();
    @endphp
     <div class="card shadow-sm mb-3">
            <div class="card-header bg-info text-white">
                    Current Session ({{ $student['session_name'] ?? '' }})
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="session-details-row">
                             <strong class="text-highlight">Name:</strong>
                             <span>{{ $student['name'] }}</span>
                        </div>
                        <div class="session-details-row">
                             <strong class="text-highlight">F'Name:</strong>
                             <span>{{ $student['father_name'] }}</span>
                        </div>

                        <div class="session-details-row">
                            <strong>Class:</strong> <span>{{ $student['class_name'] }}</span>
                        </div>

                        <div class="session-details-row">
                            <strong>Mother's Name:</strong> <span>{{ $student['mother_name'] }}</span>
                        </div>

                        <div class="session-details-row">
                            <strong>Roll No:</strong> <span>{{ $student['roll_no'] }}</span>
                        </div>

                        <div class="session-details-row">
                             <strong>Sr No:</strong> <span>{{ $student['sr_no'] }}</span>
                        </div>

                        <div class="session-details-row">
                            <strong>DOB:</strong> <span>{{ $student['dob'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
@endif
