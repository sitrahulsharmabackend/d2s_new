<form action="{{ isset($id) ? route('teacher.update', $row->id) : route('teacher.store') }}" method="POST"
    enctype="multipart/form-data" class="form-horizontal form-bordered validate frm-create" accept-charset="utf-8">
    @csrf
    @if (isset($id))
                                  <input type="hidden" name="method_form" value="EDIT" >
                                  <input type="hidden" name="id" value="{{ $row->user_id }}" >
@else
<input type="hidden" name="method_form" value="CREATE" >
                            @endif
    @php
        $row = $teacher ?? null;
    @endphp
    <div class="form-row">
        <!-- <div class="form-group col-md-4"> -->
            <!-- <label><strong>State<span class="text-danger"></span></strong></label> -->
            <input type="hidden" name="state" id="state" class="form-control input-n"
                value="{{ $SchoolData->state?->name ?? '' }}" readonly>
            <input type="hidden" class="form-control" name="state_id" id="state_id"
                value="{{ $SchoolData->state_id ?? 0 }}" readonly>
        <!-- </div> -->
        <!-- <div class="form-group col-md-4"> -->
            <!-- <label><strong>City<span class="text-danger"></span></strong></label> -->
            <input type="hidden" name="city" id="city" class="form-control input-n"
                value="{{ $SchoolData->city->name ?? '' }}" readonly>
            <input type="hidden" class="form-control" name="city_id" id="city_id"
                value="{{ $SchoolData->city_id ?? 0 }}" readonly>
        <!-- </div> -->
        <div class="form-group col-md-6">
            <label><strong>School<span class="text-danger"></span></strong></label>
            <input type="text" name="schedule_at" id="schedule_at" class="form-control bg-green input-n"
                value="{{ $SchoolData->name ?? '' }}" readonly>
        </div>

        <div class="form-group col-md-6">
            <label><strong>Member Type<span class="text-danger">*</span></strong></label>
            <select name="role_id" id="role_id" required class="form-control dropdown-n">
                <option value="" selected disabled>Select</option>

                @foreach ($schoolRoleData as $e)
                    <option value="{{ $e->id }}" @selected($e->id == old('role_id', isset($teacher) ? $teacher->users->role_id ?? '' : ''))>
                        {{ $e->name }}</option>
                @endforeach
            </select>
        </div>

    </div>


    <div class="form-row">

        <div class="form-group col-md-6">
            <label><strong>Name<span class="text-danger">*</span></strong></label>
            <input type="text" name="first_name" id="first_name" class="form-control input-n"
                value="{{ @$row->first_name ?? '' }}">
        </div>
        <!-- <div class="form-group col-md-6"> -->
            <!-- <label><strong>Last Name<span class="text-danger"></span></strong></label> -->
            <input type="hidden" name="last_name" id="last_name" class="form-control input-n"
                value="{{ @$row->last_name ?? '' }}">
        <!-- </div> -->
        <div class="form-group col-md-6">
            <label><strong>Email<span class="text-danger">*</span></strong></label>
            <input type="email" name="email" id="email" class="form-control input-n" value="{{ @$row->email ?? '' }}"
                autocomplete="new-email"
       readonly
       onfocus="this.removeAttribute('readonly');" required>
        </div>

        <div class="form-group col-md-6">
            <label><strong>Username<span class="text-danger">*</span></strong></label>
            <input readonly {{ @$row->username ? 'disabled' : '' }} type="text" name="username" id="username" class="form-control input-n" value="{{ @$row->username ?? $code }}"
                autocomplete="" required>
       <input type="hidden" id="code" value="{{$code}}">
        </div>

       <!--  <div class="form-group col-md-6">
            <label><strong>Password<span class="text-danger">*</span></strong></label>
            <input type="password" name="password" id="password" class="form-control input-n" value=""
                autocomplete="off">
        </div> -->

        <div class="form-group col-md-6">
            <label><strong>Contact Number<span class="text-danger">*</span></strong></label>
            <input type="text" name="contact" id="contact" class="form-control input-n" value="{{ @$row->contact ?? '' }}"
                onkeypress="if(this.value.length==12) return false;">
        </div>
        <div class="form-group col-md-6">
            <label><strong>Date of birth<span class="text-danger"></span></strong></label>
            <input type="date" name="dob" id="dob" class="form-control input-n" value="{{ @$row->dob ?? '' }}">
        </div>
        
        <!-- <div class="form-group col-md-6 subject_show">
            <label><strong>Subject<span class="text-danger"></span></strong></label>
            <select name="subject_id" id="subject_id" required class="form-control  dropdown-n">
                <option value="" selected>Select</option>
                @foreach ($SubjectData ?? [] as $e)
                    <option value="{{ $e->subject_id }}" @selected($e->subject_id == old('class', isset($row) ? $row->subject_id : ''))>
                        {{ $e->subject->name ?? '' }}</option>
                @endforeach
            </select>
        </div> -->


    </div>
    <!-- <div class="form-group">
            <label><strong>Class<span class="text-danger"></span></strong></label>
            <select name="class[]" id="class" multiple class="form-control select2 dropdown-n">
                @foreach ($Class ?? [] as $e)
                    @php
                        $is_selected = isset($teacher)
                            ? $teacher->class_assign_teacher->contains(function ($item) use ($e) {
                                return $item['class_id'] === $e['class_id'] && $item['section_id'] === $e['section_id'];
                            })
                            : false;
                    @endphp
                    <option value="{{ $e['class_section_id'] }}" @selected($e['class_section_id'] == old('class', $is_selected))>
                        {{ $e['class_section_name'] }}</option>
                @endforeach
            </select>
        </div> -->


    <!-- ===== Message Section ===== -->
    <div class="form-group">
        <label><strong>Address<span class="text-danger"></span></strong></label>
        <textarea name="address" id="address" class="form-control textarea-n" rows="6">{{ @$row->address ?? '' }}</textarea>
    </div>

</form>
