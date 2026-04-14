<form action="{{ isset($id) ?  route('exam-max-marks.update',$id) : route('exam-max-marks.store') }}" method="POST" id="form-container" enctype="multipart/form-data"
    class="form-horizontal form-bordered validate frm-create " accept-charset="utf-8">
    @csrf
    @php
        $key = '';
        if(isset($id)){
            $key = $row->class_id.'_'.$row->section_id;
        }
    @endphp
    @if($key != '')
    <input type="hidden" name="class_id" id="hidden_class_id" value="{{ $key }}">
    <input type="hidden" name="exam_id" id="hidden_exam_id" value="{{ $row->exam_id }}">
    <input type="hidden" name="id" id="edit_form" value="{{ $row->id }}">
    @endif
    <input type="hidden" name="edit_max_marks" id="edit_max_marks" value="YES">
    <div class="form-row">
        <div class="form-group col-md-12">
            <label for="class_id">Class <span class="text-danger">*</span></label>
            <select name="class_id" id="class_id" @if(isset($id)) disabled @endif class="form-control dropdown-n" data-ajax-url="{{ route('exam-max-marks.getExamsByClass') }}" data-target="#exam_id" data-type="select" data-remove=".add_more" data-param="class_id" required>
                <option value="">Select</option>
                @foreach ($assign_class ?? [] as $class_row)
                    @php
                        $class_key = $class_row['class_id']."_".$class_row['section_id'] ?? 0;
                    @endphp
                    <option value="{{  $class_key }}" @if($key == $class_key) selected @endif
                        data-section-id="{{ $class_row['section_id'] }}">
                        {{ $class_row['class_section_name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-12">
            <label for="exam_id">Exam <span class="text-danger">*</span></label>
            <select name="exam_id" id="exam_id" @if(isset($id)) disabled @endif class="form-control dropdown-n" data-ajax-url="{{ route('exam-max-marks.getExamsBySubject') }}" data-target=".add_more" data-remove=".add_more" data-type="html" data-param="exam_id" required>
                <option value="">Select</option>

            </select>
        </div>
    </div>
    {{-- <div class="form-row  d-flex align-items-center"> --}}
        <table class="table mt-3 table-bordered table-lg text-center">
    <thead>
        <th>#</th>
        <th>Subject (Type)</th>
        <th>Max Marks</th>
    </thead>
    <tbody class="add_more">
        <tr><td colspan="3">No data Found</td></tr>
    </tbody>
</table>

    {{-- </div> --}}
</form>

