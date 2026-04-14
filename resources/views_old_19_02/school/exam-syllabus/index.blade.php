<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    @include('layouts.breadcrumbs')
    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <div class="heading-layout1">
                        <div class="item-title">
                            <h3>List</h3>
                        </div>
                         <div class="item-title">

                                <button type="button" data-module="exam-syllabus" data-ajax-url="{{ route('exam-syllabus.create') }}" class="btn btn-success btn-sm open-modal modal-trigger" data-id=""  id="addNew">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                            </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table" data-id="" id="table_ajax"
                            data-ajax_url="{{ route('exam-syllabus.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false" data-searchable="false">Sl</th>
                                    <th data-name="title">Name</th>
                                    <th data-name="class_name">Class</th>
                                    <th data-name="created_at">Date</th>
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

    @include('school.exam-syllabus.modal');


</x-app-layout>
