<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
        <div class="item-title">
            <button type="button" class="btn btn-success btn-sm open-bus-assign-modal modal-trigger primary-btn-n" data-id="{{$id}}">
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
                            data-ajax_url="{{ route('assign.student',$id) }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false"
                                        data-searchable="false">Sl</th>
                                    <th data-name="name">Student</th>
                                    <th data-name="father_name">Father Name</th>
                                    <th data-name="class_name">Class</th>
                                    <th data-name="action">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- @include('school.bus.assign-modal') --}}
    <script>
        $(function() {
            ClassTable.init();

        });
    </script>
    @include('school.bus.modal')



</x-app-layout>
