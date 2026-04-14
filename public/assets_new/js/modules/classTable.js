const ClassTable = (function () {

    let defaultTableClass = '.data_ajax';


    // 👉 Public: set default table class (optional)
    function setTableClass(className) {
        if (className) {
            defaultTableClass = '.' + className.replace('.', '');
        }
    }
    // ✅ Private helper: date formatting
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

    // Private: build column definitions dynamically
    function buildColumns(tableClass = '.data_ajax') {
        let columns = [];

        $(`${tableClass} #table_column th`).each(function () {
            let name = $(this).data('name');
            let isOrderable = $(this).data('orderable') !== false;
            let isSearchable = $(this).data('searchable') !== false;

            // DT_RowIndex should not be sortable or searchable
            if (name === 'DT_RowIndex') {
                isOrderable = false;
                isSearchable = false;
            }

            // Handle date column formatting
            if (name === 'created_at') {
                columns.push({
                    data: name,
                    render: function (data) {
                        return formatDate(data);
                    },
                    orderable: isOrderable,
                    searchable: isSearchable
                });
            } else {
                columns.push({
                    data: name,
                    orderable: isOrderable,
                    searchable: isSearchable
                });
            }
        });

        return columns;
    }

    // Private: build column definitions dynamically
    function VisibleColumns(tableClass = '.data_ajax') {

        let columns = [];

        $(`${tableClass} #table_column th`).each(function () {

            let name = $(this).data('name');
            let title = $(this).data('title');
            let isOrderable = $(this).data('orderable') !== false;
            let isSearchable = $(this).data('searchable') !== false;
            let isVisible = $(this).data('visible') !== false;

            if (name === 'DT_RowIndex') {
                isOrderable = false;
                isSearchable = false;
            }

            let column = {
                data: name,
                title: title,
                orderable: isOrderable,
                searchable: isSearchable,
                visible: isVisible
            };

            if (name === 'created_at') {
                column.render = function (data) {
                    return formatDate(data);
                };
            }

            columns.push(column);

        });

        return columns;
    }

    // Private: initialize DataTable
    function initTable(tableClass = '.details-table', table = '.data_ajax') {
        let $table = $(tableClass);
        let ajaxUrl = $table.data('ajax_url');
        let filters = $table.data('filters') ?? '';
        let filters2 = $table.data('filter2') ?? '';




        if (!ajaxUrl) {
            console.error('❌ DataTables: ajax_url not found on .details-table element.');
            return;
        }

        // Destroy existing instance before reinit
        if ($.fn.DataTable.isDataTable(table)) {
            $(table).DataTable().clear().destroy();
        }

        // let columns = buildColumns(table); //without hide show
        let columns = VisibleColumns(table);
        console.log(columns)
        let obj = {};
        if (filters) {
            console.log($('#' + filters).find("option:selected").val())
            obj.class_id = $('#' + filters).find("option:selected").val();
        }

        if (filters2) {
            var filterNames = filters2.split(',');
            console.log(filterNames)
            filterNames?.forEach(function (filter) {
                console.log(filter)
                var selectedValue = $('#' + filter).find("option:selected").val() || $('#' + filter).val();
                console.log(selectedValue)

                if (selectedValue) {
                    obj[filter] = selectedValue;
                }
            });
        }

        console.log({ obj })
        // Initialize the DataTable
        // $(table).DataTable({
        //     processing: true,
        //     serverSide: true,
        //     autoWidth: false,  // prevents auto calculation, use container width
        //     width: "100%",
        //     ajax: ajaxUrl,
        //     ajax: {
        //         url: ajaxUrl,
        //         type: $(table).data('method-type') ?? 'GET',
        //         data: obj
        //     },
        //     columns: columns,
        //     dom: 'Blfrtip',
        //     buttons: [
        //         'copy', 'excel', 'pdf', 'csv',
        //     ]
        // });

        $(table).DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            width: "100%",
            pageLength: 50,
            ajax: {
                url: ajaxUrl,
                type: $(table).data('method-type') ?? 'GET',
                data: obj
            },

            columns: columns,

            dom: 'Blfrtip',

            buttons: [
                {
                    extend: 'colvis',
                    text: '<i class="fas fa-columns"></i> Columns',
                    collectionLayout: 'three-column'
                },
                {
                    extend: 'copy',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'excel',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdf',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'csv',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ]
        });
    }

    // ✅ Public: reload existing table
    function reload(tableClass = '.details-table', table = '.data_ajax') {
        if ($.fn.DataTable.isDataTable(table)) {
            $(table).DataTable().ajax.reload(null, false);
        } else {
            initTable(tableClass, table);
        }
    }

    // Expose public methods
    return {
        init: initTable,
        reload: reload
    };

})();

// Allow access globally (if needed)
window.ClassTable = ClassTable;
