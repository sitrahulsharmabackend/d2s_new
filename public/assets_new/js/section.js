(function ($) {
    "use strict";
    var $data_selected = [];


    $(document).ready(function () {

        $data_selected = [];

        // $(".select2-initialize").select2({
        //     placeholder: "Select an option",
        //     allowClear: true,
        // });

        $("#exampleModal").on("show.bs.modal", function (event) {
            var button = $(event.relatedTarget);
            var name = button.data("value");
            var action = button.data("url-action");
            var modal = $(this);
            

            modal.find("form").attr("action", action);
            modal.find("#modal-name").val(name);
        });

        function total(select_val = '') {
            var opt = `<option value="" selected>Select</option>`;
            for (var i = 1; i <= 13; i++) {
                opt += `<option value="${i}" ${select_val == i ? 'selected' : ''}>${i}</option>`
            }
            return opt
        }

        var class_select = ".change-ajax-section";
        $(class_select).on("change", function (e) {
                $(".error").html("");

            $data_selected = [];
            const el = $(this).attr("data-target-val") || '';
            $(".e-section").empty();
            const url = $(this).attr("data-ajax-url-select");
            const val = $(this).val();
            var obj = {};
            obj.id = val;

            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () {

                    },
                    success: function (data) {
                        if (data.status == true) {
                            generateHtml(data.data);
                        }
                    },
                    error: function () {
                    },
                    complete: function () {

                    },
                });
            } else {
            }
        });

        function generateSectionsHtml(count, id, data = []) {
            let htm = ``;
            for (let i = 0; i < count; i++) {
                let val = data[i]?.name ?? "";
                let sectionLabel = String.fromCharCode(65 + i); // A, B, C...
                htm += `
                    <tr>
                        <td  style="width:100px"><label for="section_${sectionLabel}">${sectionLabel}</label></td>
                        <td  style="width:400px;"><input style="height:30px" type="text" class="form-control" id="section_${sectionLabel}" name="sections[${id}][]" value="${val}"></td>
                    </tr>
                `;
            }
            return htm;
        }


        function generateHtml(data) {
            var class_array = data?.Classes ?? [];
            $('.e-section').html('');

            $data_selected = data?.ClassesData ?? []
            if (class_array.length > 0) {
                class_array?.forEach((element, i) => {
                    var html = '';
                    var class_data = $data_selected.filter((item) => item.class_id === element.class_id) ?? [];
                    var name = element?.classes || '';
                    if (name) {
                        name = name.name || name.ordinal_name || name.roman_name || name.cardinal_name || ''
                    }

                    html += `<tr>
                    <td>${i + 1}.</td>
                    <td>
                                           <div class="checkbox">
                                            <label><input type="checkbox" class="checked_assign" name="assign_class[]"
                                                    value="${element?.class_id}" ${(class_data?.length > 0) ? 'checked' : ''}>${name}</label>
                                        </div>
                                        </td>
                                        <td>
                                            <select class="form-control total_section" value="${class_data?.length || 0}" id="total_section_${element?.class_id}" name="total_section[${element?.class_id}]">
                                           ${total(class_data?.length || 0)}
                                        </select>
                                        </td>
                                        <td>
                                           <table class="custom-table">
                                            <tbody class="sections_container_${element?.class_id}">
                                                  ${generateSectionsHtml(class_data?.length || 0, element?.class_id, class_data)}
                                            </tbody>
                                        </table>
                                            </div>
                                        </td>
                                        </tr>

                    `
                    $('.e-section').append(html);
                    const selectElement = document.getElementById('total_section_' + element?.class_id);
                    if (selectElement) {
                        selectElement.addEventListener('change', function (event) {
                            const selectedValue = event.target.value;
                            $(`.sections_container_${element?.class_id}`).html(generateSectionsHtml(selectedValue, element.class_id, class_data));
                        });
                    }
                });

            }


        }


        $("form.frm-submit-data-msg-select-section").each(function (i, el) {
            var $this = $(el);

            $this.on("submit", function (e) {
                let isValid = true;
                let emptyRegex = /^[\s]*$/;
                $(".error").html("");

                $this
                    .find("input[required], select[required]")
                    .each(function () {
                        let $input = $(this);
                        let $error = $input
                            .closest(".form-group")
                            .find(".error");

                        if (emptyRegex.test($input.val())) {
                            isValid = false;
                            $input.addClass("is-invalid");
                            $error.text("This field is required.").addClass(' text-danger');
                        } else {
                            $input.removeClass("is-invalid");
                            $error.text("");
                        }
                    });
                var btn = $('.modal-submit-section');

                if (!isValid) {
                    e.preventDefault();
                        btn.prop("disabled", false);

                    return;
                }

                $.ajax({
                    url: $this.attr("action"),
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
                            // setTimeout(() => {
                            //     location.reload();
                            // }, 2000)
                            btn.closest('.modal').modal('hide');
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
        });


        $('.modal-submit-section').click(function (e) {
            e.preventDefault(); // default action roko (safety)
            debugger;
            const $button = $(this);
            const $form = $('.frm-submit-data-msg-select-section');
            if ($button.prop('disabled')) return;

            // // Button disable karo taki dobara click na ho
            $button.prop('disabled', true);

            // Form submit karo
            $form.submit();
        });
    });
})(jQuery);
