<form class="login-form"
      action="{{ isset($id) ? route('school.direction.update', $row->id) : route('school.direction.store') }}"
      method="POST" enctype="multipart/form-data">
  @csrf
   @if(isset($row))
      @method('PUT')
  @endif
  <div class="form-row">
    
    <div class="form-group col-md-12">
      <label for="type">Type <span class="text-danger">*</span></label>
      <select name="type" class="form-control select2 textclear dropdown-n">
          <option value="BOOK" {{ old('type', isset($row) ? $row->type == 'BOOK' ? 'selected' : '' : '') }}>Book</option>
          <option value="UNIFORM" {{ old('type', isset($row) ? $row->type == 'UNIFORM' ? 'selected' : '' : '') }}>Uniform</option>
      </select>
    </div>

    <div class="form-group col-md-12">
      <label for="school_name">Name <span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter name" name="school_name" id="school_name" class="form-control input-n" value="{{ old('school_name', isset($row) ? $row->school_name : '') }}" required>
    </div>

    <div class="form-group col-md-12">
      <label for="latitude">Latitude<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Number" name="latitude" id="latitude" class="form-control input-n" value="{{ old('latitude', isset($row) ? $row->latitude : '') }}" required>
    </div>
    <div class="form-group col-md-12">
      <label for="longitude">Longitude<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Number" name="longitude" id="longitude" class="form-control input-n" value="{{ old('longitude', isset($row) ? $row->longitude : '') }}" required>
    </div>
    <div class="form-group col-md-12">
      <label for="phone">Phone</label>
      <input type="text" placeholder="Enter Number" name="phone" id="phone" class="form-control input-n" value="{{ old('phone', isset($row) ? $row->phone : '') }}" required>
    </div>

     <div class="form-group col-md-12">
      <label for="address">Address<span class="text-danger">*</span></label>
      <textarea  placeholder="address" name="address" id="address" class="form-control textarea-n" required>{{ old('address', isset($row) ? $row->address : '') }}</textarea>
    </div>
  </div>

</form>
