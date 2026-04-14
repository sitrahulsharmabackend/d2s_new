<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    @include('layouts.breadcrumbs')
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
                           data-ajax_url="{{ route('school.class-report.report.ajax') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false" data-searchable="false">Sl</th>
                                    <th data-name="class_name">Class</th>
                                    <th data-name="total">Total</th>
                                    <th data-name="male_student">Boys</th>
                                    <th data-name="female_student">Girls</th>
                                    <th data-name="active_student">Active Student</th>
                                    <th data-name="deactive_student">Deactive Student</th>
                                    <th data-name="deleted_student">Deleted Student</th>
                                    <th data-name="status">Status</th>
                                    <th data-name="action">Action</th>
                                    <th>Deleted Student</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be populated by DataTables via AJAX -->


                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#table_ajax').DataTable({
                processing: true,
                serverSide: true,
                ajax: $('#table_ajax').data('ajax_url'),

                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'class_name',
                        name: 'class_name'
                    },
                    {
                        data: 'total',
                        name: 'total'
                    },
                    {
                        data: 'male_student',
                        name: 'male_student'
                    },
                    {
                        data: 'female_student',
                        name: 'female_student'
                    },
                    {
                        data: 'active_student',
                        name: 'active_student'
                    },
                    {
                        data: 'deactive_student',
                        name: 'deactive_student'
                    },
                    {
                        data: 'deleted_student',
                        name: 'deleted_student',
                        defaultContent: '0'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        defaultContent: 'Active'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        });
    </script>

</x-app-layout>