<!-- ================= Right Slide Student Modal ================= -->
<style>
/* Sticky header/footer inside modal */
.modal-header,
.modal-footer {
    position: sticky;
    background: #fff;
    z-index: 1055;
}
.modal-header { top: 0; }
.modal-footer { bottom: 0; }

/* Modal body scrollable area */
.modal.right-slide-modal .modal-dialog {
    position: fixed;
    margin: auto;
    right: 0;
    top: 0;
    bottom: 0;
    width: 90%;
    max-width: 1200px;
    transform: translateX(100%);
    transition: transform 0.4s ease-in-out;
}
.modal.right-slide-modal.show .modal-dialog {
    transform: translateX(0);
}

/* Scrollable content area */
.modal-body {
    overflow-y: auto;
    max-height: calc(100vh - 140px);
}

/* Better spacing for your form */
.form-horizontal .form-group {
    margin-bottom: 15px;
}
.form-section {
    border-top: 1px solid #eee;
    padding-top: 15px;
    margin-top: 20px;
}
</style>

<div class="ui-modal-box">
    <div class="modal-box">
        <div class="modal right-slide-modal fade" id="right-slide-modal"
            data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
                <div class="modal-content d-flex flex-column h-100">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">School Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-3">
                        <div class="text-center text-muted p-4">
                            <i class="fas fa-spinner fa-spin fa-2x"></i>
                            <p class="mt-2">Loading...</p>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-start">
                        <button type="button" class="close-btn-n" data-dismiss="modal">Close</button>
                        <button type="button" class="primary-btn-n" id="formSubmit">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ============================================================= -->
