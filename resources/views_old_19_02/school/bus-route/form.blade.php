<form class="login-form"
      action="{{ isset($id) ? route('bus-route.update', $row->id) : route('bus-route.store') }}"
      method="POST" enctype="multipart/form-data">
  @csrf
  {{-- @if (isset($id))
    @method('PUT')
  @endif --}}

  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="routename">Route Name <span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter route name" name="routename" id="routename" class="form-control input-n" value="{{ old('routename', isset($row) ? $row->routename : '') }}" required>
    </div>

    <div class="form-group col-md-12">
      <label for="routedetail">Route Detail <span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter route detail" name="routedetail" id="routedetail" class="form-control input-n" value="{{ old('routedetail', isset($row) ? $row->routedetail : '') }}" required>
    </div>

    <div class="form-group col-md-12">
      <label for="routefare">Route Fare <span class="text-danger">*</span></label>
      <input type="number" placeholder="Enter route fare" name="routefare" id="routefare" class="form-control input-n" value="{{ old('routefare', isset($row) ? $row->routefare : '') }}"  required>
    </div>
  </div>

</form>
