(function ($) {
    "use strict";

    let table;




    // Function to load attendance based on selected month/year
    function loadAttendance_U(month, year) {
        // Destroy existing DataTable if exists
        if (table) {
            table.destroy();
            $('#attendanceTable thead tr').empty();
            $('#attendanceTable tbody').empty();
        }

        // Calculate number of days in the selected month/year
        let daysInMonth = new Date(year, month, 0).getDate();

        // Generate table headers for all 31 days
        let headers = '<th>Student</th>';
        for (let d = 1; d <= 31; d++) {
            headers += `<th>${d}</th>`;
        }
        $('#attendanceTable thead tr').html(headers);

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Generate DataTable columns
        let columns = [{ data: 'name', name: 'name' }];
        for (let i = 1; i <= 31; i++) {
            columns.push({
                data: `day_${i}`,
                name: `day_${i}`,
                orderable: false,
                searchable: false,
                defaultContent: '' // avoid unknown parameter errors
            });
        }

        var class_id = $('#classFilter').val(); // class_id filter
        var section_id = $('#classFilter option:selected').data('section-id');
        // Initialize DataTable
        let url = $('#attendanceTable').data('url');
        // url += `&month=${month}&year=${year}&class_id=${class_id}&section_id=${section_id}`;
        console.log(class_id)
        table = $('#attendanceTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: url,
                type: "GET",
                data: function (d) {
                    d.month = month;
                    d.year = year;
                    d.class_id = $('#classFilter').val();
                    d.section_id = $("#classFilter option:selected").data('section-id');
                }
            },
            columns: columns,
            scrollX: true,
            paging: true,
            searching: true,
            info: true,
            drawCallback: function (settings) {
                // Show all columns first
                table.columns().visible(true);

                // Hide extra day columns beyond the selected month
                for (let i = daysInMonth + 1; i <= 31; i++) {
                    table.column(i).visible(false); // column index starts from 0
                }
            }
        });
    }


    $(document).ready(function () {

        function loadAttendances(month, year) {

            let url = $("#attendanceTable").data("ajax-url-data");

            // Destroy previous table if exists
            if ($.fn.DataTable.isDataTable('#attendanceTable')) {
                $('#attendanceTable').DataTable().destroy();
                $('#attendanceTable thead tr').empty();
            }

            // Build header dynamically (will adjust after AJAX response)
            let header = `<th>Student</th>`;
            for (let d = 1; d <= 31; d++) {   // Max 31, will hide extra later
                header += `<th>${d}</th>`;
            }
            $('#attendanceTable thead tr').html(header);
            console.log(header)
            // Initialize DataTable
            console.log($('meta[name="csrf-token"]').attr('content'))
            let table = $('#attendanceTable').DataTable({
                "searching": true,
                "responsive": true,
                "processing": true,

                // DataTables server-side processing mode
                "serverSide": true,
                "ajax": {
                    "url": url,
                    "type": "POST",
                    "method": "POST",
                    "data": function (d) {
                        // Add custom parameters
                        let extraData = {
                            month: month,
                            year: year,
                            class_id: $('#classFilter').val(),
                            section_id: $("#classFilter option:selected").data('section-id')
                        };
                        console.log("POST data sent to server:", $.extend({}, d, extraData));
                        return $.extend({}, d, extraData);
                    },

                    "headers": { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    "success": function (res) { console.log('AJAX works', res); }
                },
                columns: [
                    { data: 'name', name: 'name' },
                    ...Array.from({ length: 31 }, (_, i) => ({ data: `day_${i + 1}`, name: `day_${i + 1}`, orderable: false, searchable: false }))
                ],
                scrollX: true,
                drawCallback: function (settings) {
                    let daysInMonth = settings.json.daysInMonth;
                    for (let i = daysInMonth + 1; i <= 31; i++) {
                        table.column(i).visible(false);
                    }
                }
            });
        }

        function loadAttendance(month, year) {
            // Destroy existing DataTable if exists
            if (table) {
                table.destroy();
                $('#attendanceTable thead tr').empty();
                $('#attendanceTable tbody').empty();
            }

            // Calculate number of days in the selected month/year
            let daysInMonth = new Date(year, month, 0).getDate();

            // Generate table headers for all 31 days
            let headers = '<th>Student</th>';
            for (let d = 1; d <= 31; d++) {
                headers += `<th>${d}</th>`;
            }
            $('#attendanceTable thead tr').html(headers);

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Generate DataTable columns
            let columns = [{ data: 'name', name: 'name' }];
            for (let i = 1; i <= 31; i++) {
                columns.push({
                    data: `day_${i}`,
                    name: `day_${i}`,
                    orderable: false,
                    searchable: false,
                    defaultContent: '' // avoid unknown parameter errors
                });
            }

            var class_id = $('#classFilter').val(); // class_id filter
            var section_id = $('#classFilter option:selected').data('section-id');
            // Initialize DataTable
            let url = $('#attendanceTable').data('ajax-url-data');
            // url += `&month=${month}&year=${year}&class_id=${class_id}&section_id=${section_id}`;
            console.log(class_id)
            table = $('#attendanceTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: url,
                    type: "POST",
                    data: function (d) {
                        d.month = month;
                        d.year = year;
                        d.class_id = $('#classFilter').val();
                        d.section_id = $("#classFilter option:selected").data('section-id');
                    }
                },
                columns: columns,
                scrollX: true,
                paging: true,
                searching: true,
                info: true,
                drawCallback: function (settings) {
                    // Show all columns first
                    table.columns().visible(true);

                    // Hide extra day columns beyond the selected month
                    for (let i = daysInMonth + 1; i <= 31; i++) {
                        table.column(i).visible(false); // column index starts from 0
                    }
                }
            });
        }

        const initialMonth = $('#monthSelect').val();
        const initialYear = $('#yearSelect').val();
        if (initialMonth) {
            loadAttendance(initialMonth, initialYear);
        }

        $('#monthSelect, #yearSelect, #classFilter').on('change', function () {
            const month = $('#monthSelect').val();
            const year = $('#yearSelect').val();
            loadAttendance(month, year);
        });


        var no_data = ` <tr><td class=" text-center" colspan="4">  No data available</td></tr>`;
        $("#select_class, .attendance_date, #viewToggle").on('change', function () {
            $('.absent_table, .show_roll, .hide_roll, #card_div, .btnshow').addClass('d-none');


            $('#studentsBody').html(no_data)
            $('#studentsBody2').html(no_data)
            $('.roll-wrapper').html(no_data);

        });
        var by_roll = true;
        $(document).on('click', '#attendance_filters', function () {
            $('.btnshow').addClass('d-none')
            $('.absent_table').addClass('d-none');
            $('.absent_table, .show_roll, .hide_roll, #card_div').addClass('d-none');

            by_roll = $('#viewToggle').val() == 1;

            $('#studentsBody').html(no_data)
            $('#studentsBody2').html(no_data)
            $('.roll-wrapper').html(no_data);

            $('.absent_table').addClass('d-none');

            // $('').html(no_data)

            var class_id = $("#select_class").val() ?? null; // class value
            var section_id = $("#select_class option:selected").data('section-id') ?? '';
            var date = $(".attendance_date").val() ?? '';
            console.log(date)
            if (!date) {
                toaster("Date is required.", "error");
                return;
            }

            const today = new Date();
            const selectedDate = new Date(date);

            const todayOnly = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            const selectedOnly = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate());

            if (selectedOnly > todayOnly) {
                toaster("Date cannot be greater than today.", "error");
                return;
            }


            if (!class_id) {
                toaster("Class is required.", "error");
                return;
            }

            // $("#attendance_date").val(''); // clear field

            var formData = {
                section_id: section_id,
                class_id: class_id,
                date
            }
            let btn = $(this);

            $.ajax({
                url: $(this).attr("data-url"),
                type: "POST",
                data: formData,
                beforeSend: function () {
                    btn.prop("disabled", true).text("Loading...");
                },
                success: function (data) {
                    $(".error").html("");
                    $('#card_div').removeClass('d-none')
                    var stu_flag = false;
                    if (data.status) {
                        var students = data?.data?.Students ?? [];
                        var rows = '';
                        var rows1 = '';
                        var lebals = '';
                        students?.forEach((s, i) => {
                            let attendance = s?.attendance?.[0] ?? { status: 'Present', remark: '' };
                            stu_flag = true;
                            let p = attendance.status === 'Present' ? 'checked' : '';
                            let a = attendance.status === 'Absent' ? 'checked' : '';
                            let d_none = attendance.status === 'Absent' ? '' : 'd-none';

                            let remark = attendance.remark || '';

                            lebals += `<label class="roll-box">
                    <input type="checkbox" name="status_roll_no[${s.id}]" value="Absent" ${a}>
                    <span>${s.roll_no}</span>
                </label>`

                            rows1 += `
                <tr id="remove_student_${s.id}" class="all_done ${d_none}">
                    <td>${i + 1}</td>
                    <td>${s.roll_no}</td>
                    <td>${s.name}</td>
                    <td>${s.father_name}</td>
                </tr>`;

                            rows += `
                <tr>
                    <td>${s.name}</td>
                    <td><input type="radio" name="status[${s.id}]" value="Present" ${p}></td>
                    <td><input type="radio" name="status[${s.id}]" value="Absent" ${a}></td>
                    <td><input type="text" style="height:50px" name="remark[${s.id}]" class="form-control form-control-sm" value="${remark}"></td>
                </tr>`;
                        });
                        $('#studentsBody').html(rows);
                        $('#studentsBody2').html(rows1);
                        $('.roll-wrapper').html(lebals);
                        if (students.length > 0) {
                            $('.btnshow').removeClass('d-none')
                        } else {
                            $('#studentsBody').html(no_data);
                            $('#studentsBody2').html(no_data);
                            $('.roll-wrapper').html(no_data);

                        }
                        $('.absent_table').addClass('d-none');

                        if (by_roll) {
                            $('.show_roll').removeClass('d-none');
                            $('.hide_roll').addClass('d-none');


                        } else {
                            $('.hide_roll').removeClass('d-none');
                            $('.show_roll').addClass('d-none');

                        }
                        // $('#attendanceTableContainer').fadeIn();
                    } else {
                        if (data?.message) toaster(data.message, "error");

                    }
                    function updateAbsentIndexes() {
                        let index = 1;

                        let is_true = false;
                        document.querySelectorAll('#studentsBody2 tr').forEach(tr => {
                            if (!tr.classList.contains('d-none')) {
                                tr.children[0].textContent = index; // first <td>
                                is_true = true;

                                index++;
                            }
                            if (is_true && stu_flag) {
                                console.log('dd')
                                $('.absent_table').removeClass('d-none');
                            } else {
                                $('.absent_table').addClass('d-none');
                            }
                        });
                    }

                    document.querySelectorAll('.roll-box input[type="checkbox"]').forEach(function (checkbox) {

                        // On page load: set active class and toggle row visibility
                        const rollBox = checkbox.closest('.roll-box');
                        const studentId = checkbox.name.match(/\[(\d+)\]/)?.[1]; // extract student ID from name

                        if (checkbox.checked) {
                            rollBox.classList.add('active');
                            if (studentId) {
                                document.getElementById('remove_student_' + studentId)?.classList.remove('d-none');
                            }
                        } else {
                            if (studentId) {
                                document.getElementById('remove_student_' + studentId)?.classList.add('d-none');
                            }
                        }

                        // On checkbox change: toggle active class and row visibility
                        checkbox.addEventListener('change', function () {
                            this.closest('.roll-box').classList.toggle('active', this.checked);

                            if (studentId) {
                                const tr = document.getElementById('remove_student_' + studentId);
                                if (this.checked) {
                                    tr?.classList.remove('d-none');
                                } else {
                                    tr?.classList.add('d-none');
                                }
                            }

                            updateAbsentIndexes();
                        });

                    });

                    document.getElementById('resetBtn').addEventListener('click', function () {
                        // Uncheck all roll-box checkboxes and remove active class
                        document.querySelectorAll('.roll-box input[type="checkbox"]').forEach(function (cb) {
                            cb.checked = false;
                            cb.closest('.roll-box').classList.remove('active');
                        });

                        $('.all_done, .absent_table').addClass('d-none')
                        // Reset all radio buttons to unchecked
                        document.querySelectorAll('#attendanceTable tbody tr').forEach(function (tr) {
                            const radios = tr.querySelectorAll('input[type="radio"]');
                            radios.forEach(r => {
                                r.checked = r.value === 'Present';
                            });
                        });
                    });
                    $('.absent_table').addClass('d-none');

                    if (by_roll) {

                        updateAbsentIndexes();
                    }
                },
                complete: function () {
                    btn.prop("disabled", false).text("Search");

                },
                error: function () {
                    btn.prop("disabled", false).text("Search");
                },
            });
        });
        $('.submit-ajax').on('click', function (e) {
            let formData = new FormData();
            let btn = $(this);
            var valid = true;
            e.preventDefault();
            formData.append('date', $(".attendance_date").val());
            // Iterate over each row of students
            $('#studentsBody tr').each(function () {
                $(this).find("select, input, textarea").each(function () {
                    let name = $(this).attr("name");
                    let value = null;
                    let isRequired = $(this).prop("required");

                    if ($(this).is(":radio")) {
                        if ($(this).prop("checked")) {
                            value = $(this).val(); // Selected radio value
                        }
                    } else {
                        value = $(this).val();
                    }

                    // Check required
                    if (!value && isRequired) {
                        valid = false;
                        toaster(`${name.match(/^remark\[\d+\]$/) ? 'Remarks' : name} is required.`, 'error');
                        return false; // Stop iteration on error
                    }

                    // Append only if value exists (radios will be null if not checked)
                    if (value !== null) {
                        formData.append(name, value);
                    }
                });

                if (!valid) return false; // Stop if any validation fails
            });

            $('.roll-wrapper .roll-box').each(function () {
                $(this).find("select, input, textarea").each(function () {
                    let name = $(this).attr("name");
                    let value = null;
                    let isRequired = $(this).prop("required");

                    if ($(this).is(":checkbox")) {
                        if ($(this).prop("checked")) {
                            value = $(this).val(); // Selected radio value
                        }
                    } else {
                        value = $(this).val();
                    }

                    if (value !== null) {
                        formData.append(name, value);
                    }
                });

                if (!valid) return false; // Stop if any validation fails
            });



            var section_id = $("#select_class option:selected").data('section-id') ?? '';
            var class_id = $("#select_class option:selected").val() ?? '';
            formData.append('section_id', section_id)
            formData.append('class', class_id)
            formData.append('by_roll', by_roll)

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
                        toaster(data.message, "success");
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
})(jQuery);
