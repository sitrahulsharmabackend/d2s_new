(function ($) {
    "use strict";
    var $data_selected = [];


    $(document).ready(function () {
        $data_selected = [];

        initializeSelect2()


        $("#exampleModal").on("show.bs.modal", function (event) {
            var button = $(event.relatedTarget);
            var name = button.data("value");
            var action = button.data("url-action");
            var modal = $(this);
            modal.find("form").attr("action", action);
            modal.find("#modal-name").val(name);
        });

        let class_select2 = ".change-ajax";
        $(class_select2).on("select2:cleared", function (e) {
            const target_class = $(this).attr("data-target-class");
            clearSelected(target_class);
        });

        $(class_select2).on("select2:unselect", function (e) {
            const target_class = $(this).attr("data-target-class");
            clearSelected(target_class);
        });
        function clearSelected(target_class) {
            var ele = $(`.${target_class}`);
            if (ele) {
                ele.empty();
            }
        }

        $(".select-subjects").on("select2:select select2:unselect select2:cleared change", function (e) {
            var selectedValues = $(this).val() || [];
            var selectedTexts = selectedValues.map(value =>
                $(this).find("option[value='" + value + "']").text()
            );
            var html = selectedTexts.map((subject, index) => `<li>${index + 1}. ${subject}</li>`).join(" ");
            $(".assign-list").html(html);
        });




        $(class_select2).on("select2:select", function (e) {
            const target_class = $(this).attr("data-target-class");
            const url = $(this).attr("data-ajax-url-select");
            const val = $(this).val();
            clearSelected(target_class);
            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: { id: val },
                    beforeSend: function () {
                        $(`.${target_class}`)
                            .parent()
                            .addClass("select2loading");
                    },
                    success: function (data) {
                        var ele = $(`.${target_class}`);
                        if (data.status) {
                            ele.html(data.data).trigger("change");

                        }
                    },
                    error: function () {},
                    complete: function () {
                        $(`.${target_class}`)
                            .parent()
                            .removeClass("select2loading");
                    },
                });
            } else {
                clearSelected(target_class);
            }
        });



        $("form.frm-submit-subject").each(function (i, el) {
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
                            $error.text("This field is required.");
                        } else {
                            $input.removeClass("is-invalid");
                            $error.text("");
                        }
                    });

                if (!isValid) {
                    e.preventDefault();
                    return;
                }

                var btn = $this.find('[type="submit"]');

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
                            setTimeout(()=>{
                                location.reload();
                            },2000)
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


        $('.submit-assign-class').on('click',function(e){
            let formData = new FormData();
            let btn = $(this);
            e.preventDefault();
            let row = $(this).closest("tr");

            row.find("select").each(function () {
                let name = $(this).attr("name");
                let value = $(this).val();
                formData.append(name, value);
            });

//
            $.ajax({
                url:$(this).attr("data-action"),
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
                        toaster(data.message, "success");
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else if (data.status == "access_denied") {
                        window.location.href = base_url + "dashboard";
                    } else {
                        toaster(data.message, "error");
                    }
                },
                complete: function () {
                    btn.prop("disabled", false).text("Save");
                },
                error: function () {
                    btn.prop("disabled", false).text("Save");
                },
            });
        })
    });

    $(document).on("click", 'a[data-toggle="tab"]', function () {
        initializeSelect2()
    });

    function initializeSelect2() {
        setTimeout(function() {
            $(".select2-initialize").each(function() {
                if ($(this).data('select2')) {
                    $(this).select2("destroy");
                }
                $(this).select2({
                    placeholder: "Select an option",
                    allowClear: true,
                    width: "100%",
                });
            });
        }, 100);
    }
})(jQuery);
