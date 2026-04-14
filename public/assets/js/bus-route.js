(function ($) {
    "use strict";

    $(document).ready(function () {
        // Add new row
        $("#add_new_btn_bus_route").on('click', '.add', function () {
            var length = $('#add_new_btn_bus_route tr').length ?? 0;
            // console.log({length})
            if (length > 9) {
                toaster('You can add only 10 rows', "error");
                return;
            }
            var newRow = $('#add_new_btn_bus_route tr').first().clone();
            newRow.find('input').val('');
            newRow.find('.error').html('');
            $('#add_new_btn_bus_route tr').each(function () {
                $(this).find('td').last().html(
                    '<a href="javascript:void(0);" class="btn btn-danger btn-sm remove">-</a>'
                );
            });
             newRow.find('td').last().html(
                '<a href="javascript:void(0);" style="margin-right:10px;" class="btn btn-danger btn-sm remove">-</a>' +
                '<a href="javascript:void(0);"  class="btn btn-success btn-sm add">+</a>'
            );
            $('#add_new_btn_bus_route').append(newRow);
        });

        // Remove row
        $("#add_new_btn_bus_route").on('click', '.remove', function () {
            var length = $('#add_new_btn_bus_route tr').length ?? 0;
            if (length > 1) {
                $(this).closest('tr').remove();
                length = length - 1;

                var lastRow = $('#add_new_btn_bus_route tr').last();
                if (length > 1) {

                    lastRow.find('td').last().html(
                        '<a href="javascript:void(0);" style="margin-right:10px;" class="btn btn-danger btn-sm remove">-</a>' +
                        '<a href="javascript:void(0);" class="btn btn-success btn-sm add">+</a>'
                    );
                } else {

                    lastRow.find('td').last().html(
                        '<a href="javascript:void(0);" class="btn btn-success btn-sm add">+</a>'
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
                type: $(this).attr("method") || "POST",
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
