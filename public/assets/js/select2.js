(function ($) {
    "use strict";
    var $data_selected = [];


    $(document).ready(function () {
        $data_selected = [];

        $(".select2-initialize").select2({
            placeholder: "Select an option",
            allowClear: true,
            //   width: '200px'
        });

        $("#exampleModal").on("show.bs.modal", function (event) {
            var button = $(event.relatedTarget);
            var name = button.data("value");
            var action = button.data("url-action");
            var modal = $(this);
            modal.find("form").attr("action", action);
            modal.find("#modal-name").val(name);
        });

        let class_select2 = ".change-ajax";
        $(class_select2).select2();
        $(class_select2).on("select2:cleared", function (e) {
            const target_class = $(this).attr("data-target-class");
            clearSelected(target_class);
        });

        $(class_select2).on("select2:unselect", function (e) {
            console.log("mvbn");
            const target_class = $(this).attr("data-target-class");
            clearSelected(target_class);
        });
        function clearSelected(target_class) {
            var ele = $(`.${target_class}`);
            if (ele) {
                ele.empty();
                if (!ele.hasClass("replace-html")) {
                    ele.val(null).trigger("change");
                }
            }
        }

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
                            ele.html(data.data);
                            if (!ele.hasClass("replace-html")) {
                                $(".select2-initialize").select2({
                                    placeholder: "Select an option",
                                    allowClear: true,
                                });
                                ele.val(null).trigger("change");
                            }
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

        var class_select = ".change-ajax-section";
        $(class_select).on("select2:select", function (e) {
            $data_selected = [];
            const target_class = $(this).attr("data-target-class");
            var ele = $(`.${target_class}`);
            ele.html("").trigger("change");
            const url = $(this).attr("data-ajax-url-select");
            const val = $(this).val();
            var obj = {};

            obj.id = val;
            var other = $(this).attr("data-get-val");
            if (other) {
                obj.school_id = $(`.${other}`).val();
            }
            var remove_html = $(this).attr("data-remove-html");
            var remove_val = $(this).attr("data-remove-val");

            if (remove_html) {
                $(`.${remove_html}`).html("");
            }
            if (remove_val) {
                $(`.${remove_val}`)
                    .find(`option[value="${remove_val || ""}"]`)
                    .attr("selected", "selected");
                $(`.${remove_val}`).val("");
            }
            clearSelected(target_class);
            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () {
                        $(`.${target_class}`)
                            .parent()
                            .addClass("select2loading");
                    },
                    success: function (data) {
                        if (data.status == true) {
                            ele.html(data.data);
                            ele.val(null).trigger("change");
                        } else if (data.status == "html-generate") {
                            $(".sections_container").empty();
                            $data_selected = data.data || [];
                            generateSections(data.data.length);
                        }
                    },
                    error: function () {
                        console.log("hhh");
                    },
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
        function generateSections(count) {
            const data = $data_selected ?? [];
            $("#total_section")
                .find(`option[value="${data.length || 0}"]`)
                .attr("selected", "selected");

            let container = $(".sections_container");
            let existingSections = container.find(".form-group").length;

            let maxSections = 5;
            count = Math.min(count, maxSections);

            if (count === 0) {
                container.empty();
            } else if (count > existingSections) {
                for (let i = existingSections; i < count; i++) {
                    var val = "";
                    if (data.length > 0) {
                        val = data[i]?.name ?? "";
                    }
                    let sectionLabel = String.fromCharCode(65 + i); // A, B, C...
                    container.append(`
                        <div class="form-group">
                            <label class="col-md-3 control-label">${sectionLabel}</label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="sections[]" value="${val}" required="">
                                <span class="error"></span>
                            </div>
                        </div>
                    `);
                }
            } else if (count < existingSections) {
                container.find(".form-group").slice(count).remove();
            }
        }

        $("#total_section").on("change", function () {
            let count = parseInt($(this).val()) || 0;
            $("#total_section").val(count > 5 ? 5 : count || 0);
            generateSections(count);
        });

        $("form.frm-submit-data-msg-select").each(function (i, el) {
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
    });

    $(document).on("click", 'a[data-toggle="tab"]', function () {
        setTimeout(function () {
            $(".select2-initialize").each(function () {
                $(this).select2("destroy").select2({
                    placeholder: "Select an option",
                    allowClear: true,
                    width: "100%",
                });
            });
        }, 100);
    });
})(jQuery);
