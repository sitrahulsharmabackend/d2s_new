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
            <button type="button" data-module="notice-boards" class="btn primary-btn-n btn-success btn-sm open-modal modal-trigger" data-id="" id="addNew">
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
                            data-ajax_url="{{ route('notice-boards.index') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false"
                                        data-searchable="false">Sl</th>
                                    <th data-name="type">Type</th>
                                    <th data-name="student_type">Target Audience</th>
                                    <th data-name="send_to">Audience</th>
                                    <th data-name="message">Message</th>
                                    <th data-name="send_via">Releted to</th>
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

    @include('school.noticeBoard.modal');
    <style>
        .avatar-group {
            display: flex;
            align-items: center;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid #fff;
            margin-left: -10px;
            object-fit: cover;
            background: #eee;
        }

        .avatar-sm:first-child {
            margin-left: 0;
        }

        .avatar-more {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #6c757d;
            color: #fff;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: -10px;
        }
    </style>
</x-app-layout>
