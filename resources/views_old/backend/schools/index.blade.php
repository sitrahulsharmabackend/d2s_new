<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        {{ strpos($title, 'Edit') !== false ? str_replace('Edit', '', $title) : str_replace('Create', '', $title) }}
                        List</a>
                </li>
                <li class="">
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i>
                        {{ strpos($title, 'Edit') !== false ? $title : 'Create ' . $title }}</a>
                </li>
                @if (strpos($title, 'Edit') !== false)
                    <li class="">
                        <a href="#permission" data-toggle="tab"><i class="far fa-permission"></i> Assign Permission</a>
                    </li>
                @endif
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-export"
                            data-ajax-url = "{{ route('school.index') }}"> <!---table-export--->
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
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane " id="create">
                    <form></form>
                    <form action="{{ isset($id) ? route('school.update', $school->id) : route('school.store') }}#create"
                        class="form-horizontal form-bordered validate" enctype="multipart/form-data" method="post"
                        accept-charset="utf-8">
                        @csrf
                        @if (isset($id))
                            @method('PUT')
                        @endif
                        <div class="form-group">
                            <label class="col-md-3 control-label">School Name <span class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" autofocus name="name"
                                    value="{{ old('name', isset($school) ? $school->name : '') }}" />
                                <span class="error">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group mt-md">
                            <label class="col-md-3 control-label">School Code <span class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="code"
                                    value="{{ old('code', isset($school) ? $school->code : '') }}" />
                                <span class="error">
                                    @error('code')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Email <span class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="email"
                                    value="{{ old('email', isset($school) ? $school->email : '') }}" />
                                <span class="error">
                                    @error('email')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Password <span class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="password" class="form-control" name="password" value="" />
                                <span class="error">
                                    @error('password')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Confirm Password <span
                                    class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="password" class="form-control" name="cpassword" value="" />
                                <span class="error">
                                    @error('cpassword')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Mobile No <span class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="contact_no"
                                    value="{{ old('contact_no', isset($school) ? $school->contact_no : '') }}">
                                <span class="error">
                                    @error('contact_no')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Contact no </label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="alternate_contact_no"
                                    value="{{ old('alternate_contact_no', isset($school) ? $school->alternate_contact_no : '') }}" />
                                <span class="error">
                                    @error('alternate_contact_no')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Latitude</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="latitude"
                                    value="{{ old('latitude', isset($school) ? $school->latitude : '') }}" />
                                <span class="error">
                                    @error('latitude')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Longitude</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="longitude"
                                    value="{{ old('longitude', isset($school) ? $school->longitude : '') }}" />
                                <span class="error">
                                    @error('longitude')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Website</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="website"
                                    value="{{ old('website', isset($school) ? $school->website : '') }}" />
                                <span class="error">
                                    @error('website')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Brand Name</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="brand_name"
                                    value="{{ old('brand_name', isset($school) ? $school->brand_name : '') }}" />
                                <span class="error">
                                    @error('brand_name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Mobile App</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="mobile_app"
                                    value="{{ old('mobile_app', isset($school) ? $school->mobile_app : '') }}" />
                                <span class="error">
                                    @error('mobile_app')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Playstore Name</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="playstore_name"
                                    value="{{ old('playstore_name', isset($school) ? $school->playstore_name : '') }}" />
                                <span class="error">
                                    @error('playstore_name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Reciept no. code</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="reciept_no_code"
                                    placeholder="yy/xxxx"
                                    value="{{ old('reciept_no_code', isset($school) ? $school->reciept_no_code : '') }}" />
                                <span class="error">
                                    @error('reciept_no_code')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Sr No. Auto Start_With</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="sr_no_auto_start"
                                    placeholder="xxxx"
                                    value="{{ old('sr_no_auto_start', isset($school) ? $school->sr_no_auto_start : '') }}" />
                                <span class="error">
                                    @error('sr_no_auto_start')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Regstration Fees <span
                                    class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="number" class="form-control" name="registration_fee" placeholder=""
                                    value="{{ old('registration_fee', isset($school) ? $school->registration_fee : '') }}" />
                                <span class="error">
                                    @error('registration_fee')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Admit Card Lines</label>
                            <div class="col-md-6">
                                <textarea class="form-control" rows="3" name="admit_card_lines" placeholder="">{{ old('admit_card_lines', isset($school) ? $school->admit_card_lines : '') }}</textarea>
                                <span class="error">
                                    @error('admit_card_lines')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Board</label>
                            <div class="col-md-6">
                                <select class="form-control select2" name="board">
                                    <option value="" selected disabled>Select Board</option>
                                    <option value="CBSC"
                                        {{ 'CBSC' == old('board', isset($school) ? $school->board : '') ? 'selected' : '' }}>
                                        CBSC</option>
                                    <option value="RBSC"
                                        {{ 'RBSC' == old('board', isset($school) ? $school->board : '') ? 'selected' : '' }}>
                                        RBSC</option>
                                </select>
                                <span class="error">
                                    @error('board')
                                        {{ $message }}
                                    @enderror
                                </span>
                                <!-- <input type="text" class="form-control" name="state" value=""> -->
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">State <span class="required">*</span></label>
                            <div class="col-md-6">
                                <select class="form-control" data-action="{{ route('backend.getcity') }}"
                                    id="state" name="state">
                                    <option value="" selected disabled>Select States</option>
                                    @foreach ($State as $States)
                                        <option value="{{ $States->id }}"
                                            {{ $States->id == old('state', isset($school) ? $school->state_id : '') ? 'selected' : '' }}>
                                            {{ ucfirst($States->name) }}</option>
                                    @endforeach
                                </select>
                                <span class="error">
                                    @error('state')
                                        {{ $message }}
                                    @enderror
                                </span>
                                <!-- <input type="text" class="form-control" name="state" value=""> -->
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">City <span class="required">*</span></label>
                            <div class="col-md-6">
                                <select class="form-control" id="city" name="city">
                                    <option value="" selected disabled>Select City</option>
                                </select>
                                <input type="hidden" class="form-control" id="cty"
                                    value="{{ old('city', isset($school) ? $school->city_id : '') }}">
                                <span class="error">
                                    @error('city')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Address <span class="required">*</span></label>
                            <div class="col-md-6 mb-md">
                                <textarea type="text" rows="3" class="form-control" name="address">{{ old('address', isset($school) ? $school->address : '') }}</textarea>
                                <span class="error">
                                    @error('address')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">mdS User</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="mds_user"
                                    value="{{ old('mds_user', isset($school) ? $school->mds_user : '') }}">
                                <span class="error">
                                    @error('mds_user')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">mdS Password</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="mds_password"
                                    value="{{ old('mds_password', isset($school) ? $school->mds_password : '') }}">
                                <span class="error">
                                    @error('mds_password')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">mdS Sender ID</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="mds_sender_id"
                                    value="{{ old('mds_sender_id', isset($school) ? $school->mds_sender_id : '') }}">
                                <span class="error">
                                    @error('mds_sender_id')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-offset-3 col-md-3">
                                <label class="control-label pt-none">School Logo</label>
                                <input type="file" name="school_logo" class="dropify"
                                    data-default-file="{{ isset($school) && $school->school_logo ? url($school->school_logo) : url('/uploads/app_image/logo_2.png') }}" />
                                <span class="error">
                                    @error('school_logo')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="col-md-3 mb-md">
                                <label class="control-label pt-none">Principal Signature</label>
                                <input type="file" name="principal_sign_img" class="dropify"
                                    data-default-file="{{ isset($school) && $school->principal_sign_img ? url($school->principal_sign_img) : url('/uploads/app_image/logo-mdall.png') }}" />
                                <span class="error">
                                    @error('principal_sign_img')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-offset-3 col-md-3">
                                <label class="control-label pt-none">Exam Incharge Signature</label>
                                <input type="file" name="exam_incharge_sign_img" class="dropify"
                                    data-default-file="{{ isset($school) && $school->exam_incharge_sign_img ? url($school->exam_incharge_sign_img) : url('/uploads/app_image/printing-logo.png') }}" />
                                <span class="error">
                                    @error('exam_incharge_sign_img')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="col-md-3 mb-md">
                                <label class="control-label pt-none">Class Teacher Signature</label>
                                <input type="file" name="class_teacher_sign_img" class="dropify"
                                    data-default-file="{{ isset($school) && $school->class_teacher_sign_img ? url($school->class_teacher_sign_img) : url('/uploads/app_image/report-card-logo.png') }}" />
                                <span class="error">
                                    @error('class_teacher_sign_img')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-offset-3 col-md-3">
                                <label class="control-label pt-none">Other</label>
                                <input type="file" name="other_sign_img" class="dropify"
                                    data-default-file="{{ isset($school) && $school->other_sign_img ? url($school->other_sign_img) : url('/uploads/app_image/printing-logo.png') }}" />
                                <span class="error">
                                    @error('other_sign_img')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <footer class="panel-footer mt-lg">
                            <div class="row">
                                <div class="col-md-2 col-md-offset-3">
                                    <button type="submit" class="btn btn-default btn-block" name="submit"
                                        value="save">
                                        <i class="fas fa-plus-circle"></i> Save </button>
                                </div>
                            </div>
                        </footer>
                    </form>
                </div>

                @if (strpos($title, 'Edit') !== false)

                    <div class="tab-pane " id="permission">
                        <div class="container mt-4">
                            <form action="{{ isset($id) ? route('school.permission', $school) : '#' }}#permission"
                                class="" enctype="multipart/form-data" method="post" accept-charset="utf-8">
                                @csrf
                                @if (isset($id))
                                    @method('PUT')
                                @endif
                                <input type="hidden" name="role_id" value="{{ $role->id }}">

                                <div class="row">
                                    @foreach ($MasterPermission as $permission)
                                        <div class="col-md-4">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox"
                                                    {{ $role->permissions()->where('role_permissions.user_id', $school->user_id)->where('permission_id', $permission->id)->exists() ? 'checked' : '' }}
                                                    class="custom-control-input" name="permissions[]"
                                                    value="{{ $permission->id }}"
                                                    id="permission_{{ $permission->id }}" checked>
                                                <label class="custom-control-label"
                                                    for="permission_{{ $permission->id }}">
                                                    {{ $permission->description }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn btn-primary mt-3">Save</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

</x-app-layout>
