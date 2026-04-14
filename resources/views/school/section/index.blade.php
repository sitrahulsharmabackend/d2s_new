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
                            data-ajax_url="{{ route('school.section.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false" data-searchable="false">Sl</th>
                                    <th data-name="class_name">Class</th>
                                    <th data-name="name">Section</th>
                                    <th data-name="total">Total</th>
                                    <th data-name="male_student">Boys</th>
                                    <th data-name="female_student">Girls</th>
                                    <th data-name="active_student">Active Student</th>
                                    <th data-name="deactive_student">Deactive Student</th>
                                    <th data-name="deleted_student">Deleted Student</th>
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

</x-app-layout>
