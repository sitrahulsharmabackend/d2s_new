<form action="{{  route('fees-collection.create') }}" method="POST" id="feesCollect"
    enctype="multipart/form-data" class="form-horizontal form-bordered validate frm-create" accept-charset="utf-8">
    @csrf


    <div class="form-group">
        <label><strong>Search<span class="text-danger"></span></strong></label>
        <input type="text" id="search" class="form-control input-n" data-ajax-search-url="{{ route('searchByStudent') }}"
            placeholder="Search student by name..." data-ajax-url="{{ route('fees-collection.studentByAmount') }}">
        <ul class="list-group" id="userList"></ul>
    </div>

    <input type="hidden" name="student_id" value="">
    <input type="hidden" name="class_id"  value="">


    <div class="container remove_html_student">
        
    </div>
</form>
