<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    
    <style>
        .modal-header,
        .modal-footer {
            position: sticky;
            background: #fff;
            z-index: 1055;
        }

        .modal-header {
            top: 0;
        }

        .modal-footer {
            bottom: 0;
        }

        .modal-body {
            overflow-y: auto;
            max-height: calc(100vh - 140px);
        }

        label {
            font-weight: 500;
        }
    </style>
    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
        <div class="item-title">
            <button type="button" data-module="subjects"
                class="btn btn-success btn-sm open-modal modal-trigger primary-btn-n" data-id="" id="addNew">
                <i class="fas fa-plus"></i> Add
            </button>
        </div>
    </div>

    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">

                    <div class="basic-tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tab1" role="tab" aria-selected="true">Subject Assign To Class</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab2" role="tab" aria-selected="false">Subject Mapping to student</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                                <div class="heading-layout1">
                                    <!-- <div class="item-title">
                                        <h3>Subject Assign Class</h3>
                                    </div> -->
                                    
                                </div>
                
                                <div class="row mb-3">
                
                                    <div class="col-md-6">
                                        <label for="class_id_filter">Class<span class="text-danger">*</span></label>
                                        <select class="form-control filter2 dropdown-n" width="100%" name="class_id_filter"
                                            id="class_id_filter">
                                            <option value="">Select</option>
                                            @foreach (collect($assign_class)->unique('class_id')->values() ?? [] as $class_row)
                                                <option value="{{ $class_row['class_id'] }}">
                                                    {{ $class_row['class_name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="subject_id_filter">Subject<span class="text-danger">*</span></label>
                                        <select class="form-control filter2 dropdown-n" width="100%" name="subject_id_filter"
                                            id="subject_id_filter">
                                            <option value="">Select</option>
                                            @foreach ($assign_subject ?? [] as $subject_row)
                                                <option value="{{ $subject_row->subject->id ?? '' }}">
                                                    {{ @$subject_row->subject->name ?? '' }}
                                                </option>
                                            @endforeach
                                        </select>
                
                                    </div>
                                </div>
                
                                <div class="table-responsive">
                
                                    <table class="table display data_ajax text-nowrap details-table"
                                        data-filter2="class_id_filter,subject_id_filter" data-method-type="POST" data-id=""
                                        id="table_ajax" data-ajax_url="{{ route('subjects.ajax') }}">
                                        <thead>
                                            <tr id="table_column">
                                                <th width="50" data-name="DT_RowIndex" data-orderable="false"
                                                    data-searchable="false">Sl</th>
                                                <th data-name="subject" data-orderable="false" data-searchable="false">Subject</th>
                                                <th data-name="type" data-orderable="false" data-searchable="false">Type</th>
                                                <th data-name="exam_type" data-orderable="false" data-searchable="false">exam Type
                                                </th>
                                                <th data-name="class" data-orderable="false" data-searchable="false">Class</th>
                                                <th data-name="action" data-orderable="false" data-searchable="false">action</th>
                                            </tr>
                                        </thead>
                                    </table>
                
                                    {{-- <form action="#" method="POST"> --}}
                                    {{-- <table class="table table-bordered" id="routeTable">
                                            <thead class="">
                                                <tr>
                                                    <th>Class Name</th>
                                                    <th>Type</th>
                                                    <th>Choose Class</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($assign_subject as $subject_row)
                                                    @php
                                                        $subject_id = $subject_row->subject->id ?? '';
                                                        $setData = $assign_subject_get->where('subject_id', $subject_id);
                
                                                    @endphp
                                                    <tr>
                                                        <td>{{ @$subject_row->subject->name ?? '' }}
                                                        </td>
                                                        <td style="width: 170px;">
                                                            <select name="subject_type[{{ $subject_id }}][]" id=""
                                                                class="form-control dropdown-n">
                                                                <option value="1" selected>COMPULSARY</option>
                                                                <option value="2" @selected(@$setData->first()->type && $setData->first()->type === '2')>OPTIONAL
                                                                </option>
                                                            </select>
                
                
                                                        </td>
                                                        <td> <select name="assign_class[{{ $subject_id }}][]" id=""
                                                                class="select2 form-control dropdown-n" style="width: 100%;" required
                                                                multiple="multiple">
                                                                <option value="" data-section-id="">Select Class</option>
                                                                @foreach ($assign_class as $class_row)
                                                                    @php
                                                                        $is_selected = $setData->contains(function ($item) use (
                                                                            $class_row,
                                                                        ) {
                                                                            return $item['class_id'] === $class_row['class_id'] &&
                                                                                $item['section_id'] === $class_row['section_id'];
                                                                        });
                                                                    @endphp
                
                                                                    <option @selected($is_selected)
                                                                        value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] }}">
                                                                        {{ $class_row['class_section_name'] }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-success  submit-assign-class"
                                                                data-action="{{ route('subjects.create') }}"
                                                                style="margin-right: 10px;">Save</button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table> --}}
                
                                    {{-- </form> --}}
                                </div>
                                
                            </div>
                            <div class="tab-pane fade" id="tab2" role="tabpanel">
                                <div class="row">
                            
                                    <div class="col-12-xxxl col-12">
                                        <div class="card height-auto">
                                            <!-- <div class="heading-layout1">
                                                <div class="item-title">
                                                    <h3>Subject Mapping to student</h3>
                                                </div>
                                            </div> -->
                        
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="class_id_mapping">Class<span class="text-danger">*</span></label>
                                                    <select class="form-control dropdown-n" data-ajax-url="{{ route('subjects.classOptional') }}" width="100%" name="class_id_mapping" id="class_id_mapping">
                                                        <option value="">Select</option>
                                                        @foreach (collect($assign_class)->unique('class_id')->values() ?? [] as $class_row)
                                                            <option value="{{ $class_row['class_id'] }}">
                                                                {{ $class_row['class_name'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                        
                                            <div class="table-responsive" id="mapping_data">
                        
                                            </div>
                                        </div>
                                    </div>
                                </div>                                
                            </div>
                        </div>

                    </div>



                </div>
            </div>
        </div>
    </div>

    <script>
        $(function() {
            ClassTable.init();
        });
    </script>
    @include('school.subject.modal')

    <script>
        // function initializeSelect2() {
        //     setTimeout(function() {
        //         $(".select2").each(function() {
        //             if ($(this).data('select2')) {
        //                 $(this).select2("destroy");
        //             }
        //             $(this).select2({
        //                 placeholder: "Select an option",
        //                 allowClear: true,
        //                 width: "100%",
        //             });
        //         });
        //     }, 100);

        // }
        // initializeSelect2();
        // $('.submit-assign-class').on('click', function(e) {
        //     let formData = new FormData();
        //     let btn = $(this);
        //     e.preventDefault();
        //     let row = $(this).closest("tr");

        //     row.find("select").each(function() {
        //         let name = $(this).attr("name");
        //         let value = $(this).val();
        //         formData.append(name, value);
        //     });

        //     //
        //     $.ajax({
        //         url: $(this).attr("data-action"),
        //         type: "POST",
        //         data: formData,
        //         processData: false,
        //         contentType: false,
        //         beforeSend: function() {
        //             btn.prop("disabled", true).text("Loading...");
        //         },
        //         success: function(data) {
        //             $(".error").html("");
        //             if (data.status) {
        //                 toaster(data.message, "success");
        //                 // setTimeout(() => {
        //                 //     location.reload();
        //                 // }, 2000);
        //             } else if (data.status == "access_denied") {
        //                 window.location.href = base_url + "dashboard";
        //             } else {
        //                 toaster(data.message, "error");
        //             }
        //         },
        //         complete: function() {
        //             btn.prop("disabled", false).text("Save");
        //         },
        //         error: function() {
        //             btn.prop("disabled", false).text("Save");
        //         },
        //     });
        // })
    </script>


</x-app-layout>
