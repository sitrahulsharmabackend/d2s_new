
 <div class="ui-modal-box">
    <div class="modal-box">

        <div class="modal right-slide-modal fade"
             data-backdrop="static"
             data-keyboard="false"
             id="right-slide-modal"
             tabindex="-1"
             role="dialog"
             aria-hidden="true">

            <div class="modal-dialog" role="document">
                <div class="modal-content border-0 shadow-lg">

                    <!-- Header -->
                    <div class="modal-header  text-white py-3">
                        <h5 class="modal-title">Class</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body p-4 bg-white">
                        <form id="form_ajax">
                            <input type="hidden" id="id" name="id" value="">

                            <!-- Name -->
                            <div class="form-group">
                                <label>Name <span class="text-danger">*</span></label>
                                <input type="text" placeholder="Enter Class Name" name="name" id="name" class="form-control class-field input-n" >
                                <small class="text-danger error_name"></small>
                            </div>

                            <!-- Ordinal Name -->
                            <div class="form-group">
                                <label>Ordinal Name <span class="text-danger">*</span></label>
                                <input type="text" placeholder="1st, 2nd, 3rd..." name="ordinal_name" id="ordinal_name" class="form-control class-field input-n" >
                                <small class="text-danger error_ordinal_name"></small>
                            </div>

                            <!-- Roman Name -->
                            <div class="form-group">
                                <label>Roman Name <span class="text-danger">*</span></label>
                                <input type="text" placeholder="I, II, III, IV..." name="roman_name" id="roman_name" class="form-control class-field input-n" >
                                <small class="text-danger error_roman_name"></small>
                            </div>

                            <!-- Cardinal Name -->
                            <div class="form-group">
                                <label>Cardinal Name <span class="text-danger">*</span></label>
                                <input type="text" placeholder="First, Second..." name="cardinal_name" id="cardinal_name" class="form-control class-field input-n" >
                                <small class="text-danger error_cardinal_name"></small>
                            </div>

                        </form>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer d-flex justify-content-start">
                        <button type="button" class="close-btn-n" data-dismiss="modal">Close</button>
                        <button type="button" class="primary-btn-n" id="formSubmit">Save</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
