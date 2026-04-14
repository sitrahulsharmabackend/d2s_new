
                        <form id="form-assign" action="{{ route('assign.save') }}" method="POST">
                            @csrf
                            <input type="hidden" name="bus" value="{{$id}}">
                            <!-- School -->
                            <div class="form-group mb-4">
                                <label class="font-weight-semibold text-dark">Class <span class="text-danger">*</span></label>
                                <select name="class"
                                        class="form-control select2 change-ajax dropdown-n"
                                        data-ajax-url-select="{{ route('fetchStudent') }}"
                                        data-target-class="init-assigns"
                                        placeholder="Select School"
                                        required>
                                    <option value="">Select Class</option>
                                    @foreach ($Class ?? [] as $s)
                                        <option value="{{ $s['class_section_id'] }}">{{ $s['class_section_name'] }}</option>
                                    @endforeach
                                </select>
                                <small class="text-danger error-school"></small>
                            </div>

                            <!-- Installments -->
                            <div class="form-group mb-4">
                                <label class="font-weight-semibold text-dark">Student <span class="text-danger">*</span></label>
                                <select name="students[]" id="student-list"
                                        class="form-control select2 remove-html student-assigns dropdown-n"
                                        multiple
                                        placeholder="Select Student"
                                        required>
                                </select>
                                <small class="text-danger error-assign"></small>
                            </div>
                        </form>
                   
