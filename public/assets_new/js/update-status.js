$(function () {
    $(document).on('click', '#status-update', function (e) {
        e.preventDefault();
        var id = $(this).data('id');
        var action = $(this).data('action');
        $.post(action, { id: id }, function (RES) {
            if (RES.status == true) {
                var button = $('a[data-id="' + id + '"]'); // Target the correct button by data-id attribute
                var span = button.find('span');
                var class_badge = span.hasClass('badge')

                if (RES.data.status == 1) {
                    if (class_badge) {
                        span.addClass('badge-success').removeClass('badge-danger');

                    } else {

                        span.addClass('bg-success').removeClass('bg-danger');
                    }
                    span.text('Active')
                } else {
                    if (class_badge) {
                        span.addClass('badge-danger').removeClass('badge-success');

                    } else {
                        span.addClass('bg-danger').removeClass('bg-success');
                    }
                    span.text('Inactive')
                }

                // Show a toast message
                toaster(RES.msg, RES.data.status == 1 ? 'success' : 'success');
            }
        })
    })
});
