<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    @include('layouts.breadcrumbs')
    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <div class="heading-layout1">
                        <div class="item-title">
                            <h3>List</h3>
                        </div>
                        <div class="item-title">
                            <button type="button" class="btn btn-success btn-sm open-modal modal-trigger details-modal"
                                data-ajax_url="{{ route('school.store') }}" data-id="">
                                <i class="fas fa-plus"></i> Add
                            </button>


                            {{-- <button class="btn btn-success details-modal modal-trigger " data-modal="right-slide-modal"
                                data-ajax_url="{{ route('school.store') }}" data-toggle="modal"
                                id="addNew">Add</button> --}}

                        </div>
                    </div>
                    <div class="row">

                        <div class="form-group col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-success btn-sm modal-trigger w-100"
                                id="uploadExcelBtn" data-ajax-url="{{ route('school.import') }}">
                                <i class="fas fa-upload"></i> Upload Excel
                            </button>
                            <!-- Hidden file input -->
                            <input type="file" id="uploadExcelInput" accept=".xlsx,.xls,.csv" style="display:none">
                        </div>


                        <div class="form-group col-md-2 d-flex align-items-end">
                            <a href="{{ url('assets/sample/schools_export.csv') }}" target="_blank"
                                class="btn btn-danger modal-trigger">
                                <i class="fas fa-download"></i> Sample Excel Downlaod
                            </a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table" data-id="" id="table_ajax"
                            data-ajax_url="{{ route('school.index') }}">
                            <thead>
                                <tr>
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false"
                                        data-searchable="false">Sl</th>
                                    <th data-name="name">School Name</th>
                                    <th data-name="email">Email</th>
                                    <th data-name="contact_no">Mobile No</th>
                                    <th data-name="state_name">State</th>
                                    <th data-name="city_name">City</th>
                                    <th data-name="created_at">Date</th>
                                    <th data-name="status">Status</th>
                                    <th data-name="actions">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Error Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="errorModalLabel">Upload Errors</h5>
                    <button type="button" class="btn btn-light" data-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>

                </div>
                <div class="modal-body">
                    <!-- Errors will be injected here -->
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function() {
            // ClassTable.init();
        });
    </script>
    @include('backend.schools.modal')
    <!-- Exam Schedule Area End Here -->



    <script>
        $('#uploadExcelBtn').on('click', function() {
            let input = $('#uploadExcelInput');
            input.val(''); // reset old value
            input.click(); // open file dialog
        });



        $('#uploadExcelInput').on('change', function() {
            let file = this.files[0];
            if (!file) return;

            // Get upload URL from button
            let url = $('#uploadExcelBtn').data('ajax-url');

            // Prepare FormData
            let formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('file', file);
            $('#errorModal .modal-body').html('');


            let uploadBtn = document.querySelector('#uploadExcelBtn'); // ya class/id jisse button select ho
            let originalHtml = uploadBtn.innerHTML;

            // Show loading and disable button
            uploadBtn.innerHTML =
                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploading...`;
            uploadBtn.disabled = true;

            // AJAX upload
            fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(res => {
                    if (res.status) {
                        toaster(res.message, 'success');
                        // $(function() {
                        //     // ClassTable.init();
                        // });
                        setTimeout(() => {

                            location.reload()
                        }, 1800);

                    } else {
                        if(res.status_1){
                            toaster(res.errors, 'error'); // fallback

                        }else
                        if (res.errors && res.errors.length > 0) {
                            // Join all errors as HTML list
                            let html = '<ul class="list-group list-group-flush text-danger">';
                            res.errors.forEach(e => {
                                if(e.row){

                                    html +=
                                    `<li class="list-group-item p-1 border-0">Row ${e.row}: ${e.message}</li>`;
                                }else{
                                      html +=
                                    `<li class="list-group-item p-1 border-0">${e}</li>`;
                                }
                            });
                            html += '</ul>';

                            // Show in modal
                            $('#errorModal .modal-body').html(html);
                            $('#errorModal').modal('show');
                        } else {
                            toaster(res.message, 'error'); // fallback
                        }
                    }
                    // Reset file input
                    $('#uploadExcelInput').val('');
                })
                .catch(err => {
                    toaster('Something went wrong while uploading.', 'error');
                    $('#uploadExcelInput').val('');
                }).finally(() => {
                    // Reset button to original state
                    uploadBtn.innerHTML = originalHtml;
                    uploadBtn.disabled = false;
                });
        });
    </script>

</x-app-layout>
