<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <style>
        #userList {
            position: absolute;
            z-index: 1000;
            width: 100%;
            max-height: 300px;
            overflow-y: auto;
        }

        .user-item {
            cursor: pointer;
            padding: 10px;
            transition: background 0.2s;
        }

        .user-item:hover {
            background-color: #f1f1f1;
        }

        .user-name {
            font-size: 16px;
            font-weight: 600;
        }

        .user-details {
            font-size: 14px;
            line-height: 1.4;
        }

        .text-muted {
            color: #6c757d;
        }

        .text-success {
            color: #28a745;
        }

        .search-wrapper {
            width: 500px;
        }
    </style>

    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        {{ strpos($title, 'Edit') !== false ? str_replace('Edit', '', $title) : str_replace('Create', '', $title) }}
                        List</a>
                </li>
                <li>
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i>
                        {{ strpos($title, 'Edit') !== false ? $title : 'Create ' . $title }}</a>
                </li>
                @if (strpos($title, 'Edit') !== false)
                    <li>
                        <a href="javascript:void(0);"
                            onclick="window.location.href='{{ route('teacher.index') }}#create';"><i
                                class="far fa-edit"></i>
                            {{ 'Create Teacher' }}</a>
                    </li>
                @endif
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-fees-collection"
                            data-ajax-url = "{{ route('fees-collection.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Name</th>
                                    <th class="no-sort">Class</th>
                                    <th class="no-sort">Fees Amount</th>
                                    <th class="no-sort">Collect Amount</th>
                                    <th class="no-sort">Pending Amount</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane " id="create">
                    <form></form>



                    <div class="container">
                        <form id="feesCollect"
                            action="{{ isset($id) ? route('teacher.update', $teacher->id) : route('teacher.store') }}#create"
                            class="form-horizontal form-bordered validate " enctype="multipart/form-data" method="post"
                            accept-charset="utf-8">
                            @csrf
                            @if (isset($id))
                                @method('PUT')
                            @endif

                            <div class="search-wrapper position-relative">
                                <input type="text" id="search" class="form-control" data-ajax-search-url="{{ route('searchByStudent') }}"
                                    placeholder="Search student by name..."
                                    data-ajax-url="{{ route('fees-collection.studentByAmount') }}">
                                <ul class="list-group" id="userList"></ul>
                            </div>

                            <div class="row">
                                <input type="hidden" name="class_id">
                                <input type="hidden" name="student_id">

                                

                                {{-- <div class="col-md-6">
                                    <div class="form-group form-inline" style="margin-top: 0px;">
                                        <label class="control-label" style="margin-right: 10px;">Select Student</label>
                                        <select class="form-control select_student_amount"
                                            data-ajax-url="{{ route('fees-collection.studentByAmount') }}"
                                            name="student_id" style="width: 70%;" autofocus>
                                            <option value="">Select Student</option>
                                        </select>
                                    </div>
                                </div> --}}
                            </div>
                            <br>

                            <div class="container remove_html_student">
                                {{-- <table class="table table-bordered  table-sm text-center">
                                    <thead class="">
                                        <tr>
                                            <th>Fees Type</th>
                                            <th>Total</th>
                                            <th>Deposit</th>
                                            <th>Due</th>
                                            <th>Pay Amount</th>
                                            <th>Discount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Admission Fees</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                        </tr>
                                        <tr>
                                            <td>Installment 1st</td>
                                            <td>10000</td>
                                            <td>0</td>
                                            <td>10000</td>
                                            <td><input type="number" class="form-control" value="200"></td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                        </tr>
                                        <tr>
                                            <td>Installment 2nd</td>
                                            <td>10000</td>
                                            <td>0</td>
                                            <td>10000</td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                            <td><input type="number" class="form-control" value="2000"></td>
                                        </tr>
                                        <tr>
                                            <td>Exam Fees</td>
                                            <td>2000</td>
                                            <td>20</td>
                                            <td>1980</td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                        </tr>
                                        <tr>
                                            <td>Installment 3rd</td>
                                            <td>10000</td>
                                            <td>2000</td>
                                            <td>8000</td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                        </tr>
                                        <tr>
                                            <td>Previous Due</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                        </tr>
                                        <tr>
                                            <td>BUS</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td>0</td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                            <td><input type="number" class="form-control" value="0"></td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="bg-success text-white font-weight-bold">
                                        <tr>
                                            <td>Total</td>
                                            <td>32000</td>
                                            <td>2020</td>
                                            <td>29980</td>
                                            <td>200.00</td>
                                            <td>2000.00</td>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label for="paymentMode">Payment Mode</label>
                                        <select id="paymentMode" class="form-control">
                                            <option>Cash</option>
                                            <option>Cheque</option>
                                            <option>UPI</option>
                                            <option>Online Transfer</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="description">Description (if any)</label>
                                        <input type="text" id="description" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="date">Date</label>
                                        <input type="date" id="date" class="form-control"
                                            value="2025-07-04">
                                    </div>
                                </div>

                                <div class="text-right">
                                    <button class="btn btn-success">Add Fees</button>
                                    <button class="btn btn-warning">2. Print</button>
                                </div> --}}
                            </div>
                    </div>

                    </form>
                    {{-- </div> --}}
                </div>
            </div>

        </div>
    </section>
</x-app-layout>
