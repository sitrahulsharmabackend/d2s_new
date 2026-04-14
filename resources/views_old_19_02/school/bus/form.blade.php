<form class="login-form"
      action="{{ isset($id) ? route('bus.update', $row->id) : route('bus.store') }}"
      method="POST" enctype="multipart/form-data">
  @csrf

  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="name">Bus Name <span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Bus name" name="name" id="name" class="form-control input-n" value="{{ old('name', isset($row) ? $row->name : '') }}" required>
    </div>

    <div class="form-group col-md-12">
      <label for="bus_number">Bus Number<span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Bus Number" name="bus_number" id="bus_number" class="form-control input-n" value="{{ old('bus_number', isset($row) ? $row->bus_number : '') }}" required>
    </div>
    <div class="form-group col-md-12">
    <label for="capacity">Capacity <span class="text-danger">*</span></label>
    <select name="capacity" id="capacity" class="form-control dropdown-n" required>
        <option value="" selected disabled>Select</option>
                                        @foreach (range(1, 100) as $i)
                                            <option @selected($i == old('capacity', isset($row) ? $row->capacity : '')) value="{{ $i }}">
                                                {{ $i }}</option>
                                        @endforeach
                                     </select>
</div>


    <div class="form-group col-md-12">
      <label for="driver_name">Driver Name <span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter Driver Name" name="driver_name" id="driver_name" class="form-control input-n" value="{{ old('driver_name', isset($row) ? $row->driver_name : '') }}"  required>
    </div>

     <div class="form-group col-md-12">
      <label for="driver_contact_number">Driver Contact Number <span class="text-danger"></span></label>
      <input type="text" placeholder="Driver Contact Number" name="driver_contact_number" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);" id="driver_contact_number" class="form-control input-n" value="{{ old('driver_contact_number', isset($row) ? $row->driver_contact_number : '') }}"  required>
    </div>

     <div class="form-group col-md-12">
      <label for="description">Description<span class="text-danger"></span></label>
      <textarea  placeholder="Description" name="description" id="description" class="form-control textarea-n" required>{{ old('description', isset($row) ? $row->description : '') }}</textarea>
    </div>
  </div>

</form>
