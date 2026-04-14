$(function () {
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
            {
                data: 'created_at',
                render: function (data) {
                    let date = new Date(data);  // Convert string to Date object
                    return formatDate(date);  // Format the date
                }
            },
            { data: 'status' },
            { data: 'actions', orderable: false, searchable: false }
        ]
    });

    $('.details-modal').click(() => {
        $('#id').val('');

        modal.show();
        if($($form)) $($form)[0]?.reset();
    });

    $(function () {
        $('#form_ajax').validate({
            rules: {
                name: { required: true }
            },
            messages: {
                name: {
                    required: "Name is required.",
                    minlength: "Name must be at least 3 characters."
                }
            },
            errorPlacement: function (error, element) {
                if (element.attr("id") === "name") {
                    error.appendTo(".error_name");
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
                console.log("Submit handler triggered");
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
                        } else {
                            $('.error_name').html(resp.msg)
                        }
                    }
                });
            }
        });

        // Trigger validation on custom button click
        $('#formSubmit').click(function () {
            // console.log('clik')
            $('#form_ajax').submit();
        });
    });

    $(document).on('click', '.edit', function () {
        let id = $(this).data('id');
        $.get(`${$data_modal.ajax_url}/${id}/edit`, resp => {
            if (!resp.status) {
                toaster(resp.msg, 'error');
                return;
            }
            let data = resp.data.row;
            $('#id').val(data.id);
            $('#name').val(data.name);
            modal.show();
        });
    });

    $(document).on('click', '.delete', function () {
        let id = $(this).data('id');
        let msg = $(this).data('msg') || "Delete this!";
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
