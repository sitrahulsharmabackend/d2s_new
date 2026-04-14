<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
        <div class="item-title">
    
               <button type="button" data-module="notification-template" class="btn btn-success btn-sm open-modal modal-trigger primary-btn-n" data-id=""  id="addNew">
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
                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table" data-id="" id="table_ajax"
                            data-ajax_url="{{ route('notification-template.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false" data-searchable="false">Sl</th>
                                    <th data-name="name">Name</th>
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

    @include('school.NotificationTemplates.modal');


</x-app-layout>
