$(function () {
    let $data_table = $('.details-table').data();
    let $data_modal = $('.details-modal').data();
    let $form = '#form_ajax';

    let ajaxUrl = $data_table.ajax_url;

    let modal = new bootstrap.Modal($(`.${$data_modal.modal}`)[0], {
        keyboard: false,
        backdrop: 'static'
    });
    let table = $(`.data_ajax`).DataTable({
        processing: true,
        serverSide: true,
        ajax: ajaxUrl,
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name' },
            { data: 'state_name',name: 'state.name' },
            { data: 'created' },
            { data: 'status' },
            { data: 'actions', orderable: false, searchable: false }
        ]
    });

    $('.details-modal').click(() => {
        $('form').removeClass('is-invalid');
        $('.error').html('');
        $('#id').val('');
        $($form)[0].reset();
        modal.show();
    });

    $(function () {
        $('#form_ajax').validate({
            rules: {
                name: { required: true, minlength: 3 },
                state_id: { required: true}
            },
            messages: {
                state_id: {
                    required: "State name is required.",
                },
                name: {
                    required: "City name is required.",
                    minlength: "City name must be at least 3 characters."
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("id") === "name") {
                    error.appendTo(".error_name");
                } else if (element.attr("id") === "state_id") {
                    error.appendTo(".error_state_id");
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function (form) {
                let id = $('#id').val();
                let url = id ? $data_modal.ajax_url + `/${id}` : $data_modal.ajax_url;
                let method = id ? 'PUT' : 'POST';
                $.ajax({
                    type: method,
                    url: url,
                    data: $(form).serialize() + '&_token=' + $('meta[name="csrf-token"]').attr('content'),
                    success: (resp) => {
                        if (resp.status) {
                            modal.hide();
                            table.ajax.reload(null, false); // ✅ Auto reload DataTable
                        }
                    }
                });
            }
        });

        // Trigger validation on custom button click
        $('#formSubmit').click(function () {
            $('#form_ajax').submit();
        });
    });

    $(document).on('click', '.edit', function () {
        $('form').removeClass('is-invalid');
        $('.error').html('');

        let id = $(this).data('id');
        $.get(`${$data_modal.ajax_url}/${id}/edit`, resp => {
            if (!resp.status) {
                toaster(resp.msg, 'success');
                return;
            }
            let data = resp.data.city;
            $('#id').val(data.id);
            $('#name').val(data.name);
            $('#state_id').val(data.state_id);
            modal.show();
        });
    });

    $(document).on('click', '.delete', function () {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "Delete this city!",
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
                            toaster(resp.msg, 'error');
                            return;
                        } else {
                            toaster(resp.msg, 'success');
                        }
                        table.ajax.reload(null, false)
                    } // ✅ Auto reload
                });
            }
        });
    });
});
