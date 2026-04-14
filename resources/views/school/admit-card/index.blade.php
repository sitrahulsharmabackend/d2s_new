<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    @include('layouts.breadcrumbs')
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


    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <!-- <div class="heading-layout1">
                        <div class="item-title">
                            <h3>Admit Card</h3>
                        </div>
                    </div> -->

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="class_id">Class<span class="text-danger">*</span></label>
                            <select class="form-control change_data dropdown-n" width="100%" name="class_id" id="class_id">
                                <option value="">Select</option>
                                @foreach (collect($assign_class) ?? [] as $class_row)
                                    <option value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] }}">
                                        {{ $class_row['class_section_name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="exam_name">Exam Name<span class="text-danger">*</span></label>
                            <select class="form-control change_data dropdown-n" data-ajax-url="" width="100%" name="exam_name"
                                id="exam_name">
                                <option value="">Select</option>
                                @foreach ($assign_exam as $row)
                                    @if (@$row->exam->name)
                                        <option value="{{ $row->exam->id }}">{{ $row->exam->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-none">
                            <button class="form-control btn btn-success  btn-sm open-fees-modal modal-trigger" data-ajax-url="{{ route('admit-card.ajax') }}" name="search"
                                id="search">Search
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive" id="mapping_data">

                    </div>


                </div>
            </div>
        </div>
    </div>

    @include('school.subject.modal')


</x-app-layout>
