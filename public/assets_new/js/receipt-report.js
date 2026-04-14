$(document).ready(function () {

    $('#table_ajax').on('draw.dt', function () {

        var table = $('#table_ajax').DataTable();
        var total = 0;

        table.rows({ page: 'current' }).every(function () {

            var data = this.data();

            var amount = data.collect_amount ?? 0;

            amount = amount.toString().replace(/[^0-9.-]+/g, "");

            total += parseFloat(amount) || 0;

        });

        $('#footer_total').html(total.toFixed(2));

    });

});