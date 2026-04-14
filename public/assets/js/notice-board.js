(function ($) {
    "use strict";
    var flag_update = true;
    $(document).ready(function () {
        function generateHtml(flag, amount = 0) {
            var html = '';
            if (flag) {
                html = ` <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-inline" style="margin-top: 0px;">
                                            <label class="control-label" style="margin-right: 10px;">Fee Amount (${amount})</label>
                                            <input class="form-control fees_amount" value="${amount}" name="fees_amount" style="width: 70%;" type="text" oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 1000000)">
                                        </div>
                                    </div>
                                        <div class="col-md-2 col-md-offset-3">
                                            <button type="button" class="btn btn-default btn-block btn-save" name="submit" >
                                                <i class="fas fa-plus-circle"></i> Save </button>
                                        </div>
                                </div>`;
            }

            $('.remove_html_student').html(html);
        }

        $('.change-ajax-student').on("change", function (e) {
            const url = $(this).attr("data-ajax-url");
            const val = $(this).val();
            const select = flag_update ? '' : 'selected';
            var html = `<option value="ALL" ${select}>ALL to send</option>`;
            var obj = {};
            var select_class = '.select_class_send_to';

            obj = { id: val, action: true }
            $(select_class).html(html);
            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () {
                    },
                    success: function (resp) {
                        if (resp.status) {
                            var $data = resp.data || [];
                            var selected = ['ALL'];
                            if (flag_update) {
                                selected = $('#send_to_hidden').val()?.split(',') ?? ['ALL'];
                            }


                            $data?.forEach((element) => {
                                const isSelected = selected.includes(element['id'].toString()) ? 'selected' : '';

                                if (val != '11') {
                                    html += `<option value="${element['id']}" ${isSelected}>${element['name']}</option>`
                                } else {
                                    html += `<option value="${element['id']}" ${isSelected} >${element['name']}</option>`
                                }
                            });
                            $(select_class).html(html);
                            flag_update = false;
                        } else {
                            toaster(resp.message, "error");
                        }

                    },
                    error: function () { },
                    complete: function () {

                    },
                });
            } else {
            }
        });
        $(".frm-create").on("submit", function (e) {
            for (var instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
            let isValid = true;
            let emptyRegex = /^[\s]*$/;
            $(".error").html("");
            $(".error").html("");
            $("#add_new_btn_class .form-row").each(function () {
                let $row = $(this);
                let $inputs = $row.find('input');
                let hasValue = false;

                // Check if at least one input in the row has a value
                $inputs.each(function () {
                    if (!emptyRegex.test($(this).val())) {
                        hasValue = true;
                        return false; // Break the loop if a value is found
                    }
                });

                if (!hasValue) {
                    isValid = false;
                    $row.find('.error').first().text("Atleast one field is required.");
                }
            });

            if (!isValid) {
                e.preventDefault();
                return;
            }

            var btn = $(this).find('[type="submit"]');

            $.ajax({
                url: $(this).attr("action"),
                type: "POST",
                data: new FormData(this),
                dataType: "json",
                contentType: false,
                processData: false,
                cache: false,
                beforeSend: function () {
                    btn.prop("disabled", true).text("Loading...");
                },
                success: function (data) {
                    $(".error").html("");
                    if (data.status) {
                        toaster(data.message, "success");
                        setTimeout(() => {
                            location.reload();
                        }, 2000)
                    } else if (data.status == "access_denied") {
                        window.location.href = base_url + "dashboard";
                    } else {
                        toaster(data.message, "error");
                    }
                },
                complete: function () {
                    btn.prop("disabled", false).text("Submit");
                },
                error: function () {
                    btn.prop("disabled", false).text("Submit");
                },
            });

            e.preventDefault();
        });

        initScheduleType();
        function initScheduleType() {
            if ($("#for_later").prop('checked')) {
                $(".schedule_at_div").show();
            } else if ($("#for_now").prop('checked')) {
                $(".schedule_at_div").hide();
            }
        }
        $("input[name='schedule_type']").on("change", function () {
            initScheduleType()
        });

        initType()
        if ($("#for_student").prop('checked')) {
            $(".student-panel").show();
            $(".teacher-panel").hide();
        } else if ($("#for_teacher").prop('checked')) {
            $(".teacher-panel").show();
            $(".student-panel").hide();
        }
        function initType() {
            if ($("#for_student").prop('checked')) {
                $(".student-panel").show();
                $(".teacher-panel").hide();

            } else if ($("#for_teacher").prop('checked')) {
                $(".teacher-panel").show();
                $(".student-panel").hide();
            }
        }

        $("input[name='type']").on("change", function () {
            initType()
            initializeSelect2();
        });
        $(".select2-initialize").on("change", function (e) {
            var selectedValues = $(this).val();
            if ($(this).attr('id') == 'student_type') {
                studentType(selectedValues)
            }

            console.log("Dropdown ID: ", $(this).attr('id'));
            var totalOptions = $(this).find('option').length;
            if (selectedValues.includes("ALL") || selectedValues.length === totalOptions - 1) {
                // $(this).val(["ALL"]);
            } else {
                // $(this).find('option[value="ALL"]').prop('selected', false);  // Unselect "ALL"
            }

            if ($(this).attr('id') == 'template_id') {
                var value = $('#template_id option:selected').attr('data-value') || '';
                if (value) {
                    CKEDITOR.instances['editor'].setData(value);
                }
            }
        });
        initializeSelect2();
        function toggleCkeditorState(disable) {
            CKEDITOR.replace('editor');
        }
        setTimeout(() => {
            toggleCkeditorState(true)
            if ($('#student_type')) {

                var selectedValue = $('#student_type').val() ?? null;

                if (selectedValue) {
                    $('#student_type').val(selectedValue).trigger('change');
                }
            }
        }, 100)

        function studentType(id) {

        }

    });
    $(document).on("click", 'a[data-toggle="tab"]', function () {
        initializeSelect2()
    });

    function initializeSelect2() {
        setTimeout(function () {
            $(".select2-initialize").each(function () {
                if ($(this).data('select2')) {
                    $(this).select2("destroy");
                }
                $(this).select2({
                    placeholder: "Select an option",
                    width: "100%",
                });
            });
        }, 100);
    }

})(jQuery);
