<style>
    .modal-header,
    .modal-footer {
        position: sticky;
        background: #fff;
        z-index: 1055;
    }

    .modal-header {
        top: 0;
    }

    .modal-footer {
        bottom: 0;
    }
</style>
<div class="ui-modal-box">
    <div class="modal-box">

        <div class="modal right-slide-modal fade" data-backdrop="static" data-keyboard="false" id="right-slide-modal"
            tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Bus Route</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                    </div>
                    <div class="modal-footer justify-content-start">
                        <button type="button" class="footer-btn close-btn-n" data-dismiss="modal">Close</button>
                        <button type="button" class="footer-btn primary-btn-n" id="formSubmit">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
