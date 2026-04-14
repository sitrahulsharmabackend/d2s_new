<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <style>
        .d-none {
            display: none !important;
            /* Ensure it stays hidden if d-none class is applied */
        }

        .import-error-container {
            /* display: none; */
            max-height: 400px;
            /* Adjustable height limit */
            overflow-y: auto;
            /* Enables vertical scrollbar when content overflows */
            padding: 10px;
            /* Optional: Adds padding for better appearance */
        }

        .import-error-container table {
            table-layout: fixed;
            /* Prevents table from expanding uncontrollably */
        }

        .import-error-container table td {
            word-wrap: break-word;
            /* Breaks long text into multiple lines */
            max-width: 200px;
            /* Adjust as needed */
        }
    </style>
    <style>
        .form-group {
            /* margin-bottom: 15px; */
        }

        label {
            font-weight: bold;
        }

        /* .form-horizontal .control-label {
            padding-top: 7px;
            text-align: right;
        } */

        .field-wrapper {
            /* border: 1px solid #ddd; */
            /* padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px; */
            /* background: #f9f9f9; */
        }

        textarea.form-control {
            /* height: 60px; */
        }
    </style>

    <style>
        body {
            /* background-color: #f5f5f5;
            font-family: Arial, sans-serif; */
        }

        .container {
            /* background-color: #fff; */
            /* border: 1px solid #ddd; */
            padding: 10px;
            margin-top: 20px;
            /* box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); */
        }

        .form-header {
            background-color: #f0f0f0;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .form-header h2 {
            margin: 0;
            font-size: 18px;
            display: inline-block;
        }

        .form-header .badge {
            background-color: #5bc0de;
            margin-left: 2px;
        }

        .alert {
            font-size: 14px;
            padding: 8px;
            margin-bottom: 20px;
        }

        .form-section {
            margin-bottom: 20px;
        }

        .form-section h4 {
            font-size: 16px;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 10px;
            margin-top: 15px;
            /* Added margin-top to space out fields */
        }

        .form-group label {
            font-size: 14px;
            font-weight: normal;
        }

        .form-control {
            font-size: 14px;
            height: 30px;
            padding: 5px;
        }

        textarea.form-control {
            height: 60px;
        }

        .radio-inline {
            font-size: 14px;
            margin-right: 15px;
        }

        .text-muted {
            font-size: 12px;
        }

        .btn-custom {
            font-size: 14px;
            padding: 6px 12px;
            margin-right: 10px;
        }

        .form-footer {
            margin-top: 20px;
            text-align: left;
        }

        .required {
            color: red;
        }

        .error {
            color: red;
            font-size: 12px;
            display: block;
            margin-top: 5px;
        }

        .container.row {
            margin-right: 0px !important;
            margin-left: -57px !important;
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
                            onclick="window.location.href='{{ route('student.index') }}#create';"><i
                                class="far fa-edit"></i>
                            {{ 'Create Student' }}</a>
                    </li>
                @endif
            </ul>

            <!-- Modal -->
            

            <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Excel Import</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="feedback" class="mt-0"></div>
                            <div class="mt-0">
                                <div id="import-error-container" class="import-error-container d-none">
                                    <h4 class="text-danger mb-3">🚫 Import Failed: Validation Errors</h4>

                                    <input type="hidden" id="error-search" class="form-control mb-3"
                                        placeholder="🔍 Search by field or value...">

                                    <div class="accordion mt-3" id="errorAccordion">
                                        <!-- Error rows will be inserted here -->
                                    </div>
                                </div>
                            </div>
                            <form id="importForm" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" name="school_id" value="{{ @$School_id ?? 0 }}">
                                        <label for="class" class="col-form-label">Select Class</label>
                                        <select class="form-control change-event" id="class" name="class"
                                            required>
                                            <option value="">Select Class</option>
                                            @foreach ($Class ?? [] as $e)
                                                <option value="{{ $e['class_section_id'] }}"
                                                    @selected($e['class_section_id'] == old('class', isset($student) ? $student->class_id . '_' . $student->section_id : ''))>
                                                    {{ $e['class_section_name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Import Excel</label>
                                        <input type="file" name="file" id="file" accept=".xlsx, .xls, .csv"
                                            class="form-control change-event" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Import</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="tab-content">
                <div class="text-right" style="margin-bottom: 10px;">
                    <button type="button" class="btn btn-primary change-event" data-toggle="modal"
                        data-target="#myModal">
                        Excel Import
                    </button>
                    <a href="{{ url('assets/sample/students.csv') }}" class="btn btn-danger">
                        Sample Excel Downlaod
                    </a>
                </div>

                <div id="list" class="tab-pane active">
                    {{-- <div class="text-right" style="margin-bottom: -30px; margin-right:200px;">
                        <button type="button" class="btn btn-primary change-event"
                            data-toggle="modal"data-target="#myModal">Excel Import</button>
                        <a href="{{ url('assets/sample/students.csv') }}" class="btn btn-danger">Sample Excel
                            Downlaod</a>
                    </div> --}}
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-student"
                            data-ajax-url = "{{ route('student.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>SR No.</th>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Password</th>
                                    {{-- <th>Date</th> --}}
                                    <th>Status</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane" id="create">
                    <hr>
                    <form></form>
                    <div class="container">
                        <form {{-- form-horizontal form-bordered validate  --}}
                            action="{{ isset($id) ? route('student.update', $student->id) : route('student.store') }}#create"
                            class="form-horizontal form-bordered validate " enctype="multipart/form-data" method="post"
                            accept-charset="utf-8">
                            @csrf
                            @if (isset($id))
                                @method('PUT')
                            @endif
                            <div class="form-group" style="margin-left: 18px;">
                                @foreach (config('master.registration_type') ?? [] as $key => $val)
                                    <label class="radio-inline">
                                        <input type="radio" name="registration_type"
                                            id="registration_type_{{ $key }}" value="{{ $key }}"
                                            @checked(old('registration_type', isset($student) ? $student->registration_type : key(config('master.registration_type'))) ==
                                                    $key) />
                                        {{ $val }}
                                    </label>
                                @endforeach

                                @error('registration_type')
                                    <span class="error">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                            {{-- <div class="form-section"> --}}
                            <div class="row enquiry_hidden_class">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="enquiry_no" class="control-label col-sm-5 text-left ">Enquiry
                                            No.<span class="required enquiry_class">*</span></label>
                                        <div class="col-sm-7">
                                            <input type="text" readonly class="form-control" name="enquiry_no"
                                                id="enquiry_no"
                                                value="{{ old('enquiry_no', isset($student) ? @$student->enquiry_no : @$enquiry_no) }}">
                                            @error('enquiry_no')
                                                <span class="error">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="enquiry_reg_fees"
                                            class="control-label col-sm-5 text-left">Enquiry/Reg. Fees<span
                                                class="required enquiry_class">*</span></label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" name="enquiry_reg_fees"
                                                id="enquiry_reg_fees"
                                                value="{{ old('enquiry_reg_fees', isset($student) ? @$student->enquiry_reg_fees : '') }}">
                                            @error('enquiry_reg_fees')
                                                <span class="error">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row admission_hidden_class">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sr_no" class="control-label col-sm-5 text-left">SR No.<span
                                                class="required admission_class">*</span></label>
                                        <div class="col-sm-7">
                                            <input type="text" readonly class="form-control" name="sr_no"
                                                id="sr_no"
                                                value="{{ old('sr_no', isset($student) ? $student->sr_no_auto_start : @$Sr_no) }}">
                                            @error('sr_no')
                                                <span class="error">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sr_no" class="control-label col-sm-7 text-danger"><-Auto
                                                generated SR No.</label>
                                                <div class="col-sm-5">

                                                </div>
                                    </div>
                                </div>
                            </div>
                            {{-- </div> --}}
                            <div class="form-section">
                                <h4>1. Basic Information <span class="required">*</span></h4>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="class" class="control-label col-sm-5">Class <span
                                                    class="required">*</span></label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="class" id="class">
                                                    <option value="" selected>Select</option>

                                                    @foreach ($Class ?? [] as $e)
                                                        <option value="{{ $e['class_section_id'] }}"
                                                            @selected($e['class_section_id'] == old('class', isset($student) ? $student->class_id . '_' . $student->section_id : ''))>
                                                            {{ $e['class_section_name'] }}</option>
                                                    @endforeach
                                                </select>
                                                @error('class')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-sm-4">
                                        <div class="form-group">

                                            <label for="name" class="control-label col-sm-5">Student Name
                                                <span class="required">*</span></label>

                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" name="name"
                                                    id="name"
                                                    value="{{ old('name', isset($student) ? $student->name : '') }}">

                                                @error('name')
                                                    <span class="error">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="father_name" class="control-label col-sm-5">Father Name
                                                <span class="required">*</span></label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" name="father_name"
                                                    id="father_name"
                                                    value="{{ old('father_name', isset($student) ? $student->father_name : '') }}">
                                                {{-- <span class="error">this is required</span> --}}
                                                @error('father_name')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="mother_name" class="control-label col-sm-5">Mother Name
                                                {{-- <span class="required">*</span> --}}
                                            </label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" name="mother_name"
                                                    id="mother_name"
                                                    value="{{ old('mother_name', isset($student) ? $student->mother_name : '') }}">
                                                @error('mother_name')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="gender" class="control-label col-sm-5">Gender <span
                                                    class="required">*</span></label>
                                            <div class="col-sm-7">
                                                @foreach (config('master.gender') ?? [] as $key => $val)
                                                    <label class="radio-inline">
                                                        <input type="radio" name="gender"
                                                            id="gender_{{ $key }}"
                                                            value="{{ $key }}"
                                                            @checked(old('gender', isset($student) ? $student->gender : key(config('master.gender'))) == $key) />
                                                        {{ $val }}
                                                    </label>
                                                @endforeach
                                                @error('gender')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="dob" class="control-label col-sm-5">DOB <span
                                                    class="required ">*</span></label>
                                            <div class="col-sm-7">
                                                <input type="date" class="form-control" name="dob"
                                                    id="dob"
                                                    value="{{ old('dob', isset($student) ? $student->dob : '') }}">
                                                @error('dob')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="contact_no" class="control-label col-sm-5">Contact <span
                                                    class="required">*</span></label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control mobile" name="contact_no"
                                                    value="{{ old('contact_no', isset($student) ? $student->contact_no : '') }}"
                                                    id="contact_no"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
                                                @error('contact_no')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="religion" class="control-label col-sm-5">Religion 
                                                {{-- <span class="required">*</span> --}}
                                                </label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="religion" id="religion">
                                                    <option value="">Select</option>
                                                    @foreach (config('master.religion') ?? [] as $key => $val)
                                                        <option value="{{ $key }}"
                                                            @selected($key == old('religion', isset($student) ? $student->religion : ''))>
                                                            {{ $val }}</option>
                                                    @endforeach
                                                </select>
                                                @error('religion')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="social_category" class="control-label col-sm-5">Social
                                                Category
                                                {{-- <span class="required">*</span> --}}
                                            </label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="social_category"
                                                    id="social_category">
                                                    <option value="" selected>Select</option>
                                                    @foreach (config('master.social_category') ?? [] as $key => $val)
                                                        <option value="{{ $key }}"
                                                            @selected($key == old('social_category', isset($student) ? $student->social_category : ''))>
                                                            {{ $val }}</option>
                                                    @endforeach
                                                </select>
                                                @error('social_category')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="rural_urban" class="control-label col-sm-5">Rural/Urban
                                                {{-- <span class="required">*</span> --}}
                                            </label>
                                            <div class="col-sm-7">
                                                @foreach (config('master.rural_urban') ?? [] as $key => $val)
                                                    <label class="radio-inline">
                                                        <input type="radio" name="rural_urban"
                                                            id="rural_urban_{{ $key }}"
                                                            value="{{ $key }}"
                                                            @checked(old('rural_urban', isset($student) ? $student->rural_urban : key(config('master.rural_urban'))) == $key) />
                                                        {{ $val }}
                                                    </label>
                                                @endforeach
                                                @error('rural_urban')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- </div> --}}
                                <div class="row ">


                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="address" class="control-label col-sm-5">Address 
                                                {{-- <span class="required">*</span> --}}
                                            </label>
                                            <div class="col-sm-7">
                                                <textarea class="form-control" name="address" row="1" id="address">{{ old('address', isset($student) ? $student->address : '') }}</textarea>
                                                @error('address')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="description"
                                                class="control-label col-sm-5">Description</label>
                                            <div class="col-sm-7">
                                                <textarea class="form-control" row="1" name="description" id="description">{{ old('description', isset($student) ? $student->description : '') }}</textarea>
                                                @error('description')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="alternate_contact_no" class="control-label col-sm-5">Contact
                                                Other</label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control mobile"
                                                    name="alternate_contact_no"
                                                    value="{{ old('alternate_contact_no', isset($student) ? $student->alternate_contact_no : '') }}"
                                                    id="alternate_contact_no"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
                                                @error('alternate_contact_no')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-section admission_hidden_class">
                                <h4>2. More Detailed Information <span class="required admission_class">*</span></h4>
                                <div class="row ">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="roll_no" class="control-label col-sm-5">Roll No.</label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" name="roll_no"
                                                    value="{{ old('roll_no', isset($student) ? $student->roll_no : '') }}"
                                                    id="roll_no"
                                                    onkeypress="if(this.value.length==15) return false;">
                                                @error('roll_no')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="doa" class="control-label col-sm-5">DOA <span class="required">*</span> </label>
                                            <div class="col-sm-7"><input type="date" class="form-control"
                                                    name="doa" id="doa"
                                                    value="{{ old('doa', isset($student) ? $student->doa : '') }}">
                                                @error('doa')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="rte_non_rte" class="control-label col-sm-5">RTE/NON
                                                RTE <span class="required">*</span> </label>
                                            <div class="col-sm-7">
                                                @foreach (config('master.rte_non_rte') ?? [] as $key => $val)
                                                    <label class="radio-inline">
                                                        <input type="radio" name="rte_non_rte"
                                                            id="rte_non_rte_{{ $key }}"
                                                            value="{{ $key }}"
                                                            @checked(old('rte_non_rte', isset($student) ? $student->rte_non_rte : key(config('master.rte_non_rte'))) == $key) />
                                                        {{ $val }}
                                                    </label>
                                                @endforeach

                                                @error('rte_non_rte')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="admission_year" class="control-label col-sm-5">Admission
                                                Year <span class="required">*</span> </label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="admission_year"
                                                    id="admission_year">
                                                    <option value="">Select</option>
                                                    @foreach ($Session ?? [] as $e)
                                                        <option value="{{ $e->id }}"
                                                            @selected($e->id == old('admission_year', isset($student) ? $student->admission_year : ''))>
                                                            {{ @$e->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('admission_year')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="blood_group" class="control-label col-sm-5">Blood
                                                Group</label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="blood_group" id="blood_group">
                                                    <option value="">Select</option>
                                                    @foreach (config('master.blood_group') ?? [] as $key => $val)
                                                        <option value="{{ $key }}"
                                                            @selected($key == old('blood_group', isset($student) ? $student->blood_group : ''))>
                                                            {{ $val }}</option>
                                                    @endforeach
                                                </select>
                                                @error('blood_group')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="email" class="control-label col-sm-5">Email</label>
                                            <div class="col-sm-7">
                                                <input type="email" class="form-control email" name="email"
                                                    id="email"
                                                    value="{{ old('email', isset($student) ? $student->email : '') }}">
                                                @error('email')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="aadhar_no" class="control-label col-sm-5">Aadhar</label>
                                            <div class="col-sm-7"><input type="text" class="form-control aadhaar"
                                                    name="aadhar_no" id="aadhar_no"
                                                    value="{{ old('aadhar_no', isset($student) ? $student->aadhar_no : '') }}"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12);">
                                                @error('aadhar_no')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="pan_no" class="control-label col-sm-5">PAN No.</label>
                                            <div class="col-sm-7"><input type="text" class="form-control pan"
                                                    placeholder="ABCDE1234F" name="pan_no" id="pan_no"
                                                    value="{{ old('pan_no', isset($student) ? $student->pan_no : '') }}"
                                                    oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0,10);"
                                                    onkeypress="if(this.value.length==10) return false;">
                                                @error('pan_no')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="appar_id" class="control-label col-sm-5">APPAR ID</label>
                                            <div class="col-sm-7"><input type="text" class="form-control apaar"
                                                    placeholder="" name="appar_id" id="appar_id"
                                                    value="{{ old('appar_id', isset($student) ? @$student->appar_id : '') }}"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12);">
                                                @error('appar_id')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- </div> --}}
                                <div class="row">

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="" class="control-label col-sm-5"> Allot
                                                Type</label>
                                            <div class="col-sm-7">

                                                <select class="form-control" name="allot_type" id="allot_type">
                                                    @foreach (config('master.allot_type') ?? [] as $key => $val)
                                                        <option value="{{ $key }}"
                                                            @selected($key == old('allot_type', isset($student) ? @$student->allot_type : 'DAY_SCHOLAR'))>
                                                            {{ $val }}</option>
                                                    @endforeach
                                                </select>
                                                @error('allot_type')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 bus_class">
                                        <div class="form-group">
                                            <label for="" class="control-label col-sm-5"> Bus</label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="bus_id" id="bus_id">
                                                    <option value="">Select</option>

                                                </select>
                                                @error('bus_id')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 bus_class">
                                        <div class="form-group">
                                            <label for="" class="control-label col-sm-5"> Bus
                                                Route</label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="bus_route_id" id="bus_route_id">
                                                    <option value="">Select</option>
                                                </select>
                                                @error('bus_route_id')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 hostaler_class">
                                        <div class="form-group">
                                            <label for="" class="control-label col-sm-5"> Hostel</label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="hostel_id" id="hostel_id">
                                                    <option value="">Select</option>
                                                </select>
                                                @error('hostel_id')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($fees_flag)
                                <div class="form-section">
                                    <h4>3. Student Fees <span class="required admission_class">*</span></h4>
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label for="" class="control-label col-sm-5"> Admission
                                                    Fees</label>
                                                <div class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder=""
                                                        name="admission_fees" id="admission_fees"
                                                        value="{{ old('admission_fees', isset($student) ? $student->admission_fees : '') }}">
                                                    @error('admission_fees')
                                                        <span class="error">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 ">
                                            <div class="form-group">
                                                <label for="" class="control-label col-sm-5">Exam Fees</label>
                                                <div class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder=""
                                                        name="exam_fees" id="exam_fees"
                                                        value="{{ old('exam_fees', isset($student) ? $student->exam_fees : '') }}">
                                                    @error('exam_fees')
                                                        <span class="error">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endif
                            <div class="form-section fileUpload admission_hidden_class">
                                <h4>3. Document Upload <span class="required admission_class"></span></h4>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="document_type" class="control-label col-sm-5"> Select
                                                Document</label>
                                            <div class="col-sm-7">
                                                <select class="form-control" name="document_type[]"
                                                    id="document_type">
                                                    <option value="">Select</option>
                                                    @foreach (config('master.document_type') ?? [] as $key => $val)
                                                        <option value="{{ $key }}">
                                                            {{ $val }}</option>
                                                    @endforeach
                                                </select>
                                                @error('document_type.0')
                                                    <span class="error">
                                                        {{ 'The Document Type field is required.' }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="document" class="control-label col-sm-5"> </label>
                                            <div class="col-sm-7">
                                                <input type="file" name="document[]" />
                                                @error('document')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="document" class="control-label col-sm-5"> </label>
                                            <div class="col-sm-7 buttons-icon">
                                                <a href="javascript:void(0);" class="btn btn-primary btn-sm add">+</a>
                                                {{-- @error('document')
                                                    <span class="error">
                                                        {{ $message }}
                                                    </span>
                                                @enderror --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section admission_hidden_class">
                                <h4>4. Student Photo<span class="required admission_class"></span></h4>

                                <div class="row">
                                    <div class="col-sm-4">

                                        <div class="form-group">
                                            <label class="control-label col-sm-2 pt-none"></label>
                                            <div class="col-sm-7">
                                                <input type="file" name="photo" class="dropify"
                                                    data-default-file="{{ isset($student) && $student->photo ? url($student->photo) : '' }}"
                                                    accept="image/*" />
                                                <span class="error">
                                                    @error('photo')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <footer class="panel-footer mt-lg mt-1">
                                <div class="row">
                                    <div class="col-md-2 col-md-offset-3">
                                        <button type="submit" class="btn btn-success" name="submit"
                                            value="save">
                                            Save </button>
                                    </div>
                                    {{-- <div class="col-md-2">
                                        <button type="submit" class="btn btn-default btn-block" name="submit"
                                            value="print">
                                            <i class="fas fa-plus-circle"></i> Save & Print </button>
                                    </div> --}}
                                </div>
                            </footer>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <script>
        $(document).ready(function() {
            $('.change-event').on('change click', (e) => {
                removeErrors();

            });

            // var $documentData = @json(old('document_type'));
            // console.log($documentData);



            $(".fileUpload").on('click', '.add', function() {
                var length = $('.fileUpload .row').length ?? 0;
                if (length > 4) {
                    toaster('You can add only 5 documents', "error");
                    return;
                }
                var newRow = $('.fileUpload .row').first().clone();
                newRow.find('select').val('');
                newRow.find('input').val('');
                newRow.find('.error').html('');

                $('.fileUpload .row').each(function() {
                    $(this).find('.buttons-icon').html(
                        '<a href="javascript:void(0);" class="btn btn-danger btn-sm remove">-</a>'
                    );
                });
                newRow.find('.buttons-icon').html(
                    '<a href="javascript:void(0);" style="margin-right:10px;" class="btn btn-danger btn-sm remove">-</a>' +
                    '<a href="javascript:void(0);"  class="btn btn-primary btn-sm add">+</a>'
                );
                $('.fileUpload').append(newRow);


            });

            $(".fileUpload").on('click', '.remove', function() {
                var length = $('.fileUpload .row').length ?? 0;
                if (length > 1) {
                    $(this).closest('.row').remove();
                    length = length - 1;

                    var lastRow = $('.fileUpload .row').last();
                    if (length > 1) {

                        lastRow.find('.buttons-icon').html(
                            '<a href="javascript:void(0);" style="margin-right:10px;" class="btn btn-danger btn-sm remove">-</a>' +
                            '<a href="javascript:void(0);" class="btn btn-primary btn-sm add">+</a>'
                        );
                    } else {

                        lastRow.find('.buttons-icon').html(
                            '<a href="javascript:void(0);" class="btn btn-primary btn-sm add">+</a>'
                        );
                    }
                }
            });

            $('input[name="registration_type"]').on('change click', (e) => {
                toggleClass($('input[name="registration_type"]:checked').val())
            })

            function toggleClass(val) {
                console.log(val)
                if (val == 'Admission') {
                    $('.enquiry_class').hide()
                    $('.admission_class').show()
                    $('.admission_hidden_class').show();
                    $('.enquiry_hidden_class').hide();
                } else {
                    $('.admission_class').hide()
                    $('.enquiry_class').show()
                    $('.admission_hidden_class').hide();
                    $('.enquiry_hidden_class').show();
                }
            }

            if ($('input[name="registration_type"]').val() != '') {
                toggleClass($('input[name="registration_type"]:checked').val())
            }


            var options = '<option value="">Select</option>'

            $('#allot_type').change(function() {
                const selectedId = $(this).val();
                $('#bus_id').html(options)
                $('#bus_route_id').html(options)
                $('#hostel_id').html(options);
                changeAllot(1, {
                    id: selectedId,
                    flag: 1
                });
                toggleHiden(selectedId)

            });

            $('#bus_id').change(function() {
                const selectedId = $(this).val();
                const allot_type = $("#allot_type").val() == "BUS" ? 2 : 3;
                $('#bus_route_id').html(options)
                changeAllot(2, {
                    id: selectedId,
                    flag: allot_type
                });
            });

            var hidden_allot_type = @json(old('allot_type', isset($student) ? $student->allot_type : 'DAY_SCHOLAR'));
            var hidden_bus_id = @json(old('bus_id', isset($student) ? $student->bus_id : ''));
            var hidden_bus_route_id = @json(old('bus_route_id', isset($student) ? $student->bus_route_id : ''));
            var hidden_hostel_id = @json(old('hostel_id', isset($student) ? $student->hostel_id : ''));
            if (hidden_allot_type != '') {
                $('#bus_id').html(options)
                $('#bus_route_id').html(options)
                $('#hostel_id').html(options)
                toggleHiden(hidden_allot_type);
                changeAllot(1, {
                    id: hidden_allot_type,
                    flag: 1
                }, true);
            }

            function toggleHiden(val) {
                if (val == 'BUS') {
                    $(".hostaler_class").hide()
                    $(".bus_class").show()
                } else if (val == 'HOSTALAR') {
                    $(".hostaler_class").show()
                    $(".bus_class").hide()
                } else {
                    $(".hostaler_class").hide()
                    $(".bus_class").hide()

                }
            }


            if (hidden_bus_id != '') {
                $('#bus_route_id').html(options)
                changeAllot(2, {
                    id: hidden_bus_id,
                    flag: 2
                }, true);
            }

            function changeAllot(flag, obj, onload = false) {
                var html = options;
                $.ajax({
                    url: @json(route('student.filters')),
                    type: "POST",
                    data: obj,
                    beforeSend: function() {

                    },
                    success: function(data) {
                        if (data.status == true) {
                            var optionsData = data.data ?? [];
                            var optionsFlag = data.flag ?? null;
                            var $selected = '';
                            if (flag == 1) {

                                if (optionsFlag == 'BUS') {
                                    if (onload) {
                                        $selected = hidden_bus_id;
                                    }
                                    optionsData?.map((item, index) => {
                                        html +=
                                            `<option value="${item.id}" ${$selected == item.id ? 'selected' :""}>${item.name}(${item.bus_number})</option>`;
                                    });
                                    $("#bus_id").html(html);
                                } else if (optionsFlag == 'HOSTALAR') {
                                    if (onload) {
                                        $selected = hidden_hostel_id;
                                    }
                                    optionsData?.map((item, index) => {
                                        html +=
                                            `<option value="${item.id}" ${$selected == item.id ? 'selected' :""}>${item.name}</option>`;
                                    });
                                    $("#hostel_id").html(html);

                                }
                            } else if (flag == 2) {
                                if (onload) {
                                    $selected = hidden_bus_route_id
                                }
                                optionsData?.map((item, index) => {
                                    html +=
                                        `<option value="${item.id}" ${$selected == item.id ? 'selected' :""}>${item.routename}(${item.routefare})</option>`;
                                });
                                $("#bus_route_id").html(html);
                            }
                        }
                    },
                    error: function() {},
                    complete: function() {

                    },
                });

            }


            function removeErrors() {
                $('#feedback').html('');
                const container = document.querySelector('.import-error-container');
                if (!container) {
                    console.error('Error: import-error-container element not found in DOM');
                    return;
                }
                const accordion = document.getElementById('errorAccordion');
                accordion.innerHTML = '';
                container.classList.add('d-none');
            }


            function showImportErrors(response) {
                if (!response || !Array.isArray(response.errors)) return;

                const container = document.querySelector('.import-error-container');
                const accordion = document.getElementById('errorAccordion');
                accordion.innerHTML = ''; // Clear previous errors

                response.errors.forEach((rowError, index) => {
                    const rowNumber = rowError.row;
                    const values = rowError.values || {};
                    const errors = rowError.errors || {};

                    let errorDetails = '';
                    Object.entries(errors).forEach(([field, messages]) => {
                        const value = values[field] ?? '';
                        errorDetails += `
                <tr>
                    <td><strong>${field}</strong></td>
                    <td>${messages.join(', ')}</td>
                    <td>${value}</td>
                </tr>
            `;
                    });

                    const itemHTML = `
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#errorAccordion" href="#collapse${index}">
                            Row #${rowNumber}
                        </a>
                    </h4>
                </div>
                <div id="collapse${index}" class="panel-collapse collapse ${index === 0 ? 'in' : ''}">
                    <div class="panel-body">
                        <table class="table table-condensed">
                            <thead>
                                <tr>
                                    <th>Field</th>
                                    <th>Error</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${errorDetails}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;

                    accordion.insertAdjacentHTML('beforeend', itemHTML);
                });

                container.classList.remove('d-none');
                // Trigger modal resize to adjust layout
                $('#myModal').modal('handleUpdate');
            }

            $('#importForm').on('submit', function(e) {
                e.preventDefault();
                removeErrors()
                var formData = new FormData(this);
                $('#feedback').html('<div class="alert alert-info">Uploading file...</div>');

                $.ajax({
                    url: '{{ route('student.import') }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        $('#feedback').html('');
                        if (response.status == true) {
                            toaster(response.message, 'success');

                            // $('#feedback').html(
                            //     '<div class="alert alert-success">Students imported successfully!</div>'
                            // );
                            setTimeout(function() {
                                location.href = @json(route('student.index'))
                            }, 1300);
                        } else {
                            var errorMessage = response?.message || response?.msg ||
                                'Error importing students.';
                            $('#feedback').html('<div class="alert alert-danger">' +
                                errorMessage +
                                '</div>');
                        }
                    },
                    error: function(xhr) {
                        console.log({
                            xhr
                        })
                        removeErrors();

                        $('#feedback').html('');

                        if (xhr?.status === 422 && xhr.responseJSON?.errors) {
                            showImportErrors(xhr.responseJSON);
                        } else {

                            var errorMessage = xhr.responseJSON?.message ||
                                'Error importing students.';
                            $('#feedback').html('<div class="alert alert-danger">' +
                                errorMessage +
                                '</div>');
                        }
                    }
                });
            });
        });
    </script>

</x-app-layout>
