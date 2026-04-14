<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <style>
        #studentForm .form-group label {
            font-weight: 500;
        }

        #studentForm h5 {
            color: #007bff;
            font-size: 1.05rem;
        }
    </style>
    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
        <div class="item-title">
            <button type="button" class="btn btn-success btn-sm open-student-modal modal-trigger primary-btn-n"
                data-id="">
                <i class="fas fa-plus"></i> Add Student
            </button>

            <button type="button" class="btn btn-success btn-sm open-upload-modal modal-trigger primary-btn-n"
                data-id="" data-ajax_url="{{ route('student.upload') }}">
                <i class="fas fa-plus"></i> Upload Students
            </button>
            <a href="{{ url('assets/sample/students.csv') }}" class="btn btn-danger modal-trigger primary-btn-n">
                Sample Excel Downlaod
            </a>
        </div>
    </div>
    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <!-- <div class="heading-layout1">
                        <div class="item-title">
                            <h3>List</h3>
                        </div>                        
                    </div> -->
                    <div class="row">
                        <div class="form-group form-group-n col-md-6">
                            <label for="class_filter">Filter By Class <span class="text-danger">*</span></label>
                            <select name="class_filter" id="class_filter" class="form-control filters dropdown-n">
                                <option value="">Select Class</option>
                                @foreach (collect($Class)->unique('class_id') as $class)
                                    <option value="{{ data_get($class, 'class_id') }}">
                                        {{ data_get($class, 'class_name') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group form-group-n col-md-6">
                            <label for="section_filter">Filter By Section <span class="text-danger">*</span></label>
                            <select name="section_filter" id="section_filter" class="form-control filters dropdown-n">
                                <option value="">Select Section</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table table-n"
                            data-filter2="class_filter,section_filter" data-method-type="POST" data-id=""
                            id="table_ajax" data-ajax_url="{{ route('student.ajax') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false"
                                        data-searchable="false">Sl</th>
                                    <th data-name="sr_no_auto_start">SR No.</th>
                                    <th data-name="name">Name</th>
                                    <th data-name="token_no">Username</th>
                                    <th data-name="dob">Password</th>
                                    <th data-name="status">Status</th>
                                    <th data-name="action">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(function() {
            window.class_section_data = @json($Class);
            ClassTable.init();
        });
    </script>
    @include('school.students.modal')
    @include('school.students.upload-modal')
    {{-- @include('school.students.modal') --}}

</x-app-layout>
