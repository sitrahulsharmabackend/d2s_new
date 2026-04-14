(function ($) {
    'use strict';

    $(document).ready(function () {

        window.base_url = window.base_url || '';
        let flag_update = false;


        if ($('#page').val() == 'exam-marks') {
            initializeModalComponents2();
        }

        $(document).on('change', '.filters', function () {
            if (window.ClassTable?.reload) ClassTable.init();

        })


        $('#class_filter').change(function () {
            classByExam($(this).val() ?? '_')
        });



        $(document).on('click', '.delete-btn', function () {
            let msg = "Delete this!";
            let title = "Are you sure?";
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
                        url: $(this).data('ajax_url'),
                        data: { _token: $('meta[name="csrf-token"]').attr('content') },
                        success: (resp) => {
                            if (!resp.status) {
                                toaster(resp.msg, 'error');
                                return;
                            } else {
                                toaster(resp.msg, 'success');
                            }
                            if (window.ClassTable?.reload) ClassTable.reload();
                            else setTimeout(() => location.reload(), 800);
                        } // ✅ Auto reload
                    });
                }
            });
        });

        // =====================================================
        // 🔹 OPEN MODAL (Reusable for any module)
        // =====================================================
        $(document).on('click', '.open-modal', function () {
            const $btn = $(this);
            const url = $btn.data('ajax-url');
            const title = $btn.data('modal-title') || '';

            const $modal = $('#right-slide-modal');
            const $modalBody = $modal.find('.modal-body');

            $('#modalTitle').text(title);
            $modalBody.html(`
                <div class="text-center p-3">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p>Loading form...</p>
                </div>
            `);
            $modal.modal('show');

            $.get(url)
                .done(function (html) {
                    $modalBody.html(html);
                    initializeModalComponents();
                })
                .fail(function () {
                    $modalBody.html('<div class="alert alert-danger">Failed to load form.</div>');
                });
        });

        // =====================================================
        // 🔹 SUBMIT FORM (AJAX)
        // =====================================================
        $(document).on('click', '#formSubmit', function () {
            const $form = $('#right-slide-modal form');
            if (!$form.length) return;

            var isValid = true;
            var subjectClassesMap = {};
            // Loop through each row and validate the class selections
            $('#form-container.add_more').each(function () {
                var index = $(this).index();
                var subjectId = $(this).find('.subject-select').val();
                var selectedClasses = $(this).find('.class-select').val();

                if (subjectId && selectedClasses) {
                    // Check if the selected classes are valid for the subject
                    var validClasses = subjectClassesMap[index].validClasses || [];
                    var invalidClasses = selectedClasses.filter(function (classId) {
                        return !validClasses.includes(classId);
                    });

                    if (invalidClasses.length > 0) {
                        isValid = false;

                        toastr.error('Invalid class selection for Subject ID ' + subjectId);
                        return false;  // Stop the loop and prevent form submission
                    }
                }
            });


            $form.find('input, textarea, select').removeClass('is-invalid');
            $form.find('.error').remove();

            const formData = new FormData($form[0]);
            const action = $form.attr('action');
            const method = $form.find('input[name="_method"]').val() || $form.attr('method') || 'POST';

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
                        if (window.ClassTable?.reload) ClassTable.reload();
                        else setTimeout(() => location.reload(), 800);
                    } else {
                        if (res.message) {

                            toastr.error(res.message ?? 'Something Went wrong.')
                        }

                    }
                },
                error: function (xhr) {
                    $('#formSubmit').prop('disabled', false).text('Save');
                    toastr.error(xhr.responseJSON?.message || 'Something went wrong.');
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


        function classByExam(value = '') {
            var elm = $('#class_id')
            if (value == '') {
                value = elm.val();
            }


            var is_edit = $('#edit_form').length > 0;

            var $selected = $('#exam_id');
            if ($('#page').val() == 'exam-marks') {

                $('.add_more').html('<tr><td colspan="3">No data Found</td></tr>');
                $('#formSubmit').hide();
            }else if ($('#edit_max_marks').length > 0) {
                 $selected = $('#exam_id')
                elm = $('#class_id');
            } else {
                $selected = $('#exam_filter')
                elm = $('#class_filter');
            }

            $selected.html('<option value="">Select</option>');


            if (!value) {
                return;
            }

            let parts = value.split('_');

            let class_id = parts[0]; // first
            let section_id = parts[1];

            if (class_id) {
                $.ajax({
                    url: elm.data('ajax-url'),
                    type: "GET",
                    data: { class_id: class_id, section_id: section_id },
                    success: function (res) {
                        if (res.status) {
                            var hidden_exam_id = '';
                            if (is_edit) {
                                hidden_exam_id = $('#hidden_exam_id').val() ?? '';
                            }

                            $.each(res.data ?? [], function (key, value) {
                                var selected = hidden_exam_id == value.id ? 'selected' : ""
                                $selected.append(
                                    '<option value="' + value.id + '"' + selected + '>' + value.name + '</option>'
                                );
                            });
                            console.log($selected)
                            if (is_edit) {

                                $selected.trigger('change')
                            }

                        }
                    }
                });
            }
        }
        // =====================================================
        // 🔹 Initialize Modal Components
        // =====================================================
        function initializeModalComponents() {

            $('#formSubmit').hide();
            var is_edit = $('#edit_form');


            $('#class_id').change(function () {
                classByExam()
            });



            if (is_edit) {
                classByExam($('#hidden_class_id').val())
            }

            // Exam → Subject
            $('#exam_id').change(function () {
                let elm = $('#exam_id');
                let exam_id = elm.val();

                let value = $('#class_id').val();
                $('.add_more').html('<tr><td colspan="3">No data Found</td></tr>');
                $('#formSubmit').hide();

                let parts = value.split('_');

                let class_id = parts[0]; // first
                let section_id = parts[1];
                if (exam_id && class_id) {
                    $.ajax({
                        url: elm.data('ajax-url'),
                        type: "GET",
                        data: {
                            exam_id: exam_id,
                            id: $('#edit_form').val() ?? '',
                            class_id: class_id,
                            section_id: section_id
                        },
                        beforeSend: function () {
                            $('.add_more').html('<tr><td colspan="3">loading....</td></tr>');

                        },
                        success: function (res) {
                            if (res.status) {
                                $('.add_more').html(res.data);
                            } else {
                                $('.add_more').html('<tr><td colspan="3">Something went wrong</td></tr>');
                            }
                            if (res.is_show) {

                                $('#formSubmit').show();
                            }
                        }, error: function (res) {
                            $('.add_more').html('<tr><td colspan="3">Something went wrong</td></tr>');

                        }
                    });
                }
            });

            // initializeSelect2($context);

        }


        function initializeModalComponents2() {

            $('#formSubmit').hide();
            $("#max_marks").val(0)
            $(".max_marks").hide()


            $('#class_id').change(function () {
                classByExam()
            });

            function classByExam(value = '') {
                var elm = $('#class_id')
                if (value == '') {
                    value = elm.val();
                }

                $('#exam_id').html('<option value="">Select</option>');
                $('#subject_id').html('<option value="">Select</option>');
                $('.inner_html').html('<tr><td colspan="5" class="text-center">No Data Found</td></tr>');
                $('#formSubmit').hide();
                $("#max_marks").val(0)
                $(".max_marks").hide()



                if (!value) {
                    return;
                }

                let parts = value.split('_');

                let class_id = parts[0]; // first
                let section_id = parts[1];

                if (class_id) {
                    $.ajax({
                        url: elm.data('ajax-url'),
                        type: "GET",
                        data: { class_id: class_id, section_id: section_id },
                        success: function (res) {
                            if (res.status) {
                                $.each(res.data ?? [], function (key, value) {
                                    $('#exam_id').append(
                                        '<option value="' + value.id + '">' + value.name + '</option>'
                                    );
                                });
                            }
                        }
                    });
                }
            }


            // Exam → Subject
            $('#exam_id').change(function () {
                $('#formSubmit').hide();
                $("#max_marks").val(0)
                $(".max_marks").hide()

                let elm = $('#exam_id');
                let exam_id = elm.val();

                let value = $('#class_id').val();
                $('#subject_id').html('<option value="">Select</option>');
                $('.inner_html').html('<tr><td colspan="5" class="text-center">No Data Found</td></tr>');


                let parts = value.split('_');

                let class_id = parts[0]; // first
                let section_id = parts[1];
                if (exam_id && class_id) {
                    $.ajax({
                        url: elm.data('ajax-url'),
                        type: "GET",
                        data: {
                            exam_id: exam_id,
                            id: '',
                            is_subject: true,
                            class_id: class_id,
                            section_id: section_id
                        },
                        beforeSend: function () {

                        },
                        success: function (res) {
                            if (res.status) {
                                $('#subject_id').append(res.data);

                            }
                        }, error: function (res) {

                        }
                    });
                }
            });


            // Exam → Subject
            $('#subject_id').change(function () {
                let elm = $('#subject_id');
                let subjects = elm.val();
                $('#formSubmit').hide();
                $("#max_marks").val(0)
                $(".max_marks").hide()


                let exam_id = $('#exam_id').val();
                let value = $('#class_id').val();
                $('.inner_html').html('<tr><td colspan="5" class="text-center">No Data Found</td></tr>');

                let parts = value.split('_');

                let class_id = parts[0]; // first
                let section_id = parts[1];


                if (subjects) {
                    let parts_subjects = subjects.split('_');

                    let subject_id = parts_subjects[0]; // first
                    let subject_type = parts_subjects[1];



                    $.ajax({
                        url: elm.data('ajax-url'),
                        type: "POST",
                        data: {
                            exam_id: exam_id,
                            subject_id: subject_id,
                            subject_type: subject_type,
                            class_id: class_id,
                            section_id: section_id
                        },
                        beforeSend: function () {
                            $('.inner_html').html('<tr><td colspan="5" class="text-center">Loading...</td></tr>');

                        },
                        success: function (res) {
                            if (res.status) {
                                $('.inner_html').html(res.data);
                                $(".max_marks").show()
                                $("#max_marks").val(res.max_marks)
                                if (res.is_show) {
                                    $('#formSubmit').show();
                                }

                            }
                        }, error: function (res) {
                            $('.inner_html').html('<tr><td colspan="5" class="text-center">Something went wrong</td></tr>');

                        }
                    });
                }
            });


            $('#formSubmit').on('click', function () {
                let $btn = $(this);
                $btn.prop('disabled', true).text('Saving...');
                let data = {
                    class_id: $('#class_id').val(),
                    exam_id: $('#exam_id').val(),
                    subject_id: $('#subject_id').val(),
                    students: {},
                    student_type: {}
                };

                // collect marks & types
                $('.inner_html tr').each(function () {
                    let studentInput = $(this).find('input[name^="students"]');
                    let typeSelect = $(this).find('select[name^="student_type"]');

                    if (studentInput.length) {
                        let id = studentInput.attr('name').match(/\d+/)[0]; // extract student_id
                        data.students[id] = studentInput.val() || 0;
                    }

                    if (typeSelect.length) {
                        let id = typeSelect.attr('name').match(/\d+/)[0];
                        data.student_type[id] = typeSelect.val() || 1;
                    }
                });
                console.log(data)

                $.ajax({
                    url: $btn.attr('data-ajax-url'),
                    type: "POST",
                    data: data,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (res) {
                        if (res.status) {
                            toaster(res.message, 'success');
                            setTimeout(() => {
                                location.reload();
                            }, 300)
                        } else {
                            toaster(res.message, 'error');
                        }

                    },
                    error: function (err) {
                        // console.error(err);
                        // alert('Something went wrong!');
                    },
                    complete: function () {
                        // Enable button again after AJAX completes
                        setTimeout(() => {

                            $btn.prop('disabled', false).text('Save');
                        }, 500)

                    }
                });
            });

        }


        // =====================================================
        // 🔹 Helper Functions
        // =====================================================
        function initializeSelect2($context) {
            $context.find(".select2").each(function () {
                const $this = $(this);
                if ($this.data('select2')) $this.select2("destroy");
                $this.select2({
                    placeholder: "Select an option",
                    // allowClear: true,
                    width: "100%",
                    height: "100%"
                });
            });
        }


    });
})(jQuery);
