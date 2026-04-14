<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <div class="dashboard-content-one">

        <!-- Breadcubs Area Start Here -->
        @include('layouts.breadcrumbs')

        <!-- Admit Form Area Start Here -->
        <div class="card height-auto">
            <div class="card-body">
                <!-- <div class="heading-layout1">
                    <div class="item-title">
                        <h3>Homework Management</h3>
                    </div>

                </div> -->
                <form class="new-added-form">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-12 form-group">
                            <label>Class*</label>
                            <select class="form-control select2 textclear dropdown-n" data-action="1" name="Class">
                                <option value="" data-section-id="" selected>Select Class</option>
                                @foreach ($assign_class as $class_row)
                                    <option value="{{ $class_row['class_section_id'] }}">
                                        {{ $class_row['class_section_name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-4 col-lg-6 col-12 form-group">
                            <label>Date *</label>
                            <input type="date" placeholder="dd/mm/yyyy" name="Date" class="form-control textclear input-n"
                                data-position="bottom right" required>
                        </div>
                        <div class="col-xl-2 col-lg-6 col-12 form-group d-flex align-items-center ">
                            <label class="mg-t-8"></label>
                            <button type="submit"
                                class="btn-fill-lg primary-btn-n btn-gradient-yellow btn-hover-bluedark  submit-ajax w-100"
                                style="margin-top:25px" data-action="{{ route('homework.subjects') }}" value="1"
                                data-value="search">Search</button>

                        </div>

                        {{-- <div class="col-lg-6 col-12 form-group">
                            <label>Short BIO</label>
                            <textarea class="textarea form-control textarea-n" name="message" id="form-message" cols="10" rows="5"></textarea>
                        </div>
                        <div class="col-lg-6 col-12 form-group">
                            <label>Short BIO</label>
                            <textarea class="textarea form-control textarea-n" name="message" id="form-message" cols="10" rows="5"></textarea>
                        </div> --}}

                    </div>
                    <div class="row inner_html">
                    </div>
                    <div class="row submit_btn">
                        <div class="col-12 form-group mg-t-8 submit_btn" style="display: none">
                            <button type="submit"
                                class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark submit-ajax"
                                data-action="{{ route('homework.create') }}" name="submit" value="2">Save</button>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
