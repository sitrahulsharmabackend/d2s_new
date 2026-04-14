<div class="ui-modal-box">
    <div class="modal-box">

        <div class="modal right-slide-modal fade" data-backdrop="static" data-keyboard="false" id="right-slide-modal"
            tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Subject</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="login-form" id="form_ajax">
                            <input type="hidden" id="id" name="id" value="">
                            <div class="row gutters-15">
                                <div class="form-group col-12">
                                    <label>Name<span>*</span></label>
                                    <input type="text" placeholder="Name" name="name" id="name" class="form-control input-n" required>
                                </div>
                                <div class="form-group col-12">
                                    <span class="text-danger error_name"></span>
                                    </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer justify-content-start">
                        <button type="button" class="close-btn-n" data-dismiss="modal">Close</button>
                        <button type="button" class="primary-btn-n modal-submit-section" id="formSubmit" data-form="#form_ajax">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
