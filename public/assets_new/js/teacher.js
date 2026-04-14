(function ($) {
    'use strict';

    $(document).ready(function () {

        window.base_url = window.base_url || '';
        let flag_update = false;

        // =====================================================
        // 🔹 OPEN MODAL (Reusable for any module)
        // =====================================================
        $(document).on('click', '.open-modal', function () {
            const id = $(this).data('id');
            const module = $(this).data('module'); // e.g., 'notice-boards'
            const url = id
                ? `${base_url}/school/${module}/${id}/edit`
                : `${base_url}/school/${module}/create`;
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

            const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method =  $form.attr('method') || 'POST';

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
                        if (window.ClassTable && typeof ClassTable.reload === 'function') {
                            ClassTable.reload();
                        } else {
                            setTimeout(() => location.reload(), 800);
                        }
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

        // =====================================================
        // 🔹 Initialize All Form Features (For Notice Module etc.)
        // =====================================================
        function initializeModalComponents() {

            // Toggle Student / Teacher Panel
            function initType() {
                if ($("#role_id").val() == 4) {
                    $(".subject_show").show();
                } else {
                    $(".subject_show").hide();
                }


            }

            function username()
            {
                if($('input[name="method_form"]').val() !== 'EDIT')
                {
                    let code = $('#code').val() || 'SCH';
                    let roleText = $("#role_id option:selected").text().trim();
                    let firstChar = $("#role_id option:selected").val() == 7 ? 'T' : roleText.charAt(0);
                    let randomNum = Math.floor(1000 + Math.random() * 9000);
                    let username = code + (firstChar).toUpperCase() + randomNum;
                    $('#username').val(username);
                    $('#username').attr('readonly',true);
                }
            }

            $("select[name='role_id']").on("change", function () {
                initType();
                username();
            });

            if($("#role_id option:selected").val())
                {
                    if($('#username').val() == $('#code').val() )
                    {
                        let code = $('#code').val() || 'SCH';
                        let roleText = $("#role_id option:selected").text().trim();
                        let firstChar = $("#role_id").val() == 7 ? "T" : roleText.charAt(0);
                        let randomNum = Math.floor(1000 + Math.random() * 9000);
                        let username = code + (firstChar).toUpperCase() + randomNum;
                        $('#username').val(username);
                        $('#username').attr('readonly',true);
                    }
                }

            initType();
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
