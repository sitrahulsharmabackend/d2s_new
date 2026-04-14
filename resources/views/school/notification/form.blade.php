<form action="{{ route('notification.store') }}#create" method="POST" enctype="multipart/form-data"
    class="form-horizontal form-bordered validate frm-create" accept-charset="utf-8">
    @csrf


    <div class="form-row">
        <div class="form-group col-md-12">
            <label for="recipient_type"><strong>Send For<span class="text-danger">*</span></strong></label>
            <select name="recipient_type" id="recipient_type" class="form-control dropdown-n">
                <option value="">Select</option>

                @foreach ($recipient_type as $row)
                    <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                @endforeach

            </select>
        </div>

        <div class="form-group col-md-12 staff">
            <label for="staff_ids"><strong>Staff<span class="text-danger">*</span></strong></label>
            <select name="filters[staff_ids][]" id="staff_ids" class="form-control select2 dropdown-n" multiple="multiple">
                <option value="ALL">All Select</option>
                @foreach ($teacher_list as $row)
                    <option value="{{ $row->id }}">{{ $row->first_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-12 class_wise">
            <label for="class_wise"><strong>Class Wise<span class="text-danger">*</span></strong></label>
            <select name="filters[class_ids][]" id="class_wise" class="form-control  select2 dropdown-n" multiple="multiple">
                <option value="">Select Class</option>
                @foreach ($class_List ?? [] as $class_row)
                    <option value="{{ $class_row['class_id'] }}">
                        {{ $class_row['class_name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-12 student">
            <label for="student_class_ids"><strong>Class<span class="text-danger">*</span></strong></label>
            <select name="filters[student_class_ids]" id="student_class_ids"
                data-ajax-search-url="{{ route('notification.filters') }}" class="form-control dropdown-n">
                <option value="">Select Class</option>
                @foreach ($class_List ?? [] as $class_row)
                    <option value="{{ $class_row['class_id'] }}">
                        {{ $class_row['class_name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-12 student">
            <label for="student_ids"><strong>Student<span class="text-danger">*</span></strong></label>
            <select name="filters[student_ids][]" id="student_ids" class="form-control select2 dropdown-n" multiple="multiple">
                <option value="">Select</option>
            </select>
        </div>

        <div class="form-group col-md-12 hostel_student">
            <label for="hostel_student"><strong>Hostels<span class="text-danger">*</span></strong></label>
            <select name="filters[hostel_ids][]" id="hostel_student" class="form-control select2 dropdown-n" multiple="multiple">
                <option value="ALL">All Hostels</option>
                @foreach ($hostel_list as $row)
                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                @endforeach

            </select>
        </div>

        <div class="form-group col-md-12 transport_student">
            <label for="recipient_type"><strong>Bus<span class="text-danger">*</span></strong></label>
            <select name="filters[bus_ids][]" id="recipient_type" class="form-control select2 dropdown-n" multiple="multiple">
                <option value="ALL">All Bus</option>
                @foreach ($bus_list as $row)
                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-12">
            <label for="send_via"><strong>Send VIA<span class="text-danger">*</span></strong></label>
            <select name="send_via" id="send_via" class="form-control dropdown-n">
                <option value="">Select</option>

                @foreach ($send_via as $row)
                    <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                @endforeach

            </select>
        </div>


        <div class="form-group col-md-12">
            <label for="mode"><strong>Type<span class="text-danger">*</span></strong></label>
            <select name="mode" id="mode" class="form-control dropdown-n">
                <option value="">Select</option>
                @foreach ($mode as $row)
                    <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                @endforeach

            </select>
        </div>

        <div class="form-group col-md-12">
            <label for="message_by"><strong>Message BY<span class="text-danger">*</span></strong></label>
            <select name="message_by" id="message_by" class="form-control dropdown-n">
                <option value="TEMPLATE">TEMPLATE</option>
                <option value="WITHOUT_TEMPLATE">Without Template</option>
            </select>
        </div>

        <div class="form-group col-md-12 template">
            <label for="template_id"><strong>Template<span class="text-danger">*</span></strong></label>
            <select name="template_id" id="template_id" class="form-control dropdown-n">
                <option value="">Select</option>
                @foreach ($templates_list as $row)
                    <option value="{{ $row['id'] }}" data-html="{{ $row['message'] }}">{{ $row['name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-12 without_template">
            <label for="message"><strong>Message<span class="text-danger">*</span></strong></label>
            <textarea name="message" id="message" class="form-control textarea-n" rows="6"></textarea>
        </div>
        <div class="form-group col-md-12">
            <label for="title"><strong>Title<span class="text-danger">*</span></strong></label>
            <input name="title" id="title" class="form-control input-n">
        </div>

        <div class="form-group col-md-12">
            <label for="Preview"><strong>Preview</strong></label>
            <div class="preview border " id="Preview">
            </div>
        </div>

    </div>
</form>
