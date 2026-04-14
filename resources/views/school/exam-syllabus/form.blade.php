<form action="{{ isset($id) ? route('exam-syllabus.update', $row->id) : route('exam-syllabus.store') }}#create"
    method="POST" enctype="multipart/form-data" class="form-horizontal form-bordered validate frm-create"
    accept-charset="utf-8">
    @csrf

    @if($id)
    <input type="hidden" value="EDIT" name="method_form">
    @endif


    <div class="form-group">
        <label>Class<span class="text-danger">*</span></strong></label>
        <select class="form-control {{ !$row ? 'select2' : '' }} dropdown-n" name="class"
            @if ($id) disabled @endif>
            <option value="" data-section-id="" selected>Select</option>
            @foreach ($assign_class as $class_row)
                @php
                    $is_selected =
                        $row &&
                        $class_row['class_id'] === $row->class_id &&
                        $class_row['section_id'] === $row->section_id;
                @endphp
                <option @selected($is_selected)
                    value="{{ $class_row['class_id'] . '_' . $class_row['section_id'] }}">
                    {{ $class_row['class_section_name'] }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label><strong>Title<span class="text-danger">*</span></strong></label>
        <input type="text" name="title" id="title" class="form-control input-n" value="{{ @$row->title ?? '' }}">
    </div>

    <!-- ===== Message Section ===== -->
    <div class="form-group">
        <label><strong>Description <span class="text-danger">*</span></strong></label>
        <textarea name="description" id="editor" class="form-control textarea-n" rows="6">{{ @$row->description ?? '' }}</textarea>
    </div>

</form>
