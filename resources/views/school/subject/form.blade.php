<form
    action="{{ request()->has('subject_id') ? route('subjects.update', [request()->subject_id . '?type=' . request()->query('type') . '&exam_type=' . request()->query('exam_type')]) : route('subjects.store') }}"
    method="POST" id="form" enctype="multipart/form-data" class="form-horizontal form-bordered validate frm-create"
    accept-charset="utf-8">
    @csrf
    <div class="form-group col-md-12">
        <label for="subject_id">Subject<span class="text-danger">*</span></label>
        <select class="form-control dropdown-n" width="100%"
            name="{{ request()->has('subject_id') ? 'subject_id_1' : 'subject_id' }}" required
            {{ request()->has('subject_id') ? 'disabled' : '' }}>
            <option value="">Select</option>
            {{-- @foreach ($assign_subject ?? [] as $subject_row)
                <option value="{{ $subject_row->subject->id ?? '' }}" @if (request()->subject_id == $subject_row->subject->id) selected @endif>
                    {{ @$subject_row->subject->name ?? '' }}
                </option>
            @endforeach --}}

            @foreach ($assign_subject ?? [] as $subject_row)
                <option value="{{ $subject_row->id ?? '' }}" @if (request()->subject_id == $subject_row->id) selected @endif>
                    {{ @$subject_row->name ?? '' }}
                </option>
            @endforeach
            
        </select>
    </div>

    @if (request()->has('subject_id'))
        <input type="hidden" name="subject_id" value="{{ request()->subject_id }}">
    @endif
     @if (request()->has('type'))
        <input type="hidden" name="type" value="{{ request()->query('type') }}">
    @endif
     @if (request()->has('exam_type'))
        <input type="hidden" name="exam_type" value="{{ request()->query('exam_type') }}">
    @endif



    <div class="form-group col-md-12">
        <label for="type">Type<span class="text-danger">*</span></label>
        <select class="form-control dropdown-n" width="100%" name="{{ request()->has('type') ? 'type_1' : 'type'}}" required
            {{ request()->has('type') ? 'disabled' : '' }}>
            <option value="">Select</option>
            @foreach ($SubjectType ?? [] as $row)
                <option value="{{ $row['id'] ?? '' }}" @if (request()->query('type') == $row['id']) selected @endif>
                    {{ $row['name'] ?? '' }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-12">
        <label for="exam_type">Exam type<span class="text-danger">*</span></label>
        <select class="form-control dropdown-n" width="100%" name="{{ request()->has('exam_type') ? 'exam_type_1' :'exam_type'}}" required
            {{ request()->has('exam_type') ? 'disabled' : '' }}>
            <option value="">Select</option>
            @foreach ($ExamType ?? [] as $row)
                <option value="{{ $row['id'] ?? '' }}" @if (request()->query('exam_type') == $row['id']) selected @endif>
                    {{ $row['name'] ?? '' }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-12">
        <label for="class_id">Assign Class<span class="text-danger">*</span></label>
        <select class="form-control select2 dropdown-n" width="100%" name="class_id[]" required multiple>
            <option value="">Select</option>
            @foreach (collect($assign_class)->unique('class_id')->values() ?? [] as $class_row)
                <option value="{{ $class_row['class_id'] }}" @if (in_array($class_row['class_id'], explode(',', request('class_ids', '')) ?? [])) selected @endif>
                    {{ $class_row['class_name'] }}
                </option>
            @endforeach
        </select>
    </div>
</form>
