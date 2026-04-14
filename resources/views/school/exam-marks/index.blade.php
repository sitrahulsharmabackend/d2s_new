<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <input type="hidden" id="page" value="exam-marks">
    @include('layouts.breadcrumbs')
    <div class="row">

        <div class="col-12-xxxl col-12">
            <div class="card height-auto">
                <div class="card-body">
                    <div class="heading-layout1">
                        <!-- <div class="item-title">
                            <h3>List</h3>
                        </div> -->
                        <div class="item-title">
                            {{-- <button type="button" data-modal-title="Exam Max Marks"
                                class="btn  btn-success btn-sm open-modal modal-trigger "
                                data-ajax-url="{{ route('exam-max-marks.create') }}" data-id="" id="addNew">
                                <i class="fas fa-plus"></i> Add
                            </button> --}}


                        </div>
                    </div>
                    <div class="row ">
                        <div class="form-group col-md-3">
                            <label for="class_id">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="class_id"
                                data-ajax-url="{{ route('exam-max-marks.getExamsByClass') }}" class="form-control  dropdown-n">
                                <option value="">Select</option>
                                @foreach ($assign_class ?? [] as $class_row)
                                    <option value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] ?? 0 }}"
                                        data-section-id="{{ $class_row['section_id'] }}">
                                        {{ $class_row['class_section_name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="exam_id">Exam <span class="text-danger">*</span></label>
                            <select name="exam_id" data-ajax-url="{{ route('exam-max-marks.getExamsBySubject') }}"
                                id="exam_id" class="form-control  dropdown-n">
                                <option value="">Select </option>

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="subject_id">Subject <span class="text-danger">*</span></label>
                            <select name="subject_id" data-ajax-url="{{ route('exam-marks.ajax') }}" id="subject_id"
                                class="form-control  dropdown-n">
                                <option value="">Select </option>

                            </select>
                        </div>

                         <div class="form-group col-md-3 max_marks">
                            <label for="max_marks">Max Marks Assigned</label>
                            <input name="max_marks" id="max_marks"
                                class="form-control  input-n" value="" readonly>
                        </div>



                    </div>

                    <div class="table-responsive">
                        <table class="table display data_ajax text-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Roll No</th>
                                    <th>Student Name</th>
                                    <th>Obtain Marks</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody class="inner_html">
                                <tr>
                                    <td colspan="5" class="text-center">No Data Found</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td><button type="button" class="footer-btn primary-btn-n"
                                            data-ajax-url="{{ route('exam-marks.store') }}"
                                            id="formSubmit">Save</button>
                                    </td>
                                    <td colspan="4"></td>

                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
