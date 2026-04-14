<form
                            action="{{ isset($id) ? route('notice-boards.update', $row->id) : route('notice-boards.store') }}#create"
                            method="POST" enctype="multipart/form-data"
                            class="form-horizontal form-bordered validate frm-create" accept-charset="utf-8">
                            @csrf


                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label><strong>Type<span class="text-danger">*</span></strong></label>
                                    <select name="type" id="type" class="form-control dropdown-n">
                                        @foreach(config('master.type') as $k => $OB)
                                        <option value="{{ $k }}" @selected(@$row->type == $k)>{{$OB}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label><strong>Schedule Type<span class="text-danger">*</span></strong></label>
                                    <select name="schedule_type" id="schedule_type" class="form-control dropdown-n">
                                        <option value="NOW" @selected(@$row->schedule_type != 'LATER')>NOW</option>
                                        <option value="LATER" @selected(@$row->schedule_type == 'LATER')>LATER</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6 schedule_at_div" style="display:none">
                                    <label><strong>Schedule Date<span class="text-danger">*</span></strong></label>
                                    <input type="date" name="schedule_at" id="schedule_at" class="form-control input-n"
                                        value="{{ @$row->schedule_at ? \Carbon\Carbon::parse($row->schedule_at)->format('Y-m-d') : '' }}">
                                </div>
                            </div>




                            <!-- ===== Student Section ===== -->
                            <div class="student-panel">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label><strong>Select Audience <span
                                                    class="text-danger">*</span></strong></label>
                                        <select name="student_type" id="student_type"
                                            class="form-control change-ajax-student dropdown-n"
                                            data-ajax-url="{{ route('notice-boards.filters') }}">
                                            <option value="">Select</option>
                                            @foreach (config('master.student_type') ?? [] as $e)
                                                <option value="{{ $e['id'] }}" @selected(@$row->student_type == $e['id'])>
                                                    {{ $e['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label><strong>Select Send To <span
                                                    class="text-danger">*</span></strong></label>
                                        <input type="hidden" id="send_to_hidden" value="{{ @$row->send_to ?? '' }}">
                                        <select name="send_to[]" id="send_to"
                                            class="form-control select2 select_class_send_to dropdown-n" multiple>
                                            <option value="ALL" selected>ALL to send</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- ===== Teacher Section ===== -->
                            <div class="teacher-panel" style="display:none;">
                                <div class="form-group">
                                    <label><strong>Select Teachers <span class="text-danger">*</span></strong></label>
                                    <select name="send_to_teacher[]" id="send_to_teacher" class="form-control select2 dropdown-n"
                                        multiple>
                                        <option value="ALL" @selected(empty($sent_to_teacher) || count($sent_to_teacher) == count($teachers_data))>
                                            ALL Teachers</option>
                                        @foreach ($teachers_data as $e)
                                            <option value="{{ $e->user_id }}" @selected(!empty($sent_to_teacher) && in_array($e['id'], (array) $sent_to_teacher))>
                                                {{ $e->first_name . ' ' . ($e->last_name ?? '') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- ===== Notice & Send VIA ===== -->
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label><strong>Select Type (Notice Boards) <span
                                                class="text-danger">*</span></strong></label>
                                    <select name="notice_type" id="notice_type" class="form-control dropdown-n">
                                        @foreach (config('master.notice_type') ?? [] as $e)
                                            <option value="{{ $e['id'] }}" @selected(!empty(@$row->notice_type) && $e['id'] === @$row->notice_type)>
                                                {{ $e['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <!-- $send_via = @$row->send_via ? explode(',', @$row->send_via) :['ALL']; -->
                                    @php
                                    $send_via = @$row->send_via ? explode(',', @$row->send_via) :['NOTIFICATION_FOR_APP'];
                                    // print_r($send_via?);die;
                                @endphp
                                    <label><strong>Send VIA <span class="text-danger">*</span></strong></label>
                                    <select name="send_via[]" id="send_via" class="form-control select2 dropdown-n" multiple>
                                        <option value="" >Select an Option</option>
                                        @foreach (config('master.send_via_notice') ?? [] as $key => $val)
                                            <option value="{{ $key }}" @selected(!empty($send_via) && in_array($key, (array) $send_via))>
                                                {{ $val }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- ===== Template Section ===== -->
                            {{-- <div class="form-row"> --}}
                           {{-- <div class="form-group">
                                <label><strong>Select Template <span class="text-danger"></span></strong></label>
                                <select name="template_id" id="template_id"
                                    class="form-control select2 change-template dropdown-n">
                                    <option value="0" data-value=" " selected>Select Template</option>
                                    @foreach ($template_data ?? [] as $e)
                                        <option value="{{ $e['id'] }}" data-value="{{ $e['message'] }}"
                                            @selected(!empty(@$row->template_id) && $e['id'] === @$row->template_id)>
                                            {{ $e['name'] }}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                            {{-- </div> --}}

                            <!-- ===== Message Section ===== -->
                            <div class="form-group">
                                <label><strong> Message <span class="text-danger">*</span></strong></label>
                                <textarea name="message" class="form-control textarea-n" rows="6" style="height: 92px;">{{ @$row->message ?? '' }}</textarea> <!----id="editor" ---->
                            </div>

                            <!-- ===== Image Upload ===== -->
                            <div class="form-group">
                                <label><strong>Image <span class="text-danger"></span></strong></label>
                                <input type="file" name="image" class="dropify"
                                    data-default-file="{{ isset($row) && $row->image ? url($row->image) : '' }}" />
                            </div>

                        </form>
