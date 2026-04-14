(function ($) {
    'use strict';

    $(document).ready(function () {

        window.base_url = window.base_url || '';
        let flag_update = false;
        var check = true;
        var list_global = [];



        $('.change_data').on('change', function (e) {
            e.preventDefault();
            $('#mapping_data').html('Please Select Class and Exam');

            var class_id = $('#class_id').val();
            let exam_id = $('#exam_name').val();
            let url = $('#search').data('ajax-url');

            if (!class_id || !exam_id) {
                // alert('Please select Class and Exam');
                return;
            }



            var section_id = class_id.split('_')[1];
            class_id = class_id.split('_')[0];



            $.ajax({
                url: url,
                type: 'GET', // or POST
                data: {
                    section_id: section_id,
                    class_id: class_id,
                    exam_id: exam_id
                },
                beforeSend: function () {
                    $('#mapping_data').html('Searching...');

                    $('#search').text('Searching...').prop('disabled', true);
                },
                success: function (html) {
                    $('#mapping_data').html(html);
                },
                error: function (xhr) {
                    $('#mapping_data').html('Something went wrong');

                    console.error(xhr);
                },
                complete: function () {
                    $('#search').text('Search').prop('disabled', false);
                }
            });
        });




        $(document).on('change', '.filter2', function () {
            ClassTable.init();
        })

        $(document).on('change', '#class_id_mapping', function () {
            $('#mapping_data').html('<div class="alert alert-success">Loading...</div>')
            var url = $(this).data('ajax-url') + '?class_id=' + $(this).val();
            $.get(url, function (html) {
                $('#mapping_data').html(html);
            }).fail(function () {
                $('#mapping_data').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        })


        // =====================================================
        // 🔹 OPEN MODAL (Reusable for any module)
        // =====================================================
        $(document).on('click', '.open-modal', function () {
            const id = $(this).data('id');
            const module = $(this).data('module'); // e.g., 'notice-boards'
            const ajax_url = $(this).data('ajax-url'); // e.g., 'notice-boards'
            var url = null;
            if (ajax_url) {
                url = ajax_url;
            }
            if (!url) {

                url = id
                    ? `${base_url}/school/${module}/${id}/edit`
                    : `${base_url}/school/${module}/create`;
            }
            const title = id ? `Edit ${module.replace('-', ' ')}` : `Add ${module.replace('-', ' ')}`;

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html(`
                <div class="text-center p-3">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p>Loading form...</p>
                </div>
            `);
            $('#right-slide-modal').modal('show');

            $.get(url, function (html) {
                $('#right-slide-modal .modal-body').html(html);
                $('#formSubmit').show()
                initializeModalComponents();
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        // =====================================================
        // 🔹 SUBMIT FORM (AJAX)
        // =====================================================
        $(document).on('click', '#formSubmit', function () {
            const $form = $('#right-slide-modal form');
            if ($form.length === 0) return;


            $('input, textarea, select').removeClass('is-invalid');
            $('.error').remove();

            // let formDataArray = $('#form').serializeArray();

            // let formData = new FormData();
            // $.each(formDataArray, function (index, field) {
            //     formData.append(field.name, field.value);
            // });
            let formData = new FormData(document.getElementById('form'));
            // const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method = $form.attr('method') || 'POST';

            $.ajax({
                url: action,
                method: method,
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#formSubmit').prop('disabled', true).text('Downloading...');
                },
                success: function (res) {
                    $('#formSubmit').prop('disabled', false).text('Save');
                    if (res.status) {
                        $('#class_id_mapping').val('').trigger('change');

                        $('#right-slide-modal').modal('hide');
                        toastr.success(res.message || 'Saved successfully!');
                        if (window.ClassTable && typeof ClassTable.reload === 'function') {
                            ClassTable.reload();
                        } else {
                            setTimeout(() => location.reload(), 800);
                        }
                    } else {
                        if (res.message) {

                            toastr.error(res.message);
                        }

                        const errors = res?.error_details || {};
                        for (let field in errors) {
                            const input = $(`[name="${field}"]`);
                            if (input.length) {
                                input.addClass('is-invalid');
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

        // =====================================================
        // 🔹 CLEAR MODAL WHEN CLOSED
        // =====================================================
        $('#right-slide-modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('');
            $('#formSubmit').prop('disabled', false).text('Save');
        });

        function change_replace() {
            $('.remove_html_student').html('');
            $('.error').html('')
            $('#formSubmit').hide()
        }
        // =====================================================
        // 🔹 Initialize All Form Features (For Notice Module etc.)
        // =====================================================
        function initializeModalComponents() {

            $('.change_replace').on('change', function () {
                change_replace()

            })


            $('.class_by_students').on('change', function () {
                var selectedClass = $('[name="class_id"]').val();
                if (selectedClass) {
                    $.ajax({
                        url: $(this).data('ajax-search-url'),
                        type: "POST",
                        data: { id: selectedClass },
                        success: function (response) {
                            console.log(response.data)
                            if (response.status === true && response.html != '') {
                                $('.remove_html_student').html(response.html);
                                $('.error').html('')
                                $('#formSubmit').show()
                            }
                        }
                    });

                }
            });


            $(document).on("click", "#feesCollect .btn-save", function (e) {
                // let session_id = 2;
                // if (!session_id) {
                //     toaster("Session is required", "error");
                //     e.preventDefault();
                //     return false;
                // }
                let fees = Number($('.fees_amount').val()) || 0;
                let fees_type = Number($('#fees_type').val()) || 0;
                console.log({ fees_type })
                // if (fees < 1) {
                //     toaster("Fees Amount is required", "error");
                //     e.preventDefault();
                //     return false;
                // }
                // if (check) {
                //     if (fees_type < 1) {
                //         toaster("Fees type is required", "error");
                //         e.preventDefault();
                //         return false;
                //     }
                // }
                // let formData = new FormData();
                let btn = $(this);
                e.preventDefault();
                let formDataArray = $('#feesCollect').serializeArray();

                // Convert serialized form data into FormData object
                let formData = new FormData();
                $.each(formDataArray, function (index, field) {
                    formData.append(field.name, field.value);
                });
                $.ajax({
                    url: $(this).attr("data-action"),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        btn.prop("disabled", true).text("Loading...");
                    },
                    success: function (data) {
                        $(".error").html("");
                        if (data.status) {
                            toaster(data.message, "success");
                            setTimeout(() => {
                                location.reload();
                            }, 2000);
                        } else if (data.status == "access_denied") {
                            window.location.href = base_url + "dashboard";
                        } else {
                            toaster(data.message, "error");
                        }
                    },
                    complete: function () {
                        btn.prop("disabled", false).text("Save");
                    },
                    error: function () {
                        btn.prop("disabled", false).text("Save");
                    },
                });
            });

            // Select2 Initialize

            function initializeSelect2() {
                $(".select2").each(function () {
                    const $this = $(this);
                    if ($this.data('select2')) $this.select2("destroy");
                    $this.select2({
                        placeholder: "Select an option",
                        allowClear: true,
                        width: "100%"
                    });
                });
            }
            initializeSelect2();
        }



    });
})(jQuery);
