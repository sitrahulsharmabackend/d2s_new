<form action="{{ isset($id) ? route('school.update', $school->id) : route('school.store') }}" method="POST"
    enctype="multipart/form-data" id="studentForm">
    @csrf
    @php
        $row = $school ?? null;
    @endphp

    @if (isset($id))
        <input type="hidden" name="method_form" value="EDIT">
        <input type="hidden" name="id" value="{{ $row->id }}">
    @else
        <input type="hidden" name="method_form" value="CREATE">
    @endif


    <div class="form-row">
        <div class="form-group col-md-4 subject_show">
            <label>School Name<span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control input-n"
                value="{{ old('name', $row->name ?? '') }}">
        </div>
        <div class="form-group col-md-4 enquiry_form">
            <label>School Code<span class="text-danger">*</span></label>
            <input type="text" name="code" id="code" class="form-control input-n"
                value="{{ old('code', isset($row) ? $row->code : '') }}">
        </div>

        <div class="form-group col-md-4">
            <label for="email">Email<span class="text-danger">*</span></label>
            <input type="email" class="form-control input-n" name="email" id="email"
                value="{{ old('email', $row->email ?? '') }}">

        </div>
        <div class="form-group col-md-4">
            <label for="password">Password<span class="text-danger">*</span></label>
            <input type="password" class="form-control input-n" name="password" id="password" value="">

        </div>
        <div class="form-group col-md-4">
            <label for="cpassword">Confirm Password<span class="text-danger">*</span></label>
            <input type="password" class="form-control input-n" name="cpassword" id="cpassword" value="">

        </div>
        <div class="form-group col-md-4">
            <label for="contact_no">Mobile No <span class="text-danger">*</span></label>
            <input type="text" class="form-control input-n" name="contact_no" id="contact_no"
                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);"
                value="{{ old('contact_no', isset($row) ? $row->contact_no : '') }}">
        </div>
        <div class="form-group col-md-4">
            <label for="alternate_contact_no">Contact No <span class="text-danger"></span></label>
            <input type="text" class="form-control input-n" name="alternate_contact_no" id="alternate_contact_no"
                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);"
                value="{{ old('alternate_contact_no', isset($row) ? $row->alternate_contact_no : '') }}">
        </div>

        <div class="form-group col-md-4">
            <label for="latitude">Latitude <span class="text-danger"></span></label>
            <input type="text" class="form-control input-n" name="latitude" id="latitude"
                value="{{ old('latitude', isset($row) ? $row->latitude : '') }}">
        </div>

        <div class="form-group col-md-4">
            <label for="longitude">Longitude<span class="text-danger"></span></label>
            <input type="text" class="form-control input-n" name="longitude" id="longitude"
                value="{{ old('longitude', isset($row) ? $row->longitude : '') }}">
        </div>

        <div class="form-group col-md-4">
            <label for="website">Website<span class="text-danger"></span></label>
            <input type="text" class="form-control input-n" name="website" id="website"
                value="{{ old('website', isset($row) ? $row->website : '') }}">
        </div>

        <div class="form-group col-md-4">
            <label for="brand_name">Brand Name<span class="text-danger"></span></label>
            <input type="text" class="form-control input-n" name="brand_name" id="brand_name"
                value="{{ old('brand_name', isset($row) ? $row->brand_name : '') }}">
        </div>



        <div class="form-group col-md-4">
            <label for="mobile_app">Mobile App<span class="text-danger"></span></label>
            <input type="text" class="form-control input-n" name="mobile_app" id="mobile_app"
                value="{{ old('mobile_app', isset($row) ? $row->mobile_app : '') }}">
        </div>
        <div class="form-group col-md-4">
            <label for="playstore_name">Playstore Name<span class="text-danger"></span></label>
            <input type="text" class="form-control input-n" name="playstore_name" id="playstore_name"
                value="{{ old('playstore_name', isset($row) ? $row->playstore_name : '') }}">
        </div>
        <div class="form-group col-md-4">
            <label for="reciept_no">Reciept no<span class="text-danger"></span></label>
            <input type="number" min="1" class="form-control input-n" name="reciept_no" id="reciept_no"
                value="{{ old('reciept_no', isset($row) ? $row->reciept_no : '') }}">
        </div>
        <div class="form-group col-md-4">
            <label for="reciept_no_code">Reciept no. code<span class="text-danger"></span></label>
            <input type="text" class="form-control input-n" name="reciept_no_code" id="reciept_no_code"
                value="{{ old('reciept_no_code', isset($row) ? $row->reciept_no_code : '') }}">
        </div>
        <div class="form-group col-md-4">
            <label for="formal_reciept_no">Formal Reciept no<span class="text-danger"></span></label>
            <input type="number"  min="1" class="form-control input-n" name="formal_reciept_no" id="formal_reciept_no"
                value="{{ old('formal_reciept_no', isset($row) ? $row->formal_reciept_no : '') }}">
        </div>

        <div class="form-group col-md-4 ">
            <label>Sr No. Auto Start_With<span class="text-danger"></span></label>
            <input type="text" name="sr_no_auto_start" id="sr_no_auto_start" class="form-control input-n"
                value="{{ old('sr_no_auto_start', isset($row) ? $row->sr_no_auto_start : '') }}">
        </div>




        <div class="form-group col-md-4">
            <label>Regstration Fees<span class="text-danger"></span></label>
            <input type="text" name="registration_fee" id="registration_fee" class="form-control input-n"
                value="{{ @$row->registration_fee ?? '' }}" onkeypress="if(this.value.length==12) return false;">
        </div>



        {{-- <div class="form-group col-md-4">
            <label>Reg. Fees<span class="text-danger">*</span></label>
            <input type="text" name="registration_fee" id="registration_fee" class="form-control input-n"
                value="{{ @$row->registration_fee ?? '' }}" onkeypress="if(this.value.length==12) return false;">
        </div> --}}
        {{--  --}}

        <div class="form-group col-md-4">
            <label for="admit_card_lines">Admit Card Lines</label>
            <textarea class="form-control textarea-n" name="admit_card_lines" id="admit_card_lines" rows="2">{{ old('admit_card_lines', $row->admit_card_lines ?? '') }}</textarea>
        </div>

        <div class="form-group col-md-4">
            <label for="board">Board <span class="text-danger"></span></label>
            <select class="form-control dropdown-n" name="board" id="board">
                <option value="" selected disabled>Select Board</option>
                <option value="CBSC"
                    {{ 'CBSC' == old('board', isset($school) ? $school->board : '') ? 'selected' : '' }}>
                    CBSC</option>
                <option value="RBSC"
                    {{ 'RBSC' == old('board', isset($school) ? $school->board : '') ? 'selected' : '' }}>
                    RBSC</option>
            </select>
        </div>

        <div class="form-group col-md-4">
            <label for="state">State <span class="text-danger">*</span></label>
            <select class="form-control dropdown-n" name="state" id="state"
                data-action="{{ route('backend.getcity') }}">
                <option value="" selected disabled>Select States</option>
                @foreach ($State as $States)
                    <option value="{{ $States->id }}"
                        {{ $States->id == old('state', isset($school) ? $school->state_id : '') ? 'selected' : '' }}>
                        {{ ucfirst($States->name) }}</option>
                @endforeach
            </select>
        </div>
        <input type="hidden" class="form-control" id="cty"
            value="{{ old('city', isset($school) ? $school->city_id : '') }}">

        <div class="form-group col-md-4">
            <label for="city">City<span class="text-danger">*</span></label>
            <select class="form-control dropdown-n" id="city" name="city">
                <option value="" selected disabled>Select City</option>
            </select>

        </div>

        <div class="form-group col-md-4">
            <label for="address">Address<span class="text-danger">*</span></label>
            <textarea class="form-control textarea-n" name="address" id="address" rows="2">{{ old('address', $row->address ?? '') }}</textarea>
        </div>

        <!-- <div class="form-group col-md-4">
            <label>mdS User<span class="text-danger"></span></label>
            <input type="text" name="mds_user" id="mds_user" class="form-control input-n"
                value="{{ @$row->mds_user ?? '' }}">
        </div>
        <div class="form-group col-md-4">
            <label>mdS Password<span class="text-danger"></span></label>
            <input type="text" name="mds_password" id="mds_password" class="form-control input-n"
                value="{{ @$row->mds_password ?? '' }}">
        </div>

        <div class="form-group col-md-4">
            <label>mdS Sender ID<span class="text-danger"></span></label>
            <input type="text" name="mds_sender_id" id="mds_sender_id" class="form-control input-n"
                value="{{ @$row->mds_sender_id ?? '' }}">
        </div> -->

        <div class="form-group col-md-4">
            <label>Username<span class="text-danger"></span></label>
            <input {{ @$row->user?->username ? 'disabled' : '' }} type="text" name="username" id="username" class="form-control input-n" value="{{ @$row->user?->username ?? '' }}"
                autocomplete="off" required>
        </div>

    </div>

    <div class="form-row admission_form">
        <div class="form-group col-md-4">
            <label>School Logo</label>
            <input type="file" name="school_logo" class="dropify"
                data-default-file="{{ isset($row) && $row->school_logo ? url($row->school_logo) : '' }}"
                accept="image/*">
        </div>
        <div class="form-group col-md-4">
            <label>Principal Signature</label>
            <input type="file" name="principal_sign_img" class="dropify"
                data-default-file="{{ isset($row) && $row->principal_sign_img ? url($row->principal_sign_img) : '' }}"
                accept="image/*">
        </div>
        <div class="form-group col-md-4">
            <label>Exam Incharge Signature</label>
            <input type="file" name="exam_incharge_sign_img" class="dropify"
                data-default-file="{{ isset($row) && $row->exam_incharge_sign_img ? url($row->exam_incharge_sign_img) : '' }}"
                accept="image/*">
        </div>
        <div class="form-group col-md-4">
            <label>Class Teacher Signature</label>
            <input type="file" name="class_teacher_sign_img" class="dropify"
                data-default-file="{{ isset($row) && $row->class_teacher_sign_img ? url($row->class_teacher_sign_img) : '' }}"
                accept="image/*">
        </div>
        <div class="form-group col-md-4">
            <label>Other</label>
            <input type="file" name="other_sign_img" class="dropify"
                data-default-file="{{ isset($row) && $row->other_sign_img ? url($row->other_sign_img) : '' }}"
                accept="image/*">
        </div>
    </div>
</form>
