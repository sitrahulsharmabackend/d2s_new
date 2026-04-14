<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <style>
        .modal-header,
        .modal-footer {
            position: sticky;
            background: #fff;
            z-index: 1055;
        }

        .modal-header {
            top: 0;
        }

        .modal-footer {
            bottom: 0;
        }

        .modal-body {
            overflow-y: auto;
            max-height: calc(100vh - 140px);
        }

        label {
            font-weight: 500;
        }

        .btn_class {
            margin-top: 30px
        }
    </style>
    <div class="d-flex align-items-center justify-content-between">
        @include('layouts.breadcrumbs')        
        <div class="item-title">
            <button type="button" data-modal-title="Exam Schedule" {{-- style="margin-top: 35px;" --}}
                class="primary-btn-n btn-sm open-modal modal-trigger "
                data-ajax-url="{{ route('exam-schedule.create') }}" data-id="" id="addNew">
                <i class="fas fa-plus"></i> Add
            </button>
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
                        <div class="form-group col-md-4">
                            <label for="exam_filter">Filter By Exam <span class="text-danger">*</span></label>
                            <select name="exam_filter" id="exam_filter" class="form-control filters dropdown-n">
                                <option value="">Select </option>
                                @foreach ($assign_exam as $row)
                                    @if (@$row->exam->name)
                                        <option value="{{ $row->exam->id }}">{{ $row->exam->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>


                        <div class="form-group col-md-4">
                            <label for="wise_filter">Filter Wise By <span class="text-danger">*</span></label>
                            <select name="wise_filter" id="wise_filter" class="form-control filters dropdown-n">
                                <option value="1" selected>Date</option>
                                <option value="2">Class</option>
                            </select>
                        </div>

                        <div class="form-group col-md-4 d-none date_div">
                            <label for="date_filter">Filter By Date <span class="text-danger">*</span></label>
                            <input class="form-control filters input-n" name="date_filter" id="date_filter" type="date">
                        </div>

                        <div class="form-group col-md-4 d-none class_div">
                            <label for="class_filter">Filter By Class <span class="text-danger">*</span></label>
                            <select name="class_filter" id="class_filter" class="form-control filters dropdown-n">
                                <option value="">Select</option>
                                @foreach ($assign_class as $class_row)
                                    <option value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] }}">
                                        {{ $class_row['class_section_name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table"
                            data-filter2="class_filter,exam_filter,date_filter,wise_filter" id="table_ajax"
                            data-ajax_url="{{ route('exam-schedule.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false"
                                        data-searchable="false">Sl</th>
                                    <th data-name="exam_schedule" id="column_1" data-orderable="false" data-searchable="false">Date</th>
                                    <th data-name="subject_id" id="column_2" data-orderable="false" data-searchable="false">Subject (Exam Type)
                                    <th data-name="class_id" id="column_3" data-orderable="false" data-searchable="false">Class</th>
                                    </th>
                                    {{-- <th data-name="status" data-orderable="false" data-searchable="false">Status</th>
                                    <th data-name="action" data-orderable="false" data-searchable="false">Action</th> --}}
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
            ClassTable.init();
        });
    </script>
    @include('school.exam-schedule.modal')
</x-app-layout>
