(function ($) {
    'use strict';

    $(document).ready(function () {


        $(document).on('input', '.normal_fees_table .fees_input', function () {

            let val = parseInt($(this).val()) || 0;
            $('#nature_of_fees_type').val('1,2');

            if (val > 0) {
                $('.installment_fees_table .fees_input')
                    .prop('readonly', true)
                    .val(0);
            } else {
                $('.installment_fees_table .fees_input')
                    .prop('readonly', false);
            }

        });


        $(document).on('input', '.installment_fees_table .fees_input', function () {

            let val = parseInt($(this).val()) || 0;
            $('#nature_of_fees_type').val(3);

            if (val > 0) {
                $('.normal_fees_table .fees_input')
                    .prop('readonly', true)
                    .val(0);
            } else {

                $('.normal_fees_table .fees_input')
                    .prop('readonly', false);
            }

        });

        window.base_url = window.base_url || '';
        let flag_update = false;
        var check = true;
        var list_global = [];

        // =====================================================
        // 🔹 OPEN MODAL (Reusable for any module)
        // =====================================================
        $(document).on('click', '.open-modal', function () {
            const id = $(this).data('id');
            const module = $(this).data('module'); // e.g., 'notice-boards'
            const url = id
                ? `${base_url}/school/${module}/${id}/edit`
                : `${base_url}/school/${module}/create`;
            const title = id ? `Edit ${module.replace('-', ' ')}` : `Add ${module.replace('-', ' ')}`;

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html(`
                <div class="text-center p-3">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p>Loading form...</p>
                </div>
            `);
            $('#right-slide-modal').modal('show');

            $.get(url, function (html) {
                $('#right-slide-modal .modal-body').html(html);
                $('#formSubmit').hide()
                initializeModalComponents();
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        // =====================================================
        // 🔹 SUBMIT FORM (AJAX)
        // =====================================================
        $(document).on('click', '#formSubmit', function () {
            const $form = $('#right-slide-modal form');
            if ($form.length === 0) return;


            $('input, textarea, select').removeClass('is-invalid');
            $('.error').remove();

            let formDataArray = $('#feesCollect').serializeArray();

            let formData = new FormData();
            $.each(formDataArray, function (index, field) {
                formData.append(field.name, field.value);
            });
            let classId = formData.get('class_id_1');
            let studentId = formData.get('student_id_1');
            if ($('.search_by').val() == 1) {
                formData.delete('class_id');
                formData.delete('student_id');
                formData.append('class_id', classId);
                formData.append('student_id', studentId);
            }

            // const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method = $form.attr('method') || 'POST';

            $.ajax({
                url: action,
                method: method,
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#formSubmit').prop('disabled', true).text('Saving...');
                },
                success: function (res) {
                    $('#formSubmit').prop('disabled', false).text('Save');
                    if (res.status) {
                        $('#right-slide-modal').modal('hide');
                        toastr.success(res.message || 'Saved successfully!');
                        if (window.ClassTable && typeof ClassTable.reload === 'function') {
                            ClassTable.reload();
                            setTimeout(() => {
                                if (res.redirect && res.redirect != '') {
                                    window.open(res.redirect, '_blank');
                                }
                            }, 800);

                        } else {
                            setTimeout(() => location.reload(), 800);
                        }
                    } else {
                        if (res.message) {

                            toastr.error(res.message);
                        }

                        const errors = res?.error_details || {};
                        for (let field in errors) {
                            const input = $(`[name="${field}"]`);
                            if (input.length) {
                                input.addClass('is-invalid');
                                input.after(`<span class="error text-danger">${errors[field][0]}</span>`);
                            }
                        }
                    }
                },
                error: function (xhr) {
                    $('#formSubmit').prop('disabled', false).text('Save');
                    const msg = xhr.responseJSON?.message || 'Something went wrong.';
                    toastr.error(msg);
                }
            });
        });

        // =====================================================
        // 🔹 CLEAR MODAL WHEN CLOSED
        // =====================================================
        $('#right-slide-modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('');
            $('#formSubmit').prop('disabled', false).text('Save');
        });

        function change_replace() {
            $('.remove_html_student').html('');
            $('.error').html('')
            $('#formSubmit').hide()
        }

        function change_div(val) {
            console.log(val)
            if (val == '1') {
                $('.search_by_search').show()
                $('.search_by_class').hide()

            } else {
                $('.search_by_search').hide()
                $('.search_by_class').show()

            }
        }

       $(document).on('click', '.btn-details', function () {

            var table = $('#table_ajax').DataTable();
            var tr = $(this).closest('tr');
            var row = table.row(tr);

            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
                return;
            }

            var id = $(this).data('id');

            row.child('<div class="p-3 text-center">Loading...</div>').show();

            $.get(base_url + '/school/fees-collection/details/' + id, function (res) {

                var html = `
                    <div class="drawer-box p-3">

                        <h6 class="mb-3"><b>FEES DEPOSIT DETAILS</b></h6>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Fees Receipt No.</th>
                                        <th>Fees Type</th>
                                        <th>Payment Mode</th>
                                        <th>Fees Deposited</th>
                                        <th>Deposit Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                `;

                if (res.deposits.length > 0) {
                    res.deposits.forEach((d, index) => {
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${d.transId ?? ''}</td>
                                <td>${d.fees_type ?? ''}</td>
                                <td>${d.payment_mode_name ?? ''}</td>
                                <td>${d.amount ?? 0}</td>
                                <td>${d.created_at}</td>
                                <td>
                                    <a href="${base_url}/school/fees-collection/generateReceipt/${d.transId}" target="_blank" class="btn btn-sm btn-success"><i class="fa fa-print"></i></a>
                                    <a href="${base_url}/school/fees-collection/delete/${d.id}"  class="btn btn-sm btn-danger btn-delete"><i class="fa fa-times-circle"></i></a>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    html += `<tr><td colspan="7" class="text-center">No Data Found</td></tr>`;
                }

                html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;

                row.child(html).show();
                tr.addClass('shown');
            });
        });

        $(document).on('click', '.btn-delete_____old', function (e) {
            e.preventDefault();

            let url = $(this).attr('href');
            let row = $(this).closest('tr');

            Swal.fire({
                title: 'Are you sure?',
                text: "This record will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: url,
                        type: 'GET', // better: DELETE
                        success: function (res) {

                            if (res.status) {
                                row.remove();
                                 ClassTable.reload();
                                Swal.fire('Deleted!', res.message, 'success');
                            } else {
                                Swal.fire('Error!', res.message, 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error!', 'Server error', 'error');
                        }
                    });

                }
            });
        });


        $(document).on('click', '.btn-delete', function (e) {
            e.preventDefault();

            var id = $(this).data('id');
            let row = $(this).closest('tr');
            let url = $(this).attr('href');

            Swal.fire({
                title: "Are you sure?",
                text: "You want to delete this record",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, Send OTP",
                cancelButtonText: "Cancel"
            }).then((result) => {

                if (result.isConfirmed) {

                    // OTP send
                    $.get(base_url + '/school/fees-collection/send-delete-otp', function (res) {

                        if (!res.status) {
                            Swal.fire("Error", "OTP send failed", "error");
                            return;
                        }else{

                            // OTP input popup
                        Swal.fire({
                            title: "Enter OTP",
                            input: "text",
                            inputPlaceholder: "Enter OTP",
                            showCancelButton: true,
                            confirmButtonText: "Verify OTP",
                            showLoaderOnConfirm: true,

                            preConfirm: async (otp) => {
                                try {

                                    const response = await fetch(
                                        base_url + '/school/fees-collection/verify-delete-otp',
                                        {
                                            method: "POST",
                                            headers: {
                                                "Content-Type": "application/json",
                                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                                            },
                                            body: JSON.stringify({
                                                otp: otp,
                                                id: id
                                            })
                                        }
                                    );

                                    const data = await response.json();

                                    if (!data.status) {
                                        return Swal.showValidationMessage("Invalid OTP");
                                    }

                                    return data;

                                } catch (error) {
                                    Swal.showValidationMessage(`Request failed: ${error}`);
                                }
                            }

                        }).then((otpResult) => {

                            if (otpResult.isConfirmed) {

                                $.ajax({
                                    url: url,
                                    type: 'GET', // better: DELETE
                                    success: function (res) {

                                        if (res.status) {
                                            row.remove();
                                             ClassTable.reload();
                                            Swal.fire('Deleted!', res.message, 'success');
                                        } else {
                                            Swal.fire('Error!', res.message, 'error');
                                        }
                                    },
                                    error: function () {
                                        Swal.fire('Error!', 'Server error', 'error');
                                    }
                                });

                                // window.location.href = base_url + '/school/fees-collection/delete/' + id;

                            }

                        });
                                
                        }

                        

                    });

                }

            });

        });

        // =====================================================
        // 🔹 Initialize All Form Features (For Notice Module etc.)
        // =====================================================
        function initializeModalComponents() {
            change_div(1)
            $('.change_replace').on('change', function () {
                change_replace()

            })


            $('.class_by_students').on('change', function () {
                var selectedClass = $('[name="class_id"]').val();
                var studentSelect = $('[name="student_id"]');
                studentSelect.empty();
                if (selectedClass) {
                    $.ajax({
                        url: $(this).data('ajax-search-url'),
                        type: "POST",
                        data: { id: selectedClass },
                        success: function (response) {

                            if (response.status === true && response.data.Students.length > 0) {
                                studentSelect.append('<option value="">Select Student</option>');

                                $.each(response.data.Students, function (index, student) {
                                    studentSelect.append(
                                        '<option value="' + student.id + '">' +
                                        student.name + ' (' + student.father_name + ')' +
                                        '</option>'
                                    );
                                });

                            } else {
                                studentSelect.append('<option value="">No students found</option>');
                            }
                        }
                    });

                }
            });


            $('.student_by_details').on('change', function () {
                var selectedClass = $('[name="class_id"]').val();
                var student_id = $('[name="student_id"]').val();
                var user = {};
                if (student_id) {
                    // Call your function
                    getStudentDe(student_id, selectedClass, user);
                }
            });

            $('.search_by').on('change', function () {
                change_div($(this).val())
            });

            $('#search').on('keyup', function () {
                let query = $(this).val();
                list_global = [];
                $('.remove_html_student').html('');
                $('.error').html('')
                $('#formSubmit').hide()
                $(`[name="class_id"]`).val('');
                $(`[name="student_id"]`).val(0);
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
                                    $('#userList').append(`<li class="list-group-item user-item" data-id="${user.id}"  data-class="${user.class_section_id}"><div><strong>${user.name}</strong> <span class="text-success">(${user.father_name})(${user.class_name}${user.section ? '-' + user.section : ''})(SR No: ${user.sr_number})</span></div></li>`);
                                });
                            }
                        }
                    });
                } else {
                    dropdown.empty();
                }
            });

            $('#userList').on('click', 'li', function (e) {
                const selectedName = $(this).text();
                const selectedId = $(this).data('id');
                const selectedClass = $(this).data('class');

                // Find the matching user object
                const user = list_global.find(u => u.id == selectedId) ?? {};

                // Fill hidden fields
                $('[name="class_id_1"]').val(selectedClass);
                $('[name="student_id_1"]').val(selectedId);

                // Call your function
                getStudentDe(selectedId, selectedClass, user);

                // Optionally clear the list
                $('#userList').empty();
            });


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

            function LoadingHtml() {
                return `<div id="loadingSpinner" class="text-center"><p class="text-success">Loading, please wait...</p></div>`;
            }



            function getStudentDe__odl(student, class_id, user) {
                // generateHtml(false)
                $('#remove_html_student').html('');
                // $('.html_student').html('');

                const url = $(".student_by_details").attr("data-ajax-url");
                console.log({ student, class_id, url })

                var obj = {};
                obj = { student_id: student, id: class_id }
                if (url && obj) {
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: obj,
                        beforeSend: function () {
                            $('#remove_html_student').html(LoadingHtml());
                        },
                        success: function (resp) {
                            $('#remove_html_student').html('')
                            // $('.html_student').html('')

                            if (resp.status) {
                                $('#remove_html_student').html(resp.html);
                                // $('.html_student').html(resp.studenthtml);
                                $('#formSubmit').show()
                                $('.installment_class').hide()
                                $('.installment_class_not').show()
                                $('.autocalculate').on('keyup change', calculateTotal);
                                $('#deposit_via').on('change', depositVia);
                                // var $amount = resp?.data ?? 0;
                                // var $fees_type_array = resp?.fees_type_array ?? [];
                                // var $user = resp?.user ?? [];
                                // var $Installment = resp?.Installment ?? [];
                                // var $late_fees_record = resp?.late_fees_record ?? [];
                                // generateHtmlNew($fees_type_array, $user, $Installment, $late_fees_record)
                            } else {
                                toaster(resp.message, "error");
                            }

                        },
                        error: function () { 
                            $('.remove_html_student').html('')
                        },
                        complete: function () {
                            
                        },
                    });
                } else {
                }
            };


            function getStudentDe(student, class_id, user) {
                // generateHtml(false)
                $('#student_card_section').html('');
                $('#fees_section').html('');
                // $('.html_student').html('');

                const url = $(".student_by_details").attr("data-ajax-url");
                console.log({ student, class_id, url })

                var obj = {};
                obj = { student_id: student, id: class_id }
                if (url && obj) {
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: obj,
                        beforeSend: function () {
                            $('#student_card_section').html(LoadingHtml());
                        },
                        success: function (resp) {
                            $('#student_card_section').html('')
                            $('#fees_section').html('')
                            // $('.html_student').html('')

                            if (resp.status) {
                                $('#fees_section').html(resp.html);
                                $('#student_card_section').html(resp.student);
                                // $('.html_student').html(resp.studenthtml);
                                $('#formSubmit').show()
                                $('.installment_class').hide()
                                $('.installment_class_not').show()
                                $('.autocalculate').on('keyup change', calculateTotal);
                                $('.insta_autocalculate').on('keyup change', installcalculateTotal);
                                $('#deposit_via').on('change', depositVia);
                                // var $amount = resp?.data ?? 0;
                                // var $fees_type_array = resp?.fees_type_array ?? [];
                                // var $user = resp?.user ?? [];
                                // var $Installment = resp?.Installment ?? [];
                                // var $late_fees_record = resp?.late_fees_record ?? [];
                                // generateHtmlNew($fees_type_array, $user, $Installment, $late_fees_record)
                            } else {
                                toaster(resp.message, "error");
                            }

                        },
                        error: function () { 
                            $('#student_card_section').html('')
                            $('#fees_section').html('')
                        },
                        complete: function () {
                            
                        },
                    });
                } else {
                }
            };
            function calculateTotal() {
                let sum = 0;
                $('.autocalculate').each(function () {
                    let val = parseInt($(this).val().replace(/\D/g, '') || 0, 10);
                    sum += val;
                });
                $('.autocalculate_result').html(sum);
            }

            function installcalculateTotal() {
                let sum = 0;
                $('.insta_autocalculate').each(function () {
                    let val = parseInt($(this).val().replace(/\D/g, '') || 0, 10);
                    sum += val;
                });
                $('.insta_autocalculate_result').html(sum);
            }

            function depositVia() {
                let deposit_via = $('#deposit_via').val();
                console.log(deposit_via)
                if (deposit_via == 1) {
                    $('.installment_class').hide()
                    $('.installment_class_not').show()
                } else {
                    $('.installment_class').show()
                    $('.installment_class_not').hide()
                }
            }


            function generateHtmlNew(dataArray, user = {}, installment = [], late_fees_record = []) {
                const html_new = `
                    <div class="card p-3 mt-3" style="max-width: 300px; border: 2px solid #008000;">
                        <div class="bg-success text-white text-center p-2 fw-bold">
                            Current Session (${user?.session})
                        </div>
                        <div class="mt-3">
                            <div><span class="text-uppercase fw-bold">${user.name} (${user.father_name ?? ''})</span></div>
                            <div><strong>Class Name&nbsp;&nbsp;:</strong> <span>${user.class_name ?? ''}</span></div>
                            <div><strong>M'Name&nbsp;&nbsp;:</strong> <span class="text-success">${user.mother_name ?? ''}</span></div>
                            <div><strong>Roll No&nbsp;&nbsp;:</strong> <span class="text-success">${user.roll_no ?? ''}</span></div>
                            <div><strong>Sr No&nbsp;&nbsp;:</strong> <span class="text-success">${user.sr_number ?? ''}</span></div>
                            <div><strong>DOB&nbsp;&nbsp;:</strong> <span class="text-success">${user.dob ?? ''}</span></div>
                        </div>
                    </div>
                `;

                var displayTable = '<table class="table mt-3 table-bordered table-lg text-center installment_class_not">';
                var displayTable2 = '<table class="table mt-3 table-bordered table-lg text-center installment_class">';
                displayTable += '<thead class="bg-white"><tr><th>Fees Type</th><th>Total</th><th>Deposit</th>';
                displayTable2 += '<thead class="bg-white"><tr><th>Fees Type</th>';

                if (user.global_show_discount) {
                    displayTable += '<th class="installment_class_not">Discount</th>';
                }
                displayTable += '<th>Due</th><th>Pay Amount</th>';
                // displayTable2 += '<th>Due</th>';
                $.each(installment, function (index, row) {
                    displayTable2 += `<th class="installment_class">${row.name}</th>`;
                });


                displayTable += '</tr></thead><tbody>';
                displayTable2 += '</tr></thead><tbody>';

                // Loop through the dataArray and display each row
                var Total = 0;
                var Deposit = 0;
                var Due = 0;
                var Discount_admin = 0;
                var Total_1 = 0;
                var Deposit_1 = 0;
                var Due_1 = 0;
                var Discount_admin_1 = 0;
                $.each(dataArray, function (index, row) {

                    if (row['type_of_fees_type'] == 1) {
                        var installment_amount = row['installment_amount'] ?? []
                        Total_1 = Total_1 + parseInt(row['Total']);
                        Deposit_1 = Deposit_1 + parseInt(row['Deposit']);
                        // Discount_admin_1 = Discount_admin_1 + parseInt(row['Discount_admin']);
                        // Discount_admin_1 = Discount_admin_1 + parseInt(row['Discount_admin']);
                        Due_1 = Due_1 + parseInt(row['Due']);
                        displayTable2 += '<tr class="installment_class">';

                        displayTable2 += '<td>' + row["Fees_Type"] + '</td>';
                        // displayTable2 += '<td>' + row["Total"] + '</td>';

                        // displayTable2 += '<td>' + row["Deposit"] + '</td>';
                        // displayTable2 += '<td>' + row["Due"] + '</td>';
                        $.each(installment, function (index, inst) {
                            var _installment_amount = installment_amount?.find((it) => {
                                return (
                                    it.installment_id ===
                                    inst['installment_id']
                                );
                            })?.amount || 0;
                            var amount_late = 0;

                            if (_installment_amount > 0) {
                                var amount_late_data = late_fees_record?.find((it) => {
                                    return (
                                        it.installment_id ===
                                        inst['installment_id']
                                    );
                                });
                                if (amount_late_data && amount_late_data?.is_late == 1) {
                                    amount_late = amount_late_data.late_days * amount_late_data.late_fee
                                }
                            }




                            var late_fees = parseInt(_installment_amount) + parseInt(amount_late);
                            displayTable2 += `<td class="installment_class ">` + `<input oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), ${parseInt(late_fees)})" type="text" name="installments[${row['id']}][${inst['installment_id']}]" class="form-control installment_class_cal_${inst['installment_id']}" value="0">` + '</td>';


                        });

                        displayTable2 += '</tr>';

                        displayTable2 += `<tr>
                <td><span class="small bold">Late + fees</span></td>`;
                        $.each(installment, function (index, inst) {
                            var _installment_amount = installment_amount?.find((it) => {
                                return (
                                    it.installment_id ===
                                    inst['installment_id']
                                );
                            })?.amount || 0;
                            var amount_late = 0;

                            if (_installment_amount > 0) {
                                var amount_late_data = late_fees_record?.find((it) => {
                                    return (
                                        it.installment_id ===
                                        inst['installment_id']
                                    );
                                });
                                if (amount_late_data && amount_late_data?.is_late == 1) {
                                    amount_late = amount_late_data.late_days * amount_late_data.late_fee
                                }
                            }


                            displayTable2 += `<td><span class="small bold text-success">${amount_late} + ${_installment_amount}</span>
                    </td>`;
                        });
                        displayTable2 += '</tr>';


                    } else {
                        Total = Total + parseInt(row['Total']);
                        Deposit = Deposit + parseInt(row['Deposit']);
                        Discount_admin = Discount_admin + parseInt(row['Discount_admin']);
                        Due = Due + parseInt(row['Due']);
                        displayTable += '<tr>';

                        displayTable += '<td>' + row["Fees_Type"] + '</td>';
                        displayTable += '<td>' + row["Total"] + '</td>';

                        displayTable += '<td>' + row["Deposit"] + '</td>';

                        if (user.global_show_discount) {
                            displayTable += '<td >' + row["Discount_admin"] + '</td>';
                        }
                        displayTable += '<td>' + row["Due"] + '</td>';

                        displayTable += '<td > ' + `<input oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), ${parseFloat(row["Due"])})" type="text" name="fees_amount[${row['id']}]" class="form-control autocalculate" value="0">` + '</td>';

                        // displayTable += '<td>' + `<input oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 1000000)" type="text" name="fees_discount[${row['id']}]" class="form-control" value="0">` + '</td>';
                        displayTable += '</tr>';
                    }
                });

                displayTable += `<tfoot class="bg-white text-dark font-weight-bold installment_class_not">
                                        <tr>
                                            <td>Total</td>
                                            <td>${Total}</td>
                                            <td>${Deposit}</td>
                                            ${user.global_show_discount ? `<td >${Discount_admin}</td>` : ""}
                                            <td>${Due}</td>
                                            <td class="autocalculate_result">0</td>`;

                displayTable += `</tr>
                                    </tfoot>`;

                displayTable2 += `<tfoot class="bg-white text-dark font-weight-bold">
                                        <tr>
                                            <td>Total</td>
                                            `;
                $.each(installment, function (index, inst) {
                    displayTable2 += `<td class=" installment_class_${inst['installment_id']}">0</td>`;
                });
                displayTable2 += `</tr>
                                    </tfoot>`;

                displayTable += '</tbody></table>';
                displayTable2 += '</tbody></table>';


                displayTable += displayTable2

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
`;

                // {{-- <button class="btn btn-warning">2. Print</button> --}}
                if (dataArray?.length > 0) {
                    var select_box = `<div class="row"><div class="col-md-12 mb-3">

                    <label for="deposit_via">Deposit VIA<span class="text-danger">*</span></label>
                    <select class="form-control " width="100%" name="deposit_via" id="deposit_via" required>
                        <option value="1" selected>Fees Type</option>
                        <option value="2">Installments</option>
                    </select>

                </div></div>`;


                    {/*  */ }
                    const displayTableFull = `

    <div class="row">
        <div class="col-md-12 col-12 mb-3">
            ${html_new}
        </div>
<div class="col-md-12 col-12 mb-3">
            ${select_box}
        </div>
        <div class="col-md-12 col-12 fees_type_section">
            ${displayTable}
        </div>


</div>
`;


                    $('.remove_html_student').html(displayTableFull);
                    $('#formSubmit').show()
                    $('.installment_class').hide()
                    $('.installment_class_not').show()
                    $('.autocalculate').on('keyup change', calculateTotal);
                    $('.insta_autocalculate').on('keyup change', installcalculateTotal);
                    $('#deposit_via').on('change', depositVia);

                    $.each(installment, function (index, inst) {
                        var id = inst['installment_id']

                        $(document).on('input', '.installment_class_cal_' + id, function () {

                            let sum = 0;

                            $('.installment_class_cal_' + id).each(function () {
                                sum += parseFloat($(this).val()) || 0;
                            });

                            $('.installment_class_' + id).html(sum);
                        });

                    });

                }

            }
            // $('.deposit_via').on('change', depositVia);



            function anotherType(dataArray, user = {}, installment = []) {
                var displayTable = '<table class="table mt-3 table-bordered table-lg text-center">';
                displayTable += '<thead class="bg-white"><tr><th>Fees Type</th><th>Total</th><th>Deposit</th>';
                if (user.global_show_discount) {
                    displayTable += '<th>Discount</th>';
                }
                displayTable += '<th>Due</th><th>Pay Amount</th></tr></thead><tbody>';

                // Loop through the dataArray and display each row
                var Total = 0;
                var Deposit = 0;
                var Due = 0;
                var Discount_admin = 0;
                $.each(dataArray, function (index, row) {
                    Total = Total + parseInt(row['Total']);
                    Deposit = Deposit + parseInt(row['Deposit']);
                    Discount_admin = Discount_admin + parseInt(row['Discount_admin']);
                    Due = Due + parseInt(row['Due']);
                    displayTable += '<tr>';
                    displayTable += '<td>' + row["Fees_Type"] + '</td>';
                    displayTable += '<td>' + row["Total"] + '</td>';

                    displayTable += '<td>' + row["Deposit"] + '</td>';
                    if (user.global_show_discount) {
                        displayTable += '<td>' + row["Discount_admin"] + '</td>';
                    }
                    displayTable += '<td>' + row["Due"] + '</td>';
                    displayTable += '<td>' + `<input oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), ${parseFloat(row["Due"])})" type="text" name="fees_amount[${row['id']}]" class="form-control autocalculate" value="0">` + '</td>';
                    // displayTable += '<td>' + `<input oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 1000000)" type="text" name="fees_discount[${row['id']}]" class="form-control" value="0">` + '</td>';
                    displayTable += '</tr>';
                });

                displayTable += `<tfoot class="bg-white text-dark font-weight-bold">
                                        <tr>
                                            <td>Total</td>
                                            <td>${Total}</td>
                                            <td>${Deposit}</td>
                                            ${user.global_show_discount ? `<td>${Discount_admin}</td>` : ""}
                                            <td>${Due}</td>
                                            <td class="autocalculate_result">0</td>
                                        </tr>
                                    </tfoot>`

                displayTable += '</tbody></table>';
                return displayTable;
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

            // Select2 Initialize

            function initializeSelect2() {
                $(".select2").each(function () {
                    const $this = $(this);
                    if ($this.data('select2')) $this.select2("destroy");
                    $this.select2({
                        placeholder: "Select an option",
                        allowClear: true,
                        width: "100%"
                    });
                });
            }
            initializeSelect2();
        }



    });
})(jQuery);
