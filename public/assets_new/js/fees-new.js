(function ($) {
    'use strict';

    $(document).ready(function () {

        // =============== Open Modal ===============
        $(document).on('click', '.open-common-modal', function () {
            const id = $(this).data('id');
            const url = $(this).data('ajax-url');
            const title = $(this).data('title');

            $('#right-slide-modal #modalTitle').text(title);
            $('#right-slide-modal .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal').modal('show');
            $.get(url, function (html) {
                $('#right-slide-modal .modal-body').html(html);
                initializeSelect2()
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        $(document).on('click', '.open-fees-modal', function () {
            const id = $(this).data('id');
            const url = $(this).data('ajax-url');
            const title = $(this).data('title');

            $('#right-slide-modal-fees #modalTitle').text(title);
            $('#right-slide-modal-fees .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal-fees').modal('show');
            $.get(url, function (html) {
                $('#right-slide-modal-fees .modal-body').html(html);
                initializeSelect2();
                $('.assign_amount').trigger('change');
            }).fail(function () {
                $('#right-slide-modal-fees .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        $(document).on('click', '.lock_id', function () {
            var btn = $(this);
            var url = btn.data('ajax-url')
            var btn_text = btn.text() == 'Lock' ? 'Locked' : 'Lock';
            console.log(btn_text);
            $.get(url, function (html) {

 btn.text(btn_text)
            }).fail(function () {
            });

        });

        $(document).on('click', '.fees_class_btn', function () {

            $(".change-ajax").trigger('change')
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
                        var $tableClass = $form.data('tableClass') ??'.details-table';
                        var $table = $form.data('table') ??'.data_ajax';
                        ClassTable.reload($tableClass,$table);

                    } else {

                        if(res?.message)
                        {
                            toastr.error(res.message);
                        }else{

                            const errors = res?.error_details || {};
                            $('.error').remove();
                            for (let field in errors) {
                                let  input = $(`[name="${field}"]`);
                                if (!input.length) {
                                    const htmlField = field.replace(/\.\d+$/, ''); // const is fine here
                                    input = $(`[name="${htmlField}[]"]`);
                                }
                                if (input.length) {
                                    input.after(`<span class="error text-danger">${errors[field][0]}</span>`);
                                }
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

        function initializeSelect2() {
            // setTimeout(function () {
            //     $(".select2").each(function () {
            //         if ($(this).data('select2')) {
            //             $(this).select2("destroy");
            //         }
            //         $(this).select2({
            //             placeholder: "Select an option",
            //             width: "100%",
            //             height: "100%",
            //         });
            //     });
            // }, 100);
        

         $(".select2").each(function () {
                    const $this = $(this);
                    if ($this.data('select2')) $this.select2("destroy");
                    $this.select2({
                        placeholder: "Select an option",
                        allowClear: true,
                        tags: true,
                        tokenSeparators: [','],
                        closeOnSelect: false,
                        width: "100%",
                        templateResult: function (data) {
                            var selectedValues = $($this).val() || [];

                            if (selectedValues.includes(data.id)) {
                                return null; // hide item
                            }

                            return data.text;
                        }
                    });
                });
                // Dropdown refresh kare jab select/unselect ho
                $('.select2').on('select2:select select2:unselect', function () {
                    $(this).select2('close');
                    $(this).select2('open');
                });
            }
            
    });
})(jQuery);
