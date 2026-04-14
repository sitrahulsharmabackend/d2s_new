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
                if (module == 'notification') {

                    initializeModalComponents();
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
                        if (res.msg || res.message) {
                            toastr.error(res.msg || res.message);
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
                $(".staff, .class_wise, .student, .hostel_student, .transport_student").hide();
                const recipient_type = $("#recipient_type").val();
                console.log(recipient_type)
                if (recipient_type == 'class_wise') {
                    $(".class_wise").show();

                } else if (recipient_type == 'student') {
                    $(".student").show();

                }
                else if (recipient_type == 'staff') {
                    $(".staff").show();

                }
                else if (recipient_type == 'hostel_student') {
                    $(".hostel_student").show();

                }
                else if (recipient_type == 'transport_student') {
                    $(".transport_student").show();

                }
            }


            $("select[name='recipient_type']").on("change", function () {
                initType();
                initializeSelect2();
            });
            initType();
            function displayHtml() {
                var message_by = $("#message_by").val();

                var template_html = '';
                if (message_by == 'TEMPLATE') {
                    template_html = $('#template_id option:selected').attr('data-html') || '';
                } else if (message_by == 'WITHOUT_TEMPLATE') {
                    template_html = $('#message').val() || '';
                }
                // Trim leading/trailing spaces and newlines from entire content
                template_html = template_html?.replace(/^\s+/, '').replace(/\s+$/, '');

                // Convert remaining newlines to <br> to preserve Enter
                template_html = template_html?.replace(/\n/g, "<br>");
                console.log(template_html)
                // Replace preview content
                $('.preview').empty().html(template_html);
            }


            function initTypeMessage() {
                var message_by = $("#message_by").val();
                $(".template, .without_template").hide();
                console.log(message_by)
                if (message_by == 'TEMPLATE') {
                    $(".template").show();

                } else if (message_by == 'WITHOUT_TEMPLATE') {
                    $(".without_template").show();

                }
                displayHtml();
            }
            $("select[name='message_by']").on("change", function () {
                initTypeMessage();
            });
            initTypeMessage()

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
                        placeholder: "Select an option",
                        allowClear: true,
                        width: "100%"
                    });
                });
            }
            initializeSelect2();




            // Template Change → Load Message
            $(document).on("change", "#template_id", function () {
                displayHtml();
            });

            $('#message').on('input', displayHtml);

            // Student Type AJAX Load
            $('#student_class_ids').on('change', function () {
                var selectedClass = $('#student_class_ids').val();
                var $student = $('#student_ids')
                $student.empty();
                initializeSelect2();
                if (selectedClass) {
                    $.ajax({
                        url: $(this).data('ajax-search-url'),
                        type: "POST",
                        data: { id: selectedClass, type: 'STUDENT' },
                        success: function (response) {
                            console.log(response.data)
                            if (response.status === true && response.data != '') {
                                var data = response.data ?? [];
                                data?.forEach(function (row) {
                                    var newOption = new Option(row.name, row.id, false, false);
                                    $student.append(newOption);
                                });
                                initializeSelect2();

                            }
                        }
                    });

                }
            });


            // When user selects a value
            $(document).on("select2:select", ".select2", function (e) {
                const $this = $(this);
                const selectedValue = e.params.data.id; // ID of selected option
                let selectedValues = $this.val() || [];

                console.log("Value selected:", selectedValue);
                console.log("All selected values:", selectedValues);

                if (selectedValue.toString().toUpperCase() === 'ALL') {
                    // If ALL selected → remove all other selections
                    selectedValues = ['ALL'];
                    $this.val(selectedValues).trigger('change.select2');
                } else {
                    // If normal value selected → remove ALL if present
                    selectedValues = selectedValues.filter(v => v.toString().toUpperCase() !== 'ALL');
                    $this.val(selectedValues).trigger('change.select2');
                }
            });

            // When user unselects a value
            $(document).on("select2:unselect", ".select2", function (e) {
                const $this = $(this);
                const deselectedValue = e.params.data.id; // ID of unselected option
                let selectedValues = $this.val() || [];

                console.log("Value unselected:", deselectedValue);
                console.log("All selected values after unselect:", selectedValues);
            });




        }


    });
})(jQuery);
