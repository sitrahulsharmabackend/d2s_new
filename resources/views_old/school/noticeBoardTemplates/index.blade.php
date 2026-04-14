<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <style>
        /* .truncate-message {
  display: inline-block;
  max-width: 300px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
} */

    </style>
    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        {{ strpos($title, 'Edit') !== false ? str_replace('Edit', '', $title) : str_replace('Create', '', $title) }}
                        List</a>
                </li>
                <li>
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i>
                        {{ strpos($title, 'Edit') !== false ? $title : 'Create ' . $title }}</a>
                </li>
                @if (strpos($title, 'Edit') !== false)
                    <li>
                        <a href="javascript:void(0);"
                            onclick="window.location.href='{{ route('notice-board-template.index') }}#create';"><i
                                class="far fa-edit"></i>
                            {{ 'Create Notice Board Template' }}</a>
                    </li>
                @endif
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table
                            class="table table-bordered table-hover table-condensed mb-none table-notice-boards-templates"
                            data-ajax-url = "{{ route('notice-board-template.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane " id="create">
                    <form></form>
                    <form
                        action="{{ isset($id) ? route('notice-board-template.update', $row->id) : route('notice-board-template.store') }}#create"
                        class="form-horizontal form-bordered validate frm-create" enctype="multipart/form-data"
                        method="post" accept-charset="utf-8">
                        @csrf
                        @if (isset($id))
                            @method('PUT')
                        @endif
                        <div class="form-group">
                            <label class="col-md-3 control-label">Name <span class="required">*</span></label>
                            <div class="col-md-9">
                                <input class="form-control"  name="name" type="text" value="{{ @$row->name && !empty(@$row->name) ? nl2br($row->name) : '' }}">
                                <span class="error">
                                </span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Message <span class="required">*</span></label>
                            <div class="col-md-9">
                                <textarea class="form-control"  name="message" id="editor" cols="30" rows="10">{{ @$row->message && !empty(@$row->message) ? nl2br($row->message) : '' }}</textarea>
                                <span class="error">
                                    @error('message')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <footer class="panel-footer mt-lg text right">
                            <div class="row">
                                <div class="col-md-2 col-md-offset-3">
                                    <button type="submit" class="btn btn-success" name="submit"
                                        value="save">
                                        <i class="fas fa-plus-circle"></i> Save </button>
                                </div>
                            </div>
                        </footer>
                    </form>
                </div>
            </div>
        </div>
    </section>

</x-app-layout>
