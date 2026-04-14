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
            <button type="button" data-module="fees-collection"
                class="primary-btn-n  btn-sm open-modal modal-trigger" data-id="" id="addNew">
                <i class="fas fa-plus"></i> Add
            </button>
        </div>
    </div>
    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <div class="heading-layout1">
                        <!-- <div class="item-title">
                            <h3>List</h3>
                        </div> -->
                    </div>
                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table" data-id="" id="table_ajax"
                            data-ajax_url="{{ route('fees-collection.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false" data-searchable="false">Sl</th>
                                    <th data-name="name">Name</th>
                                    <th data-name="class"  data-orderable="false" data-searchable="false">Class</th>
                                    <th data-name="student_amount"  data-orderable="false" data-searchable="false">Fees Amount</th>
                                    <th data-name="collect_amount"  data-orderable="false" data-searchable="false">Collect Amount</th>
                                    <th data-name="pending_amount"  data-orderable="false" data-searchable="false">Pending Amount</th>
                                    <th data-name="discount_amount"  data-orderable="false" data-searchable="false">Discount Amount</th>
                                    <th data-name="action"  data-orderable="false" data-searchable="false">Action</th>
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
