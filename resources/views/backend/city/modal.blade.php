<div class="ui-modal-box">
    <div class="modal-box">

        <div class="modal right-slide-modal fade" data-backdrop="static" data-keyboard="false" id="right-slide-modal"
            tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">City</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="login-form" id="form_ajax">
                            <input type="hidden" id="id" name="id" value="">
                            <div class="row gutters-15">
                                <div class="form-group col-12">
                                    <label>Select State<span>*</span></label>

                                    <select class="form-control dropdown-n" name="state_id" id="state_id" required>

                                        <option value="" selected disabled>Select State</option>
                                        @foreach ($State as $OB)
                                            <option value="{{ $OB->id }}"
                                                {{ old('state_id', isset($city) ? ($city->state_id == $OB->id ? 'selected' : '') : '') }}>
                                                {{ $OB->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-12">
                                    <span class="text-danger error error-remove error_state_id"></span>
                                </div>
                                <div class="form-group col-12">
                                    <label>City Name<span>*</span></label>
                                    <input type="text" placeholder="City name"  name="name" id="name" class="form-control input-n"
                                        required>
                                </div>
                                <div class="form-group col-12">
                                    <span class="text-danger error  error-remove error_name"></span>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer d-flex justify-content-start">
                        <button type="button" class="close-btn-n" data-dismiss="modal">Close</button>
                        <button type="button" class="primary-btn-n" id="formSubmit">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
