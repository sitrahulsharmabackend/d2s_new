<form action="{{ route('fees-collection.create') }}" method="POST" id="feesCollect" enctype="multipart/form-data"
    class="form-horizontal form-bordered validate frm-create form-n" accept-charset="utf-8" >
    <div class="row">
        <div class="col-md-4">
            <input type="hidden" name="student_id_1" value="">
            <input type="hidden" name="class_id_1"  value="">
            <div class="row">
                <div class="col-md-12 d-none">
                    <div class="form-group">
                        <label for="search_by">Type<span class="text-danger">*</span></label>
                        <select class="form-control change_replace search_by dropdown-n"
                            width="100%" name="search_by" required>
                            <option value="1">By Search</option>
                            <option value="2">By Selection</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-12 search_by_class">
                    <div class="form-group">
                        <label for="class_id">Assign Class<span class="text-danger">*</span></label>
                        <select class="form-control  change_replace class_by_students dropdown-n"
                            data-ajax-search-url="{{ route('fees-collection.classByStudent') }}" width="100%" name="class_id" required>
                            @foreach ($assign_class ?? [] as $class_row)
                                <option value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] ?? 0 }}"
                                    data-section-id="{{ $class_row['section_id'] }}">
                                    {{ $class_row['class_section_name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-12 search_by_class">
                    <div class="form-group">
                        <label for="warden_name">Students<span class="text-danger">*</span></label>
                        <select class="form-control  change_replace student_by_details dropdown-n"
                            data-ajax-url="{{ route('fees-collection.studentByAmount') }}" width="100%" name="student_id" required>
                            <option value="">No students found</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-12 search_by_search">
                    <div class="form-group">
                        <label>Search<span class="text-danger">*</span></label>
                        <input type="text" id="search" class="form-control input-n"
                            data-ajax-search-url="{{ route('searchByStudent') }}" placeholder="Search student by name..."
                            data-ajax-url="{{ route('fees-collection.studentByAmount') }}">
                        <ul class="list-group" id="userList"></ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div id="student_card_section"></div>
                </div>
            </div>
        </div>
         <div class="col-md-8 mt-3">
            <div id="fees_section"></div>
        </div>
        <!-- <div class="col-md-8" id="remove_html_student"></div> -->
    </div>
</form>
<style></style>
