(function ($) {
    'use strict';

    $(document).ready(function () {

        // =============== Open Modal ===============
        $(document).on('click', '.open-bus-route-modal', function () {
            const id = $(this).data('id');
            const url = id ? base_url + '/school/bus-route/' + id + '/edit' : base_url + '/school/bus-route/create';
            const title = id ? 'Edit bus-route' : 'Add bus-route';

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal').modal('show');
            console.log(url)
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

        // =============== Clear Modal on Close ===============
        $('#right-slide-modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('');
            $('#formSubmit').prop('disabled', false).text('Save');
        });
    });
})(jQuery);
