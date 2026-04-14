<style>
    .modal-header,
.modal-footer {
    position: sticky;
    background: #fff;
    z-index: 1055;
}
.modal-header { top: 0; }
.modal-footer { bottom: 0; }

</style>
<div class="ui-modal-box">
    <div class="modal-box">
        <div class="modal right-slide-modal fade" id="assign-installment-modal" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header">
                        <h5 class="modal-title">Assign Section</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body p-4 bg-white">
                        <div class="container mt-4">


                            <form action="{{ route('section.assign') }}" class="frm-submit-data-msg-select-section"
                                enctype="multipart/form-data" method="post" accept-charset="utf-8">
                                @csrf

                                <div class="form-group">
                                    <label for="school">Assign School</label>
                                    <select class="form-control change-ajax-section get-val-class dropdown-n"
                                        data-ajax-url-select="{{ route('section.section_by_school') }}"
                                        data-target-val="1" autofocus name="school_id" required="" id="school">
                                        <option value="">Select</option>
                                        @foreach ($School ?? [] as $e)
                                            <option value="{{ $e->id }}">
                                                {{ $e->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="error">
                                        @error('school_id')
                                            {{ $message }}
                                        @enderror
                                    </span>

                                </div>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Assign Class</th>
                                            <th>Total Section</th>
                                            <th>Sections</th>
                                        </tr>
                                    </thead>
                                    <tbody class="e-section">

                                    </tbody>
                                </table>

                                {{-- <button type="submit" class="">Save</button> --}}
                            </form>
                        </div>
                    </div>
                    <!-- Footer -->
                    <div class="modal-footer justify-content-start">
                        <button type="button" class="close-btn-n" data-dismiss="modal">Close</button>
                        <button type="button" class="primary-btn-n modal-submit-section"
                            data-form="#form-assign">
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
