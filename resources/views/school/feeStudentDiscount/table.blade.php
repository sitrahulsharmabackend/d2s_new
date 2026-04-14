@if ($students->isEmpty())
    <tr>
        <td colspan="8" class="text-center">No data found</td>
    </tr>
@endif

@foreach ($students as  $student)
    @php
        $assignments = collect($student)['fee_assignments'] ?? collect();
        $i = $loop->iteration;
    @endphp
    @foreach ($assignments as $assignment)
        @if ($loop->iteration == 1)
            <tr id="{{ $student['id'] }}" class="class_{{ $student['id'] }}">

                <td rowspan="{{ count($assignments) }}">{{ $i }}.</td>
                <!-- Rowspan applied to student number -->
                <td rowspan="{{ count($assignments) }}">
                    <strong>{{ $student['name'] }}</strong> <small>({{ $student['father_name'] }})</small>
                </td>
            @else
            <tr class="class_{{ $student['id'] }}">
        @endif
        <td><span class="">{{ $assignment['fee_type_name'] }}</span></td>
        <td>{{ $assignment['amount'] }}</td>
        <td>{{ $assignment['collect_amount'] }}</td>
        <td>{{ $assignment['due_amount'] }}</td>
        <td>
            <input type="text" class="form-control input-n"
                name="discounts[{{ $student['class_id'] }}][{{ $student['section_id'] }}][{{ $assignment['fees_id'] }}][{{ $student['id'] }}]"
                value="{{ $assignment['discount'] }}"
                oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\D/g, '') || 0, 10), 0), {{ $assignment['due_amount'] + $assignment['discount'] }});">
        </td>
        @if ($loop->iteration == 1)
            <td rowspan="{{ count($assignments) }}"><button class="btn btn-success btn-save-student"
                    data-tr-id="{{ $student['id'] }}" data-section-id="{{ $student['class_id'] }}"
                    data-class-id="{{ $student['section_id'] }}"
                    data-action="{{ route('fees-discount.setFeesAmountToStudent') }}">Save</button>
            </td>
        @endif
        </tr>
    @endforeach
@endforeach
