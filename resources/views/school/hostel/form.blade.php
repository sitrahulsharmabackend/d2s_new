<form class="login-form"
      action="{{ isset($id) ? route('hostel.update', $row->id) : route('hostel.store') }}"
      method="POST" enctype="multipart/form-data">
  @csrf
  {{-- @if (isset($id))
    @method('PUT')
  @endif --}}

  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="name">Name <span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter name" name="name" id="name" class="form-control input-n" value="{{ old('name', isset($row) ? $row->name : '') }}" required>
    </div>



    <div class="form-group col-md-12">
      <label for="hostel_no">Hostel No<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Hostel No" name="hostel_no" id="hostel_no" class="form-control input-n" value="{{ old('hostel_no', isset($row) ? $row->hostel_no : '') }}"  required>
    </div>

 <div class="form-group col-md-12">
      <label for="amount">Hostel Amount<span class="text-danger"></span></label>
      <input type="text" placeholder="Enter Hostel Amount" name="amount" id="amount" class="form-control input-n" value="{{ old('amount', isset($row) ? $row->amount : '') }}"  required>
    </div>

    <div class="form-group col-md-12">
      <label for="warden_name">Enter Warden Name<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Warden Name" name="warden_name" id="warden_name" class="form-control input-n" value="{{ old('warden_name', isset($row) ? $row->warden_name : '') }}" required>
    </div>

     {{-- <div class="form-group col-md-12">
      <label for="hostel_no">Warden Address<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Hostel No" name="hostel_no" id="hostel_no" class="form-control input-n" value="{{ old('hostel_no', isset($row) ? $row->hostel_no : '') }}"  required>
    </div>
     <div class="form-group col-md-12">
      <label for="hostel_no">Hostel No<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Hostel No" name="hostel_no" id="hostel_no" class="form-control input-n" value="{{ old('hostel_no', isset($row) ? $row->hostel_no : '') }}"  required>
    </div>
     <div class="form-group col-md-12">
      <label for="hostel_no">Hostel No<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Hostel No" name="hostel_no" id="hostel_no" class="form-control input-n" value="{{ old('hostel_no', isset($row) ? $row->hostel_no : '') }}"  required>
    </div>
     <div class="form-group col-md-12">
      <label for="hostel_no">Hostel No<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Hostel No" name="hostel_no" id="hostel_no" class="form-control input-n" value="{{ old('hostel_no', isset($row) ? $row->hostel_no : '') }}"  required>
    </div> --}}
  </div>

</form>
