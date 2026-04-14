$(function () {

    /** 🔹 Format date helper */
    function formatDate(date) {
        const options = {
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        };
        return new Date(date).toLocaleString('en-US', options).replace(',', '');
    }

    /** 🔹 Grab attributes */
    let $data_table = $('.details-table').data();
    let $data_modal = $('.details-modal').data();
    let ajaxUrl = $data_table.ajax_url;
    let $form = '#form_ajax';

    /** 🔹 Bootstrap modal init */
    let modal = new bootstrap.Modal($(`.${$data_modal.modal}`)[0], {
        keyboard: false,
        backdrop: 'static'
    });

    /** 🔹 DataTable init */
    let table = $('.data_ajax').DataTable({
        processing: true,
        serverSide: true,
        ajax: ajaxUrl,
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name' },
            { data: 'ordinal_name' },
            { data: 'roman_name' },
            { data: 'cardinal_name' },
            {
                data: 'created_at',
                render: function (data) {
                    return formatDate(data);
                }
            },
            { data: 'status' },
            { data: 'actions', orderable: false, searchable: false }
        ]
    });

    /** 🔹 Open modal (add new) */
    $('.details-modal').click(() => {
        $('#id').val('');
        $($form)[0].reset();
        $($form).find('.text-danger').text('');
        $($form).find('.form-control').removeClass('is-invalid');
        modal.show();
    });

    /** 🔹 Validate + AJAX submit */
    $('#form_ajax').validate({
        rules: {
            name: { require_from_group: [1, ".class-field"] },
            ordinal_name: { require_from_group: [1, ".class-field"] },
            roman_name: { require_from_group: [1, ".class-field"] },
            cardinal_name: { require_from_group: [1, ".class-field"] }
        },
        messages: {
            name: { require_from_group: "At least one field is required." },
            ordinal_name: { require_from_group: "At least one field is required." },
            roman_name: { require_from_group: "At least one field is required." },
            cardinal_name: { require_from_group: "At least one field is required." }
        },
        errorPlacement: function (error, element) {
            let id = element.attr('id');
            error.appendTo(`.error_${id}`);
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function (form) {
            let id = $('#id').val();
            let url = id ? `${$data_modal.ajax_url}/${id}` : $data_modal.ajax_url;
            let method = id ? 'PUT' : 'POST';

            $.ajax({
                type: method,
                url: url,
                data: $(form).serialize() + '&_token=' + $('meta[name="csrf-token"]').attr('content'),
                success: (resp) => {
                    if (resp.status) {
                        toastr.success(resp.msg || 'Saved successfully!');
                        modal.hide();
                        table.ajax.reload(null, false);
                    } else {
                        toastr.error(resp.msg || 'Error saving.');
                    }
                },
                error: (xhr) => {
                    if (xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, (f, m) => {
                            $(`.error_${f}`).text(m[0]);
                            $(`[name="${f}"]`).addClass('is-invalid');
                        });
                    }
                }
            });
        }
    });


    /** 🔹 Trigger form submit */
    $('#formSubmit').click(() => $('#form_ajax').submit());
    // $(document).on('click','#formAssignSubmit',() => $('#form-assign').submit());

    $(document).on('click','#formAssignSubmit',() => 
        $.ajax({
            type: "POST",
            url: $('#form-assign').attr('action'),
            data: $('#form-assign').serialize(),
            success: function (resp) {
                if (resp.status) {
                    toastr.success(resp.msg || 'Assigned successfully!');
                    // reset form
                    $('.select2').val(null).trigger('change');
                } else {
                    toastr.error(resp.message || 'Something went wrong.');
                }
            },
            error: function (xhr) {

                if (xhr.status === 422) {

                    $('.text-danger').text('');
                    $('.is-invalid').removeClass('is-invalid');

                    $.each(xhr.responseJSON.errors, function (field, messages) {

                        if (field === "assign") {
                            $('.error-assign').text(messages[0]);
                        } else {
                            $('.error-' + field).text(messages[0]);
                        }

                        $('[name="' + field + '"]').addClass('is-invalid');
                    });
                }
            }
        }) );

    /** 🔹 Edit action */
    $(document).on('click', '.edit', function () {
        let id = $(this).data('id');
        $.get(`${$data_modal.ajax_url}/${id}/edit`, resp => {
            if (!resp.status) {
                toastr.error(resp.msg);
                return;
            }
            let data = resp.data.row;
            $('#id').val(data.id);
            $('#name').val(data.name);
            $('#ordinal_name').val(data.ordinal_name);
            $('#roman_name').val(data.roman_name);
            $('#cardinal_name').val(data.cardinal_name);
            $($form).find('.text-danger').text('');
            $($form).find('.form-control').removeClass('is-invalid');
            modal.show();
        });
    });

    /** 🔹 Delete action */
    $(document).on('click', '.delete', function () {
        let id = $(this).data('id');
        let msg = $(this).data('msg') || "Delete this record?";
        let title = $(this).data('title') || "Are you sure?";

        Swal.fire({
            title: title,
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'DELETE',
                    url: `${$data_modal.ajax_url}/${id}`,
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: (resp) => {
                        if (!resp.status) {
                            toastr.error(resp.msg);
                            return;
                        }
                        toastr.success(resp.msg);
                        table.ajax.reload(null, false);
                    }
                });
            }
        });
    });
});
