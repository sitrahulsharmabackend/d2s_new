(function ($) {
    'use strict';

    $(document).ready(function () {

        // =============== Open Modal ===============
        $(document).on('click', '.open-gallery-modal', function () {
            const id = $(this).data('id');
            const url = id ? base_url + '/school/gallery/' + id + '/edit' : base_url + '/school/gallery/create';
            const title = id ? 'Edit Gallery' : 'Add Gallery';

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal').modal('show');
            $.get(url, function (html) {
                $('#right-slide-modal .modal-body').html(html);
                $('.dropify').dropify();
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        // =============== Submit Form ===============
        $(document).on('click', '#formSubmit', function (e) {

            e.preventDefault();

            const $form = $('#right-slide-modal form');
            if ($form.length === 0) return;

            $('.error').remove();
            $('.form-control').removeClass('is-invalid');

            const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method = $form.find('input[name="_method"]').val() || 'POST';
            formData.append('_method', method);
            $.ajax({
                url: action,
                type: "POST",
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
                        toastr.success(res.message);
                        window.location.reload();
                        if (typeof ClassTable !== "undefined") {
                            ClassTable.reload();
                        }
                    } else {
                        let errors = res.error_details || {};
                        $.each(errors, function (field, messages) {
                            let input = $form.find('[name="' + field + '"], [name="' + field + '[]"]');
                            if (input.length) {
                                input.addClass('is-invalid');
                                input.after(
                                    '<span class="error text-danger">' + messages[0] + '</span>'
                                );
                            }
                        });
                    }
                },

                error: function (xhr) {

                    $('#formSubmit').prop('disabled', false).text('Save');
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (field, messages) {
                            let input = $form.find('[name="' + field + '"], [name="' + field + '[]"]');
                            if (input.length) {
                                input.addClass('is-invalid');
                                input.after(
                                    '<span class="error text-danger">' + messages[0] + '</span>'
                                );
                            }
                        });
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
                    }

                }

            });

        });

        // =============== Clear Modal on Close ===============
        $('#right-slide-modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('');
            $('#formSubmit').prop('disabled', false).text('Save');
        });
    });
})(jQuery);
