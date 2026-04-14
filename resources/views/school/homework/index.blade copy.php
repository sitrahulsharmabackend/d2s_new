<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <section class="panel">
        <div class="tabs-custom">

            <div class="tab-content">


                <div class=" " id="student">
                    <form></form>
                    <form action="#" method="POST">
                        <div class="container">
                            <div class="row">
                                <!-- First Column -->
                                <div class="col-md-6">
                                    <div class="form-group form-inline" style="margin-top: 0px;">
                                        <label class="control-label" style="margin-right: 10px;">Select Class</label>
                                        <select class="form-control select2-initialize textclear" data-action="1"
                                            name="Class" style="width: 70%;" required>
                                            <option value="" data-section-id="" selected>Select Class</option>
                                            @foreach ($assign_class as $class_row)
                                            <option value="{{ $class_row['class_id']."_".$class_row['section_id'] }}"
                                                >
                                                {{ $class_row['class_section_name'] }}
                                            </option>
                                        @endforeach
                                        </select>
                                    </div>
                                </div>
                                                                <!-- Second Column -->
                                <div class="col-md-4">
                                    <div class="form-group form-inline" style="margin-top: 0px;">
                                        <label class="control-label" style="margin-right: 10px;">Select Date</label>
                                        <input type="date" class="form-control textclear"
                                            name="Date"  style="width: 70%;" value="{{ now()->format('Y-m-d') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                        <button type="button" class="btn btn-success btn-block submit-ajax" data-action="{{ route('homework.subjects') }}" value="1" data-value="search" style="margin-right: 10px;">Search</button>
                                </div>


                            </div>
                            <br>

                            <div class="row inner_html">


                            </div>
                            <br>
                            <div class="row submit_btn" style="display: none">
                                <div class="col-md-2 col-md-offset-3">
                                    <button type="button"  class="submit_btn btn btn-success btn-block submit-ajax"
                                        data-action="{{ route('homework.create') }}" name="submit"
                                        value="2">Save </button>
                                </div>
                            </div>

                        </div>
                    </form>


                </div>


            </div>
        </div>

    </section>
</x-app-layout>
