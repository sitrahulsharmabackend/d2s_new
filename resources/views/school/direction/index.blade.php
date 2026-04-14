<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
        <div class="item-title">
            <button type="button" class="btn btn-success btn-sm open-direction-modal modal-trigger primary-btn-n" data-id="">
                <i class="fas fa-plus"></i> Add
            </button>
        </div>
    </div>
    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <div class="heading-layout1">
                       
                        
                    </div>
                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table" data-id="" id="table_ajax"
                            data-ajax_url="{{ route('school.direction.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false"
                                        data-searchable="false">Sl</th>
                                    <th data-name="type">Type</th>
                                    <th data-name="school_name">Name</th>
                                    <th data-name="address">Address</th>
                                    <th data-name="phone">Phone</th>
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
            ClassTable.init();

        });
    </script>
    @include('school.direction.modal')



</x-app-layout>
