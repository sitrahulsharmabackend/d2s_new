(function ($) {
    'use strict';

    $(document).ready(function () {

        function initializeSelect2() {

            $(".select2").each(function () {

                const $this = $(this);

                if ($this.data('select2')) {
                    $this.select2('destroy');
                }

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

                $('.select2').on('select2:select select2:unselect', function () {
                    $(this).select2('close');
                    $(this).select2('open');
                });
            });

        }

        window.editPermissions = {
          school:{
             student:{access:["add","delete"]},
             class:{access:["view","edit"]},
             section:{access:["add"]}
          }
        }

        function initEditPermissions(){

            if(!window.editPermissions) return;

            Object.keys(window.editPermissions).forEach(function(management,index){

                if(index > 0){
                    // $('.add-management').trigger('click');
                }

                let block = $('.permission-block').eq(index);

                block.find('.management-change').val(management);

            });

        }

        let permissionIndex = 1;

        // ADD MANAGEMENT BLOCK
        $(document).on('click', '.add-management', function () {

            let block = $('.permission-block:first').clone();
            // reset checkboxes
            block.find('input[type="checkbox"]').prop('checked', false);
            
            // reset selects
            block.find('select').val('');

            // destroy select2 from clone
            block.find('.select2').each(function(){
                if ($(this).data('select2')) {
                    $(this).select2('destroy');
                }
            });

            block.find('.select2').val(null);
            
            block.find('select, input').each(function () {
                let name = $(this).attr('name');
                if (name) {
                    name = name.replace(/\[\d+\]/, '[' + permissionIndex + ']');
                    $(this).attr('name', name);
                }
            });
            // add block on top
            $('#permission-wrapper').append(block);

            permissionIndex++;
            initializeSelect2();

             // block.find('.management-change').trigger('change');

        });


        // REMOVE MANAGEMENT BLOCK
        $(document).on('click', '.remove-management', function () {

            if ($('.permission-block').length > 1) {
                $(this).closest('.permission-block').remove();
            }

        });

        $(document).on('change','.management-change',function(){

            console.log(window.editPermissions);
            let management = $(this).val();
            let url = $(this).data('ajax-url');
            let block = $(this).closest('.permission-block'); // current block

            $.ajax({
                url: url,
                type: "POST",
                data: {management:management},
                beforeSend:function(){

                    block.find('.permission-row').remove();

                    block.append(`
                        <div class="row permission-row loader-row">
                            <div class="col-md-12 text-center p-3">
                                <i class="fas fa-spinner fa-spin fa-2x"></i>
                                <p>Loading pages...</p>
                            </div>
                        </div>
                    `);

                },
                success:function(res){

                    let html = '';
                    let i = 0;

                    $.each(res.data,function(key,value){

                        let checkedAccess = window.editPermissions?.[management]?.[key]?.access ?? [];
                        let selectedClass = window.editPermissions?.[management]?.[key]?.class ?? '';

                        let classOptions = '';

                         $.each(res.class,function(i,c){

                            let selected = selectedClass.includes(String(c.class_section_id)) ? 'selected' : '';

                            classOptions += `
                                <option value="${c.class_section_id}" ${selected}>
                                    ${c.class_section_name}
                                </option>
                            `;
                        });

                        html += `
                        <div class="row permission-row">

                            <div class="col-md-2 page-title">
                                ${value}
                                <input type="hidden" value="${key}" name="permission[${management}][${key}][page]">
                            </div>

                            <div class="col-md-6 form-row access">
                                <label>
                                    <input type="checkbox" name="permission[${management}][${key}][access][]"  ${checkedAccess.includes('view') ? 'checked':''} value="view"> view
                                </label>
                                <label>
                                    <input type="checkbox" name="permission[${management}][${key}][access][]"  ${checkedAccess.includes('add') ? 'checked':''} value="add"> create
                                </label>
                                <label>
                                    <input type="checkbox" name="permission[${management}][${key}][access][]"  ${checkedAccess.includes('edit') ? 'checked':''} value="edit"> edit
                                </label>
                                <label>
                                    <input type="checkbox" name="permission[${management}][${key}][access][]"  ${checkedAccess.includes('delete') ? 'checked':''} value="delete"> delete
                                </label>
                            </div>

                            <div class="col-md-2">
                                <select name="permission[${management}][${key}][class][]" multiple class="form-control select2 dropdown-n">
                                    ${classOptions}
                                </select>
                            </div>

                            <div class="col-md-2">
                                <select name="permission[${management}][${key}][other]" class="form-control dropdown-n">
                                    <option value="">Other</option>
                                </select>
                            </div>

                        </div>
                        `;

                        // i++;
                    });

                    // purani rows remove + new show
                     block.find('.loader-row').remove();
                    // block.find('.permission-row').remove();
                    block.append(html);
                    initializeSelect2();
                    // block.find('.management-change').trigger('change');
                }


            });

        });


        window.base_url = window.base_url || '';
        let flag_update = false;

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

                    // initEditPermissions()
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

            const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method =  $form.attr('method') || 'POST';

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

            // Toggle Student / Teacher Panel
            function initType() {
                if ($("#role_id").val() == 4) {
                    $(".subject_show").show();
                } else {
                    $(".subject_show").hide();
                }
            }


            $("select[name='role_id']").on("change", function () {
                initType();
            });
            initType();
            // Select2 Initialize

            // function initializeSelect2() {
            //     $(".select2").each(function () {
            //         const $this = $(this);
            //         if ($this.data('select2')) $this.select2("destroy");
            //         $this.select2({
            //             placeholder: "Select an option",
            //             allowClear: true,
            //             width: "100%"
            //         });
            //     });
            // }
            initializeSelect2();

            function initChanges()
            {
                // $('.management-change').each(function(){
                //     $(this).trigger('change');
                // });
            }

            initChanges();
        }



    });
})(jQuery);
