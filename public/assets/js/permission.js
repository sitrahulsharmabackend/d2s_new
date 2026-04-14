(function ($) {
    "use strict";
    var $data_selected = [];


    $(document).ready(function () {
        $("#permissionModal").on("show.bs.modal", function (event) {
            var button = $(event.relatedTarget);
            var name = button.data("value");
            var action = button.data("url-action");
            var modal = $(this);
            modal.find("form").attr("action", action);
            modal.find("#modal-name").val(name);
        });



        $("form.frm-submit-permission").each(function (i, el) {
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

})(jQuery);
