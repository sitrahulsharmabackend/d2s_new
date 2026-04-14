<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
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

        .modal-body {
            overflow-y: auto;
            max-height: calc(100vh - 140px);
        }

        label {
            font-weight: 500;
        }

        .btn_class {
            margin-top: 30px
        }
    </style>
    <div class="d-flex align-items-center justify-content-between">
        @include('layouts.breadcrumbs')
        <div class="item-title">
    
            <button type="button" data-modal-title="Exam Max Marks" {{-- style="margin-top: 35px;" --}}
                class="primary-btn-n btn-sm open-modal modal-trigger "
                data-ajax-url="{{ route('exam-max-marks.create') }}" data-id="" id="addNew">
                <i class="fas fa-plus"></i> Add
            </button>
    
    
        </div>

    </div>
    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <!-- <div class="heading-layout1">
                        <div class="item-title">
                            <h3>List</h3>
                        </div>
                    </div> -->
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="class_filter">Class <span class="text-danger">*</span></label>
                            <select name="class_filter" id="class_filter" class="form-control filters dropdown-n"
                                data-ajax-url="{{ route('exam-max-marks.getExamsByClass') }}">
                                <option value="" selected>Select</option>
                                @foreach ($assign_class ?? [] as $class_row)
                                    <option value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] ?? 0 }}"
                                        data-section-id="{{ $class_row['section_id'] }}">
                                        {{ $class_row['class_section_name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="exam_filter">Exam <span class="text-danger">*</span></label>
                            <select name="exam_filter" id="exam_filter" class="form-control filters dropdown-n">
                                <option value="">Select </option>

                            </select>
                        </div>
                        <div class="form-group col-md-2 d-flex align-items-end">
                            <button type="button" class="primary-btn-n btn-sm modal-trigger w-100" id="uploadExcelBtn"
                                data-ajax-url="{{ route('exam-max-marks.importExcel') }}">
                                <i class="fas fa-upload"></i> Upload Excel
                            </button>
                            <!-- Hidden file input -->
                            <input type="file" id="uploadExcelInput" accept=".xlsx,.xls" style="display:none">
                        </div>


                        <div class="form-group col-md-2 d-flex align-items-end">
                            <button type="button" class="primary-btn-n btn-sm modal-trigger w-100"
                                id="downloadExcelBtn" data-ajax-url="{{ route('exam-max-marks.exportExcel') }}">
                                <i class="fas fa-download"></i> Download Excel
                            </button>
                        </div>


                    </div>

                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap details-table"
                            data-filter2="class_filter,exam_filter" id="table_ajax" data-method-type="POST"
                            data-ajax_url="{{ route('exam-max-marks.ajax') }}">
                            <thead>
                                <tr id="table_column">
                                    <th width="50" data-name="DT_RowIndex" data-orderable="false"
                                        data-searchable="false">Sl</th>
                                    <th data-name="name" data-orderable="true" data-searchable="true">Subject</th>
                                    <th data-name="max_marks" data-orderable="true" data-searchable="true">Max Marks
                                    <th data-name="created_at" data-orderable="false" data-searchable="false">Created At
                                    </th>
                                    <th data-name="status" data-orderable="false" data-searchable="false">Status</th>
                                    <th data-name="action" data-orderable="false" data-searchable="false">Action</th>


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
                    <button type="button" class="btn btn-light"  data-dismiss="modal">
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
            ClassTable.init();
        });
    </script>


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

            // Optional: add class_id, section_id, exam_id
            let classVal = $('#class_filter').val();
            let exam_id = $('#exam_filter').val();
            if (!classVal || !exam_id) {
                toaster('Please select Class & Exam before uploading', 'error');
                $(this).val('');
                return;
            }
            let parts = classVal.split('_');
            let class_id = parts[0] || 0;
            let section_id = parts[1] || 0;

            formData.append('class_id', class_id);
            formData.append('section_id', section_id);
            formData.append('exam_id', exam_id);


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
                    } else {
                        if (res.errors && res.errors.length > 0) {
                            // Join all errors as HTML list
                            let html = '<ul class="list-group list-group-flush text-danger">';
                            res.errors.forEach(e => html +=
                                `<li class="list-group-item p-1 border-0">${e}</li>`);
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

        $('#downloadExcelBtn').on('click', function() {
            let url = $(this).data('ajax-url');

            // Get values
            let exam_id = $('#exam_filter').val() || '';
            let value = $('#class_filter').val(); // format: "classId_sectionId"
            let parts = value ? value.split('_') : [];

            let class_id = parts[0] || '';
            let section_id = parts[1] || '';


            if (!class_id || !section_id) {
                toaster('Please select Class and Section', 'error');
                return; // stop execution
            }

            // // Frontend validation
            if (!exam_id) {
                toaster('Please select Exam', 'error');
                return; // stop execution
            }

             let uploadBtn = document.querySelector('#downloadExcelBtn'); // ya class/id jisse button select ho
            let originalHtml = uploadBtn.innerHTML;

            // Show loading and disable button
            uploadBtn.innerHTML =
                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Downloading...`;
            uploadBtn.disabled = true;

            // Prepare POST data
            let data = {
                _token: '{{ csrf_token() }}',
                exam_id: exam_id,
                class_id: class_id,
                section_id: section_id,
                file: 1 // placeholder for file param if needed
            };

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': data._token,
                        'Accept': 'application/json'
                    },
                    body: new URLSearchParams(data)
                })
                .then(response => {
                    // Check if response is Excel file
                    if (response.ok && response.headers.get('content-type').includes(
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')) {
                        return response.blob();
                    }
                    // If JSON (validation errors)
                    return response.json().then(json => {
                        throw json;
                    });
                })
                .then(blob => {
                    // Download Excel
                    const link = document.createElement('a');
                    const fileUrl = window.URL.createObjectURL(blob);
                    link.href = fileUrl;
                    link.download = 'marksheet_{{ now()->format('Ymd_His') }}.xlsx';
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    window.URL.revokeObjectURL(fileUrl);
                })
                .catch(err => {
                    if (err.errors) {
                        // Multiple validation errors
                        let message = err.errors.join('.\n');
                        toaster(message, 'error');
                    } else if (err.message) {
                        toaster(err.message, 'error');
                    } else {
                        toaster('Something went wrong.', 'error');
                    }
                }).finally(() => {
                    // Reset button to original state
                    uploadBtn.innerHTML = originalHtml;
                    uploadBtn.disabled = false;
                });
        });
    </script>

    @include('school.exam-schedule.modal')
</x-app-layout>
