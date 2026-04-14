<form action="{{ isset($id) ? route('notice-board-template.update', $row->id) : route('notice-board-template.store') }}#create"
    method="POST" enctype="multipart/form-data" class="form-horizontal form-bordered validate frm-create"
    accept-charset="utf-8">
    @csrf

    <div class="form-group">
        <label><strong>Name<span class="text-danger">*</span></strong></label>
        <input type="text" name="name" id="name" class="form-control input-n"
            value="{{ @$row->name ?? '' }}">
    </div>

    <!-- ===== Message Section ===== -->
    <div class="form-group">
        <label><strong>Message <span class="text-danger">*</span></strong></label>
        <textarea name="message" id="editor" class="form-control textarea-n" rows="6">{{ @$row->message ?? '' }}</textarea>
    </div>

</form>
