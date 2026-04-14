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

    </style>
    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
        <div class="item-title">
            <!-- <button type="button" data-module="fees-collection"
                class="primary-btn-n  btn-sm open-modal modal-trigger" data-id="" id="addNew">
                <i class="fas fa-plus"></i> Add
            </button> -->
        </div>
    </div>
    <div class="row">
        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <label>From Date</label>
                            <input type="date" class="form-control input-n" id="from_date">
                        </div>

                        <div class="col-md-2">
                            <label>To Date</label>
                            <input type="date" class="form-control input-n" id="to_date">
                        </div>

                        <div class="col-md-2">
                            <label>Class</label>
                            <select class="form-control dropdown-n" id="class_id">
                                <option value="">All</option>
                                @foreach($assign_class as $class)
                                    <option value="{{ $class['class_section_id'] }}">{{ $class['class_section_name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Fees Type</label>
                            <select class="form-control dropdown-n" id="fees_type">
                                <option value="">All</option>
                                @foreach(assignFeesTypes() as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Payment Mode</label>
                            <select class="form-control dropdown-n" id="payment_mode">
                                <option value="">All</option>
                                @foreach(config('master.PaymentMode') as $key => $type)
                                    <option value="{{ $key }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button class="primary-btn-n" id="filter_btn">Filter</button>
                            <button class="primary-btn-n" id="reset_btn">Reset</button>
                        </div>

                    </div>
                    <div class="heading-layout1">
                        <!-- <div class="item-title">
                            <h3>List</h3>
                        </div> -->
                    </div>
                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table"
                            data-filter2="from_date,to_date,class_id,fees_type,payment_mode"  data-id="" id="table_ajax"
                            data-ajax_url="{{ route('fees-report.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false" data-searchable="false">Sl</th>
                                    <th data-searchable="false" data-name="transId">Receipt</th>
                                    <th data-name="name">Name</th>
                                    <th data-name="class" data-orderable="false" data-searchable="false">Class</th>
                                    <th data-name="feestype_name" data-searchable="false">Fees Type</th>
                                    <th data-name="collect_amount"  data-orderable="false" data-searchable="false">Deposite Amount</th>
                                    <th data-name="submit_date"  data-orderable="false" data-searchable="false">Date</th>
                                    <th data-name="paymentMode"  data-orderable="false" data-searchable="false">Payment Mode</th>
                                </tr>
                            </thead>

                            <tfoot>
<tr>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
    <th style="text-align:right">Total</th>
    <th id="footer_total">0</th>
    <th></th>
    <th></th>
</tr>
</tfoot>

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

        $('#filter_btn').click(function(){
            ClassTable.init();
        });

        $('#reset_btn').click(function(){
            $('#from_date').val('');
            $('#to_date').val('');
            $('#class_id').val('');
            $('#fees_type').val('');
            $('#payment_mode').val('');
            ClassTable.init();
        });

    </script>
    <style>
        .drawer-box {
            background: #f8f9fa;
            border-left: 4px solid #6c7a1a;
            border-radius: 6px;
        }

        .drawer-box h6 {
            color: #6c7a1a;
        }
    </style>
@include('school.feesCollection.modal')
</x-app-layout>
