<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    @include('layouts.breadcrumbs')
    <style>
        .fees-type-item {
            border: 1px solid #ccc;
            /* light gray border */
            padding: 5px 8px;
            /* space inside the div */
            margin-bottom: 4px;
            /* space between items */
            border-radius: 4px;
            /* optional rounded corners */
            background-color: #f8f9fa;
            /* optional light background */
        }
    </style>
    <div class="card ui-tab-card">
        <div class="card-body">
            <!-- <div class="heading-layout1 mg-b-25">
                <div class="item-title">
                    <h3>List</h3>
                </div>
            </div> -->


            <div class="row">
                <div class="col-md-3 form-group">
                    <label for="warden_name">Current Session</label>
                    <input type="text" name="session_name" class="form-control  input-n" value="{{ $session->name ?? '' }}"
                        readonly>
                </div>
                <div class="form-group col-md-3">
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
                <div class="col-md-3">

                </div>
                <div class="col-md-3  text-right m-auto">
                    <button type="button" class=" primary-btn-n  btn-sm open-fees-modal modal-trigger"
                        data-title="Discount to Students"
                        data-ajax-url="{{ route('fees-discount.formTypeAssignClassAjax') }}" data-id="">
                        Discount to Students
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table data-filters="assign_class_dropdown"
                    class="table table-bordered data_ajax_class_student text-nowrap details-table_class_student"
                    data-method-type="POST" data-id=""
                    data-ajax_url="{{ route('fees-discount.classByStudent') }}">
                    <thead>
                        <tr id="table_column">
                            <th data-name="DT_RowIndex" data-orderable="false" data-searchable="false">#
                            </th>
                            <th data-name="name">Students</th>
                            <th data-name="fees_name" data-orderable="false">Fees Type</th>
                            <th data-name="discount" data-orderable="false">Discount
                            </th>
                            <th data-name="actions" data-orderable="false">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>

            </div>



        </div>
    </div>

    <script>
        $(function() {
            ClassTable.init('.details-table_class_student', '.data_ajax_class_student');
        });

        function onClasschange(){
            ClassTable.init('.details-table_class_student', '.data_ajax_class_student');

        }
    </script>
    @include('school.feeStudentDiscount.modal')
    @include('school.feeStudentDiscount.modal-new')

</x-app-layout>
