<!-- ================= Right Slide Student Modal ================= -->
<style>
    /* #right-slide-modal-upload .modal-dialog-scrollable .modal-body {
    overflow-y: auto;
    overflow-x: hidden !important;
} */

/* #import-error-container {
    max-height: 400px;
    overflow-y: auto;
    overflow-x: hidden;
    width: 100%;
} */

/* अंदर कुछ भी width बढ़ाने की कोशिश करेगा तो रोक देगा */
/* #import-error-container * {
    max-width: 100% !important;
    white-space: normal !important;
    word-wrap: break-word !important;
    overflow-x: hidden !important;
} */

</style>

<div class="ui-modal-box">
    <div class="modal-box">
        <div class="modal right-slide-modal fade" id="right-slide-modal-upload"
            data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable" role="document">
                <div class="modal-content d-flex flex-column h-100">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Excel Import</h5>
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
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="formSubmitBtn">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ============================================================= -->
