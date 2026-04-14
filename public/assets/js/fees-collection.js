(function ($) {
    "use strict";

    $(document).ready(function () {
        var check = true;
        var list_global = [];

        $('#search').on('keyup', function () {
            let query = $(this).val();
            list_global = [];
            $('.remove_html_student').html('');
            $(`[name="class_id"]`).val(0)
            $(`[name="student_id"]`).val(0)
            var dropdown = $('#userList');

            if (query.length > 0) {
                $.ajax({
                    url: $(this).data('ajax-search-url'),
                    type: "GET",
                    data: { term: query },
                    success: function (data) {
                        dropdown.empty();
                        var list = data?.list ?? [];

                        if (list.length === 0) {
                            dropdown.append('<li class="list-group-item">No results</li>');
                        } else {
                            list_global = list
                            $.each(list, function (index, user) {
                                $('#userList').append(`
        <li class="list-group-item user-item" data-id="${user.id}"  data-class="${user.class_section_id}">
            <div><strong>${user.name}</strong> <span class="text-success">(${user.father_name})(${user.class_name}${user.section ? '-' + user.section : ''})(SR No: ${user.sr_number})</span></div>

        </li>
    `);
                            });

                        }
                    }

                });
            } else {
                dropdown.empty();
            }
        });

        // Optional: Click to set selected name
        $(document).on('click', '#userList li', function () {
            let selectedName = $(this).text();
            let selectedId = $(this).data('id');
            console.log(list_global)
            let user = list_global.find((e) => e.id === selectedId) ?? {};

            let selectedclass = $(this).data('class');
            console.log('jhgfghjk', { selectedId, selectedclass, user })
            $(`[name="class_id"]`).val(selectedclass)
            $(`[name="student_id"]`).val(selectedId)
            getStudentDe(selectedId, selectedclass, user)
            // Set input value
            // $('#search').val(selectedName);

            // Clear dropdown
            $('#userList').empty();

            // Update URL with selected ID
            // const newUrl = new URL(window.location.href);
            // newUrl.searchParams.set('user_id', selectedId);
            // window.history.pushState({}, '', newUrl);
        });


        $(".select2-initialize").select2({
            placeholder: "Select an option",
            allowClear: false,
            //   width: '200px'
        });
        // done

        function generateHtml(flag, amount = 0, fees_type_array = []) {
            check = (fees_type_array?.length ?? 0) > 0;
            var html = '';
            if (flag) {
                html = `
                                    <div class="col-md-6">
                                        <div class="form-group form-inline" style="margin-top: 0px;">
                                            <label class="control-label" style="margin-right: 10px;">Fee Amount (<strong>${amount}</strong>)</label>
                                            <input class="form-control fees_amount" value="${amount}" name="fees_amount" style="width: 70%;" type="text" oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 1000000)">
                                        </div>
                                    </div>
<div class="col-md-6">
                                    <div class="form-group form-inline" style="margin-top: 0px;">
                                        <label class="control-label" style="margin-right: 10px;">Fees type</label>
                                        <select class="form-control" name="fees_type" id="fees_type" style="width: 70%;" autofocus="" aria-invalid="false">
                                        <option value="" selected="">Select</option>
                                        ${fees_type_array.map(fee => `<option value="${fee.id}">${fee.name}</option>`).join('')}
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group form-inline" style="margin-top: 10px;">

                                        <button type="button" class="btn btn-success btn-block btn-save" name="submit">
                                                <i class="fas fa-plus-circle"></i> Save </button>
                                    </div>
                                </div>
                                `;
            }

            $('.remove_html_student').html(html);
        }

        $('.change-ajax-student').on("change", function (e) {
            const target_action = $(this).attr("data-action");
            generateHtml(false)
            const url = $(this).attr("data-ajax-url");
            const val = $(this).val();
            var html = '<option value="" selected>Select</option>';
            var obj = {};
            var select_class = '.select_class';

            obj = { id: val, action: true }
            select_class = '.select_student_amount';
            $(select_class).html(html);
            $('.select_student_amount').html(html);


            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () {
                    },
                    success: function (resp) {
                        if (resp.status) {
                            var $data = resp.data || [];
                            var $classData = $data?.Students ?? [];
                            $classData?.forEach((element) => {
                                html += `<option value="${element['id']}" >${element['name']} (${element['father_name']})</option>`
                            });
                            $(select_class).html(html);
                        } else {
                            toaster(resp.message, "error");
                        }

                    },
                    error: function () { },
                    complete: function () {

                    },
                });
            } else {
            }
        });

        $('.select_student_amount_old').on("change", function (e) {
            generateHtml(false)
            const url = $(this).attr("data-ajax-url");
            const val = $(this).val();
            var obj = {};
            obj = { student_id: val, id: $('.change-ajax-student').val() }
            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () {
                    },
                    success: function (resp) {
                        if (resp.status) {
                            var $amount = resp?.data ?? 0;
                            var $fees_type_array = resp?.fees_type_array ?? [];
                            generateHtml(true, $amount, $fees_type_array)
                        } else {
                            toaster(resp.message, "error");
                        }

                    },
                    error: function () { },
                    complete: function () {

                    },
                });
            } else {
            }
        });


        function getStudentDe(student, class_id, user) {
            // generateHtml(false)
            $('.remove_html_student').html('');

            const url = $("#search").attr("data-ajax-url");
            console.log({ student, class_id, url })

            var obj = {};
            obj = { student_id: student, id: class_id }
            if (url && obj) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () {
                    },
                    success: function (resp) {
                        if (resp.status) {
                            var $amount = resp?.data ?? 0;
                            var $fees_type_array = resp?.fees_type_array ?? [];
                            generateHtmlNew($fees_type_array, user)
                            // generateHtml(true, $amount, $fees_type_array)
                        } else {
                            toaster(resp.message, "error");
                        }

                    },
                    error: function () { },
                    complete: function () {

                    },
                });
            } else {
            }
        };


        function generateHtmlNew(dataArray, user) {
            const html_new = `
    <div class="card p-3 mt-3" style="max-width: 300px; border: 2px solid #008000;">
        <div class="bg-success text-white text-center p-2 fw-bold">
            Current Session (${user?.session})
        </div>
        <div class="mt-3">
            <div><span class="text-uppercase fw-bold">${user.name}</span></div>
            <div><strong>Sr No&nbsp;&nbsp;:</strong> <span class="text-success">${user.sr_number}</span></div>
            <div><strong>Class Name&nbsp;&nbsp;:</strong> <span>${user.class_name}</span></div>
            <div><strong>F'Name&nbsp;&nbsp;:</strong> <span class="text-success">${user.father_name}</span></div>
            <div><strong>M'Name&nbsp;&nbsp;:</strong> <span class="text-success">${user.mother_name}</span></div>
        </div>
    </div>
`;
            var displayTable = '<table class="table table-bordered table-sm text-center">';
            displayTable += '<thead class="bg-success"><tr><th>Fees Type</th><th>Total</th><th>Deposit</th><th>Due</th><th>Pay Amount</th><th>Discount</th></tr></thead><tbody>';

            // Loop through the dataArray and display each row
            var Total = 0;
            var Deposit = 0;
            var Due = 0;
            $.each(dataArray, function (index, row) {
                Total = Total + parseInt(row['Total']);
                Deposit = Deposit + parseInt(row['Deposit']);
                Due = Due + parseInt(row['Due']);
                displayTable += '<tr>';
                displayTable += '<td>' + row["Fees_Type"] + '</td>';
                displayTable += '<td>' + row["Total"] + '</td>';
                displayTable += '<td>' + row["Deposit"] + '</td>';
                displayTable += '<td>' + row["Due"] + '</td>';
                displayTable += '<td>' + `<input oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 1000000)" type="text" name="fees_amount[${row['id']}]" class="form-control" value="0">` + '</td>';
                displayTable += '<td>' + `<input oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 1000000)" type="text" name="fees_discount[${row['id']}]" class="form-control" value="0">` + '</td>';
                displayTable += '</tr>';
            });

            displayTable += `<tfoot class="bg-success text-white font-weight-bold">
                                        <tr>
                                            <td>Total</td>
                                            <td>${Total}</td>
                                            <td>${Deposit}</td>
                                            <td>${Due}</td>
                                            <td>0</td>
                                            <td>0</td>
                                        </tr>
                                    </tfoot>`

            displayTable += '</tbody></table>';

            const today = new Date().toISOString().split('T')[0];
            // Append the table to a div with ID "tableContainer"
            displayTable += `<div class="row mb-3">
                                    <div class="col-md-4">
                                        <label for="paymentMode">Payment Mode</label>
                                        <select id="paymentMode" name="paymentMode" class="form-control">
                                            <option value="1">Cash</option>
                                            <option value="2">Cheque</option>
                                            <option value="3">UPI</option>
                                            <option value="4">Online Transfer</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="description">Description (if any)</label>
                                        <input type="text" name="description" id="description" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="date">Date</label>
                                        <input type="date" id="date" name="date" class="form-control"
                                            value="${today}">
                                    </div>
                                </div>

                                <div class="text-right">
                                    <button class="btn btn-success btn-save">Add Fees</button>
                                    </div>`;

            // {{-- <button class="btn btn-warning">2. Print</button> --}}
            if (dataArray?.length > 0) {

                const displayTableFull = `
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-12 mb-3">
            ${html_new}
        </div>
        <div class="col-md-9 col-12">
            ${displayTable}
        </div>
    </div>
</div>
`;


                $('.remove_html_student').html(displayTableFull);
            }
        }



        $(document).on("click", "#feesCollect .btn-save", function (e) {
            // let session_id = 2;
            // if (!session_id) {
            //     toaster("Session is required", "error");
            //     e.preventDefault();
            //     return false;
            // }
            let fees = Number($('.fees_amount').val()) || 0;
            let fees_type = Number($('#fees_type').val()) || 0;
            console.log({ fees_type })
            // if (fees < 1) {
            //     toaster("Fees Amount is required", "error");
            //     e.preventDefault();
            //     return false;
            // }
            // if (check) {
            //     if (fees_type < 1) {
            //         toaster("Fees type is required", "error");
            //         e.preventDefault();
            //         return false;
            //     }
            // }
            // let formData = new FormData();
            let btn = $(this);
            e.preventDefault();
            let formDataArray = $('#feesCollect').serializeArray();

            // Convert serialized form data into FormData object
            let formData = new FormData();
            $.each(formDataArray, function (index, field) {
                formData.append(field.name, field.value);
            });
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
