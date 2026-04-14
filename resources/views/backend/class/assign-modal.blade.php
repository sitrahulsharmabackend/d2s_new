<div class="ui-modal-box">
    <div class="modal-box">
        <div class="modal right-slide-modal fade" id="assign-installment-modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
<div class="modal-header">
                        <h5 class="modal-title">Assign Class</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body p-4 bg-white">
                        <form id="form-assign" action="{{ route('class.assign') }}" method="POST">
                            @csrf

                            <!-- School -->
                            <div class="form-group mb-4">
                                <label class="font-weight-semibold text-dark">School <span class="text-danger">*</span></label>
                                <select name="school"
                                        class="form-control select2 change-ajax-class dropdown-n"
                                        data-ajax-url-select="{{ route('class.class_by_school') }}"
                                        data-target-class="init-assigns"
                                        placeholder="Select School"
                                        required>
                                    <option value="">Select School</option>
                                    @foreach ($School ?? [] as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-danger error-school"></small>
                            </div>

                             <!-- pattern -->
                            <div class="form-group mb-4">
                                <label class="font-weight-semibold text-dark">Pattern <span class="text-danger">*</span></label>
                                <select name="pattern"
                                        class="form-control select2 change-ajax-class dropdown-n"
                                        data-ajax-url-select="{{ route('class.class_by_school') }}"
                                        data-target-class="init-assigns"
                                        placeholder="Select Pattern"
                                        required>
                                    <option value="">Select</option>
                                    <option value="ORDINAL">1st, 2nd, 3rd, 4th...</option>
                                    <option value="ROMAN_NUMBER">I, II, III, IV...</option>
                                    <option value="CARDINAL">First, Second...</option>
                                </select>
                                <small class="text-danger error-pattern"></small>
                            </div>

                            <!-- Class -->
                            <div class="form-group mb-4">
                                <label class="font-weight-semibold text-dark">Class <span class="text-danger">*</span></label>
                                <select name="assign[]" id="class-list"
                                        class="form-control select2 remove-html init-assigns dropdown-n"
                                        multiple
                                        placeholder="Select Class"
                                        required>
                                </select>
                                <small class="text-danger error-assign"></small>
                            </div>
                        </form>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer d-flex justify-content-start">
                        <button type="button" class="close-btn-n" data-dismiss="modal">Close</button>
                        <button type="button" class="primary-btn-n modal-submit" data-form="#form-assign" id="formSubmit">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
