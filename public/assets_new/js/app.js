// $.extend(theme.PluginDatePicker.defaults, {
// 	format: "yyyy-mm-dd",
// 	autoclose: true
// });

(function ($) {
    'use strict';


    // DataTable Config
    $('.table_default').DataTable({
        "dom": '<"row"<"col-sm-6"l><"col-sm-6"f>><"table-responsive"t>p',
        "pageLength": 25,
        "ordering": false
    });



    // $('.table-export').each(function() {

    // });

    // var table = $('.table-export').DataTable({
    // 	"dom": '<"row"<"col-sm-6 mb-xs"B><"col-sm-6"f>><"table-responsive"t>p',
    // 	"lengthChange": false,
    // 	"pageLength": 25,
    // 	"columnDefs": [
    // 		{targets: 'no-sort', orderable: false},
    // 		{targets: [-1], orderable: false}
    // 	],
    // 	"buttons": [
    // 		{
    // 			extend: 'copyHtml5',
    // 			text: '<i class="far fa-copy"></i>',
    // 			titleAttr: 'Copy',
    // 			title: $('.export_title').html(),
    // 			exportOptions: {
    // 				columns: ':visible'
    // 			}
    // 		},
    // 		{
    // 			extend: 'excelHtml5',
    // 			text: '<i class="fa fa-file-excel"></i>',
    // 			titleAttr: 'Excel',
    // 			title: $('.export_title').html(),
    // 			exportOptions: {
    // 				columns: ':visible'
    // 			}
    // 		},
    // 		{
    // 			extend: 'csvHtml5',
    // 			text: '<i class="fa fa-file-alt"></i>',
    // 			titleAttr: 'CSV',
    // 			title: $('.export_title').html(),
    // 			exportOptions: {
    // 				columns: ':visible'
    // 			}
    // 		},
    // 		{
    // 			extend: 'pdfHtml5',
    // 			text: '<i class="fa fa-file-pdf"></i>',
    // 			titleAttr: 'PDF',
    // 			title: $('.export_title').html(),
    // 			footer: true,
    // 			customize: function ( win ) {
    // 				win.styles.tableHeader.fontSize = 10;
    // 				win.styles.tableFooter.fontSize = 10;
    // 				win.styles.tableHeader.alignment = 'left';
    // 			},
    // 			exportOptions: {
    // 				columns: ':visible'
    // 			}
    // 		},
    // 		{
    // 			extend: 'print',
    // 			text: '<i class="fa fa-print"></i>',
    // 			titleAttr: 'Print',
    // 			title: $('.export_title').html(),
    // 			customize: function ( win ) {
    // 				$(win.document.body)
    // 					.css( 'font-size', '9pt' );

    // 				$(win.document.body).find( 'table' )
    // 					.addClass( 'compact' )
    // 					.css( 'font-size', 'inherit' );

    // 				$(win.document.body).find( 'h1' )
    // 					.css( 'font-size', '14pt' );
    // 			},
    // 			footer: true,
    // 			exportOptions: {
    // 				columns: ':visible'
    // 			}
    // 		},
    // 		{
    // 			extend: 'colvis',
    // 			text: '<i class="fas fa-columns"></i>',
    // 			titleAttr: 'Columns',
    // 			title: $('.export_title').html(),
    // 			postfixButtons: ['colvisRestore']
    // 		},
    // 	]
    // });

    // permission page select all
    $("#all_view").on("click", function () {
        if ($(this).is(':checked')) {
            $(".cb_view").prop("checked", true);
        } else {
            $(".cb_view").prop("checked", false);
        }
    });

    $("#all_add").on("click", function () {
        if ($(this).is(':checked')) {
            $(".cb_add").prop("checked", true);
        } else {
            $(".cb_add").prop("checked", false);
        }
    });

    $("#all_edit").on("click", function () {
        if ($(this).is(':checked')) {
            $(".cb_edit").prop("checked", true);
        } else {
            $(".cb_edit").prop("checked", false);
        }
    });

    $("#all_delete").on("click", function () {
        if ($(this).is(':checked')) {
            $(".cb_delete").prop("checked", true);
        } else {
            $(".cb_delete").prop("checked", false);
        }
    });

    if ($.isFunction($.fn.validate)) {
        $("form.validate").each(function (i, el) {
            var $this = $(el),
                opts = {
                    highlight: function (label) {
                        $(label).closest('.form-group').removeClass('has-success').addClass('has-error');
                    },
                    success: function (label) {
                        $(label).closest('.form-group').removeClass('has-error');
                        label.remove();
                    },
                    errorPlacement: function (error, element) {
                        var placement = element.closest('.input-group');
                        if (!placement.get(0)) {
                            placement = element;
                        }
                        if (error.text() !== '') {
                            if (element.parent('.checkbox, .radio').length || element.parent('.input-group').length) {
                                placement.after(error);
                            } else {
                                var placement = element.closest('div');
                                placement.append(error);
                                wrapper: "li"
                            }
                        }
                    }
                };
            $this.validate(opts);
        });
    }

    // page full screen
    $(".s-expand").on('click', function (e) {
        if (typeof screenfull != 'undefined') {
            if (screenfull.enabled) {
                screenfull.toggle();
            }
        }
    });

    if (typeof screenfull != 'undefined') {
        if (screenfull.enabled) {
            $(document).on(screenfull.raw.fullscreenchange, function () {
                if (screenfull.isFullscreen) {
                    $('.s-expand').find('i').toggleClass('fas fa-expand fas fa-expand-arrows-alt');
                } else {
                    $('.s-expand').find('i').toggleClass('fas fa-expand-arrows-alt fas fa-expand');
                }
            });
        }
    }

    // checkbox, radio and selects
    $("#chk-radios-form, #selects-form").each(function () {
        $(this).validate({
            highlight: function (element) {
                $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
            },
            success: function (element) {
                $(element).closest('.form-group').removeClass('has-error');
            },
            errorPlacement: function (error, element) {
                var placement = element.closest('div');
                if (!placement.get(0)) {
                    placement = element;
                }
                if (error.text() !== '') {
                    placement.append(error);
                }
            }
        });
    });

    // date range picker
    if ($(".daterange").length) {
        $('.daterange').daterangepicker({
            opens: 'left',
            locale: { format: 'YYYY/MM/DD' },
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'This Year': [moment().startOf('year'), moment().endOf('year')],
                'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')]
            }
        });
    }

    // modal dismiss
    $(document).on("click", ".modal-dismiss", function (e) {
        e.preventDefault();
        $.magnificPopup.close();
    });

    $(document).ready(function () {
        // document print function
        $("#print").on("click", function () {
            var mode = 'iframe'; //popup
            var close = mode == "popup";
            var options = {
                mode: mode,
                popClose: close
            };
            $("#printResult").printArea(options);
        });

        // document export CSV
        $("#csv_btn").on("click", function () {
            $("#export_table").table2csv({ filename: 'student_attendance_sheet.csv' });
        });

        // script to print show / hidden all
        $("input[name='chkPrint']").on("change", function () {
            if ($(this).is(":checked")) {
                $(this).parents('tr').removeClass("hidden-print");
            } else {
                $(this).parents('tr').addClass("hidden-print");
            }
        });

        // script to id card print show / hidden all
        $("input[name='chk_idcard']").on("change", function () {
            if ($(this).is(":checked")) {
                $(this).parents('.idcard-col').removeClass("hidden-print");
            } else {
                $(this).parents('.idcard-col').addClass("hidden-print");
            }
        });

        // student admission guardian slow / hidden
        $("#chkGuardian").on("change", function () {
            if ($(this).is(":checked")) {
                $("#guardian_form").hide("slow");
                $("#exist_list").show("slow");
            } else {
                $("#guardian_form").show("slow");
                $("#exist_list").hide("slow");
            }
        });

        // script for all checkbox checked / unchecked
        $("#selectAllchkbox").on("change", function (ev) {
            var $chcks = $(".checked-area input[type='checkbox']");
            if ($(this).is(':checked')) {
                $chcks.prop('checked', true).trigger('change');
            } else {
                $chcks.prop('checked', false).trigger('change');
            }
        });

        // script for Table all checkbox checked / unchecked
        $("#selectAllcbTable").on("change", function (ev) {
            var $chcks = $(this).parents('table').find("tbody td input[type='checkbox']");
            if ($(this).is(':checked')) {
                $chcks.prop('checked', true).trigger('change');
            } else {
                $chcks.prop('checked', false).trigger('change');
            }
        });

        // event holiday show / hide
        $("#chk_holiday").on("change", function (ev) {
            if ($(this).is(':checked')) {
                $("#typeDiv").hide("slow");
                $("#auditionDiv").hide("slow");
                $("#selected_user").hide("slow");
            } else {
                $("#typeDiv").show("slow");
                $("#auditionDiv").show("slow");
            }
        });

        // attachments class and subject show / hide
        $("#all_class_set").on("change", function () {
            if ($(this).is(':checked')) {
                $("#class_div").hide("slow");
                $("#sub_div").hide("slow");
            } else {
                $("#class_div").show("slow");
                $("#sub_div").show("slow");
            }
        });

        $("#subject_wise").on("change", function () {
            if ($(this).is(':checked')) {
                $("#subject_div").hide("slow");
            } else {
                $("#subject_div").show("slow");
            }
        });

        // skipped employee bank details
        $("#chk_bank_skipped").on("change", function () {
            if ($(this).is(":checked")) {
                $("#bank_details_form").hide("slow");
            } else {
                $("#bank_details_form").show("slow");
            }
        });

        $("#live_class_method").on("change", function () {
            if (this.value == 1) {
                $("#bbb_config").hide("slow");
                $("#gmeet").hide("slow");
                $("#zoom_config").show("slow");
            } else if (this.value == 2) {
                $("#zoom_config").hide("slow");
                $("#gmeet").hide("slow");
                $("#bbb_config").show("slow");
            } else if (this.value == 3) {
                $("#zoom_config").hide("slow");
                $("#bbb_config").hide("slow");
                $("#gmeet").show("slow");
            }
        });

        // message delete script
        $(document).on('click', '#msgAction', function () {
            var id = "";
            var type = $(this).data('type');
            var arrayID = [];
            $("input[type='checkbox'].msg_checkbox").each(function (index) {
                if (this.checked) {
                    id = $(this).attr('id');
                    arrayID.push(id);
                }
            });
            if (arrayID.length != 0) {
                $.ajax({
                    url: base_url + "communication/trash_observe",
                    type: 'POST',
                    data: {
                        array_id: arrayID,
                        mode: type
                    },
                    success: function (data) {
                        location.reload();
                    }
                });
            }
        });

        // message conversation is important
        $(".mailbox-fav").on("click", function () {
            var messageID = $(this).attr('data-id');
            var $this = $(this).find('i');
            var status = $this.hasClass('far fa-bell');
            $this.toggleClass("far fa-bell");
            $this.toggleClass("fas fa-bell");
            $.ajax({
                url: base_url + "communication/set_fvourite_status",
                type: 'POST',
                data: {
                    messageID: messageID,
                    status: status
                },
                dataType: "json",
                success: function (data) {
                    if (data.status == true) {
                        alertMsg(data.msg);
                    }
                }
            });
        });

        // events status
        $(".event-switch").on("change", function () {
            var state = $(this).prop('checked');
            var id = $(this).data('id');
            if (state != null) {
                $.ajax({
                    type: 'POST',
                    url: base_url + "event/status",
                    data: {
                        id: id,
                        status: state
                    },
                    dataType: "json",
                    success: function (data) {
                        if (data.status == true) {
                            alertMsg(data.msg);
                        }
                    }
                });
            }
        });
        $(".event-website").on("change", function () {
            var state = $(this).prop('checked');
            var id = $(this).data('id');
            if (state != null) {
                $.ajax({
                    type: 'POST',
                    url: base_url + "event/show_website",
                    data: {
                        id: id,
                        status: state
                    },
                    dataType: "json",
                    success: function (data) {
                        if (data.status == true) {
                            alertMsg(data.msg);
                        }
                    }
                });
            }
        });

        $(".gallery_website").on("change", function () {
            var state = $(this).prop('checked');
            var id = $(this).data('id');
            if (state != null) {
                $.ajax({
                    type: 'POST',
                    url: base_url + "frontend/gallery/show_website",
                    data: {
                        id: id,
                        status: state
                    },
                    dataType: "json",
                    success: function (data) {
                        if (data.status == true) {
                            alertMsg(data.msg);
                        }
                    }
                });
            }
        });
    });

    // bootstrapToggle configurations
    if ($(".toggle-switch").length) {
        $('.toggle-switch').bootstrapToggle();
    }

    // dropify basic configurations
    if (typeof Dropify != 'undefined') {
        if ($(".dropify").length) {
            $(".dropify").dropify();
        }
    }

    // month and year mode datepicker
    if ($(".monthyear").length) {
        $(".monthyear").datepicker({
            orientation: 'bottom',
            autoclose: true,
            startView: 1,
            format: 'yyyy-mm',
            minViewMode: 1,
        });
    }

    // customize ckeditor
    if ($("#ckeditor").length) {
        CKEDITOR.replace('ckeditor');
    }

    if ($(".editor").length) {
        $('.editor').ckeditor();
    }

    // customize summernote
    if ($(".summernote").length) {
        $('.summernote').summernote({
            height: 220,
            toolbar: [
                ["style", ["style"]],
                ["name", ["fontname", "fontsize"]],
                ["font", ["bold", "italic", "underline", "clear"]],
                ["color", ["color"]],
                ["para", ["ul", "ol", "paragraph"]],
                ["insert", ["link", "table"]],
                ["misc", ["fullscreen", "undo", "codeview"]]
            ]
        });
    }

    // date range picker
    if ($(".daterange").length) {
        $('.daterange').daterangepicker({
            opens: 'left',
            locale: { format: 'YYYY/MM/DD' },
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'This Year': [moment().startOf('year'), moment().endOf('year')],
                'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')]
            }
        });
    }
})(jQuery);

