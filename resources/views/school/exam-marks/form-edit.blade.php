@if ($students->isNotEmpty())

    @foreach ($students as $row)
        @php
            // Check if marks exist for this student
            $oldMarks = $assigned->has($row->id) ? $assigned[$row->id]->marks : '';
            $oldType = $assigned->has($row->id) ? $assigned[$row->id]->type : 1; // default None = 1
        @endphp
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->roll_no }}</td>
            <td>{{ $row->name . ($row->father_name ? " ($row->father_name)" : '') }}</td>
            <td><input
                    oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\D/g, '') || 0, 10), 0),{{ $max_marks }});"
                    type="text" name="students[{{ $row->id }}]" class="form-control input-n" value="{{ $oldMarks }}">
            </td>
            <td> <select class="form-control dropdown-n" name="student_type[{{ $row->id }}]">
                    <option value="1" {{ $oldType == 1 ? 'selected' : '' }}>None</option>
                    <option value="2" {{ $oldType == 2 ? 'selected' : '' }}>Absent</option>
                    <option value="3" {{ $oldType == 3 ? 'selected' : '' }}>Medical Leave</option>
                </select>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="5" class="text-center">No Data Found.</td>
    </tr>
@endif
