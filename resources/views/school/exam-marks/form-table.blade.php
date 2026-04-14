    @foreach ($subjects as $row)
        @php
            $key = $row->subject_id . '_' . $row->exam_type;
            $oldMarks = $marksBySubject->has($key) ? $marksBySubject[$key]->max_marks : 0;
        @endphp

        @if ($marksBySubject->has($key))
            <option data-value="{{ $oldMarks }}" value="{{ $key }}">{{ $row->subject_name }}
                ({{ \App\Enums\ExamAllType::nameById($row->exam_type) }})</option>
        @endif
    @endforeach
