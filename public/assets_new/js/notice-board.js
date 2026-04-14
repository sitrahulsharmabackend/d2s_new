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

                // Initialize components when modal content is loaded
                if (module == 'notice-boards') {

                    initializeModalComponents();
                } else {
                    initializeModalComponents2();
                }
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

            for (var instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }

            $('input, textarea, select').removeClass('is-invalid');
            $('.error').remove();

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
                if ($("#type").val() == 'STUDENT') {
                    $(".student-panel").show();
                    $(".teacher-panel").hide();
                } else if ($("#type").val() == 'TEACHER') {
                    $(".teacher-panel").show();
                    $(".student-panel").hide();
                } else if ($("#type").val() == 'SCHOOL') {
                    $(".teacher-panel").hide();
                    $(".student-panel").hide();
                }
            }

            $('.dropify').dropify();

            $("select[name='type']").on("change", function () {
                initType();
                initializeSelect2();
            });
            initType();

            // Schedule Type Toggle
            $("select[name='schedule_type']").on("change", function () {
                $(".schedule_at_div").toggle($(this).val() === "LATER");
            }).trigger("change");

            // Select2 Initialize

            function initializeSelect2() {
                $(".select2").each(function () {
                    const $this = $(this);
                    if ($this.data('select2')) $this.select2("destroy");
                    $this.select2({
                         tags: true,
                           tokenSeparators: [','],
                        placeholder: "Select an option",
                        allowClear: true,
                        closeOnSelect: false,
                        width: "100%",
                         templateResult: function (data) {
                        var selectedValues = $('.select2').val() || [];

                        if (selectedValues.includes(data.id)) {
                            return null; // hide item
                        }

                        return data.text;
                    }
                    });
                });

                 $('.select2').on('select2:select select2:unselect', function () {
                    $(this).select2('close');
                    $(this).select2('open');
                });

            }
            initializeSelect2();

            // CKEditor Setup
            function toggleCkeditorState() {
                const editorId = 'editor';
                if (CKEDITOR.instances[editorId]) {
                    CKEDITOR.instances[editorId].destroy(true);
                }

                // Prevent duplicate initialization
                if (!CKEDITOR.instances[editorId]) {
                    setTimeout(() => {
                        CKEDITOR.replace(editorId);
                    }, 50);
                }
            }

            toggleCkeditorState();

            // Template Change → Load Message
            $(document).on("change", "#template_id", function () {
                const value = $('#template_id option:selected').attr('data-value') || '';
                if (value) CKEDITOR.instances['editor'].setData(value);
            });

            // Student Type AJAX Load
            $(document).on("change", ".change-ajax-student", function () {
                const url = $(this).data("ajax-url");
                const val = $(this).val();
                const select_class = ".select_class_send_to";
                let html = `<option value="ALL" ${flag_update ? '' : 'selected'}>ALL to send</option>`;

                if (!url || !val) return;
                const obj = { id: val, action: true };

                $(select_class).html(html);

                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () {
                        $(select_class).prop("disabled", true);
                    },
                    success: function (resp) {
                        if (resp.status) {
                            const $data = resp.data || [];
                            let selected = ['ALL'];

                            if (flag_update) {
                                selected = $('#send_to_hidden').val()?.split(',') ?? ['ALL'];
                            }

                            $data.forEach((element) => {
                                const isSelected = selected.includes(element['id'].toString()) ? 'selected' : '';
                                html += `<option value="${element['id']}" ${isSelected}>${element['name']}</option>`;
                            });

                            $(select_class).html(html);
                            initializeSelect2();
                            flag_update = false;
                        } else {
                            toastr.error(resp.message || "Unable to load data.");
                        }
                    },
                    error: function () {
                        toastr.error("Something went wrong while fetching data.");
                    },
                    complete: function () {
                        $(select_class).prop("disabled", false);
                    },
                });
            });

            // Re-init for Edit Mode
            setTimeout(() => {
                toggleCkeditorState();
                const selectedValue = $('#student_type').val();
                if (selectedValue) {
                    $('#student_type').val(selectedValue).trigger('change');
                }
            }, 200);

            // Global Select2 Change
            $(document).on("change", ".select2-initialize, .select2-initialize-1", function () {
                const id = $(this).attr("id");
                const selectedValues = $(this).val() || [];
                console.log("Dropdown changed:", id, selectedValues);
            });
        }

        function initializeModalComponents2() {

            // CKEditor Setup
            function toggleCkeditorState() {
                const editorId = 'editor';
                if (CKEDITOR.instances[editorId]) {
                    CKEDITOR.instances[editorId].destroy(true);
                }

                // Prevent duplicate initialization
                if (!CKEDITOR.instances[editorId]) {
                    setTimeout(() => {
                        CKEDITOR.replace(editorId);
                    }, 50);
                }
            }
            toggleCkeditorState();

            // Re-init for Edit Mode
            setTimeout(() => {
                toggleCkeditorState();
                const selectedValue = $('#student_type').val();
                if (selectedValue) {
                    $('#student_type').val(selectedValue).trigger('change');
                }
            }, 200);
        }

    });
})(jQuery);
