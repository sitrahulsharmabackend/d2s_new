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

                            <button class="btn btn-success details-modal modal-trigger " data-modal="right-slide-modal"
                                data-ajax_url="{{ route('school.store') }}" data-toggle="modal"
                                id="addNew">Add</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table" data-id="" id="table_ajax"
                            data-ajax_url="{{ route('school.index') }}">
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>School Name</th>
                                    <th>Email</th>
                                    <th>Mobile No</th>
                                    <th>State</th>
                                    <th>City</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- @include('backend.installment.modal')
    <!-- Exam Schedule Area End Here -->

</x-app-layout>
