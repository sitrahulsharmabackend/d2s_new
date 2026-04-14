(function ($) {
    'use strict';

    $(document).ready(function () {
        let classSectionData = window.class_section_data;
        $(document).on('change', '.filters', (e) => {
            ClassTable.init();
        });

        // =============== Open Modal ===============
        $(document).on('click', '.open-student-modal', function () {
            const id = $(this).data('id');
            const url = id ? base_url + '/school/student/' + id + '/edit' : base_url + '/school/student/create';
            const title = id ? 'Edit Student' : 'Add Student';

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal').modal('show');
            console.log(url)
            $.get(url, function (html) {
                console.log()
                $('#right-slide-modal .modal-body').html(html);
                initPluginsInsideModal();
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        $(document).on('change', '#class_filter', function () {
            const selectedClassId = $(this).val();
            const sectionFilter = $('#section_filter');

            // Clear previous options
            sectionFilter.empty();
            sectionFilter.append('<option value="">Select Section</option>');
            sectionFilter.val('').trigger('change');
            if (!selectedClassId) return;
            // Filter sections by class_id
            const sections = classSectionData.filter(item => item.class_id == selectedClassId);

            // Add options
            sections.forEach(sec => {
                sectionFilter.append(`<option value="${sec.section_id}">${sec.section_name}</option>`);
            });
        });



        $(document).on('click', '.open-upload-modal', function () {
            const url = $(this).data('ajax_url');

            $('#right-slide-modal-upload .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal-upload').modal('show');
            console.log(url)
            $.get(url, function (html) {
                console.log(html)
                $('#right-slide-modal-upload .modal-body').html(html);
            }).fail(function () {
                $('#right-slide-modal-upload .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });




        function removeErrors__old() {
            $('#feedback').html('');
            const container = document.querySelector('.import-error-container');
            if (!container) {
                console.error('Error: import-error-container element not found in DOM');
                return;
            }
            const accordion = document.getElementById('errorAccordion');
            accordion.innerHTML = '';
            container.classList.add('d-none');
        }

        
        function showImportErrors__old(response) {
            if (!response || !Array.isArray(response.errors)) return;

            const container = document.querySelector('.import-error-container');
            const accordion = document.getElementById('errorAccordion');
            accordion.innerHTML = ''; // Clear previous errors

            response.errors.forEach((rowError, index) => {
                const rowNumber = rowError.row;
                const values = rowError.values || {};
                const errors = rowError.errors || {};

                let errorDetails = '';
                Object.entries(errors).forEach(([field, messages]) => {
                    const value = values[field] ?? '';
                    errorDetails += `
                <tr>
                    <td><strong>${field}</strong></td>
                    <td>${messages.join(', ')}</td>
                    <td>${value}</td>
                </tr>
            `;
                });

                const itemHTML = `
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#errorAccordion" href="#collapse${index}">
                            Row #${rowNumber}
                        </a>
                    </h4>
                </div>
                <div id="collapse${index}" class="panel-collapse collapse ${index === 0 ? 'in' : ''}">
                    <div class="panel-body">
                        <table class="table table-condensed">
                            <thead>
                                <tr>
                                    <th>Field</th>
                                    <th>Error</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${errorDetails}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;

                accordion.insertAdjacentHTML('beforeend', itemHTML);
            });

            container.classList.remove('d-none');
            // Trigger modal resize to adjust layout
            $('#myModal').modal('handleUpdate');
        }

        function removeErrors() {
            $('#feedback').html('');
            $('#errorTableBody').html('');
            $('.import-error-container').addClass('d-none');
        }

        function showImportErrors(response) {
            if (!response || !Array.isArray(response.errors)) return;

            const tbody = document.getElementById('errorTableBody');
            tbody.innerHTML = '';

            response.errors.forEach((rowError) => {

                const rowNumber = rowError.row;
                const values = rowError.values || {};
                const errors = rowError.errors || {};

                Object.entries(errors).forEach(([field, messages]) => {

                    const value = values[field] ?? '';

                    const rowHTML = `
                        <tr>
                            <td>${rowNumber}</td>
                            <td><strong>${field}</strong></td>
                            <td class="text-danger">${messages.join(', ')}</td>
                            <td>${value}</td>
                        </tr>
                    `;

                    tbody.insertAdjacentHTML('beforeend', rowHTML);
                });

            });

            $('.import-error-container').removeClass('d-none');
        }


        $('.change-event').on('change click', (e) => {
            removeErrors();

        });



        $('#formSubmitBtn').on('click', function (e) {
            e.preventDefault();
            removeErrors()
            var form = $('#importForm')[0];
            var formData = new FormData(form);
            $('#feedback').html('<div class="alert alert-info">Uploading file...</div>');

            $.ajax({
                url: $('#importForm').data('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    $('#feedback').html('');
                    if (response.status == true) {
                        $('#right-slide-modal-upload').modal('hide');
                        toastr.success(response.message);
                        if (window.ClassTable?.reload) ClassTable.init();
                    } else {
                        var errorMessage = response?.message || response?.msg ||
                            'Error importing students.';
                        $('#feedback').html('<div class="alert alert-danger">' +
                            errorMessage +
                            '</div>');
                    }
                },
                error: function (xhr) {
                    console.log({
                        xhr
                    })
                    removeErrors();

                    $('#feedback').html('');

                    if (xhr?.status === 422 && xhr.responseJSON?.errors) {
                        showImportErrors(xhr.responseJSON);
                    } else {

                        var errorMessage = xhr.responseJSON?.message ||
                            'Error importing students.';
                        $('#feedback').html('<div class="alert alert-danger">' +
                            errorMessage +
                            '</div>');
                    }
                }
            });
        });

        // =============== Submit Form ===============
        $(document).on('click', '#formSubmit', function () {
            const $form = $('#right-slide-modal form');
            if ($form.length === 0) return;

            const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method = $form.find('input[name="_method"]').val() || $form.attr('method');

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
                        toastr.success('Student saved successfully!');
                        ClassTable.reload();
                        // refresh DataTable if available
                    }
                    else {
                        const errors = res?.error_details || {};
                        $('.error').remove();
                        for (let field in errors) {
                            const input = $(`[name="${field}"]`);
                            if (input.length) {
                                input.after(`<span class="error text-danger">${errors[field][0]}</span>`);
                            }
                        }
                    }
                },

                error: function (xhr) {
                    $('#formSubmit').prop('disabled', false).text('Save');
                    const errors = xhr.responseJSON?.errors || {};
                    $('.error').remove();
                    for (let field in errors) {
                        const input = $(`[name="${field}"]`);
                        if (input.length) {
                            input.after(`<span class="error text-danger">${errors[field][0]}</span>`);
                        }
                    }
                }
            });
        });

        // =============== Reinit Plugins ===============
        function initPluginsInsideModal() {

            $('select[name="registration_type"]').on('change', (e) => {
                toggleClass()
            })

            function toggleClass() {
                var val = $('#registration_type').val();
                console.log(val)
                if (val == 'Admission') {
                    $('.enquiry_form').hide()
                    $('.admission_form').show()
                    $('.admission_hidden_class').show();
                    $('.enquiry_hidden_class').hide();
                } else {
                    $('.admission_form').hide()
                    $('.enquiry_form').show()
                    $('.admission_hidden_class').hide();
                    $('.enquiry_hidden_class').show();
                }
            }

            if ($('#registration_type').val() != '') {
                toggleClass()
            }


            $('.change-event').on('change click', (e) => {
                // removeErrors();

            });


            var options = '<option value="">Select</option>'

            $('#allot_type').on('change', function () {
                const selectedId = $(this).val();
                $('#bus_id').html(options)
                $('#bus_route_id').html(options)
                $('#hostel_id').html(options);
                changeAllot(1, {
                    id: selectedId,
                    flag: 1
                });
                toggleHiden(selectedId)

            });

            function changeAllot(flag, obj, onload = false) {
                var html = options;
                $.ajax({
                    // url: @json(route('student.filters')),
                    url: base_url + '/school/student/filters',
                    type: "POST",
                    data: obj,
                    beforeSend: function () {

                    },
                    success: function (data) {
                        if (data.status == true) {
                            var optionsData = data.data ?? [];
                            var optionsFlag = data.flag ?? null;
                            var $selected = '';
                            if (flag == 1) {

                                if (optionsFlag == 'BUS') {
                                    if (onload) {
                                        $selected = hidden_bus_id;
                                    }
                                    optionsData?.map((item, index) => {
                                        html +=
                                            `<option value="${item.id}" ${$selected == item.id ? 'selected' : ""}>${item.name}(${item.bus_number})</option>`;
                                    });
                                    $("#bus_id").html(html);
                                } else if (optionsFlag == 'HOSTALAR') {
                                    if (onload) {
                                        $selected = hidden_hostel_id;
                                    }
                                    optionsData?.map((item, index) => {
                                        html +=
                                            `<option value="${item.id}" ${$selected == item.id ? 'selected' : ""}>${item.name}</option>`;
                                    });
                                    $("#hostel_id").html(html);

                                }
                            } else if (flag == 2) {
                                if (onload) {
                                    $selected = hidden_bus_route_id
                                }
                                optionsData?.map((item, index) => {
                                    html +=
                                        `<option value="${item.id}" ${$selected == item.id ? 'selected' : ""}>${item.routename}(${item.routefare})</option>`;
                                });
                                $("#bus_route_id").html(html);
                            }
                        }
                    },
                    error: function () { },
                    complete: function () {

                    },
                });

            }

            $(".fileUpload").on('click', '.add', function () {
                var length = $('.fileUpload .form-row').length ?? 0;
                if (length > 4) {
                    toaster('You can add only 5 documents', "error");
                    return;
                }
                var newRow = $('.fileUpload .form-row').first().clone();
                newRow.find('select').val('');
                newRow.find('input').val('');
                newRow.find('.error').html('');

                $('.fileUpload .form-row').each(function () {
                    $(this).find('.buttons-icon').html(
                        '<a href="javascript:void(0);" style="margin-top:40px" class="btn btn-danger btn-sm-remove-n remove">-</a>'
                    );
                });
                newRow.find('.buttons-icon').html(
                    '<a href="javascript:void(0);" style="margin-right:10px;margin-top:40px;" class="btn btn-danger btn-sm-remove-n remove">-</a>' +
                    '<a href="javascript:void(0);"  style="margin-top:40px" class="btn btn-primary btn-sm-n add">+</a>'
                );
                $('.fileUpload').append(newRow);


            });

            $(".fileUpload").on('click', '.remove', function () {
                var length = $('.fileUpload .form-row').length ?? 0;
                if (length > 1) {
                    $(this).closest('.form-row').remove();
                    length = length - 1;

                    var lastRow = $('.fileUpload .form-row').last();
                    if (length > 1) {

                        lastRow.find('.buttons-icon').html(
                            '<a href="javascript:void(0);" style="margin-right:10px;margin-top:40px;" class="btn btn-danger btn-sm-remove-n remove">-</a>' +
                            '<a href="javascript:void(0);" style="margin-top:40px" class="btn btn-primary btn-sm-n add">+</a>'
                        );
                    } else {

                        lastRow.find('.buttons-icon').html(
                            '<a href="javascript:void(0);" style="margin-top:40px"  class="btn btn-primary btn-sm-n add">+</a>'
                        );
                    }
                }
            });

            var hidden_allot_type = $('#hidden_allot_type').val() ?? '';
            var hidden_bus_id = $('#hidden_bus_id').val() ?? '';
            var hidden_bus_route_id = $('#hidden_bus_route_id').val() ?? '';
            var hidden_hostel_id = $('#hidden_hostel_id').val() ?? '';
            if (hidden_allot_type != '') {

                $('#bus_id').html(options)
                $('#bus_route_id').html(options)
                $('#hostel_id').html(options)
                toggleHiden(hidden_allot_type);
                changeAllot(1, {
                    id: hidden_allot_type,
                    flag: 1
                }, true);
            }


            function toggleHiden(val) {
                if (val == 'BUS') {
                    $(".hostaler_class").hide()
                    $(".bus_class").show()
                } else if (val == 'HOSTALAR') {
                    $(".hostaler_class").show()
                    $(".bus_class").hide()
                } else {
                    $(".hostaler_class").hide()
                    $(".bus_class").hide()

                }
            }

            $('#bus_id').on('change', function () {
                const selectedId = $(this).val();
                const allot_type = $("#allot_type").val() == "BUS" ? 2 : 3;
                $('#bus_route_id').html(options)
                changeAllot(2, {
                    id: selectedId,
                    flag: allot_type
                });
            });


            $('.dropify').dropify();
            // $('#myModal').on('shown.bs.modal', function () {
            // $('.datepicker').datepicker({
            //     format: 'yyyy-mm-dd',
            //     autoclose: true,
            //     todayHighlight: true,
            //     clearBtn: true,
            //     orientation: "bottom auto", // ensures it stays in modal
            //     container: '#myModal'        // IMPORTANT: attach datepicker to modal
            // });
            // })

            // $('.select2').select2({ dropdownParent: $('#right-slide-modal') });
        }

        // =============== Clear Modal on Close ===============
        $('#right-slide-modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('');
            $('#formSubmit').prop('disabled', false).text('Save');
        });
    });
})(jQuery);
