<form action="{{ isset($id) ? route('staff.update', $row->id) : route('staff.store') }}"
      method="POST" enctype="multipart/form-data"
      class="form-horizontal form-bordered validate frm-create">

    @csrf

    @if (isset($id))
        <input type="hidden" name="method_form" value="EDIT">
        <input type="hidden" name="id" value="{{ $row->user_id }}">
    @else
        <input type="hidden" name="method_form" value="CREATE">
    @endif

    @php $row = $teacher ?? null; @endphp

    <div id="permission-wrapper">

        @php
        $hideClassDropdown = [
            'school' => ['student'], 
            'class' => ['homework', 'attendance', 'subject_teacher','class_timetable'], 
            'exam' => ['exam_schedule', 'exam_max_marks','exam_marks'], 
            'report' => ['class_report'], 
        ];
        @endphp

        @foreach($menuChildren as $type => $pages)
        <div class="permission-block">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h4 class="mb-0">{{ ucfirst($type) }}</h4>

                <label>
                    <input type="checkbox" class="select-all-module"> Select All
                </label>
            </div>

            <!-- Table -->
            <table class="table table-bordered permission-table">
                <thead>
                    <tr>
                        <th>All</th>
                        <th>Page</th>
                        <th>Permission</th>
                        <!-- <th>Create</th>
                        <th>Edit</th>
                        <th>Delete</th> -->
                        <th>Class</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($pages as $key => $label)
                    <tr>
                        <!-- Row Select -->
                        <td>
                            <input type="checkbox" class="row-select">
                        </td>

                        <!-- Page Name -->
                        <td class="text-left">{{ $label }}</td>

                        <!-- Permissions -->
                        {{-- @foreach(['view','add','edit','delete'] as $perm)--}}
                        @foreach(['view'] as $perm)
                        <td>
                            <input type="checkbox"
                                   class="access-checkbox"
                                   value="{{ $perm }}"
                                   name="permission[{{ $type }}][{{ $key }}][access][]"
                                   {{ in_array($perm, $permissionData[$type][$key]['access'] ?? []) ? 'checked' : '' }}>
                        </td>
                        @endforeach

                        <!-- Class -->
                        <td>
                            @if((isset($hideClassDropdown[$type]) && in_array($key, $hideClassDropdown[$type])))
                            <select name="permission[{{ $type }}][{{ $key }}][class][]"
                                    multiple
                                    class="form-control select2 class-select">

                                @foreach($Class ?? [] as $c)
                                <option value="{{ $c['class_section_id'] }}"
                                    {{ in_array($c['class_section_id'], $permissionData[$type][$key]['class'] ?? []) ? 'selected' : '' }}>
                                    {{ $c['class_section_name'] }}
                                </option>
                                @endforeach

                            </select>
                             @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
        @endforeach

    </div>

    <!-- <button type="submit" class="btn btn-primary">Save</button> -->
</form>
<style>
.permission-block {
    border: 1px solid #ddd;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 6px;
    background: #fff;
}

.permission-table th {
    background: #f1f3f5;
    text-align: center;
}

.permission-table td {
    text-align: center;
    vertical-align: middle;
}

.permission-table td.text-left {
    text-align: left;
}

.permission-block h4 {
    font-weight: 600;
}
</style>
<script>
$(document).ready(function(){

    // Module Select All
    $(document).on('change', '.select-all-module', function () {
        let block = $(this).closest('.permission-block');
        block.find('.access-checkbox, .row-select').prop('checked', this.checked);
    });

    // Row Select
    $(document).on('change', '.row-select', function () {
        let row = $(this).closest('tr');
        row.find('.access-checkbox').prop('checked', this.checked);
    });

    // Auto check VIEW if other selected
    $(document).on('change', '.access-checkbox', function () {
        let row = $(this).closest('tr');

        if ($(this).val() !== 'view' && $(this).is(':checked')) {
            row.find('input[value="view"]').prop('checked', true);
        }

        toggleClassDropdown(row);
    });

    // Enable/Disable class dropdown
    function toggleClassDropdown(row) {
        let checked = row.find('.access-checkbox:checked').length > 0;
        row.find('.class-select').prop('disabled', !checked);
    }

    // Initial load check
    $('.permission-table tbody tr').each(function(){
        toggleClassDropdown($(this));
    });

});
</script>