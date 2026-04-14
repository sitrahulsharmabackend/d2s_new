<div class="ui-modal-box">
    <div class="modal-box">
        <div class="modal right-slide-modal fade" id="assign-installment-modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
<div class="modal-header">
                        <h5 class="modal-title">Assign Installment</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body p-4 bg-white">
                        <form id="form-assign" action="{{ route('installment.assign') }}" method="POST">
                            @csrf

                            <!-- School -->
                            <div class="form-group mb-4">
                                <label class="font-weight-semibold text-dark">School <span class="text-danger">*</span></label>
                                <select name="school"
                                        class="form-control select2 change-ajax dropdown-n"
                                        data-ajax-url-select="{{ route('installment.installment_by_school') }}"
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

                            <!-- Installments -->
                            <div class="form-group mb-4">
                                <label class="font-weight-semibold text-dark">Installments <span class="text-danger">*</span></label>
                                <select name="assign[]" id="installments-list"
                                        class="form-control select2 remove-html init-assigns dropdown-n"
                                        multiple
                                        placeholder="Select Installments"
                                        required>
                                </select>
                                <small class="text-danger error-assign"></small>
                            </div>
                        </form>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer bg-light border-top py-3">
                        <button type="button" class="footer-btn bg-dark-low px-4" data-dismiss="modal">Close</button>
                        <button type="button" class="footer-btn bg-linkedin px-4 modal-submit" data-form="#form-assign">
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
