<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
        <div class="item-title">
            <button onclick="openModal('assign-installment-modal')" class="btn btn-primary modal-trigger primary-btn-n">
                Assign Installment
            </button>
            &nbsp;
            <button class="btn btn-success details-modal modal-trigger primary-btn-n" data-modal="right-slide-modal" data-ajax_url="{{ route('installment.store') }}" data-toggle="modal"
                 id="addNew">Add</button>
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
                            data-ajax_url="{{ route('installment.index') }}">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('backend.installment.modal')
    @include('backend.installment.assign-modal')
    <!-- Exam Schedule Area End Here -->

</x-app-layout>
