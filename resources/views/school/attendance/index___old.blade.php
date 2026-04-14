<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    @include('layouts.breadcrumbs')
    <style>
        .roll-wrapper {
            display: flex;
            flex-wrap: wrap;
        }

        .roll-box {
            width: 70px;
            height: 50px;
            background: #e9ecef;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 6px;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            user-select: none;
        }

        .roll-box input {
            display: none;
        }

        .roll-box.active {
            background: #d9534f;
            color: #fff;
        }
    </style>

    <div class="row">
        <!-- Student Attendence Search Area Start Here -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- <div class="heading-layout1">
                        <div class="item-title">
                            <h3>Student Attendence</h3>
                        </div>

                    </div> -->
                    <form class="new-added-form">
                        <div class="row align-items-end">

                            <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group">
                                <label>Date</label>
                                <input type="date" name="attendance_date" class="attendance_date form-control input-n"
                                    value="{{ now()->format('Y-m-d') }}">
                            </div>

                            <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group">
                                <label>Select Class</label>
                                <select class="select2 dropdown-n" name="class" id="select_class">
                                    <option value="">Select Class</option>
                                    @foreach ($assign_class as $class_row)
                                        <option value="{{ $class_row['class_id'] }}"
                                            data-section-id="{{ $class_row['section_id'] }}">

                                            {{ $class_row['class_section_name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group">
                                <label>Select Wise</label>
                                <select class="select2 dropdown-n" name="wise_select" id="viewToggle">
                                    <option value="1">By Roll no</option>
                                    <option value="2">By Name</option>
                                </select>
                            </div>
                            <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group ml-auto text-right mb-5">
                                <button type="button" data-url="{{ route('school.attendance.classByStudent') }}"
                                    id="attendance_filters" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">
                                    Search
                                </button>
                            </div>

                        </div>


                        <div class="card d-none" id="card_div">
                            <div class="card-body">
                                <div class="roll-wrapper d-none show_roll">

                                </div>
                                <h6 class="section-title d-none  absent_table">Absent Students</h6>

                                <table class="table d-none table-bordered d-none  absent_table">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Roll No</th>
                                            <th>Name</th>
                                            <th>Father Name</th>
                                        </tr>
                                    </thead>
                                    <tbody id="studentsBody2">

                                    </tbody>


                                </table>
                                <table class="table table-bordered d-none hide_roll">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Student Name</th>
                                            <th>Present</th>
                                            <th>Absent</th>
                                            <th>Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody id="studentsBody">
                                        <tr>
                                            <td class=" text-center" colspan="4"> No data available</td>
                                        </tr>
                                    </tbody>


                                </table>
                                <div class="mt-3">
                                    <button class="btnshow d-none btn btn-secondary" id="resetBtn" type="button">Reset</button>
                                    <button data-action="{{ route('school.attendance.store') }}"
                                        id="attendanceTableContainer"
                                        class="d-none btnshow submit-ajax btn btn-success">Save</button>
                                </div>

                            </div>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row"></div>
</x-app-layout>
