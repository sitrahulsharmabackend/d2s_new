(function ($) {
    "use strict";

    $(document).ready(function () {
        initializeSelect2()
        const select_class = '#student_assign';

        function fetchStudents() {
            const busValue = $('#bus_assign').val();
            const classValue = $('#class_assign').val();
            let html = '';

            $(select_class).html(html); // Clear previous options

            if (busValue && classValue) {
                $.ajax({
                    url: $('#class_assign').attr('data-ajax'),
                    method: 'POST',
                    data: {
                        bus_id: busValue,
                        class_id: classValue
                    },
                    success: function (resp) {
                        if (resp.status) {
                            const data = resp.data || {};
                            const classData = data?.Students ?? [];
                            const bus_id = data?.bus_id ?? null;

                            classData.forEach((element) => {
                                const selected = bus_id && bus_id == element['bus_id'] ? 'selected' : '';
                                html += `<option value="${element['id']}" ${selected}>${element['name']} (${element['father_name']})</option>`;
                            });

                            $(select_class).html(html);
                        } else {
                            toaster(resp.message || "Something went wrong", "error");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX error:', error);
                    }
                });
            }
        }

        // Trigger on change of bus or class
        $('#bus_assign, #class_assign').on('change', fetchStudents);

        // Trigger on page load if both values are already selected
        if ($('#bus_assign').val() && $('#class_assign').val()) {
            fetchStudents();
        }



    });
    $(document).on("click", 'a[data-toggle="tab"]', function () {
        initializeSelect2
    });

    function initializeSelect2() {
        setTimeout(function () {
            $(".select2-initialize").each(function () {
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
