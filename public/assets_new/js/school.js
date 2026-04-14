(function ($) {
    'use strict';

    $(document).ready(function () {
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
    let ajaxUrl = $data_table.ajax_url;
    let $data_modal = $('.details-modal').data();


 let table = $('.data_ajax').DataTable({
        processing: true,
        serverSide: true,
        ajax: ajaxUrl,
         columns:[
            { data:'DT_RowIndex', orderable:false, searchable:false },
            { data:'name' },
            { data:'user_name',name: 'user.username' },
            { data:'contact_no' },
             { data: 'state_name',name: 'state.name' },
            { data:'city_name' ,name: 'city.name' },
            // { data:'created_at', render: d => formatDate(d) },
            { data:'status' },
            { data:'actions', orderable:false, searchable:false }
        ]
    });


        // =============== Open Modal ===============
        $(document).on('click', '.open-modal', function () {
            const modalDialog = document.querySelector('.modal.right-slide-modal .modal-dialog');
  modalDialog.style.maxWidth = '1200px';
            const id = $(this).data('id');
            const url = id ? base_url + '/admin/school/' + id + '/edit' : base_url + '/admin/school/create';
            const title = id ? 'Edit School' : 'Add School';

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal').modal('show');
            console.log(url)
            $.get(url, function (html) {
                // console.log()
                $('#right-slide-modal .modal-body').html(html);
                $('.dropify').dropify();

                initPluginsInsideModal();
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

         $(document).on('click', '.open-permission-modal', function () {
            const modalDialog = document.querySelector('.modal.right-slide-modal .modal-dialog');
            modalDialog.style.maxWidth = '450px';
            const id = $(this).data('id');
            const url =  base_url + '/admin/school/' + id + '/permission';
            const title ='Assign Permisssion';

            $('#modalTitle').text(title);
            $('#right-slide-modal .modal-body').html('<div class="text-center p-3"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading form...</p></div>');
            $('#right-slide-modal').modal('show');
            console.log(url)
            $.get(url, function (html) {
                // console.log()
                $('#right-slide-modal .modal-body').html(html);
                // $('.dropify').dropify();

                // initPluginsInsideModal();
            }).fail(function () {
                $('#right-slide-modal .modal-body').html('<div class="alert alert-danger">Failed to load form.</div>');
            });
        });

        // =============== Submit Form ===============
        $(document).on('click', '#formSubmit', function () {
            const $form = $('#right-slide-modal form');
            if ($form.length === 0) return;

            const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method = $form.find('input[name="_method"]').val() || $form.attr('method');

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
                        const message = res?.msg ?? res?.message ?? 'School saved successfully!';
                        toastr.success(message);
                        table.ajax.reload(null, false);
                        // refresh DataTable if available
                    }
                    else {
                        const errors = res?.error_details || {};
                        $('.error').remove();
                        for (let field in errors) {
                            const input = $(`[name="${field}"]`);
                            if (input.length) {
                                input.after(`<span class="error text-danger">${errors[field][0]}</span>`);
                            }
                        }
                    }
                },

                error: function (xhr) {
                    $('#formSubmit').prop('disabled', false).text('Save');
                    const errors = xhr.responseJSON?.errors || {};
                    $('.error').remove();
                    for (let field in errors) {
                        const input = $(`[name="${field}"]`);
                        if (input.length) {
                            input.after(`<span class="error text-danger">${errors[field][0]}</span>`);
                        }
                    }
                }
            });
        });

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
                    type: 'POST',
                    url: $(this).data('action'),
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
        // =============== Reinit Plugins ===============
        function initPluginsInsideModal() {

        function generateUsername() {
            let code = document.getElementById('code').value.trim();
            let usernameField = document.getElementById('username');

            if (code !== '' && usernameField.value.trim() === '') {
                let random = Math.floor(1000 + Math.random() * 9000);
                usernameField.value = code + 'A' + random;
            }

            // usernameField.readOnly = true;
        }

        generateUsername();
        document.getElementById('code').addEventListener('input', function () {
            generateUsername();
        });

            //get city
            $('#state').on('change', function () {

                var val = this.value;
                var action = $(this).data('action');
                getCity(val, action);
            });


            const getCity = (elm, action) => {
                if (elm) {
                    $('#city').html('');
                    $.post(action, { state_id: elm }, function (RES) {
                        if (RES.status == true) {
                            var html = '<option value="">Select City</option>';
                            $.each(RES.data, function (k, v) {
                                html += '<option value="' + v.id + '">' + v.name + '</option>';
                            });

                            $('#city').html(html);
                            var cty = $('#cty').val();
                            if (cty) {
                                $('#city option[value=' + cty + ']').attr('selected', 'selected');
                            }
                        }
                    })
                }
            }
            if ($('#state').val()) {
                var action = $('#state').data('action');
                getCity($('#state').val(), action);
            }
        }

        // =============== Clear Modal on Close ===============
        $('#right-slide-modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-body').html('');
            $('#formSubmit').prop('disabled', false).text('Save');
        });
    });
})(jQuery);
