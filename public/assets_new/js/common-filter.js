(function ($) {
    'use strict';

    $(document).on('change', '.ajax-change', function () {

        let $this  = $(this);
        let value  = $this.val();
        let url    = $this.data('ajax-url');
        let target = $($this.data('target'));
        let remove = $($this.data('remove'));
        let type   = $this.data('type'); // select | html
        let param  = $this.data('param');
        let extra  = $this.data('extra-param');

        if (remove && remove.length) {
            remove.html('');
        }

        console.log('test')

        if (!value || !url || !target.length) {
            return;
        }

        // Reset target
        if (type === 'select') {
            target.html('<option value="">Select</option>');
        } else {
            target.html('');
        }

        let data = {};
        data[param] = value;

        // Extra param support
        if (extra) {
            let extraEl = $(extra);
            if (extraEl.length && extraEl.val()) {
                data[extraEl.attr('id')] = extraEl.val();
            }
        }

        $.ajax({
            url: url,
            type: 'GET',
            data: data,
            success: function (res) {

                if (type === 'select') {
                    $.each(res, function (i, row) {
                        target.append(
                            '<option value="' + row.id + '">' + row.name + '</option>'
                        );
                    });
                } else {
                    target.html(res);
                }
            }
        });
    });

})(jQuery);
