(function ($) {
    "use strict";
    $(document).ready(function () {
        initializeSelect2()

        $('.textclear').on('change', (e) => {
            $('.inner_html').html('');
            $('.submit_btn').css('display', 'none');
        });

        $('.submit-ajax').on('click', function (e) {
            var html = '';
            let formData = new FormData();
            let btn = $(this);
            var valid = true;
            var datVal = $(this).val();
            e.preventDefault();
            let row = $("form");

            if (datVal === '1') {
                $('.inner_html').html(html);
                row = $(this).closest(".row");
            }
            row.find("select,input,textarea").each(function () {
                let name = $(this).attr("name");
                console.log(name)
                let value = $(this).val();
                let isRequired = $(this).prop("required");
                if (!value && isRequired) {
                    valid = false;
                    // $(this)
                    toaster(`${name.match(/^description\[\d+\]\[\d+\]\[\d+\]$/) ? 'Description' : name} is required.`, 'error');
                    e.preventDefault();
                    return false;
                }
                formData.append(name, value);
            });
            // }
            if (!valid) {
                e.preventDefault();
                return false;
            }
            $.ajax({
                url: $(this).attr("data-action"),
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    btn.prop("disabled", true).text("Loading...");
                },
                success: function (data) {
                    $(".error").html("");
                    if (data.status) {
                        if (datVal == '1') {
                            var $data = data.data ?? [];
                            if ($data.length > 0) {
                                $('.submit_btn').css('display', 'block');
                            } else {
                                toaster("Subjects not found!", "error");
                            }
                            $data.forEach((item) => {
                                html += `
                                    <div class="col-md-12">
                                    <div class="form-group form-inline" style="margin-top: 0px;">
                                        <label class="control-label" style="margin-right: 10px;">${item.subject_name}</label>
                                            <textarea class="form-control" width="100%" name="description[${item.class_id}][${item.section_id}][${item.subject_id}]" required></textarea>
                                            <span class="error"></span>
                                            </div>
                                    </div>`;
                            });

                            $('.inner_html').html(html);
                        } else {
                            toaster(data.message, "success");
                            setTimeout(() => {
                                location.reload();
                            }, 2000);

                        }
                    } else if (data.status == "access_denied") {
                        window.location.href = base_url + "dashboard";
                    } else {
                        toaster(data.message, "error");
                    }
                },
                complete: function () {
                    if (datVal === '1') {
                        btn.prop("disabled", false).text("Search");
                    } else {
                        btn.prop("disabled", false).text("Save");
                    }
                },
                error: function () {
                    if (datVal === '1') {
                        btn.prop("disabled", false).text("Search");
                    } else {
                        btn.prop("disabled", false).text("Save");
                    }
                },
            });
        })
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
                    width: "70%",
                });
            });
        }, 100);
    }
})(jQuery);
