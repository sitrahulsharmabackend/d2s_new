<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <style>
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        .custom-table td {
            padding: 10px;
            vertical-align: middle;
        }

        .custom-table label {
            display: block;
            font-weight: bold;
        }

        /* .custom-table input {
            text-align: center;
        } */
    </style>


    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        {{ strpos($title, 'Edit') !== false ? str_replace('Edit', '', $title) : str_replace('Create', '', $title) }}
                        List</a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-school-section"
                            data-ajax-url = "{{ route('school.section.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Class</th>
                                    <th>Section</th>
                                    <th>Total Student</th>
                                    <th>Active Student</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
        </div>
    </section>
</x-app-layout>
