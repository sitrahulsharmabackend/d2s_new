(function ($) {
    'use strict';

    $(document).ready(function () {

        window.base_url = window.base_url || '';
        let flag_update = false;

        // =====================================================
        // 🔹 OPEN MODAL (Reusable for any module)
        // =====================================================
        $(document).on('click', '.open-modal', function () {
            const $btn = $(this);
            const module = $btn.data('module'); // e.g., 'notice-boards'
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

        // =====================================================
        // 🔹 SUBMIT FORM (AJAX)
        // =====================================================
        $(document).on('click', '#formSubmit', function () {
            const $form = $('#right-slide-modal form');
            if (!$form.length) return;

            // Update all CKEditor instances
            for (let instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }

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
            setTimeout(() => {
                initCKEditor('editor');
                const selectedValue = $context.find('#student_type').val();
                if (selectedValue) $context.find('#student_type').val(selectedValue).trigger('change');
            }, 200);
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
                    allowClear: true,
                    width: "100%"
                });
            });
        }

        function initCKEditor(editorId) {
            const $el = $('#' + editorId);
            if (!$el.length) return; // Element not in DOM

            if (CKEDITOR.instances[editorId]) CKEDITOR.instances[editorId].destroy(true);

            setTimeout(() => {
                if ($('#' + editorId).length) CKEDITOR.replace(editorId);
            }, 50);
        }

    });
})(jQuery);
