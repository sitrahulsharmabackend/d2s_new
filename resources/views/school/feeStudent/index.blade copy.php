<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <style>
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            max-width: 100%;
        }

        .wide-table {
            min-width: 1200px;
            /* Adjust based on expected max content */
        }

        .installment-row {
            margin-bottom: 5px;
        }

        .installment-label {
            font-weight: bold;
            margin-right: 10px;
        }

        .installment-input {
            width: 100px;
            /* Fixed width for each installment input */
            display: inline-block;
            margin-right: 10px;
        }

        .table thead th {
            white-space: nowrap;
            /* Ensures text stays in one line */
            overflow: hidden;
            /* Hides any overflow */
            text-overflow: ellipsis;
            /* Adds ellipsis if text overflows */
        }

        .table tbody tr {
            white-space: nowrap;
            /* Ensures text stays in one line */
            overflow: hidden;
            /* Hides any overflow */
            text-overflow: ellipsis;
            /* Adds ellipsis if text overflows */
        }
    </style>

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
                    <a href="#type" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        Set Fees type to class</a>
                </li>
                <li class="">
                    <a href="#amount" data-toggle="tab"><i class="far fa-edit"></i> Set fees amount to class</a>
                </li>
                <li class="">
                    <a href="#student" data-toggle="tab"><i class="far fa-forward"></i>
                        {{ 'Set fees amount to Student' }}</a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="type" class="tab-pane active">

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Fees Type</th>
                                <th>Assign Class</th>
                                <th>Type of Fees Type</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fees_type as $key => $row)
                                @php
                                    $form_data = @$getFeesTypeToClass->where(
                                        'fees_type_assign_school_id',
                                        $row->feestype->id,
                                    );
                                @endphp
                                <tr>
                                    <form class="frm-fees-set-class"
                                        action="{{ route('fees.setFeesTypeToClass', $row->feestype->id) }}"
                                        enctype="multipart/form-data" method="post" accept-charset="utf-8">
                                        <td>{{ $key + 1 }}.</td>
                                        <td>{{ $row->feestype->name }}</td>
                                        <td>
                                            <select class="form-control select2-initialize" width="100%"
                                                name="assign_class[]" required multiple="multiple">

                                                @foreach ($assign_class as $class_row)
                                                    @php
                                                        $is_selected = $form_data->contains(function ($item) use (
                                                            $class_row,
                                                        ) {
                                                            return $item['class_id'] === $class_row['class_id'] &&
                                                                $item['section_id'] === $class_row['section_id'];
                                                        });
                                                    @endphp



                                                    <option value="{{ $class_row['class_id'] }}"
                                                        data-section-id="{{ $class_row['section_id'] }}"
                                                        @selected($is_selected)>
                                                        {{ $class_row['class_section_name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span class="error"></span>

                                        </td>
                                        <td>
                                            <select class="form-control" name="type_of_fees_type">
                                                <option value="" selected disabled>Select Fee Type</option>
                                                @php
                                                    $type_of_fees_type_val =
                                                        $form_data->pluck('type_of_fees_type')[0] ?? '';
                                                @endphp
                                                @foreach ($type_of_fees_type as $key => $val)
                                                    <option value="{{ $key }}"
                                                        {{ $type_of_fees_type_val == $key ? 'selected' : '' }}>
                                                        {{ $val }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><button type="submit" class="btn btn-success">Save</button></td>
                                    </form>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- <div class="container">
                        <div class="list-group">
                            <!-- Header Row -->
                            <div class="list-group-item">
                                <div class="row">
                                    <div class="col-xs-1"><strong>#</strong></div>
                                    <div class="col-xs-2"><strong>Fees Type</strong></div>
                                    <div class="col-xs-5"><strong>Assign Class</strong></div>
                                    <div class="col-xs-3"><strong>Type of Fees Type</strong></div>
                                    <div class="col-xs-1"><strong>Action</strong></div>
                                </div>
                            </div>

                            <!-- Dynamic Rows -->
                            @foreach ($fees_type as $key => $row)
                                @php
                                    $form_data = @$getFeesTypeToClass->where(
                                        'fees_type_assign_school_id',
                                        $row->feestype->id,
                                    );
                                @endphp
                                <form></form>
                                <form class="frm-fees-set-class"
                                    action="{{ route('fees.setFeesTypeToClass', $row->feestype->id) }}"
                                    enctype="multipart/form-data" method="post" accept-charset="utf-8">
                                    <div class="list-group-item">
                                        <div class="row">
                                            <div class="col-xs-1">{{ $key + 1 }}.</div>
                                            <div class="col-xs-2">{{ $row->feestype->name }}</div>
                                            <div class="col-xs-5">
                                                <select class="form-control select2-initialize" name="assign_class[]"
                                                    required multiple="multiple">

                                                    @foreach ($assign_class as $class_row)
                                                        @php
                                                            $is_selected = $form_data->contains(function ($item) use (
                                                                $class_row,
                                                            ) {
                                                                return $item['class_id'] === $class_row['class_id'] &&
                                                                    $item['section_id'] === $class_row['section_id'];
                                                            });
                                                        @endphp

                                                        <option value="{{ $class_row['class_id'] }}"
                                                            data-section-id="{{ $class_row['section_id'] }}"
                                                            @selected($is_selected)>
                                                            {{ $class_row['class_section_name'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="error"></span>
                                            </div>
                                            <div class="col-xs-3">
                                                <select class="form-control" name="type_of_fees_type">
                                                    <option value="" selected disabled>Select Fee Type</option>
                                                    @php
                                                        $type_of_fees_type_val =
                                                            $form_data->pluck('type_of_fees_type')[0] ?? '';
                                                    @endphp
                                                    @foreach ($type_of_fees_type as $key => $val)
                                                        <option value="{{ $key }}"
                                                            {{ $type_of_fees_type_val == $key ? 'selected' : '' }}>
                                                            {{ $val }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-xs-1">
                                                <button class="btn btn-success btn-xs">Save</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            @endforeach
                        </div>
                    </div> --}}



                </div>

                <div class="tab-pane " id="amount">

                    <form action="#" method="POST">

                        <div class="form-group">
                            <label for="session">Select Session</label>
                            <select class="form-control change-ajax  set_fees_session_for_class"
                                data-ajax-url="{{ route('fees.sessionByClass') }}" data-action="1" id="session"
                                autofocus name="session_id">
                                <option value="">Select session</option>

                                @foreach ($session_data as $row)
                                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                                @endforeach
                            </select>
                            <span class="error">
                            </span>
                        </div>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Installment</th>
                                    <th>Fees Type</th>
                                    <th>Installments</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="remove_html">
                                {{-- <tr>
                                    <td>10th</td>
                                    <td>
                                        <input type="number" class="form-control" value="3" readonly>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col">
                                                <input type="text" class="form-control" value="Tuition Fees"
                                                    readonly>
                                            </div>
                                            <div class="col">
                                                <input type="number" class="form-control" value="0">
                                            </div>
                                        </div>
                                        <div class="row mt-1">
                                            <div class="col">
                                                <input type="text" class="form-control" value="Tuition Fees"
                                                    readonly>
                                            </div>
                                            <div class="col">
                                                <input type="number" class="form-control" value="0">
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col">
                                                <input type="number" class="form-control" value="0"
                                                    placeholder="1st Installment">
                                            </div>
                                            <div class="col">
                                                <input type="number" class="form-control" value="0"
                                                    placeholder="2nd Installment">
                                            </div>
                                            <div class="col">
                                                <input type="number" class="form-control" value="0"
                                                    placeholder="3rd Installment">
                                            </div>
                                        </div>
                                    </td>
                                    <td><button type="submit" class="btn btn-success">Save</button></td>
                                </tr> --}}
                            </tbody>
                        </table>

                        <button type="submit" data-action="{{ route('fees.setFeesAmountToClass') }}" name="submit"
                            value="save" class="btn btn-primary  all-btn-save"><i class="fas fa-plus-circle"></i>
                            Save</button>
                    </form>
                </div>

                <div class="tab-pane " id="student">
                    <form action="#" method="POST" >


                        <div class="search-wrapper position-relative">
                                <input type="text" id="search" class="form-control " data-ajax-search-url="{{ route('searchByStudent') }}"
                                    placeholder="Search student by name..."
                                    data-ajax-url="{{ route('fees.classByStudent') }}">
                                <ul class="list-group" id="userList"></ul>
                            </div>
                        <div class="container mt-4">
                            <input type="hidden" name="class_id">
                                <input type="hidden" name="student_id">
                                <input type="hidden" name="session_id">
                                <input type="hidden" name="section_id">
                            {{-- <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="session">Select Session</label>
                                        <select class="form-control change-ajax-student  set_fees_amount_for_class"
                                            data-ajax-url="{{ route('fees.sessionByClass') }}" data-action="1"
                                            name="session_id" id="session">
                                            <option value="">Select session</option>
                                            @foreach ($session_data as $row)
                                                <option value="{{ $row->id }}">{{ $row->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="class">Select Class</label>
                                        <select class="form-control change-ajax-student select_class_amount"
                                            name="class_id" data-ajax-url="{{ route('fees.classByStudent') }}"
                                            data-action="2" autofocus id="class">
                                            <option value="" selected>Select</option>

                                        </select>
                                    </div>
                                </div> --}}
                            </div>
                            <table class="table table-bordered btn-show">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Students</th>
                                        <th class="text-center">Fees Type</th>
                                        <th>Installments</th>
                                        <th>Details</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="remove_html_student">
                                    {{-- <tr>
                                        <td>1.</td>
                                        <td>Brijesh Sharma (Suresh)</td>
                                        <td>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Fees Type</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Tuition Fees</td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Exam Fees</td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Extra fees</td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                        </td>
                                        <td>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Fees Type</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Tuition Fees</td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Exam Fees</td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Extra fees</td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>

                                        <td>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Late Fees</th>
                                                        <th>Pay Day</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="col">
                                                                <input type="number" class="form-control"
                                                                    value="0">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                        <td><button class="btn btn-success">Save</button></td>
                                    </tr> --}}
                                </tbody>
                            </table>

                            <button type="submit" data-action="{{ route('fees.setFeesAmountToStudent') }}"
                                name="submit" value="save"
                                class="btn btn-primary mt-2 all-btn-save-student btn-show"><i
                                    class="fas fa-plus-circle"></i>
                                Save</button>
                    </form>
                </div>



            </div>


        </div>
        </div>

    </section>
</x-app-layout>
