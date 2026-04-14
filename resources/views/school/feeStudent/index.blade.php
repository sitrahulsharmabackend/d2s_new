<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <style>
        .fees-type-item {
            border: 1px solid #ccc;
            padding: 5px 11px;
            margin-bottom: 4px;
            border-radius: 44px;
            background-color: #f8f9fa;
            font-size: 12px;
        }
        .fees-type-label{
        white-space: nowrap;
        }

    </style>
    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
        <div class="form-group d-flex align-items-center">
            <label for="session" style="width: 75%;">Current Session</label>
            <input type="text" name="session_name_amount" class="form-control input-n" value="{{ $session->name ?? '' }}"
                readonly>
                <input type="hidden" data-ajax-url="{{ route('fees.sessionByClass') }}" data-action="1" id="session"
                    name="session_id" class="form-control  change-ajax  set_fees_session_for_class set_fees_session_for_class_1" value="{{ $session->id ?? '' }}"
                >
            {{-- <select class="form-control change-ajax  set_fees_session_for_class dropdown-n"
                data-ajax-url="{{ route('fees.sessionByClass') }}" data-action="1" id="session"
                autofocus name="session_id">
                <option value="">Select session</option>

                @foreach ($session_data as $row)
                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                @endforeach
            </select> --}}
            {{-- <span class="error">
            </span> --}}
        </div>
    </div>
    <div class="card ui-tab-card">
        <div class="card-body">
            <!-- <div class="heading-layout1 mg-b-25">
                <div class="item-title">
                    <h3>Set Fees</h3>
                </div>

            </div> -->
            <div class="basic-tab">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active show" data-toggle="tab" href="#tab1" role="tab"
                            aria-selected="true">Type to class</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fees_class_btn" data-toggle="tab" href="#tab2" role="tab" aria-selected="false">Amount
                            to class</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab3" role="tab" aria-selected="false">Amount
                            to Student</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="tab1" role="tabpanel">
                        <div class="item-title text-right mb-4">
                            <button type="button" class="btn btn-success btn-sm open-common-modal modal-trigger primary-btn-n"
                                data-title="Assign Fees Type to Classes"
                                data-ajax-url="{{ route('fees.formTypeClassAjax') }}" data-id="">
                                Assign Fees Type to Classes
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table width="100%" class="table display data_ajax text-nowrap details-table"
                                data-method-type="POST" data-id="" id="table_ajax"
                                data-ajax_url="{{ route('fees.typeClassAjax') }}">
                                <thead>
                                    <tr id="table_column">
                                        <th data-name="DT_RowIndex" data-orderable="false" data-searchable="false">#
                                        </th>
                                        <th data-name="feestype_name">Fees Type</th>
                                        <th data-name="assign_class">Assigned Class</th>
                                        <th data-name="nature_of_fees_type">Nature of Fees Type</th>
                                        <th data-name="actions">Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab2" role="tabpanel">
                        <form action="#" method="POST">
                            <div class="table-responive">
                                <table class="table table-bordered">
                                    <!-- <thead>
                                        <tr>
                                            <th>Class</th>
                                            <th>Installment</th>
                                            <th>Fees Type</th>
                                            <th>Installments</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead> -->
                                    <tbody class="remove_html">

                                    </tbody>
                                </table>
                            </div>

                            <button type="submit" id="save_button_show" data-action="{{ route('fees.setFeesAmountToClass') }}" name="submit"
                                value="save" class="primary-btn-n  all-btn-save d-none"><i class="fas fa-plus-circle"></i>
                                Save</button>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="tab3" role="tabpanel">
                        <div class="row">
                            <!-- <div class="col-md-3 form-group">
                                <label for="warden_name">Current Session</label>
                                <input type="text" name="session_name" class="form-control input-n" value="{{ $session->name ?? '' }}"
                                    readonly>
                            </div> -->
                            <div class="form-group col-md-6">
                                <label for="warden_name">Class<span class="text-danger">*</span></label>
                                <select class="form-control dropdown-n" onChange="onClasschange()" width="100%" name="assign_class_dropdown" id="assign_class_dropdown">
                                    @foreach ($assign_class ?? [] as $class_row)
                                        <option value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] ?? 0 }}"
                                            data-section-id="{{ $class_row['section_id'] }}" select>
                                            {{ $class_row['class_section_name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6  text-right m-auto">
                                <button type="button" class="primary-btn-n  open-fees-modal modal-trigger"
                                    data-title="Assign Fees to Students"
                                    data-ajax-url="{{ route('fees.formTypeAssignClassAjax') }}" data-id="">
                                    Assign Fees to Students
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table data-filters="assign_class_dropdown"
                                class="table table-bordered data_ajax_class_student text-nowrap details-table_class_student"
                                data-method-type="POST" data-id=""
                                data-ajax_url="{{ route('fees.classByStudent') }}">
                                <thead>
                                    <!-- <tr id="table_column">
                                        <th data-name="DT_RowIndex" data-orderable="false" data-searchable="false">#
                                        </th>
                                        <th data-name="class_name">Students</th>
                                        <th data-name="fees_type" data-orderable="false">Fees Type</th>
                                        <th data-name="fees_type_amount" data-orderable="false">Fees Type Amount
                                        </th>
                                        @foreach ($installmentData as $row)
                                            <th data-name="installment_{{ $row['id'] }}" data-orderable="false">
                                                installment ({{ $row['name'] }})</th>
                                        @endforeach
                                        <th data-name="actions" data-orderable="false">Action</th>
                                    </tr> -->
                                     <tr id="table_column">
                                        <th data-name="DT_RowIndex" data-orderable="false" data-searchable="false">#</th>

                                        <th data-name="class_name">Students</th>

                                        <th data-name="fees_structure" data-orderable="false">Fees Structure</th>

                                        <th data-name="actions" data-orderable="false">Action</th>
                                        </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(function() {
            ClassTable.init('.details-table', '.data_ajax');
            ClassTable.init('.details-table_class_student', '.data_ajax_class_student');
        });

        function onClasschange(){
            ClassTable.init('.details-table_class_student', '.data_ajax_class_student');

        }
    </script>
    @include('school.feeStudent.modal')
    @include('school.feeStudent.modal-new')

</x-app-layout>
