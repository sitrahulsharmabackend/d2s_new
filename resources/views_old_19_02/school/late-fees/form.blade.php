<form action="{{ route('late-fees.create') }}" method="POST" id="feesCollect" enctype="multipart/form-data"
    class="form-horizontal form-bordered validate frm-create" accept-charset="utf-8">
    @csrf

    {{-- <div class="form-row"> --}}
    <div class="form-group col-md-12">
        <label for="class_id">Assign Class<span class="text-danger">*</span></label>
        <select class="form-control late-fees change_replace class_by_students dropdown-n"
            data-ajax-search-url="{{ route('late-fees.classByStudent') }}" width="100%" name="class_id" required>
            <option value="">Select</option>
            @foreach (collect($assign_class)->unique('class_id')->values() ?? [] as $class_row)
                <option value="{{ $class_row['class_id'] }}">
                    {{ $class_row['class_name'] }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Class</th>
                    <th>Installments</th>
                    <th>Due Date</th>
                    <th>Late Fees</th>
                </tr>
            </thead>
            <tbody class="remove_html_student">
              
            </tbody>
        </table>
    </div>


    {{-- <div class="container remove_html_student">


    </div> --}}
</form>
