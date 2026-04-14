<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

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
                            onclick="window.location.href='{{ route('notice-boards.index') }}#create';"><i
                                class="far fa-edit"></i>
                            {{ 'Create Notice Boards' }}</a>
                    </li>
                @endif
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-notice-boards"
                            data-ajax-url = "{{ route('notice-boards.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Type</th>
                                    <th class="no-sort">Message</th>
                                    <th class="no-sort">Releted to</th>
                                    <th class="no-sort">Created At</th>
                                    <th class="no-sort">Status</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane " id="create">
                    <form></form>



                    <div class="container">
                        <form
                            action="{{ isset($id) ? route('notice-boards.update', $row->id) : route('notice-boards.store') }}#create"
                            class="form-horizontal form-bordered validate frm-create" enctype="multipart/form-data" method="post"
                            accept-charset="utf-8">
                            @csrf
                            @if (isset($id))
                                @method('PUT')
                            @endif
                            <div class="row">
                                <div class="col-md-2 col-sm-2">
                                    <label for=""><strong>Type :</strong></label>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <input type="radio" @checked(@$row->type != 'TEACHER')
                                        class="radio-inline mr-4 select_class" name="type" value="STUDENT"
                                        id="for_student">
                                    <label for="for_student"><strong>For Students</strong></label>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <input type="radio" @checked(@$row->type == 'TEACHER') class="radio-inline select_class"
                                        name="type" value="TEACHER" id="for_teacher">
                                    <label for="for_teacher"><strong>For Teachers</strong></label>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-2 col-sm-2">
                                    <label for=""><strong>Schedule Type :</strong></label>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <input type="radio" checked
                                        class="radio-inline mr-4 select_class" name="schedule_type" value="NOW"
                                        id="for_now">
                                    <label for="for_now"><strong>NOW</strong></label>
                                </div>
                                <div class="col-md-2 col-sm-2">
                                    <input type="radio" @checked(@$row->schedule_type == 'LATER') class="radio-inline select_class"
                                        name="schedule_type" value="LATER" id="for_later">
                                    <label for="for_later"><strong>LATER</strong></label>
                                </div>
                                <div class="col-md-6 col-sm-6 schedule_at_div" style="display:none;">
                                    <label for="schedule_at"><strong>SCHEDULE DATE </strong></label>
                                    <input type="date"  class="form-control "
                                        name="schedule_at" value="{{ @$row->schedule_at ? \Carbon\Carbon::parse($row->schedule_at)->format('Y-m-d') : '' }}" id="schedule_at">
                                </div>
                            </div>
                            @php
                                $send_to = @$row->type != 'TEACHER' && !empty(@$row->send_to) ?  explode(',',$row->send_to) : [];
                                $sent_to_teacher = @$row->type == 'TEACHER' && !empty(@$row->send_to) ? explode(',',$row->send_to) : [];
                            @endphp

                            <div class="row student-panel" style="display:none;">
                                <div class="col-md-6 col-sm-6">
                                    <label for="class"><strong>Select School Type<span
                                                class="required">*</span></strong></label>
                                    <select class="form-control change-ajax-student" name="student_type" data-ajax-url="{{ route('notice-boards.filters') }}"
                                        id="student_type">
                                        <option value="" selected>Select</option>
                                        @foreach (config('master.student_type') ?? [] as $e)
                                            <option value="{{ $e['id'] }}" @selected(@$row->student_type == $e['id'])>
                                                {{ $e['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <label for="class"><strong>Select Send To<span
                                                class="required">*</span></strong></label>

                                                <input type="hidden" id="send_to_hidden" value="{{ @$row->send_to ?? '' }}">
                                    <select class="form-control select_class_send_to select2-initialize" name="send_to[]" id="send_to"
                                        multiple="multiple" >
                                        <option value="ALL" selected>ALL to send</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row teacher-panel" style="display:none;">
                                <div class="col-md-6 col-sm-6">
                                    <label for="class"><strong>Select Teachers<span
                                                class="required">*</span></strong></label>
                                    <select class="form-control select2-initialize" name="send_to_teacher[]"
                                        id="send_to_teacher" multiple>
                                        <option value="ALL" @selected(empty($sent_to_teacher) || count($sent_to_teacher) == count($teachers_data))>ALL Teachers</option>
                                        @foreach ($teachers_data as $e)
                                            <option value="{{ $e->id }}" @selected(!empty($sent_to_teacher) && in_array($e['id'],(array) $sent_to_teacher))>
                                                {{ $e->first_name . ' ' . ($e->last_name ?? '') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <label for="class"><strong>Select type (Notice Boards)<span
                                                class="required">*</span></strong></label>
                                    <select class="form-control select2-initialize" name="notice_type" id="notice_type">
                                        @foreach (config('master.notice_type') ?? [] as $e)
                                            <option value="{{ $e['id'] }}" @selected(!empty(@$row->notice_type) && $e['id'] === @$row->notice_type)>
                                                {{ $e['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @php
                                    $send_via = @$row->send_via ? explode(',', @$row->send_via) :['ALL'];
                                    // print_r($send_via?);die;
                                @endphp
                                <div class="col-md-6 col-sm-6">
                                    <label for="class"><strong>Send VIA<span
                                                class="required">*</span></strong></label>
                                    <select class="form-control select2-initialize" name="send_via[]" id="send_via"
                                        multiple>
                                        @foreach (config('master.send_via_notice') ?? [] as $key => $val)
                                            <option value="{{ $key }}" @selected(!empty($send_via) && in_array($key, (array) $send_via))>
                                                {{ $val }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <label for="class"><strong>Select template<span
                                                class="required">*</span></strong></label>
                                    <select class="form-control select2-initialize change-template" name="template_id" id="template_id"
                                        >
                                        <option value="0" data-value=" " selected>Select template</option>
                                        @foreach ($template_data ?? [] as $e)
                                            <option value="{{ $e['id'] }}" data-value="{{ $e['message']  }}" @selected(!empty(@$row->template_id) && $e['id'] === @$row->template_id)>
                                                {{ $e['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <label for="class"><strong>Template Message<span
                                                class="required">*</span></strong></label>
                                    <textarea name="message" id="editor" cols="30" rows="10">{{ @$row->message && !empty(@$row->message) ? nl2br($row->message) : '' }}</textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class=" col-md-3">
                                    <label class="control-label pt-none"><strong>Image<span
                                        class="required">*</span></strong></label>
                                    <input type="file" name="image" class="dropify"
                                        data-default-file="{{ isset($row) && $row->image ? url($row->image) : '' }}" />
                                </div>
                            </div>
                            <footer class="panel-footer mt-lg mt-2">
                                <div class="row">
                                    <div class="col-md-2 col-md-offset-3">
                                        <button type="submit" class="btn btn-success btn-save" name="submit"
                                            value="save">
                                            <i class="fas fa-plus-circle"></i> Save </button>
                                    </div>
                                </div>
                            </footer>

                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <script></script>
</x-app-layout>
