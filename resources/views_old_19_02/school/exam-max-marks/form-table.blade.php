@if ($subjects)
    @php $i = 1;@endphp
    @foreach ($subjects as $row)
        @php
            $key = $row->subject_id . '_' . $row->exam_type;
            $oldMarks = $marksBySubject->has($key) ? $marksBySubject[$key]->max_marks : 0;
        @endphp
        @if ($id)
            @if ($marksBySubject->has($key))
                <tr>
                    <td>{{ $i }}</td>
                    <td>{{ $row->subject_name }} ({{ \App\Enums\ExamAllType::nameById($row->exam_type) }})</td>
                    <td><input
                            oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\D/g, '') || 0, 10), 0));"
                            type="text" name="max_marks[{{ $id }}]" class="form-control input-n"
                            value="{{ $oldMarks }}"></td>
                </tr>
                @php $i++;@endphp
            @endif
        @else
                <tr>

            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->subject_name }} ({{ \App\Enums\ExamAllType::nameById($row->exam_type) }})</td>
            <td><input oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\D/g, '') || 0, 10), 0));"
                    type="text" name="max_marks[{{ $row->subject_id }}][{{ $row->exam_type }}]" class="form-control input-n"
                    value="{{ $oldMarks }}"></td>
                </tr>

        @endif
    @endforeach
@else
    <tr>
        <td colspan="3">No data Found</td>
    </tr>
@endif
