(function ($) {
    'use strict';

    $(document).ready(function () {

        window.base_url = window.base_url || '';
        let flag_update = false;

        $(document).on('change', '.filters', function () {
            if (window.ClassTable?.reload) ClassTable.init();

        })


        $('#wise_filter').on('change', function () {
            let value = $(this).val();

            if (value == "1") { // Date
                // $('.date_div').removeClass('d-none');
                $('.class_div').addClass('d-none');

                $('#column_1').text('Date')
                $('#column_2').text('Subject (Exam Type)')
                $('#column_3').text('Class')
            }
            else if (value == "2") { // Class
                $('.class_div').removeClass('d-none');
                // $('.date_div').addClass('d-none');

                 $('#column_1').text('Subject (Exam Type)')
                $('#column_2').text('Date')
                $('#column_3').text('time')

            }

        });


        $(document).on('click', '.delete-btn', function () {
            let msg = "Delete this!";
            let title = "Are you sure?";
            Swal.fire({
                title: title,
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'DELETE',
                        url: $(this).data('ajax_url'),
                        data: { _token: $('meta[name="csrf-token"]').attr('content') },
                        success: (resp) => {
                            if (!resp.status) {
                                toaster(resp.msg, 'error');
                                return;
                            } else {
                                toaster(resp.msg, 'success');
                            }
                            if (window.ClassTable?.reload) ClassTable.reload();
                            else setTimeout(() => location.reload(), 800);
                        } // ✅ Auto reload
                    });
                }
            });
        });

        // =====================================================
        // 🔹 OPEN MODAL (Reusable for any module)
        // =====================================================
        $(document).on('click', '.open-modal', function () {
            const $btn = $(this);
            const url = $btn.data('ajax-url');
            const title = $btn.data('modal-title') || '';

            const $modal = $('#right-slide-modal');
            const $modalBody = $modal.find('.modal-body');

            $('#modalTitle').text(title);
            $modalBody.html(`
                <div class="text-center p-3">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p>Loading form...</p>
                </div>
            `);
            $modal.modal('show');

            $.get(url)
                .done(function (html) {
                    $modalBody.html(html);
                    initializeModalComponents($modalBody);
                })
                .fail(function () {
                    $modalBody.html('<div class="alert alert-danger">Failed to load form.</div>');
                });
        });

        function updateAddButtonVisibility() {
            var rowCount = $('#form-container .add_more').length;

            if (rowCount > 1) {
                $('#form-container .add_more').not(':last').find('.add-btn').replaceWith('<button type="button" class="remove-btn btn btn-danger"><i class="fas fa-trash"></i></button>');
            };
            $('#form-container .add_more').last().find('.add-btn').replaceWith('<button type="button" class="add-btn btn btn-success"><i class="fas fa-plus"></i></button>');
        }

        function updateRowIndex() {
            $('#form-container .add_more').each(function (index) {
                // Update name attribute of class-select for each row dynamically
                $(this).find('.class-select').attr('name', 'class_id[' + index + '][]');
                $(this).find('.class-select').attr('id', 'class_id_' + index);

            });


            // const $modal = $('#right-slide-modal');
            // const $modalBody = $modal.find('.modal-body');
            // // initializeModalComponents($modalBody)
        }

        $(document).on('click', '.add-btn', function () {

            let index = $('.add_more').length;            // new row index

            // -------------------------
            // BUILD "SUBJECT" OPTIONS FROM GLOBAL
            // -------------------------
            let subjectOptions = `<option value="">Select</option>`;
            window.assign_subject.forEach(row => {
                if (row.subject && row.subject.name) {
                    subjectOptions += `<option value="${row.subject.id}">${row.subject.name}</option>`;
                }
            });

            // -------------------------
            // BUILD "CLASS" OPTIONS FROM GLOBAL
            // -------------------------
            let classOptions = "";
            window.classAssign.forEach(c => {
                classOptions += `
            <option value="${c.class_id}_${c.section_id}">
                ${c.class_section_name}
            </option>
        `;
            });


// -------------------------
            // BUILD "Exam Type" OPTIONS FROM GLOBAL
            // -------------------------
            let examTypeOptions = `<option value="">Select</option>`;
            window.exam_type.forEach(row => {
                    examTypeOptions += `<option value="${row['id']}">${row['name']}</option>`;
            });

            // -------------------------
            // NEW ROW HTML (PURE JS – NO CLONE)
            // -------------------------
            let newRow = `
        <div class="form-row add_more d-flex align-items-center mt-2">

            <div class="form-group col-md-6">
                <label>Subject <span class="text-danger">*</span></label>
                <select name="subject_id[]" class="form-control subject-select" required>
                    ${subjectOptions}
                </select>
            </div>
             <div class="form-group col-md-6">
                <label for="exam_type">Exam Type <span class="text-danger">*</span></label>
                <select name="exam_type[]" class="form-control" required>
                    ${examTypeOptions}
                </select>
            </div>

            <div class="form-group col-md-11">
                <label>Class <span class="text-danger">*</span></label>
                <select name="class_id[][]" class="form-control class-select" multiple required>
                    ${classOptions}
                </select>
            </div>

            <div class="form-group col-md-1 btn_class">
                <button type="button" class="btn btn-success add-btn">
                    <i class="fas fa-plus"></i>
                </button>
            </div>

        </div>
    `;

            // Append to container
            $('#form-container').append(newRow);

            // Initialize Select2
            $('#form-container .class-select').last().select2({
                placeholder: "Select an option",
                width: "100%",
                dropdownParent: $('#form-container')
            });

            updateAddButtonVisibility();
            updateRowIndex()

        });

        $(document).on('click', '.remove-btn', function () {
            $(this).closest('.add_more').remove();
            // Update Add button visibility after removing a row
            updateAddButtonVisibility();
            updateRowIndex()

        });

        // =====================================================
        // 🔹 SUBMIT FORM (AJAX)
        // =====================================================
        $(document).on('click', '#formSubmit', function () {
            const $form = $('#right-slide-modal form');
            if (!$form.length) return;

            var isValid = true;
            var subjectClassesMap = {};
            // Loop through each row and validate the class selections
            $('#form-container.add_more').each(function () {
                var index = $(this).index();
                var subjectId = $(this).find('.subject-select').val();
                var selectedClasses = $(this).find('.class-select').val();

                if (subjectId && selectedClasses) {
                    // Check if the selected classes are valid for the subject
                    var validClasses = subjectClassesMap[index].validClasses || [];
                    var invalidClasses = selectedClasses.filter(function (classId) {
                        return !validClasses.includes(classId);
                    });

                    if (invalidClasses.length > 0) {
                        isValid = false;

                        toastr.error('Invalid class selection for Subject ID ' + subjectId);
                        return false;  // Stop the loop and prevent form submission
                    }
                }
            });


            $form.find('input, textarea, select').removeClass('is-invalid');
            $form.find('.error').remove();

            const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method = $form.find('input[name="_method"]').val() || $form.attr('method') || 'POST';

            $.ajax({
                url: action,
                method: method,
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#formSubmit').prop('disabled', true).text('Saving...');
                },
                success: function (res) {
                    $('#formSubmit').prop('disabled', false).text('Save');
                    if (res.status) {
                        $('#right-slide-modal').modal('hide');
                        toastr.success(res.message || 'Saved successfully!');
                        if (window.ClassTable?.reload) ClassTable.reload();
                        else setTimeout(() => location.reload(), 800);
                    } else {
                        if (res.message) {

                            toastr.error(res.message ?? 'Something Went wrong.')
                        }
                        const errors = res?.error_details || {};
                        //                     if (Object.keys(errors).length > 0) {
                        // // Get the first error message (assuming errors is an object with field names as keys)
                        // const firstErrorField = Object.keys(errors)[0]; // Get the first field with an error
                        // const firstErrorMessage = errors[firstErrorField][0];
                        // // toastr(firstErrorMessage,'error')
                        //                     }
                        // for (let field in errors) {
                        //     const input = $(`[name="${field}"]`);
                        //     if (input.length) {
                        //         input.addClass('is-invalid');
                        //         input.after(`<span class="error text-danger">${errors[field][0]}</span>`);
                        //     }
                        // }
                    }
                },
                error: function (xhr) {
                    $('#formSubmit').prop('disabled', false).text('Save');
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                }
            });
        });

        // =====================================================
        // 🔹 CLEAR MODAL WHEN CLOSED
        // =====================================================
        $('#right-slide-modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('');
            $('#formSubmit').prop('disabled', false).text('Save');
        });

        // =====================================================
        // 🔹 Initialize Modal Components
        // =====================================================
        function initializeModalComponents($context) {
            $context = $context || $(document);

            initializeSelect2($context);

        }

        // =====================================================
        // 🔹 Helper Functions
        // =====================================================
        function initializeSelect2($context) {
            $context.find(".select2").each(function () {
                const $this = $(this);
                if ($this.data('select2')) $this.select2("destroy");
                $this.select2({
                    placeholder: "Select an option",
                    // allowClear: true,
                    width: "100%",
                    height: "100%"
                });
            });
        }


    });
})(jQuery);
