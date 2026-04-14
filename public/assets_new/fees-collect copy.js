(function ($) {
    'use strict';

    $(document).ready(function () {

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

        // =====================================================
        // 🔹 Initialize All Form Features (For Notice Module etc.)
        // =====================================================
        function initializeModalComponents() {
            $('#search').on('keyup', function () {
                let query = $(this).val();
                list_global = [];
                $('.remove_html_student').html('');
                $('.error').html('')
                $('#formSubmit').hide()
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
            $('#userList').on('click', 'li', function (e) {
                const selectedName = $(this).text();
                const selectedId = $(this).data('id');
                const selectedClass = $(this).data('class');

                // Find the matching user object
                const user = list_global.find(u => u.id == selectedId) ?? {};

                // Fill hidden fields
                $('[name="class_id"]').val(selectedClass);
                $('[name="student_id"]').val(selectedId);

                // Call your function
                getStudentDe(selectedId, selectedClass, user);

                // Optionally clear the list
                $('#userList').empty();
                $('#formSubmit').show()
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
                //                 const html_new = `
                //     <div class="card p-3 mt-3" style="max-width: 300px; border: 2px solid #008000;">
                //         <div class="bg-success text-white text-center p-2 fw-bold">
                //             Current Session (${user?.session})
                //         </div>
                //         <div class="mt-3">
                //             <div><span class="text-uppercase fw-bold">${user.name}</span></div>
                //             <div><strong>Sr No&nbsp;&nbsp;:</strong> <span class="text-success">${user.sr_number}</span></div>
                //             <div><strong>Class Name&nbsp;&nbsp;:</strong> <span>${user.class_name}</span></div>
                //             <div><strong>F'Name&nbsp;&nbsp;:</strong> <span class="text-success">${user.father_name}</span></div>
                //             <div><strong>M'Name&nbsp;&nbsp;:</strong> <span class="text-success">${user.mother_name}</span></div>
                //         </div>
                //     </div>
                // `;

                var html_new = `<div class="col-md-12 col-12 mb-3">
  <div class="card p-3 mt-3 mb-2 border border-2 border-dark w-100" style="min-width: 300px;">
    <div class="bg-dark text-white text-center p-2 fw-bold">
      Current Session (${user?.session})
    </div>

    <div class="mt-3 text-uppercase fw-bold">${user.name}</div>

    <div class="mt-2">
      <div class="row">
        <div class="col-6">
          <strong>Sr No:</strong> <span class="text-success">${user.sr_number}</span>
        </div>
        <div class="col-6 text-end">
          <strong>Class Name:</strong> <span>${user.class_name}</span>
        </div>
      </div>

      <div class="row mt-2">
        <div class="col-6">
          <strong>F'Name:</strong> <span class="text-success">${user.father_name}</span>
        </div>
        <div class="col-6 text-end">
          <strong>M'Name:</strong> <span class="text-success">${user.mother_name}</span>
        </div>
      </div>
    </div>
  </div>
</div>`
                var displayTable = '<table class="table table-bordered table-lg text-center">';
                displayTable += '<thead class="bg-white"><tr><th>Fees Type</th><th>Total</th><th>Deposit</th><th>Due</th><th>Pay Amount</th><th>Discount</th></tr></thead><tbody>';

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

                displayTable += `<tfoot class="bg-white text-dark font-weight-bold">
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
`;

                // {{-- <button class="btn btn-warning">2. Print</button> --}}
                if (dataArray?.length > 0) {

                    const displayTableFull = `
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 col-12 mb-3">
            ${html_new}
        </div>
        <div class="col-md-12 col-12">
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