// payroll salary add more allowances
function add_more_allowances() {
    var add_new = $('<div class="row"><div class="col-md-6 mt-md"> <input class="form-control" name="allowance_name[]" placeholder="Name Of Allowance" type="text">\n\
	</div><div class="col-md-4 mt-md"> <input class="salary form-control" name="allowance_value[]" placeholder="Amount" type="number"></div>\n\
	<div class="col-md-2 mt-md text-right"><button type="button" class="btn btn-danger removeAL" ><i class="fas fa-times"></i> </button></div></div>');
    $("#add_new_allowance").append(add_new);
}


// Initialize DataTable when the document is ready
$(".table-export").length > 0 ? expenseDatatable() : "";
//expense_datatable end

function expenseDatatable(...values) {
    let data = [];
    // let url = tableUrl + "/hrm/expenses";
    // data["url"] = url;
    // let { from, to } = __date_range ?? {};
    // var shortBy = $("#short_by").val();
    // data["value"] = {
    //   from: from ? from : null,
    //   to: to ? to : null,
    //   short_by: shortBy ? shortBy : null,
    //   limit: $("#entries").val(),
    //   search: $('input[name="search"]').val(),
    //   payment: $("#payment").val(),
    //   status: $("#status").val(),
    //   _token: _token,
    // };
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "email", name: "email" },
        { data: "contact_no", name: "contact_no" },
        { data: "state_id", name: "state_id" },
        { data: "city_id", name: "city_id" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-export";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

$(".table-state").length > 0 ? stateDatatable() : "";
function stateDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "created", name: "created" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-state";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

$(".table-admin-state").length > 0 ? adminStateDatatable() : "";
function adminStateDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', title: '#', orderable: false, searchable: false },
        { data: "name", name: "name" },
        { data: "created", name: "created" },
        { data: "status", name: "status" },
        { data: "actions", name: "actions" }
    ];

    data["table_id"] = "#table_ajax";

    if ($(data["table_id"]).length > 0) {
        console.log('dd')

        table(data);
    }
    console.log('dd')

}

