<form class="login-form"
      action="{{ isset($id) ? route('school.gallery.update', $row->id) : route('school.gallery.store') }}"
      method="POST" enctype="multipart/form-data">
  @csrf
   @if(isset($row))
      @method('PUT')
  @endif
  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="title">Title <span class="text-danger">*</span></label>
      <input type="text" placeholder="Enter name" name="title" id="title" class="form-control input-n" value="{{ old('title', isset($row) ? $row->title : '') }}" required>
    </div>
    
    <!-- <div class="form-group col-md-12">
      <label for="longitude">Links<span class="text-danger">*</span></label>
      <input type="url" placeholder="Enter Link" name="link" id="link" class="form-control input-n">
    </div> -->

      <div class="form-group col-md-12">
        <label for="latitude">Images<span class="text-danger">*</span></label>
        <input type="file" name="photo[]" class="dropify"
                  data-default-file="{{ isset($row) && $row->image ? url($row->image) : '' }}"
                  accept="image/*">
      </div>

      <div class="fileUpload ml-3">
    
  </div>

</form>
