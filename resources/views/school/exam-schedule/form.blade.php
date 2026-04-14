<form action="{{ route('exam-schedule.store') }}" method="POST" id="form-container" enctype="multipart/form-data"
    class="form-horizontal form-bordered validate frm-create " accept-charset="utf-8">
    @csrf
    <div class="form-row">
        <div class="form-group col-md-12">
            <label for="exam_id">Exam <span class="text-danger">*</span></label>
            <select name="exam_id" id="exam_id" class="form-control dropdown-n" required>
                <option value="">Select</option>
                @foreach ($assign_exam as $row)
                @if (@$row->exam->name)
                    <option value="{{$row->exam->id}}">{{$row->exam->name}}</option>
                    @endif
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="exam_date">Exam Date <span class="text-danger">*</span></label>
            <input type="date" name="exam_date" id="exam_date" class="form-control input-n" required>
        </div>
        <div class="form-group col-md-3">
            <label for="time_from">From time <span class="text-danger">*</span></label>
            <input type="time" name="time_from" id="time_from" class="form-control input-n" required>
        </div>
        <div class="form-group col-md-3">
            <label for="time_from">End to <span class="text-danger">*</span></label>
            <input type="time" name="time_to" id="time_to" class="form-control input-n" required>
        </div>
    </div>
    <div class="form-row add_more d-flex align-items-center">
        <div class="form-group col-md-6">
            <label for="subject_id">Subject <span class="text-danger">*</span></label>
            <select name="subject_id[]"  class="form-control  subject-select dropdown-n" required>
                <option value="">Select</option>
                @foreach ($assign_subject as $row)
                    @if (@$row->subject->name)
                    <option value="{{$row->subject->id}}">{{$row->subject->name}}</option>
                    @endif
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-6">
            <label for="exam_type">Exam Type <span class="text-danger">*</span></label>
            <select name="exam_type[]"  class="form-control dropdown-n" required>
                <option value="">Select</option>
                @foreach ($exam_type as $row)
                    <option value="{{$row['id']}}">{{$row['name']}}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-11">
            <label for="class_id">Class <span class="text-danger">*</span></label>
            <select name="class_id[][]"  class="form-control select2 class-select dropdown-n" multiple required>
                @foreach ($assign_class as $class_row)
                <option
                    value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] }}">
                    {{ $class_row['class_section_name'] }}
                </option> 

                @endforeach
                {{-- <option ></option> --}}
            </select>
        </div>
        <div class="form-group col-md-1 align-items-end  btn_class">
            <button type="button" name="add" class="add-btn  btn btn-success"><i class="fas fa-plus"></i></button>
        </div>
    </div>
</form>

<script>
    window.classAssign = @json($assign_class);
    window.assign_subject = @json($assign_subject);
    window.exam_type = @json($exam_type);
</script>