$(".table-city").length > 0 ? cityDatatable() : "";
function cityDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "state_name", name: "state_name" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-city";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}
$(".table-subject").length > 0 ? subjectDatatable() : "";
function subjectDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-subject";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}


$(".table-teacher").length > 0 ? teacherDatatable() : "";
function teacherDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "first_name", name: "first_name" },
        { data: "email", name: "email" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-teacher";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}


$(".table-fees-collection").length > 0 ? feesCollectionDatatable() : "";
function feesCollectionDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "student_id", name: "student_id" },
        { data: "name", name: "name" },
        { data: "class", name: "class" },
        { data: "student_amount", name: "student_amount" },
        { data: "collect_amount", name: "collect_amount" },
        { data: "pending_amount", name: "pending_amount" }
    ];

    data["table_id"] = "table-fees-collection";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

$(".table-section").length > 0 ? sectionDatatable() : "";
function sectionDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-section";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

$(".table-session").length > 0 ? sessionDatatable() : "";
function sessionDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-session";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

$(".table-student").length > 0 ? studentDatatable() : "";
function studentDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "sr_no_auto_start", name: "sr_no_auto_start" },
        { data: "name", name: "name" },
        { data: "user_name", name: "user_name" },
        { data: "password", name: "password" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-student";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

window.classDatatable = function (...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-class";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}
if ($(".table-class").length > 0) {
    window.classDatatable();
}


window.busDatatable = function (...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "bus_number", name: "bus_number" },
        { data: "capacity", name: "capacity" },
        { data: "driver_name", name: "driver_name" },
        { data: "driver_contact_number", name: "driver_contact_number" },
        { data: "description", name: "description" },
        { data: "students_total", name: "students_total" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-bus";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}
if ($(".table-bus").length > 0) {
    window.busDatatable();
}

window.busRouteDatatable = function (...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "routename", name: "routename" },
        { data: "routedetail", name: "routedetail" },
        { data: "routefare", name: "routefare" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-bus-route";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}
if ($(".table-bus-route").length > 0) {
    window.busRouteDatatable();
}

window.hostelDatatable = function (...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "hostel_no", name: "hostel_no" },
        { data: "warden_name", name: "warden_name" },
        { data: "students_total", name: "students_total" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-hostel";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}
if ($(".table-hostel").length > 0) {
    window.hostelDatatable();
}


window.classSchoolDatatable = function (...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "classes.name" },
        { data: "total", name: "total" },
        { data: "active_student", name: "active_student" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-school-class";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}
if ($(".table-school-class").length > 0) {
    window.classSchoolDatatable();
}

window.sectionSchoolDatatable = function (...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "class_name", name: "classes.name" },
        { data: "name", name: "name" },
        { data: "total", name: "total" },
        { data: "active_student", name: "active_student" },
        // { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-school-section";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}
if ($(".table-school-section").length > 0) {
    window.sectionSchoolDatatable();
}


window.permissionDatatable = function (...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "created_at", name: "created_at" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-permission";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}
if ($(".table-permission").length > 0) {
    window.permissionDatatable();
}

$(".table-feestype").length > 0 ? feestypeDatatable() : "";
function feestypeDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-feestype";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

$(document).ready(function () {
    // $('table').each(function () {
    // 	if (!$.fn.DataTable.isDataTable(this)) {
    // 		$(this).DataTable({
    // 		});
    // 	}
    // });

    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var tables = $.fn.dataTable.tables(true);
        if (tables.length > 0) {
            // $(tables).DataTable()
            //     .columns.adjust();
                // .responsive.recalc();
        }

        // initializeSelect2();


    });
});
$(document).ready(function () {
    // Initialize Select2 for all elements with class 'select2-initialize' or 'select-init' on page load
    initializeSelect2();

    // Handle tab switch to initialize Select2 for dynamically loaded tabs
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        initializeSelect2();
    });

    // Function to initialize Select2
    function initializeSelect2() {
        // Check and initialize for both classes
        $('.select2-initialize, .select-init').each(function () {
            if (!$(this).hasClass('select2-hidden-accessible')) { // Avoid reinitializing
                $(this).select2({
                    placeholder: $(this).data('placeholder') || "Select an option",
                    allowClear: $(this).data('allow-clear') !== undefined ? $(this).data('allow-clear') : true,
                    width: $(this).data('width') || '100%', // Custom width from data-width or default 100%
                    dropdownAutoWidth: true,
                    multiple: $(this).attr('multiple') !== undefined
                });
            }
        });
    }

    // Optional: Handle dynamic updates if Select2 elements are added later
    $(document).on('select2:open', function (e) {
        var $select = $(e.target);
        if ($select.hasClass('select2-initialize') || $select.hasClass('select-init')) {
            $select.data('select2').$container.addClass('select2-container-custom');
        }
    });
});
$(".table-notice-boards").length > 0 ? noticeBoardsDatatable() : "";
function noticeBoardsDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "type", name: "type" },
        { data: "message", name: "message" },
        { data: "send_via", name: "send_via" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-notice-boards";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

$(".table-notice-boards-templates").length > 0 ? noticeBoardsTemplateDatatable() : "";
function noticeBoardsTemplateDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "message", name: "message", className: "truncate-message" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-notice-boards-templates";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

$(".table-installment").length > 0 ? installmentDatatable() : "";
function installmentDatatable(...values) {
    let data = [];
    data["column"] = [
        { data: "id", name: "id" },
        { data: "name", name: "name" },
        { data: "created_at", name: "created_at" },
        { data: "status", name: "status" },
        { data: "action", name: "action" }
    ];

    data["table_id"] = "table-installment";

    if ($("." + data["table_id"]).length > 0) {
        table(data);
    }
}

function table(data) {
    _ajax_table = $(data["table_id"]);
    let ajaxUrl = _ajax_table.data("ajax-url");
    if (!ajaxUrl) {
        console.error("AJAX URL is missing!");
        return;
    }

    if ($.fn.DataTable.isDataTable(data["table_id"])) {
        console.error("DataTable is already initialized, destroying the existing instance.");

        // _ajax_table.DataTable().destroy();
        _ajax_table.DataTable().clear().destroy();
    }

    _ajax_table.css('width', '100%')
    _ajax_table.DataTable({
        // "paging": true,
        // "searching": true,
        "responsive": true,
        "ordering": true,
        "info": true,
        // "scrollX": true,

        "lengthMenu": [5, 10, 25, 50],
        "pageLength": 10,
        "language": {
            // "search": "Search...",
            "lengthMenu": "Show _MENU_ Rows Per Page",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "paginate": {
                "previous": "Previous",
                "next": "Next"
            }
        },
        "serverSide": true, // Enable server-side processing
        "ajax": {
            "url": ajaxUrl, // Replace with your server-side script URL
            // "dataSrc": ''
            // "type": "POST", // Use POST or GET based on your server
            // "data": function (d) {
            //     // Add custom data to send to the server if needed
            //     // d contains DataTables parameters (e.g., start, length, search)
            // }
        },
        "columns": data["column"]
    });

    // console.log(ajaxUrl);
    // _ajax_table.DataTable({
    //     processing: true,
    //     serverSide: true,
    //     ajax: ajaxUrl,
    //     // lengthChange: true,
    //     pageLength: 25,
    // 	scrollX: true,
    //     columns: data["column"],
    // columnDefs: [
    //     { targets: 'no-sort', orderable: false },
    //     { targets: [-1], orderable: false }
    // ],
    // buttons: [
    //     {
    //         extend: 'copyHtml5',
    //         text: '<i class="far fa-copy"></i>',
    //         titleAttr: 'Copy',
    //         exportOptions: { columns: ':visible' }
    //     },
    //     {
    //         extend: 'excelHtml5',
    //         text: '<i class="fa fa-file-excel"></i>',
    //         titleAttr: 'Excel',
    //         exportOptions: { columns: ':visible' }
    //     },
    //     {
    //         extend: 'csvHtml5',
    //         text: '<i class="fa fa-file-alt"></i>',
    //         titleAttr: 'CSV',
    //         exportOptions: { columns: ':visible' }
    //     },
    //     {
    //         extend: 'pdfHtml5',
    //         text: '<i class="fa fa-file-pdf"></i>',
    //         titleAttr: 'PDF',
    //         footer: true,
    //         exportOptions: { columns: ':visible' }
    //     },
    //     {
    //         extend: 'print',
    //         text: '<i class="fa fa-print"></i>',
    //         titleAttr: 'Print',
    //         footer: true,
    //         exportOptions: { columns: ':visible' }
    //     },
    //     {
    //         extend: 'colvis',
    //         text: '<i class="fas fa-columns"></i>',
    //         titleAttr: 'Columns',
    //         postfixButtons: ['colvisRestore']
    //     }
    // ]
    // });
}


// payroll salary allowances remove
$("#add_new_allowance").on('click', '.removeAL', function () {
    $(this).parent().parent().remove();
    payrollCheckSum();
});

// payroll salary add more deduction
function add_more_deduction() {
    var add_new = $('<div class="row"><div class="col-md-6 mt-md"> <input class="form-control" name="deduction_name[]" placeholder="Name Of Deductions" type="text">\n\
	</div><div class="col-md-4 mt-md"> <input class="deduction form-control" name="deduction_value[]" placeholder="Amount" type="number"></div>\n\
	<div class="col-md-2 mt-md text-right"><button type="button" class="btn btn-danger removeDE"><i class="fas fa-times"></i> </button></div></div>');
    $("#add_new_deduction").append(add_new);
}

// payroll salary deduction remove
$("#add_new_deduction").on('click', '.removeDE', function () {
    $(this).parent().parent().remove();
    payrollCheckSum();
});

function payrollCheckSum() {
    var sum = 0;
    var deduc = 0;
    $(".salary").each(function () {
        sum += $(this).val() ? parseFloat($(this).val()) : 0;
    });

    $(".deduction").each(function () {
        deduc += $(this).val() ? parseFloat($(this).val()) : 0;
    });

    $("#total_allowance").val(sum);
    $("#total_deduction").val(deduc);

    var net_salary = 0;
    var basic = $('#basic_salary').val() ? parseFloat($('#basic_salary').val()) : 0;

    net_salary = (basic + sum) - deduc;
    $("#net_salary").val(net_salary);
    $("#v_basic_salary").val(basic);
}

// event modal showing
function viewEvent(id) {
    $.ajax({
        url: base_url + "event/getDetails",
        type: 'POST',
        data: {
            event_id: id
        },
        success: function (data) {
            $('#ev_table').html(data);
            mfp_modal('#modal');
        }
    });
}

function ajaxModal(url) {
    // show ajax response on request success
    $.ajax({
        url: url,
        success: function (data) {
            $.magnificPopup.open({
                items: {
                    src: data,
                    type: 'inline',
                },
                fixedContentPos: false,
                fixedBgPos: true,
                overflowY: 'auto',
                closeBtnInside: true,
                preloader: false,
                midClick: true,
                removalDelay: 400,
                mainClass: 'my-mfp-zoom-in',
                modal: true
            });
        }
    });
}

// modal with css animation
function mfp_modal(data) {
    $.magnificPopup.open({
        items: {
            src: data,
            type: 'inline',
        },
        fixedContentPos: true,
        fixedBgPos: true,
        overflowY: 'auto',
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 400,
        mainClass: 'my-mfp-zoom-in',
        modal: true
    });
}

$(document).ready(function () {
    $(".whatsapp-button").on("click", function () {
        $('.whatsapp-popup').toggleClass('open');
    });

    $(".whatsapp-agent").on("click", function () {
        go_to_whatsapp($(this).attr('data-number'));
    });

    function go_to_whatsapp(number, text = "") {
        var WhatsAppUrl = 'https://web.whatsapp.com/send';
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            WhatsAppUrl = 'https://api.whatsapp.com/send';
        }
        var url = WhatsAppUrl + '?phone=' + number;
        if (text !== "") {
            url += '&text=' + text;
        }
        var win = window.open(url, '_blank');
        win.focus();
    }

    //  add more global subjects
    function updateButtons() {
        var formGroups = $('#add_new_btn .form-group');
        formGroups.each(function (index) {
            var colDiv = $(this).find('div.col-md-2');
            if (formGroups.length === 1) {
                colDiv.html('<a href="javascript:void(0);" class="btn btn-primary btn-sm add">+</a>');
            } else if (index === formGroups.length - 1) {
                colDiv.html('<a href="javascript:void(0);" class="btn btn-danger btn-sm remove mr-2">-</a><a href="javascript:void(0);" class="btn btn-primary btn-sm add">+</a>');
            } else {
                colDiv.html('<a href="javascript:void(0);" class="btn btn-danger btn-sm remove">-</a>');
            }
        });
    }
    $("#add_new_btn").on('click', '.add', function () {

        var newFormGroup = $('#add_new_btn .form-group');

        if (newFormGroup?.length == 15) {
            toaster("You can exist limit of add items", 'danger');
            return;

        }

        newFormGroup = newFormGroup.first().clone();
        newFormGroup.find('input').val('');
        newFormGroup.find('div.col-md-2').html('<a href="javascript:void(0);" class="btn btn-danger btn-sm remove">-</a>');
        newFormGroup.find('.error').html('')
        $('#add_new_btn').append(newFormGroup);
        updateButtons()
    });

    $("#add_new_btn").on('click', '.remove', function () {
        $(this).closest('.form-group').remove();
        updateButtons();
    });

    if ($('#add_new_btn')) {
        updateButtons();
    }

});
