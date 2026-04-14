(function ($) {
    "use strict";
    $(document).ready(function () {
        initializeSelect2();
        $(".frm-fees-set-class").on("submit", function (e) {
            e.preventDefault();
            var formId = $(this).attr('id');
            var formDataId = $(this).attr('data-id');
            var $form = $('#' + formId);


            try {
                // Clear previous error messages
                $(".error").html("");

                // Collect data
                const selectedClasses = getSelectedClasses(formDataId);
                const typeOfFeesType = getTypeOfFeesType(formDataId);
                // Prepare form data for submission
                const obj = {
                    assign_class: selectedClasses,
                    type_of_fees_type: typeOfFeesType,
                };
                console.log(obj);
                // Validate data
                validate(selectedClasses, typeOfFeesType);

                // Proceed with AJAX submission if needed
                submitForm(obj, $form);
            } catch (error) {
                // Handle validation errors
                toaster(error.message, "error");
            }
        });

        function getSelectedClasses(formDataId) {
            const selectedClasses = [];
            $(`select[name="assign_class[${formDataId}]"] option:selected`).each(
                function () {
                    selectedClasses.push({
                        class_id: $(this).val(),
                        section_id: $(this).data("section-id"),
                    });
                }
            );

            return selectedClasses;
        }

        function getTypeOfFeesType(formDataId) {
            return $(`select[name="type_of_fees_type_${formDataId}"]`).val();
        }

        function validate(selectedClasses, typeOfFeesType) {
            if (selectedClasses.length === 0) {
                throw new Error("Class is required");
            }

            if (!typeOfFeesType || /^[\s]*$/.test(typeOfFeesType)) {
                throw new Error("Type of fees type is required");
            }
        }

        function submitForm(obj, $this) {
            // Simulate form submission (e.g., AJAX request)
            var btn = $($this).find('[type="submit"]');
            console.log(obj);
            $.ajax({
                url: $($this).attr("action"),
                type: "POST",
                data: obj,
                beforeSend: function () {
                    btn.prop("disabled", true).text("Loading...");
                },
                success: function (data) {
                    $(".error").html("");
                    if (data.status) {
                        toaster(data.message, "success");
                        setTimeout(() => {
                            // location.reload();
                        }, 2000);
                    } else if (data.status == "access_denied") {
                        // window.location.href = base_url + "dashboard";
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
        }

        function generateHtml1___old(data = []) {
            var html = "";
            var $classData = data?.Classes ?? [];
            $classData?.forEach((element) => {
                var section_id = element["section_id"];
                var class_id = element["class_id"];
                var fees_type =
                    data?.fees_type?.filter(
                        (item) =>
                            item.class_id === class_id &&
                            item.section_id == section_id
                    ) ?? [];
                if (fees_type.length === 0) return;
                var setData = data?.setData ?? [];

                var name = element["class_section_name"];

                html += `<tr>
                                    <td>${name}</td>
                                    <td>
                                        <input type="number" class="form-control" value="${data?.installment_data?.length}" name="installment_count[${class_id}][${section_id}]"  readonly>
                                    </td>
                                    <td>
                                        <div class="row" id="row_${class_id}_${section_id}">
                                            <div class="col">
                                                <label class="form-control bg-light" style="border: 1px solid #ced4da; padding: 0.375rem 0.75rem; margin-bottom: 0;"><strong>Fees Type</strong></label>
                                            </div>
                                            <div class="col">
                                                <label class="form-control bg-light" style="border: 1px solid #ced4da; padding: 0.375rem 0.75rem; margin-bottom: 0;"><strong>Amount</strong></label>
                                            </div>
                                        </div>`;
                fees_type?.forEach((fees) => {
                    var fees_amount =
                        setData?.find((it) => {
                            return (
                                it.fees_id ===
                                fees.fees_type_assign_school_id &&
                                it.class_id === class_id &&
                                it.section_id == section_id
                            );
                        })?.amount || 0;
                    html += `<div class="row mt-1">
                                            <div class="col fees-type-label">
                                                <strong>${fees.name}</strong>
                                            </div>
                                            <div class="col">
                                                <input type="text" class="form-control" name="fees[${fees?.class_id
                        }][${fees?.section_id}][${fees.fees_type_assign_school_id
                        }]" value="${parseInt(
                            fees_amount
                        )}" oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 10000000)">
                                            </div>
                                        </div>`;
                });

                html += `</td>
                                    <td>

                                        <div class="row">`;
                data?.installment_data?.forEach((installment_row) => {
                    html += `<div class="col"><label class="form-control bg-light" style="border: 1px solid #ced4da; padding: 0.375rem 0.75rem; margin-bottom: 0;"><strong>${installment_row.name}</strong></label></div>`;
                });
                html += `</div>`;
                fees_type?.forEach((fees) => {
                    html += `<div class="row mt-1"> `;
                    if (fees.type_of_fees_type == "1") {
                        data?.installment_data?.forEach((installment_row) => {
                            var installment_amount =
                                setData?.find((it) => {
                                    return (
                                        it.fees_id ===
                                        fees.fees_type_assign_school_id &&
                                        it.class_id === class_id &&
                                        it.section_id == section_id
                                    );
                                })?.set_fees_installment_class || [];

                            installment_amount =
                                installment_amount?.find((ins) => {
                                    return (
                                        ins.installment_id ===
                                        installment_row.installment_id
                                    );
                                })?.amount || 0;

                            html += `<div class="col"><input type="text" class="form-control" name="installment[${fees.class_id
                                }][${fees.section_id}][${fees.fees_type_assign_school_id
                                }][${installment_row.installment_id
                                }]" value="${parseInt(
                                    installment_amount
                                )}" oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 10000000)">
                                </div>`;
                        });
                    } else {
                        data?.installment_data?.forEach((installment_row) => {
                            html += '<br><div class="col"></div>';
                        });
                    }
                    html += `</div>`;
                });

                html += `</td>
                                    <td><button type="submit" class="btn btn-success btn-save" data-id="${class_id}_${section_id}" data-section-id = "${section_id}" data-action="${base_url}/school/fees-student/set-fees-amount-to-class">Save</button></td>
                                </tr>`;
            });
            $(".remove_html").html(html);
            if(html){
                $('#save_button_show').removeClass('d-none');
            } else {
                $('#save_button_show').addClass('d-none');
            }
        }

        function generateHtml1(data = []) {
            var html = "";
            var $classData = data?.Classes ?? [];

            $classData?.forEach((element) => {
                var section_id = element["section_id"];
                var class_id = element["class_id"];

                var fees_type =
                    data?.fees_type?.filter(
                        (item) =>
                            item.class_id === class_id &&
                            item.section_id == section_id
                    ) ?? [];

                if (fees_type.length === 0) return;

                var setData = data?.setData ?? [];
                var name = element["class_section_name"];
                var installmentCount = data?.installment_data?.length || 0;

                html += `
                <tr>
                    <td colspan="100%">
                        <div class="card shadow-sm mb-3">

                            <!-- HEADER -->
                            <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
                                <div>
                                    <strong>${name}</strong>
                                    <span class="badge bg-light text-dark ms-2">
                                        Installments: ${installmentCount}
                    <input type="hidden" class="form-control" value="${data?.installment_data?.length}" name="installment_count[${class_id}][${section_id}]"  readonly>
                                    </span>
                                </div>

                                <div>
                                    <button class="btn btn-success btn-sm btn-save me-2"
                                        data-id="${class_id}_${section_id}"
                                        data-section-id="${section_id}"
                                        data-action="${base_url}/school/fees-student/set-fees-amount-to-class">
                                        Save
                                    </button>

                                    <button class="btn btn-warning btn-sm btn-lock"
                                        data-id="${class_id}_${section_id}">
                                        Lock
                                    </button>
                                </div>
                            </div>

                            <!-- TABLE -->
                            <div class="card-body p-2">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm text-center align-middle">

                                        <thead class="table-light">
                                            <tr>
                <th colspan="2" class="text-center">Fees Type & Amount</th>
                
                <th colspan="${data?.installment_data?.length}" 
                    style="background-color:#dbeafe; text-align:center;">
                    Installments
                </th>
            </tr>

            <!-- Installment Names -->
            <tr>
        `;

            html += `<th  class="text-start">Fees Type</th>
                <th >Amount</th>`;
            data?.installment_data?.forEach((ins) => {
                html += `<th class="installment-col">${ins.name}</th>`;
            });


            html += `
                </tr>
            </thead>
                            <tbody>`;

                    fees_type?.forEach((fees) => {

                        var fees_amount =
                            setData?.find((it) => {
                                return (
                                    it.fees_id === fees.fees_type_assign_school_id &&
                                    it.class_id === class_id &&
                                    it.section_id == section_id
                                );
                            })?.amount || 0;

                        html += `<tr>
                                    <td class="text-start"><strong>${fees.name}</strong></td>

                                    <td>
                                        <input type="text" class="form-control form-control-sm text-center"
                                            name="fees[${fees.class_id}][${fees.section_id}][${fees.fees_type_assign_school_id}]"
                                            value="${parseInt(fees_amount)}"
                                            oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 10000000)">
                                    </td>`;

                        if (fees.type_of_fees_type == "1") {
                            data?.installment_data?.forEach((installment_row) => {

                                var installment_amount =
                                    setData?.find((it) => {
                                        return (
                                            it.fees_id === fees.fees_type_assign_school_id &&
                                            it.class_id === class_id &&
                                            it.section_id == section_id
                                        );
                                    })?.set_fees_installment_class || [];

                                installment_amount =
                                    installment_amount?.find((ins) => {
                                        return ins.installment_id === installment_row.installment_id;
                                    })?.amount || 0;

                                html += `
                                    <td>
                                        <input type="text" class="form-control form-control-sm text-center"
                                            name="installment[${fees.class_id}][${fees.section_id}][${fees.fees_type_assign_school_id}][${installment_row.installment_id}]"
                                            value="${parseInt(installment_amount)}"
                                            oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 10000000)">
                                    </td>`;
                            });
                        } else {
                            data?.installment_data?.forEach(() => {
                                html += `<td class="text-muted">-</td>`;
                            });
                        }

                        html += `</tr>`;
                    });

                    html += `
                            </tbody>
                            </table>
                            </div>
                        </div>
                    </div>
                    </td>
                    </tr>`;
                });

        $(".remove_html").html(html);

        if (html) {
            $('#save_button_show').removeClass('d-none');
        } else {
            $('#save_button_show').addClass('d-none');
        }
    }

        function getClassName(classObj) {
            if (classObj.name && classObj.name.trim() !== "") {
                return classObj.name;
            } else if (
                classObj.ordinal_name &&
                classObj.ordinal_name.trim() !== ""
            ) {
                return classObj.ordinal_name;
            } else if (
                classObj.roman_name &&
                classObj.roman_name.trim() !== ""
            ) {
                return classObj.roman_name;
            } else if (
                classObj.cardinal_name &&
                classObj.cardinal_name.trim() !== ""
            ) {
                return classObj.cardinal_name;
            } else {
                return "";
            }
        }
        // <br>
        //                                 <span>Session : ${element?.session?.name
        //             }</span>  <br>
        //                                 <span>Class : ${getClassName(
        //                 element?.class
        //             )}</span>

        function generateHtml2__Old(data = []) {
            var html = "";
            var $Students = data?.Students ?? [];
            $Students?.forEach((element, i) => {
                var fees_type = data?.fees_type ?? [];
                if (fees_type.length === 0) return;

                var setData = data?.setData ?? [];
                var setDataUser = data?.setDataUser ?? [];
                html += `<tr id="${element?.id}">
                                    <td>${i + 1}.</td>
                                    <td><strong>${element?.name
                    }</strong> <small>(${element?.father_name
                    })</small>

                                    </td>
                                    <td>
                                        <table class="table table-bordered fees-table">
                                            <thead>
                                                <tr>
                                                    <th>Fees Type</th>
                                                    <th>Fees Amount</th>`;
                                                      data?.installment_data?.forEach((installment_row) => {
                    html += `<th>${installment_row.name}</th>`;
                });

                                                html += `</tr>
                                            </thead>
                                            <tbody>`;
                fees_type?.forEach((fees) => {
                    var fees_amount =
                        setDataUser?.find((it) => {
                            return (
                                it.fees_id ===
                                fees.fees_type_assign_school_id &&
                                it.student_id === element.id
                            );
                        })?.amount ||
                        setData?.find((it) => {
                            return (
                                it.fees_id === fees.fees_type_assign_school_id
                            );
                        })?.amount ||
                        0;
                    html += `<tr>
                                                    <td>${fees.name}</td>
                                                    <td>
                                                        <div class="col">
                                                            <input type="text" class="form-control" name="fees[${fees?.class_id
                        }][${fees?.section_id
                        }][${fees.fees_type_assign_school_id}][${element.id
                        }]" value="${parseInt(
                            fees_amount
                        )}" oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 10000000)">
                                                        </div>
                                                    </td>`;
                                                     if (fees.type_of_fees_type == "1") {
                        data?.installment_data?.forEach((installment_row) => {
                            var installment_amount =
                                setDataUser?.find((it) => {
                                    return (
                                        it.fees_id ===
                                        fees.fees_type_assign_school_id &&
                                        it.student_id === element.id
                                    );
                                })?.set_fees_installment_student ||
                                setData?.find((it) => {
                                    return (
                                        it.fees_id ===
                                        fees.fees_type_assign_school_id
                                    );
                                })?.set_fees_installment_class ||
                                [];

                            installment_amount =
                                installment_amount?.find((ins) => {
                                    return (
                                        ins.installment_id ===
                                        installment_row.installment_id
                                    );
                                })?.amount || 0;

                            html += `<td><input type="text" class="form-control" name="installment[${fees.class_id
                                }][${fees.section_id}][${fees.fees_type_assign_school_id
                                }][${element.id}][${installment_row.installment_id
                                }]" value="${parseInt(
                                    installment_amount
                                )}" oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 10000000)">
                                </td>`;
                        });
                    } else {
                        data?.installment_data?.forEach((installment_row) => {
                            html += "<td></td>";
                        });
                    }
                                                 html += `</tr>`;
                });
                html += `</tbody>
                                        </table>

                                    </td>
                                    `;
                html += `
                                    <td><button class="btn btn-success btn-save-student" data-tr-id="${element?.id}" data-section-id = "${data.section_id}" data-class-id = "${data.class_id}" data-action="${base_url}/school/fees-student/set-fees-amount-to-student">Save</button></td>
                                </tr></form><form></form>`;
            });
            if (html == '') {
                html = `<tr><td colspan="6" class="text-center">No data found</td></tr>`;
            }
            // console.log(html)
            $(".remove_html_student").html(html);
            if (html) {
                $(".btn-show").show();
            } else {
                $(".btn-show").hide();
            }
            initializeSelect2();
        }

        function generateHtml2(data = []) {

            let html = "";
            const Students = data?.Students ?? [];
            const fees_type = data?.fees_type ?? [];
            const installment_data = data?.installment_data ?? [];
            const setData = data?.setData ?? [];
            const setDataUser = data?.setDataUser ?? [];

            Students.forEach((element, i) => {

                if (fees_type.length === 0) return;

                html += `<tr id="${element?.id}">
                    <td>${i + 1}.</td>
                    <td>
                        <strong>${element?.name}</strong>
                        <small>(${element?.father_name})</small>
                    </td>
                    <td>
                        <div class="fees-table-wrapper">
                        <table class="table table-bordered fees-table">
                            <thead>
                                <tr>
                                    <th>Installment</th>`;

                //  Fees Type as Columns
                fees_type.forEach((fees) => {
                    html += `<th>${fees.name}</th>`;
                });

                html += `</tr></thead><tbody>`;

                //  TOTAL ROW
                html += `<tr>
                    <td><b>Total</b></td>`;

                fees_type.forEach((fees) => {

                    let amount =
                        setDataUser?.find(it =>
                            it.fees_id === fees.fees_type_assign_school_id &&
                            it.student_id === element.id
                        )?.amount ||

                        setData?.find(it =>
                            it.fees_id === fees.fees_type_assign_school_id
                        )?.amount || 0;

                    html += `<td>
                        <input type="text" class="form-control fees-total"
                        name="fees[${fees.class_id}][${fees.section_id}][${fees.fees_type_assign_school_id}][${element.id}]"
                        value="${parseInt(amount)}"
                        oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g,'' )||0,10),0),10000000)">
                    </td>`;
                });

                html += `</tr>`;

                //  INSTALLMENT ROWS
                installment_data.forEach((installment_row) => {

                    html += `<tr>
                        <td>${installment_row.name}</td>`;

                    fees_type.forEach((fees) => {

                        let installment_amount = 0;

                        if (fees.type_of_fees_type == "1") {

                            let dataSource =
                                setDataUser?.find(it =>
                                    it.fees_id === fees.fees_type_assign_school_id &&
                                    it.student_id === element.id
                                )?.set_fees_installment_student ||

                                setData?.find(it =>
                                    it.fees_id === fees.fees_type_assign_school_id
                                )?.set_fees_installment_class || [];

                            installment_amount =
                                dataSource?.find(ins =>
                                    ins.installment_id === installment_row.installment_id
                                )?.amount || 0;
                        }

                        html += `<td>
                            ${fees.type_of_fees_type == "1" ? `
                            <input type="text" class="form-control fees-installment"
                            name="installment[${fees.class_id}][${fees.section_id}][${fees.fees_type_assign_school_id}][${element.id}][${installment_row.installment_id}]"
                            value="${parseInt(installment_amount)}"
                            oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g,'' )||0,10),0),10000000)">
                            ` : ``}
                        </td>`;
                    });

                    html += `</tr>`;
                });

                html += `</tbody></table></div></td>`;

                //  ACTION BUTTON
                html += `<td>
                    <button class="btn btn-success btn-save-student"
                        data-tr-id="${element?.id}"
                        data-section-id="${data.section_id}"
                        data-class-id="${data.class_id}"
                        data-action="${base_url}/school/fees-student/set-fees-amount-to-student">
                        Save
                    </button>
                </td></tr>`;
            });

            if (html === '') {
                html = `<tr><td colspan="6" class="text-center">No data found</td></tr>`;
            }

            document.querySelector(".remove_html_student").innerHTML = html;

            // document.querySelector(".btn-show").style.display = html ? "block" : "none";

            initializeSelect2();

            //  INIT CALCULATION
            initFeesCalculation();
        }


        // ================= AUTO CALCULATION =================

        function initFeesCalculation() {

            //  Installment → Total auto update
            // document.querySelectorAll('.fees-installment').forEach(input => {

            //     input.addEventListener('input', function () {

            //         const td = this.closest("td");
            //         const tr = this.closest("tr");
            //         const table = this.closest("table");

            //         const colIndex = Array.from(tr.children).indexOf(td);

            //         let total = 0;

            //         table.querySelectorAll("tbody tr").forEach((row, index) => {

            //             if (index === 0) return; // skip total row

            //             const cell = row.children[colIndex];
            //             const inp = cell?.querySelector("input");

            //             if (inp) {
            //                 total += parseInt(inp.value || 0);
            //             }
            //         });

            //         const totalRow = table.querySelector("tbody tr:first-child");
            //         const totalCell = totalRow.children[colIndex];
            //         const totalInput = totalCell.querySelector("input");

            //         if (totalInput) {
            //             totalInput.value = total;
            //         }
            //     });
            // });


            // //  Total → Installment distribute
            // document.querySelectorAll('.fees-total').forEach(input => {

            //     input.addEventListener('input', function () {

            //         const td = this.closest("td");
            //         const tr = this.closest("tr");
            //         const table = this.closest("table");

            //         const colIndex = Array.from(tr.children).indexOf(td);

            //         const total = parseInt(this.value || 0);

            //         let installmentInputs = [];

            //         table.querySelectorAll("tbody tr").forEach((row, index) => {

            //             if (index === 0) return;

            //             const cell = row.children[colIndex];
            //             const inp = cell?.querySelector("input");

            //             if (inp) {
            //                 installmentInputs.push(inp);
            //             }
            //         });

            //         if (installmentInputs.length === 0) return;

            //         let perInstallment = Math.floor(total / installmentInputs.length);
            //         let remainder = total % installmentInputs.length;

            //         installmentInputs.forEach((inp, i) => {
            //             inp.value = perInstallment + (i === installmentInputs.length - 1 ? remainder : 0);
            //         });
            //     });
            // });
        }

        if ($(".btn-show")) {
            $(".btn-show").hide();
        }

        $(".change-ajax").on("change", function (e) {
            const target_action = $(this).attr("data-action");
            const url = $(this).attr("data-ajax-url");
            const val = $(this).val();
            var html = '<option value="" selected>Select</option>';
            var obj = {};
            var select_class = ".select_class";
                $('#save_button_show').addClass('d-none');

            $(".remove_html").html("");
            obj = { id: val };
            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () { },
                    success: function (resp) {
                        if (resp.status) {
                            var $data = resp.data || [];
                            generateHtml1($data);
                        } else {
                            toaster(resp.message, "error");
                        }
                    },
                    error: function () { },
                    complete: function () { },
                });
            } else {
            }
        });


        if ($('.set_fees_session_for_class_1')) {
            getsessionbyclass($('.set_fees_session_for_class_1'))
        }

        function getsessionbyclass(target) {
            const url = target.attr("data-ajax-url");
            const val = target.val();
            var obj = {};
            $('#save_button_show').addClass('d-none');
            $(".remove_html").html("");
            obj = { id: val };
            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () { },
                    success: function (resp) {
                        if (resp.status) {
                            var $data = resp.data || [];
                            generateHtml1($data);
                        } else {
                            toaster(resp.message, "error");
                        }
                    },
                    error: function () { },
                    complete: function () { },
                });
            } else {
            }
        }

        $(".change-ajax-student").on("change", function (e) {
            const target_action = $(this).attr("data-action");
            const url = $(this).attr("data-ajax-url");
            const val = $(this).val();
            var html = '<option value="" selected>Select</option>';
            var obj = {};
            var select_class = ".select_class";

            $(".remove_html_student").html("");
            if ($(".btn-show")) {
                $(".btn-show").hide();
            }
            if (target_action == "1") {
                obj = { id: val, action: true };
                select_class = ".select_class_amount";
                $(select_class).html(html);
                $(".select_student_amount").html(html);
            } else if (target_action == "2") {
                select_class = ".select_student_amount";
                $(select_class).html(html);
                obj = {
                    session: $(".set_fees_amount_for_class").val(),
                    class_id: val,
                    section_id:
                        $(".select_class_amount option:selected").data(
                            "section-id"
                        ) || 0,
                };
            }

            if (url && val) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () { },
                    success: function (resp) {
                        if (resp.status) {
                            var $data = resp.data || [];
                            if (target_action == "1") {
                                var $classData = $data?.Classes ?? [];
                                $classData?.forEach((element) => {
                                    html += `<option value="${element["class_id"]}" data-section-id="${element["section_id"]}">${element["class_section_name"]}</option>`;
                                });
                                $(select_class).html(html);
                            } else if (target_action == "2") {
                                generateHtml2($data);
                            }
                        } else {
                            toaster(resp.message, "error");
                        }
                    },
                    error: function () { },
                    complete: function () { },
                });
            } else {
            }
        });

        function validateFeesAndInstallments(row) {
            let validationPassed = true;
            let errors = [];
            row.find("input[name^='fees']").each(function () {
                let totalInstallment = 0;
                let feesInput = $(this);
                let feesName = feesInput.attr("name");

                let feesValue = parseInt(feesInput.val().trim() || 0, 10);
                let match = feesName.match(/fees\[(\d+)]\[(\d+)]\[(\d+)]/);

                if (!match) return;

                let classId = match[1];
                let sectionId = match[2];
                let feesId = match[3];

                let check = row.find(
                    `input[name^='installment[${classId}][${sectionId}][${feesId}]']`
                );
                if (check.length > 0) {
                    check.each(function () {
                        totalInstallment += parseInt(
                            $(this).val().trim() || 0,
                            10
                        );
                    });
                } else {
                    totalInstallment = feesValue;
                }
                console.log({ match: feesValue, check: totalInstallment });

                if (feesValue !== totalInstallment) {
                    validationPassed = false;
                    errors.push(
                        `Total installments for Fees ID ${feesId} must be equal to ${feesValue}`
                    );
                }
            });

            return { validationPassed, errors };
        }

        $(document).on("click", ".btn-save, .all-btn-save", function (e) {
            let session_id = $(".set_fees_session_for_class").val();
            if (!session_id) {
                toaster("Session is required", "error");
                e.preventDefault();
                return false;
            }

            let isAllSave = $(this).hasClass("all-btn-save");
            let allValid = true;
            let formData = new FormData();
            let btn = $(this);
            e.preventDefault();

            if (isAllSave) {
                $(".row").each(function () {
                    let row = $(this);
                    let { validationPassed, errors } =
                        validateFeesAndInstallments(row);

                    if (!validationPassed) {
                        allValid = false;
                        toaster("Validation Error in one of the rows", "error");
                    }
                    row.find("input").each(function () {
                        let name = $(this).attr("name");
                        let value = $(this).val().trim();
                        if (name) {
                            formData.append(name, value);
                        }
                    });
                });
            } else {
                // var id = $(this).data('id');
                // console.log(id)
                // let row = $("#row_"+id);
                // console.log(row)

                let row = $(this).closest('tr');
                let { validationPassed, errors } =
                    validateFeesAndInstallments(row);

                if (!validationPassed) {
                    toaster(
                        "❌ Validation Error:\n" + errors.join("\n"),
                        "error"
                    );
                    e.preventDefault();
                    return false;
                }

                row.find("input").each(function () {
                    console.log($(this).attr("name"))
                    let name = $(this).attr("name");
                    let value = $(this).val().trim();
                    formData.append(name, value);
                });
            }

            if (!allValid) {
                return false;
            }

            formData.append("session_id", session_id);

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
                            // location.reload();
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

        function validateFeesAndInstallmentsStudents(row) {
            let validationPassed = true;
            let errors = [];
            row.find("input[name^='fees']").each(function () {
                let totalInstallment = 0;
                let feesInput = $(this);
                let feesName = feesInput.attr("name");
                let feesValue = parseInt(feesInput.val().trim() || 0, 10);
                let match = feesName.match(
                    /fees\[(\d+)]\[(\d+)]\[(\d+)]\[(\d+)]/
                );

                if (!match) return;

                let classId = match[1];
                let sectionId = match[2];
                let feesId = match[3];
                let studentId = match[4];

                let check = row.find(
                    `input[name^='installment[${classId}][${sectionId}][${feesId}][${studentId}]']`
                );
                if (check.length > 0) {
                    check.each(function () {
                        totalInstallment += parseInt(
                            $(this).val().trim() || 0,
                            10
                        );
                    });
                } else {
                    totalInstallment = feesValue;
                }

                if (feesValue < totalInstallment) {
                    validationPassed = false;
                    errors.push(
                        `Total installments for Fees ID ${totalInstallment} must be equal or less to ${feesValue}`
                    );
                }
            });

            return { validationPassed, errors };
        }

        $(document).on(
            "click",
            ".btn-save-student",
            function (e) {
                var session_id = 1
                var class_id = $('.assign_amount').val();
                // if (!session_id) {
                //     toaster("Session is required", "error");
                //     e.preventDefault();
                //     return false;
                // }
                // if (!class_id) {
                //     toaster("Class is required", "error");
                //     e.preventDefault();
                //     return false;
                // }

                let isAllSave = $(this).hasClass("all-btn-save-student");
                let allValid = true;
                let formData = new FormData();
                let btn = $(this);
                e.preventDefault();

                let row_id = $(this).data('tr-id');
                let row = $('#' + row_id);
                // let row = $(this).closest(".row");
                let { validationPassed, errors } =
                    validateFeesAndInstallmentsStudents(row);

                if (!validationPassed) {
                    toaster(
                        "❌ Validation Error:\n" + errors.join("\n"),
                        "error"
                    );
                    e.preventDefault();
                    return false;
                }

                row.find("input, select").each(function () {
                    let name = $(this).attr("name");
                    let value = $(this).val().trim();
                    formData.append(name, value);
                });
                // }

                if (!allValid) {
                    return false;
                }

                formData.append("session_id", session_id);
                formData.append("class_id", class_id);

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
                                ClassTable.init('.details-table_class_student', '.data_ajax_class_student');
                                // location.reload();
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
            }
        );

        $(document).on(
            "click",
            ".all-btn-save-student",
            function (e) {

                e.preventDefault();

                var session_id = 1;
                var class_id = $('.assign_amount').val();

                let isAllSave = $(this).hasClass("all-btn-save-student");
                let formData = new FormData();
                let btn = $(this);

                let rows = [];

                // =========================
                // 🔥 SELECT ROWS
                // =========================
                if (isAllSave) {
                    rows = $(".remove_html_student tr"); // ALL rows
                } else {
                    let row_id = $(this).data('tr-id');
                    rows = [$('#' + row_id)]; // SINGLE row
                }

                let allValid = true;

                // =========================
                // 🔥 LOOP ALL ROWS
                // =========================
                rows.each(function () {

                    let $row = $(this);

                    let { validationPassed, errors } =
                        validateFeesAndInstallmentsStudents($row);

                    if (!validationPassed) {
                        toaster("❌ Validation Error:\n" + errors.join("\n"), "error");
                        allValid = false;
                        return false;
                    }

                    $row.find("input, select").each(function () {
                        let name = $(this).attr("name");
                        let value = $(this).val().trim();

                        formData.append(name, value);
                    });
                });

                if (!allValid) return false;

                formData.append("session_id", session_id);
                formData.append("class_id", class_id);

                // =========================
                // 🚀 AJAX CALL
                // =========================
                $.ajax({
                    url: $(this).attr("data-action"),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,

                    beforeSend: function () {
                        btn.prop("disabled", true).text("Saving...");
                    },

                    success: function (data) {
                        if (data.status) {
                            toaster(data.message, "success");
                            if(isAllSave)
                            {
                                $('.close').trigger('click');
                            }
                            setTimeout(() => {
                                ClassTable.init('.details-table_class_student', '.data_ajax_class_student');
                                // location.reload();
                            }, 1000);
                        }  else if (data.status == "access_denied") {
                            window.location.href = base_url + "dashboard";
                        } else {
                            toaster(data.message, "error");
                        }
                    },

                    complete: function () {
                        btn.prop("disabled", false).text("Save");
                    }
                });
            }
        );

        $(document).on('change', '.assign_amount', function () {
            newCall();
        })

        function newCall() {

            var section_id = $('.assign_amount').find("option:selected").data('section-id')
            var class_id = $('.assign_amount').find("option:selected").data('class-id');
            var session = $("#hiden_session")?.val() ?? 1;
            var student_id = $("#hiden_student")?.val() ?? null;
            console.log(class_id)
            classCall(class_id, section_id, session, student_id)

        }

        function classCall(class_id, section_id, session, student_id) {
            const url = $(".assign_amount").attr("data-ajax-url");
            $(".remove_html_student").html("");
            // if ($('.btn-show')) {
            // $(".btn-show").hide();
            // }
            // $('.btn-show').hide();

            var obj = {
                is_call: true,
                student_id: student_id,
                session: session,
                class_id: class_id,
                section_id: section_id || 0,
            };
            if (url) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: obj,
                    beforeSend: function () { },
                    success: function (resp) {
                        if (resp.status) {
                            var $data = resp.data || [];
                            generateHtml2($data);
                            initializeSelect2();
                        } else {
                            toaster(resp.message, "error");
                        }
                    },
                    error: function () { },
                    complete: function () { },
                });
            }
        }

        var check = true;
        var list_global = [];

        $("#search").on("keyup", function () {
            let query = $(this).val();
            list_global = [];
            $(".remove_html_student").html("");
            $(`[name="class_id"]`).val(0);
            $(`[name="student_id"]`).val(0);
            var dropdown = $("#userList");
            $(".btn-show").hide();

            if (query.length > 0) {
                $.ajax({
                    url: $(this).data("ajax-search-url"),
                    type: "GET",
                    data: { term: query },
                    success: function (data) {
                        dropdown.empty();
                        var list = data?.list ?? [];

                        if (list.length === 0) {
                            dropdown.append(
                                '<li class="list-group-item">No results</li>'
                            );
                        } else {
                            list_global = list;
                            $.each(list, function (index, user) {
                                $("#userList").append(`
        <li class="list-group-item user-item" data-id="${user.id
                                    }"  data-class_id="${user.class_id}"  data-section_id="${user.section_id}" data-session="${user.session_id}"  data-class="${user.class_section_id}">
            <div><strong>${user.name
                                    }</strong> <span class="text-success">(${user.father_name})(${user.class_name}${user.section ? "-" + user.section : ""})(SR No: ${user.sr_number})</span></div>

        </li>
    `);
                            });
                        }
                    },
                });
            } else {
                dropdown.empty();
            }
        });

        // Optional: Click to set selected name
        $(document).on("click", "#userList li", function () {
            let selectedName = $(this).text();
            let selectedId = $(this).data("id");
            let class_id = $(this).data("class_id");
            let selectedSessioId = $(this).data("session");
            let section_id = $(this).data("section_id");
            console.log(list_global);
            let user = list_global.find((e) => e.id === selectedId) ?? {};

            let selectedclass = $(this).data("class");
            console.log("jhgfghjk", { selectedId, selectedclass, user });
            $(`[name="class_id"]`).val(class_id);
            $(`[name="student_id"]`).val(selectedId);
            $(`[name="session_id"]`).val(selectedSessioId);
            $(`[name="section_id"]`).val(section_id);
            classCall(selectedSessioId, class_id, section_id, selectedId);
            $("#userList").empty();
        });
    });

    $(document).on("click", 'a[data-toggle="tab"]', function () {
        initializeSelect2();
    });

    function initializeSelect2() {
        // setTimeout(function () {
        //     $(".select2").each(function () {
        //         if ($(this).data("select2")) {
        //             $(this).select2("destroy");
        //         }
        //         $(this).select2({
        //             placeholder: "Select an option",
        //             // allowClear: true,
        //             // width: "100%",
        //         });
        //     });
        // }, 100);

        $(".select2").each(function () {
                    const $this = $(this);
                    if ($this.data('select2')) $this.select2("destroy");
                    $this.select2({
                        placeholder: "Select an option",
                        allowClear: true,
                        tags: true,
                        tokenSeparators: [','],
                        closeOnSelect: false,
                        width: "100%",
                        templateResult: function (data) {
                            var selectedValues = $($this).val() || [];

                            if (selectedValues.includes(data.id)) {
                                return null; // hide item
                            }

                            return data.text;
                        }
                    });
                });
                // Dropdown refresh kare jab select/unselect ho
                $('.select2').on('select2:select select2:unselect', function () {
                    $(this).select2('close');
                    $(this).select2('open');
                });
    }
})(jQuery);
