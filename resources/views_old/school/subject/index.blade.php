<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <section class="panel">
        <div class="tabs-custom">

            <div class="tab-content">


                <div class=" " id="student">
                    
                    <div class="container">
                        
                        <form action="#" method="POST">
                                <table class="table table-bordered" id="routeTable">
                                    <thead class="">
                                        <tr>
                                            {{-- <th>#</th> --}}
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
                                            <tr >

                                                <td>{{ @$subject_row->subject->name ?? '' }}
                                                </td>
                                                <td style="width: 170px;">
                                                    <select name="subject_type[{{ $subject_id }}][]" id=""
                                                        class="form-control">
                                                        <option value="1" selected>COMPULSARY</option>
                                                        <option value="2" @selected(@$setData->first()->type && $setData->first()->type === '2')>OPTIONAL
                                                        </option>
                                                    </select>


                                                </td>
                                                <td> <select name="assign_class[{{ $subject_id }}][]" id=""
                                                        class="select2-initialize form-control" style="width: 100%;"
                                                        required multiple="multiple">
                                                        <option value="" data-section-id="">Select Class</option>
                                                        @foreach ($assign_class as $class_row)
                                                            @php
                                                                $is_selected = $setData->contains(function ($item) use (
                                                                    $class_row,
                                                                ) {
                                                                    return $item['class_id'] ===
                                                                        $class_row['class_id'] &&
                                                                        $item['section_id'] ===
                                                                            $class_row['section_id'];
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
                                </table>

                            </form>
                        </div>
                        {{-- <div class="container">
                            <div class="row">
                                <!-- First Column -->
                                <div class="col-md-2">
                                    <span>Class Name</span>
                                </div>
                                <!-- Second Column -->
                                <div class="col-md-2">
                                    Type
                                </div>
                                <div class="col-md-6">
                                    Choose Class
                                </div>

                                <div class="col-md-2">
                                    Action
                                </div>
                            </div>
                            <br>
                            @foreach ($assign_subject as $subject_row)
                                @php
                                    $subject_id = $subject_row->subject->id ?? '';
                                    $setData = $assign_subject_get->where('subject_id', $subject_id);

                                @endphp
                                <div class="row">
                                    <div class="col-md-2">
                                        <span>{{ @$subject_row->subject->name ?? '' }}</span>
                                    </div>
                                    <div class="col-md-2">
                                        <select name="subject_type[{{ $subject_id }}][]" id=""
                                            style="width: 50px;">
                                            <option value="1" selected>COMPULSARY</option>
                                            <option value="2" @selected(@$setData->first()->type && $setData->first()->type === '2')>OPTIONAL</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <select name="assign_class[{{ $subject_id }}][]" id=""
                                            class="select2-initialize" style="width: 200%;" required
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
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-success  submit-assign-class"
                                            data-action="{{ route('subjects.create') }}"
                                            style="margin-right: 10px;">Save</button>
                                    </div>
                                </div>
                                <br>
                            @endforeach


                        </div> --}}
                        {{-- </form> --}}


                </div>


            </div>
        </div>

    </section>
</x-app-layout>
