<style>
    .datepicker {
        z-index: 1151 !important;
        /* modal z-index is 1050 */
    }
</style>
<form action="{{ isset($id) ? route('student.update', $student->id) : route('student.store') }}" method="POST"
    enctype="multipart/form-data" id="studentForm">
    @csrf
    @php
        $row = $student ?? null;
    @endphp

    @if (isset($id))
        <input type="hidden" name="method_form" value="EDIT">
        <input type="hidden" name="id" value="{{ $row->id }}">
    @else
        <input type="hidden" name="method_form" value="CREATE">
    @endif


    <div class="form-row">
        <div class="form-group col-md-4 subject_show">
            <label><strong>Registration Type<span class="text-danger">*</span></strong></label>
            <select name="registration_type" id="registration_type" required class="form-control ">
                @foreach (config('master.registration_type') ?? [] as $key => $val)
                    <option value="{{ $key }}" @selected(old('registration_type', isset($student) ? $student->registration_type : key(config('master.registration_type'))) == $key)>
                        {{ $key ?? '' }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4 enquiry_form">
            <label><strong>Enquiry No.<span class="text-danger">*</span></strong></label>
            <input type="text" name="enquiry_no" id="enquiry_no" class="form-control"
                value="{{ old('enquiry_no', isset($student) ? $student->enquiry_no : @$enquiry_no) }}" readonly>
        </div>

        <div class="form-group col-md-4 enquiry_form">
            <label><strong>Enquiry/Reg. Fees<span class="text-danger">*</span></strong></label>
            <input type="text" name="enquiry_reg_fees" id="enquiry_reg_fees" class="form-control"
                value="{{ @$row->enquiry_reg_fees ?? '' }}" onkeypress="if(this.value.length==12) return false;">
        </div>

        <div class="form-group col-md-4 admission_form">
            <label><strong>SR No.<span class="text-danger"> (Auto generated SR No)</span></strong></label>
            <input type="text" name="sr_no" id="sr_no" class="form-control"
                value="{{ old('sr_no', isset($student) ? $student->sr_no_auto_start : @$Sr_no) }}" readonly>
        </div>

    </div>


    {{-- ========== Basic Information ========== --}}
    <h3 class="border-top pt-3 mt-4 mb-3 font-weight-bold">1. Basic Information</h3>

    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="class">Class <span class="text-danger">*</span></label>
            <select class="form-control" name="class" id="class">
                <option value="">Select</option>
                @foreach ($Class ?? [] as $e)
                    <option value="{{ $e['class_section_id'] }}" @selected($e['class_section_id'] == old('class', isset($student) ? $student->class_id . '_' . $student->section_id : ''))>
                        {{ $e['class_section_name'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label for="name">Student Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name"
                value="{{ old('name', isset($student) ? $student->name : '') }}">
        </div>

        <div class="form-group col-md-4">
            <label for="father_name">Father Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="father_name" id="father_name"
                value="{{ old('father_name', isset($student) ? $student->father_name : '') }}">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="mother_name">Mother Name</label>
            <input type="text" class="form-control" name="mother_name" id="mother_name"
                value="{{ old('mother_name', isset($student) ? $student->mother_name : '') }}">
        </div>

        <div class="form-group col-md-4">
            <label>Gender <span class="text-danger">*</span></label>
            <select name="gender" id="gender" required class="form-control ">
                @foreach (config('master.gender') ?? [] as $key => $val)
                    <option value="{{ $key }}" @selected(old('gender', isset($student) ? $student->gender : key(config('master.gender'))) == $key)>
                        {{ $key ?? '' }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label for="dob">DOB <span class="text-danger">*</span></label>

            <input type="text" class="form-control datepicker_class air-datepicker" name="dob" id="dob"
                placeholder="yyyy-mm-dd" value="{{ old('dob', isset($student) ? $student->dob : '') }}">
            {{-- <span class="input-group-text"><i class="bi bi-calendar-event"></i></span> --}}
            @error('dob')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="contact_no">Contact <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="contact_no" id="contact_no"
                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);"
                value="{{ old('contact_no', isset($student) ? $student->contact_no : '') }}">
        </div>

        <div class="form-group col-md-4">
            <label for="religion">Religion</label>
            <select class="form-control" name="religion" id="religion">
                <option value="">Select</option>
                @foreach (config('master.religion') ?? [] as $key => $val)
                    <option value="{{ $key }}" @selected($key == old('religion', $student->religion ?? ''))>{{ $val }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label for="social_category">Social Category</label>
            <select class="form-control" name="social_category" id="social_category">
                <option value="">Select</option>
                @foreach (config('master.social_category') ?? [] as $key => $val)
                    <option value="{{ $key }}" @selected($key == old('social_category', $student->social_category ?? ''))>{{ $val }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label for="rural_urban">Rural/Urban</label>
            <select class="form-control" name="rural_urban" id="rural_urban">
                @foreach (config('master.rural_urban') ?? [] as $key => $val)
                    <option value="{{ $key }}" @selected(old('rural_urban', isset($student) ? $student->rural_urban : key(config('master.rural_urban'))) == $key)>{{ $key }}</option>
                @endforeach
            </select>
        </div>

        {{-- Address and Others --}}
        <div class="form-group col-md-4">
            <label for="address">Address</label>
            <textarea class="form-control" name="address" id="address" rows="2">{{ old('address', $student->address ?? '') }}</textarea>
        </div>

        <div class="form-group col-md-4">
            <label for="description">Description</label>
            <textarea class="form-control" name="description" id="description" rows="2">{{ old('description', $student->description ?? '') }}</textarea>
        </div>

        <div class="form-group col-md-4">
            <label for="alternate_contact_no">Contact Other</label>
            <input type="text" class="form-control" name="alternate_contact_no" id="alternate_contact_no"
                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10);"
                value="{{ old('alternate_contact_no', $student->alternate_contact_no ?? '') }}">
        </div>
    </div>

    {{-- === More Detailed Information === --}}
    <h3 class="border-top pt-3 mt-4 mb-3 font-weight-bold admission_form">2. Detailed Information</h3>

    <div class="form-row admission_form">
        <div class="form-group col-md-4">
            <label for="roll_no">Roll No.<span class="text-danger"></span></label>
            <input type="text" class="form-control" name="roll_no" id="roll_no"
                value="{{ old('roll_no', $student->roll_no ?? '') }}">

        </div>
        <div class="form-group col-md-4">
            <label for="doa">DOA <span class="text-danger">*</span></label>
            <input type="text" class="form-control datepicker_class air-datepicker" name="doa" id="doa"
                placeholder="yyyy-mm-dd" value="{{ old('doa', $student->doa ?? '') }}">

        </div>
        <div class="form-group col-md-4">
            <label for="rte_non_rte">RTE/NON-RTE <span class="text-danger">*</span></label>
            <select class="form-control" name="rte_non_rte" id="rte_non_rte">
                @foreach (config('master.rte_non_rte') ?? [] as $key => $val)
                    <option value="{{ $key }}" @selected(old('rte_non_rte', isset($student) ? $student->rte_non_rte : key(config('master.rte_non_rte'))) == $key)>{{ $key }}</option>
                @endforeach
            </select>
        </div>


        <div class="form-group col-md-4">
            <label for="admission_year">Admission Year <span class="text-danger">*</span></label>
            <select class="form-control" name="admission_year" id="admission_year">
                <option value="">Select</option>
                @foreach ($Session ?? [] as $e)
                    <option value="{{ $e->id }}" @selected(@$student && @$student->admission_year ? $e->id == old('admission_year', $student->admission_year ?? '') : $e->name == now()->year . '-' . now()->addYear()->format('y'))>{{ $e->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label for="blood_group">Blood Group</label>
            <select class="form-control" name="blood_group" id="blood_group">
                <option value="">Select</option>
                @foreach (config('master.blood_group') ?? [] as $key => $val)
                    <option value="{{ $key }}" @selected($key == old('blood_group', $student->blood_group ?? ''))>{{ $val }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label for="email">Email<span class="text-danger"></span></label>
            <input type="email" class="form-control" name="email" id="email"
                value="{{ old('email', $student->email ?? '') }}">

        </div>
        <div class="form-group col-md-4">
            <label for="aadhar_no">Aadhar<span class="text-danger"></span></label>
            <input type="text" class="form-control" name="aadhar_no" id="aadhar_no"
                value="{{ old('aadhar_no', $student->aadhar_no ?? '') }}"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12);">

        </div>

        <div class="form-group col-md-4">
            <label for="pan_no">PAN No<span class="text-danger"></span></label>
            <input type="text" class="form-control" name="pan_no" id="pan_no"
                value="{{ old('pan_no', $student->pan_no ?? '') }}"
                oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0,10);"
                onkeypress="if(this.value.length==10) return false;">

        </div>


        <div class="form-group col-md-4">
            <label for="appar_id">APPAR Id<span class="text-danger"></span></label>
            <input type="text" class="form-control" name="appar_id" id="appar_id"
                value="{{ old('appar_id', $student->appar_id ?? '') }}"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12);">
            @error('appar_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    <input type="hidden" value="{{ old('allot_type', isset($student) ? $student->allot_type : 'DAY_SCHOLAR') }}"
        id="hidden_allot_type" name="hidden_allot_type">
    <input type="hidden" value="{{ old('bus_id', isset($student) ? $student->bus_id : '') }}" id="hidden_bus_id"
        name="hidden_bus_id">
    <input type="hidden" value="{{ old('bus_route_id', isset($student) ? $student->bus_route_id : '') }}"
        id="hidden_bus_route_id" name="hidden_bus_route_id">
    <input type="hidden" value="{{ old('hostel_id', isset($student) ? $student->hostel_id : '') }}"
        id="hidden_hostel_id" name="hidden_hostel_id">
    <div class="form-row admission_form">
        <div class="form-group col-md-4">
            <label for="allot_type">Allot Type</label>
            <select class="form-control" name="allot_type" id="allot_type">
                <option value="">Select</option>
                @foreach (config('master.allot_type') ?? [] as $key => $val)
                    <option value="{{ $key }}" @selected($key == old('allot_type', $student->allot_type ?? 'DAY_SCHOLAR'))>{{ $val }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group col-md-4 bus_class">
            <label for="bus_id">Allot Type</label>
            <select class="form-control" name="bus_id" id="bus_id">

            </select>
        </div>
        <div class="form-group col-md-4 bus_class">
            <label for="bus_route_id">Bus Route</label>
            <select class="form-control" name="bus_route_id" id="bus_route_id">
                <option value="">Select</option>
            </select>
        </div>
        <div class="form-group col-md-4 hostaler_class">
            <label for="hostel_id">Hostel</label>
            <select class="form-control" name="hostel_id" id="hostel_id">
                <option value="">Select</option>
            </select>
        </div>
    </div>

    {{-- === Uploads === --}}
    <h3 class="border-top pt-3 mt-4 mb-3 font-weight-bold admission_form">3. Document Upload</h3>

    <div class="fileUpload admission_form">

        <div class="form-row">
            <div class="form-group col-md-4">
                <label>Document Type</label>
                <select class="form-control" name="document_type[]" id="document_type">
                    <option value="">Select</option>
                    @foreach (config('master.document_type') ?? [] as $key => $val)
                        <option value="{{ $key }}">{{ $val }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group col-md-6">
                <label>Upload Document</label>
                <input type="file" name="document[]" class="form-control-file">
            </div>

            <div class="form-group col-md-2 buttons-icon">
                <a href="javascript:void(0);" class="btn btn-primary btn-sm add" style="margin-top:40px">+</a>
            </div>

        </div>
    </div>


    <div class="form-row admission_form">
        <div class="form-group col-md-4">
            <label>Student Photo</label>
            <input type="file" name="photo" class="dropify"
                data-default-file="{{ isset($student) && $student->photo ? url($student->photo) : '' }}"
                accept="image/*">
        </div>
    </div>
</form>


<script>
    $(document).ready(function() {
$('.datepicker_class')
  .on('keydown paste', function(e) {
      e.preventDefault();
  });

        // Initialize all current datepicker fields
         if ($.fn.datepicker !== undefined) {
        $('.datepicker_class').each(function() {

      $(this).datepicker({
        language: {
          days: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
          daysShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
          daysMin: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
          months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
          monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          today: 'Today',
          autoClose: true,
          clear: 'Clear',
          dateFormat: 'yyyy-mm-dd',
          firstDay: 0,
          keyboardNav: false
        }
      });
        });

    }
        //     $(this).datepicker({
        //         language: 'en',
        //         dateFormat: 'yyyy-mm-dd', // ✅ correct for Air Datepicker
        //         firstDay: 0, // Sunday (India)
        //         autoClose: true,
        //         clearButton: true,
        //         todayButton: true,
        //         position: 'bottom left'
        //     });

        // });

        // If you add datepickers dynamically later (AJAX or modal)
        // $(document).on('focus', '.datepicker_class', function() {
        //     if (!$(this).hasClass('datepicker-initialized')) {
        //         $(this).datepicker({
        //             language: 'en',
        //             dateFormat: 'yyyy-mm-dd', // ✅ correct for Air Datepicker
        //             firstDay: 0, // Sunday (India)
        //             autoClose: true,
        //             clearButton: true,
        //             todayButton: true,
        //             position: 'bottom left'
        //         });
        //         .addClass('datepicker-initialized');
        //     }
        // });

    });
</script>
