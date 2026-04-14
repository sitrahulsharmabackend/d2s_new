(function ($) {
    "use strict";
    var $data_selected = [];


    function createFormGroup(data) {
        var optionsData = [
            { value: "ORDINAL", label: "1st, 2nd, 3rd, 4th..." },
            { value: "ROMAN_NUMBER", label: "I, II, III, IV..." },
            { value: "CARDINAL", label: "First, Second..." }
        ];
        var formGroupHTML = '';
        var classAssignSchool = data.classAssignSchool || []
        var classes = data.class || [];

        formGroupHTML += `
    <div class="form-group form-group-custom">
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-2">
                <label>${index + 1}.</label>
            </div>

            <div class="col-md-3">
                <select class="form-control" name="pattern[]">
                <option value="">Select Class Pattern</option>`;
        optionsData.map((item_1, index) => {
            formGroupHTML += `<option value="${item_1.value}" ${selected == item_1.value ? 'selected' : ""}>${item_1.label}</option>`;
        });
        formGroupHTML += `</select>
            </div>
            <div class="col-md-8">
                <div class="checkbox">
                    <label><input type="checkbox" class="checked_assign" name="assign[]" value="${item.id || ''}" ${checked}> ${item.name || item.cardinal_name || item.roman_name || item.ordinal_name || ''}</label>
                </div>
            </div>
        </div>
    </div>
`;
        if (classes.length > 0) {

            classes?.map((item, index) => {
                var selected_data = classAssignSchool?.find((row, index) => {
                    return row.class_id == item.id;
                }) ?? null;
                var checked = selected_data ? 'checked' : '';
                var selected = selected_data ? selected_data?.pattern : '';
                var className = item.name ?? item.cardinal_name ?? item.roman_name ?? item.ordinal_name ?? '';


            })
            // Append the created HTML to the container

        }
        document.getElementById("formContainer").innerHTML = formGroupHTML;
    }

    $(document).ready(function () {
        $data_selected = [];



        $("#classModal").on("show.bs.modal", function (event) {
            var button = $(event.relatedTarget);
            var action = button.data("url-action");
            var modal = $(this);
            modal.find("form").attr("action", action);
            modal.find("#modal-name").val(button.data("name-value") ?? '');
            modal.find("#modal-roman_name").val(button.data("roman_name-value") ?? '');
            modal.find("#modal-cardinal_name").val(button.data("cardinal_name-value") ?? '');
            modal.find("#modal-ordinal_name").val(button.data("ordinal_name-value") ?? '');
        });

        let class_select2 = ".change-ajax";


        $(class_select2).on("change", function (e) {
            const target_class = 'class_assign';

            const url = $(this).attr("data-ajax-url-select");
            const val = $('[name="school"]').val();
            const pattern = $('[name="pattern"]').val();
            if (url && val && pattern) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: { id: val, pattern },
                    beforeSend: function () {
                        $(`.${target_class}`)
                            .parent()
                            .addClass("select2loading");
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
                                $(`.${target_class}`).html(formGroupHTML);
                            }
                        }
                    },
                    error: function () { },
                    complete: function () {
                        $(`.${target_class}`)
                            .parent()
                            .removeClass("select2loading");
                    },
                });
            } else {
                var ele = $(`.${target_class}`);
                if (ele) {
                    ele.empty();
                }
            }
        });


        $(".frm-class-assign").on("submit", function (e) {
            let isValid = true;
            let emptyRegex = /^[\s]*$/;
            $(".error").html("");
            $(".error").html("");
            if (!isValid) {
                e.preventDefault();
                return;
            }
            var btn = $(this).find('[type="submit"]');
            // var assign = ($('.checked_assign:selected').length === 0);
            // if (assign) {
            //     toaster('Please assign class', "error");
            //     e.preventDefault();
            //     return;
            // }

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


        $(".submit-form-edit").on("submit", function (e) {
            let isValid = false;
            let emptyRegex = /^[\s]*$/;
            let name = '';
            let $fields = $(this).find('input[name="name"], input[name="ordinal_name"], input[name="roman_name"], input[name="cardinal_name"]');
            $fields.each(function () {
                if (!emptyRegex.test($(this).val())) {
                    isValid = true;
                    return false;
                }
                if (!emptyRegex.test(name)) {
                    name = $(this).val();
                }

            });

            if (!isValid) {
                e.preventDefault();
                toaster('At least one field (Name, Ordinal name, Roman name, or Cardinal name) must have a value.', 'error');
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
                        $('#classModal').modal('hide');
                        window.classDatatable();
                        // setTimeout(()=>{
                        //     location.reload();
                        // },5000)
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


    $(document).ready(function () {
        // Add new row
        $("#add_new_btn_class").on('click', '.add', function () {
            var length = $('#add_new_btn_class tr').length ?? 0;
            if (length > 9) {
                toaster('You can add only 10 rows', "error");
                return;
            }
            var newRow = $('#add_new_btn_class tr').first().clone();
            newRow.find('input').val('');
            newRow.find('.error').html('');
            $('#add_new_btn_class tr').each(function () {
                $(this).find('.add-edit-btn')?.html(
                    '<a href="javascript:void(0);" class="btn btn-danger btn-sm remove">-</a>'
                );
            });
            newRow.find('.add-edit-btn')?.html(
                '<a href="javascript:void(0);" style="margin-right:10px;" class="btn btn-danger btn-sm remove">-</a>' +
                '<a href="javascript:void(0);"  class="btn btn-primary btn-sm add">+</a>'
            );
            $('#add_new_btn_class').append(newRow);
        });

        // Remove row
        $("#add_new_btn_class").on('click', '.remove', function () {
            var length = $('#add_new_btn_class tr').length ?? 0;
            if (length > 1) {
                $(this).closest('tr').remove();
                length = length - 1;

                var lastRow = $('#add_new_btn_class tr').last();
                if (length > 1) {

                    lastRow.find('.add-edit-btn').html(
                        '<a href="javascript:void(0);" style="margin-right:10px;" class="btn btn-danger btn-sm remove">-</a>' +
                        '<a href="javascript:void(0);" class="btn btn-primary btn-sm add">+</a>'
                    );
                } else {

                    lastRow.find('.add-edit-btn').html(
                        '<a href="javascript:void(0);" class="btn btn-primary btn-sm add">+</a>'
                    );
                }
            }
        });


        // Form submission validation
        $(".frm-class-create").on("submit", function (e) {
            let isValid = true;
            let emptyRegex = /^[\s]*$/;
            $(".error").html("");
            $(".error").html("");
            $("#add_new_btn_class tr").each(function () {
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







    });


})(jQuery);
