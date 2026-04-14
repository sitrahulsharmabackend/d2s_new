<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    @include('layouts.breadcrumbs')
    <div class="card ui-tab-card">
        <div class="card-body">
            <div class="heading-layout1 mg-b-25">
                <div class="item-title">
                    <h3>Set Fees</h3>
                </div>

            </div>
            <div class="basic-tab">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active show" data-toggle="tab" href="#tab1" role="tab"
                            aria-selected="true">Type to class</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab2" role="tab"
                            aria-selected="false">Amount to class</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab3" role="tab"
                            aria-selected="false">Amount to Student</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="tab1" role="tabpanel">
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
                                        <form class="frm-fees-set-class" data-id="{{ $row->feestype->id }}"
                                            id="frm_fees_set_class_{{ $row->feestype->id }}"
                                            action="{{ route('fees.setFeesTypeToClass', $row->feestype->id) }}"
                                            enctype="multipart/form-data" method="post" accept-charset="utf-8">
                                            <td>{{ $key + 1 }}.</td>
                                            <td>{{ $row->feestype->name }}</td>
                                            <td>
                                                <select class="form-control select2-initialize" width="100%"
                                                    name="assign_class[{{ $row->feestype->id }}]" required
                                                    multiple="multiple">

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
                                                <select class="form-control"
                                                    name="type_of_fees_type_{{ $row->feestype->id }}">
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



                    </div>
                    <div class="tab-pane fade" id="tab2" role="tabpanel">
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

                                </tbody>
                            </table>

                            <button type="submit" data-action="{{ route('fees.setFeesAmountToClass') }}"
                                name="submit" value="save" class="btn btn-primary  all-btn-save"><i
                                    class="fas fa-plus-circle"></i>
                                Save</button>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="tab3" role="tabpanel">
                        <form action="#" method="POST">


                            <div class="search-wrapper position-relative">
                                <input type="text" id="search" class="form-control "
                                    data-ajax-search-url="{{ route('searchByStudent') }}"
                                    placeholder="Search student by name..."
                                    data-ajax-url="{{ route('fees.classByStudent') }}">
                                <ul class="list-group" id="userList"></ul>
                            </div>
                            <div class="container mt-4">
                                <input type="hidden" name="class_id">
                                <input type="hidden" name="student_id">
                                <input type="hidden" name="session_id">
                                <input type="hidden" name="section_id">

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
    </div>
</x-app-layout>
