(function ($) {
    'use strict';

    $(document).ready(function () {
        initializeSelect2()
        // =============== Open Modal ===============
        $(document).on('click', '.open-bus-modal', function () {
            const id = $(this).data('id');
            const url = id ? base_url + '/school/bus/' + id + '/edit' : base_url + '/school/bus/create';
            const title = id ? 'Edit bus' : 'Add bus';

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal').modal('show');
            $.get(url, function (html) {
                console.log()
                $('#right-slide-modal .modal-body').html(html);
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        $(document).on('click', '.open-bus-assign-modal', function () {
            const id = $(this).data('id');
            const url = base_url + '/school/bus-assign-form/'+id;
            const title = 'Add bus assign';

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal').modal('show');
            $.get(url, function (html) {
                console.log()
                $('#right-slide-modal .modal-body').html(html);
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        // =============== Submit Form ===============
        $(document).on('click', '#formSubmit', function () {
            const $form = $('#right-slide-modal form');
            if ($form.length === 0) return;
            $('input, textarea, select').removeClass('is-invalid');

            $('.error').remove();
            $('.form-control').removeClass('is-invalid');
            const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method = $form.find('input[name="_method"]').val() || $form.attr('method');

            $.ajax({
                url: action,
                method: method,
                // method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#formSubmit').prop('disabled', true).text('Saving...');
                },
                success: function (res) {
                    console.log(res)
                    $('#formSubmit').prop('disabled', false).text('Save');
                    if (res.status) {
                        $('#right-slide-modal').modal('hide');
                        toastr.success(res.message);
                        ClassTable.reload();

                    } else {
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

                    const msg = xhr.responseJSON?.message || 'Something went wrong.';
                    toastr.error(msg);
                }


            });
        });


        function fetchStudents() {
            const clsValue = $('.change-ajax').val();
            let html = '';

            $('#student-list').html(html); // Clear previous options

            if (clsValue ) {
                $.ajax({
                    url: $('.change-ajax').data('ajax-url-select'),
                    method: 'POST',
                    data: {
                        class_id: clsValue
                    },
                    success: function (resp) {
                        if (resp.status) {
                            const data = resp.data || {};
                            const classData = data?.Students ?? [];

                            classData.forEach((element) => {
                                html += `<option value="${element['id']}">${element['name']} (${element['father_name']})</option>`;
                            });

                            $('#student-list').html(html);

                            initializeSelect2();

                        } else {
                            toaster(resp.message || "Something went wrong", "error");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX error:', error);
                    }
                });
            }
        }

        // Trigger on change of bus or class
        $(document).on('change', '.change-ajax', fetchStudents);

        // Trigger on page load if both values are already selected
        // if ($('.change-ajax').val() ) {
        //     fetchStudents(this);
        // }

        // =============== Clear Modal on Close ===============
        $('#right-slide-modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('');
            $('#formSubmit').prop('disabled', false).text('Save');
        });
    });

    function initializeSelect2() {
            setTimeout(function () {
                $(".select2").each(function () {
                    if ($(this).data('select2')) {
                        $(this).select2("destroy");
                    }
                    $(this).select2({
                        placeholder: "Select an option",
                        allowClear: true,
                        width: "100%",
                    });
                });
            }, 100);
        }
})(jQuery);
