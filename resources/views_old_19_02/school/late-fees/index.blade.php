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
        <button type="button" data-module="late-fees"
            class="primary-btn-n btn-sm open-modal modal-trigger" data-id="" id="addNew">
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
                            data-ajax_url="{{ route('late-fees.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false" data-searchable="false">Sl</th>
                                    <th data-name="class_name"  data-orderable="false" data-searchable="false">Class</th>
                                    <th data-name="installment"  data-orderable="false" data-searchable="false">Installment</th>
                                    <th data-name="late_fees"  data-orderable="false" data-searchable="false">Late Fees</th>
                                    <th data-name="due_dates"  data-orderable="false" data-searchable="false">Due Dates</th>
                                    {{-- @foreach ($installment_data as $i =>$col)
                                    <th data-name="installment_{{ $col['id'] }}"  data-orderable="false" data-searchable="false">{{$col['name']}}</th>
                                    @endforeach --}}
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
@include('school.late-fees.modal')
</x-app-layout>
