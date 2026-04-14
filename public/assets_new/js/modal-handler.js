// ==================== modal-handler.js ====================
class ModalHandler {
    static init() {
        $(document).ready(function () {
            // When modal is shown, initialize Select2
            $(document).on('shown.bs.modal', '.modal', function () {
                const $modal = $(this);
                ModalHandler.initializeSelect2($modal);
            });

            // When modal is hidden, reset all forms inside it
            $(document).on('hidden.bs.modal', '.modal', function () {
                const $modal = $(this);
                $modal.find('form').each(function () {
                    this.reset();
                });
                $modal.find('.select2').val(null).trigger('change.select2');
                $modal.find('.error, small.text-danger').text('');
            });

            // Handle AJAX dependent select2 (dropdown chaining)
            $(document).on('select2:select', '.modal .change-ajax', function (e) {
                const $this = $(this);
                const target_class = $this.data('target-class');
                const url = $this.data('ajax-url-select');
                const val = $this.val();

                ModalHandler.clearSelect(target_class);
                console.log({ url, val, target_class });
                if (url && val) {
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: { id: val },
                        beforeSend: function () {
                            $(`.${target_class}`).parent().addClass("select2loading");
                        },
                        success: function (data) {
                            const $target = $(`.${target_class}`);
                            if (data.status) {
                                $target.html(data.data);
                                ModalHandler.initializeSelect2($target.closest('.modal'));
                                $target.trigger("change.select2");
                            }
                        },
                        complete: function () {
                            $(`.${target_class}`).parent().removeClass("select2loading");
                        }
                    });
                }
            });


            $(document).on('select2:select', '.modal .change-ajax-class', function (e) {
                const $this = $(this);
                const target_class = $this.data('target-class');
                const url = $this.data('ajax-url-select');
                const val = $('[name="school"]').val();
                const pattern = $('[name="pattern"]').val();


                ModalHandler.clearSelect(target_class);
                console.log({ url, val, target_class });
                if (url && val && pattern) {
                            const $target = $(`.${target_class}`);

                    $.ajax({
                        url: url,
                        type: "POST",
                        data: { id: val },
                        beforeSend: function () {
                            $target.parent().addClass("select2loading");
                        },
                        success: function (res) {

                            if (res.status) {
                                var data = res.data
                                var classAssignSchool = data?.classAssignSchool ?? data['classAssignSchool'] ?? [];
                                var classes = data?.class ?? data['class'] ?? [];

                                const classIds = classAssignSchool
                                    ?.filter(row => row.pattern === pattern)
                                    ?.map(row => row.class_id) ?? [];
                                console.log(classIds, classes, data)
                                if (classes.length > 0) {
                                    var formGroupHTML = '';
                                    classes?.map((item, index) => {
                                        var className = item.name ?? item.cardinal_name ?? item.roman_name ?? item.ordinal_name ?? '';
                                        formGroupHTML += `<option value="${item.id}" ${classIds.includes(item.id) ? 'selected' : ''}>${className}</option>`;
                                    })
                                    console.log(formGroupHTML)
                                    $target.html(formGroupHTML);
                                }
                                ModalHandler.initializeSelect2($target.closest('.modal'));
                                $target.trigger("change.select2");

                            }
                        },
                        complete: function () {
                            $target.parent().removeClass("select2loading");
                        }
                    });
                }
            });

            // Handle form validation and AJAX submission inside modal
            $(document).on('submit', '.modal form.frm-submit-data-msg-select', function (e) {
                e.preventDefault();
                const $form = $(this);
                let isValid = true;
                const emptyRegex = /^[\s]*$/;

                $form.find(".error").text("");
                $form.find("input[required], select[required]").each(function () {
                    const $input = $(this);
                    const $error = $input.closest(".form-group").find(".error");

                    if (emptyRegex.test($input.val())) {
                        isValid = false;
                        $input.addClass("is-invalid");
                        $error.text("This field is required.");
                    } else {
                        $input.removeClass("is-invalid");
                        $error.text("");
                    }
                });

                if (!isValid) return;

                const $btn = $form.find('[type="submit"]');
                $.ajax({
                    url: $form.attr("action"),
                    type: "POST",
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $btn.prop("disabled", true).html("Saving...");
                    },
                    success: function (res) {
                        if (res.status) {
                            toastr.success(res.message || "Saved successfully!");
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            toastr.error(res.message || "Something went wrong!");
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function (key, msg) {
                                $form.find(`.error-${key}`).text(msg[0]);
                            });
                        } else {
                            toastr.error("Unexpected error!");
                        }
                    },
                    complete: function () {
                        $btn.prop("disabled", false).html("Submit");
                    },
                });
            });

            // Handle generic .modal-submit button
            $(document).on('click', '.modal .modal-submit', function () {
                const $btn = $(this);
                const $form = $($btn.data('form'));
                if (!$form.length) return;

                const txt = $btn.data('text') || $btn.html();
                let isValid = true;

                $form.find('small.text-danger').text('');

                $form.find('[required]').each(function () {
                    const $field = $(this);
                    const value = $field.val();
                    const name = $field.attr('name').replace('[]', '');
                    $form.find(`.error-${name}`).text('');
                    if (!value || (Array.isArray(value) && value.length === 0)) {
                        $form.find(`.error-${name}`).text('This field is required.');
                        isValid = false;
                    }
                });
                if (!isValid) {
                    return;
                }
                $btn.prop('disabled', true).html('Saving...');

                $.post($form.attr('action'), $form.serialize())
                    .done(res => {
                        if (res.status) {
                            toastr.success('Saved!');
                            $btn.closest('.modal').modal('hide');
                            if (window.reloadTable) reloadTable();
                        } else {
                            toastr.error(res.message || 'Error!');
                        }
                    })
                    .fail(xhr => {
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, (f, m) => {
                                $form.find(`.error-${f}`).text(m[0]);
                            });
                        }
                    })
                    .always(() => {
                        $btn.prop('disabled', false).html(txt);
                    });
            });
        });
    }

    // Helper functions
    static clearSelect(className) {
        const $el = $(`.${className}`);
        $el.empty().val(null).trigger("change");
    }

    static initializeSelect2($context) {
        $context.find(".select2").each(function () {
            const $this = $(this);
            if ($this.data('select2')) $this.select2("destroy");
            
            // $this.select2({
            //     placeholder: "Select an option",
            //     allowClear: true,
            //     width: "100%"
            // });

             $this.select2({
                tags: true,
                tokenSeparators: [','],
                placeholder: "Select or type and press Enter",
                allowClear: true,
                closeOnSelect: false,

                // Hide selected options
                templateResult: function (data) {
                    var selectedValues = $($this).val() || [];

                    if (selectedValues.includes(data.id)) {
                        return null; // hide item
                    }

                    return data.text;
                }
            });

            // Dropdown refresh kare jab select/unselect ho
           $this.on('select2:select select2:unselect', function () {
                $(this).select2('close');
                $(this).select2('open');
            });


            ModalHandler.attachHideSelectedLogic($this);
        });
    }

    static attachHideSelectedLogic($select) {

        function updateOptions() {
            const selectedValues = $select.val() || [];

            $select.find('option').each(function () {
                const value = $(this).attr('value');

                if (selectedValues.includes(value)) {
                    $(this).attr('hidden', true);
                } else {
                    $(this).attr('hidden', false);
                }
            });
        }

        // When selecting
        $select.on('select2:select', function () {
            updateOptions();
        });

        // When removing
        $select.on('select2:unselect', function () {
            updateOptions();
        });

        // Initial load
        updateOptions();
    }
}

// Helper function for opening modals with pre-filled data
window.openModal = function (id, data = {}) {
    const $modal = $('#' + id);
    const $form = $modal.find('form');
    $form[0].reset();
    $modal.find('.select2').val(null).trigger('change.select2');
    if ($('.remove-html')) {
        $('.remove-html').html('');
    }
    if($(".error"))$(".error").html("");
    if($(".e-section"))$(".e-section").empty();
    $modal.find('.error, small.text-danger').text('');

    if (data) {
        $.each(data, (k, v) => {
            const $f = $form.find(`[name="${k}"], [name$="[${k}]"]`);
            if ($f.length) $f.val(v).trigger('change');
        });
    }

    $modal.modal('show');

};

// Initialize once
ModalHandler.init();
