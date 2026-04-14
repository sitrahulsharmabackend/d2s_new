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
                            var section_id = data?.section_id ?? '';
                            $data.forEach((item) => {
                                if (section_id == '') {
                                    section_id = item?.section_id ?? 0;
                                }
                                html += `
                                <div class="col-lg-6 col-12 form-group">
                            <label>${item.subject_name}</label>
                            <textarea class="textarea form-control" name="description[${item.class_id}][${section_id ?? 0}][${item.subject_id}]" cols="10" rows="5" required>${item.description}</textarea>
                            <span class="error"></span>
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

    function initializeSelect2() {
        setTimeout(function () {
            $(".select2").each(function () {
                if ($(this).data('select2')) {
                    $(this).select2("destroy");
                }
                $(this).select2({
                    placeholder: "Select an option",
                    width: "100%",
                    height: "100%"
                });
            });
        }, 100);
    }
})(jQuery);
