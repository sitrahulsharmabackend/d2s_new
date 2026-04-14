<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
    </div>

    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body">

                    <!-- <h4 class="mb-4">School CMS Content Management</h4> -->

                    <div id="schoolContentAccordion" class="basic-tab">
                        <ul class="nav nav-tabs" role="tablist">

                            <li class="nav-item">
                                <a class="nav-link active show" data-toggle="tab" href="#tab1" role="tab" aria-selected="true">
                                    Administrator Notice
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link fees_class_btn" data-toggle="tab" href="#tab2" role="tab" aria-selected="false">
                                    School Timing
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab3" role="tab" aria-selected="false">
                                    Prayer
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab4" role="tab" aria-selected="false">
                                    School Uniform
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab5" role="tab" aria-selected="false">
                                    Fees Structure
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab6" role="tab" aria-selected="false">
                                    Transport
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab7" role="tab" aria-selected="false">
                                    Rules & Regulations
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab8" role="tab" aria-selected="false">
                                    School Desk Information
                                </a>
                            </li>

                        </ul>

                        <!-- Tab Content -->
                            <div class="tab-content mt-3">
                                {{-- Administrator Notice --}}
                                <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                                     <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="administrator">

                                        <div class="form-group">
                                            <label>Content</label>
                                            <textarea name="content" class="form-control editor" rows="8">
                                                {{ $info['administratorHtml'] ?? '' }}
                                            </textarea>
                                        </div>

                                        <button type="submit" class="primary-btn-n btn-sm">
                                        Save
                                        </button>

                                    </form>
                                </div>

                                {{-- School Timing --}}
                                <div class="tab-pane fade" id="tab2" role="tabpanel">
                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="school_timing">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $info['schoolTiming'] ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>
                                </div>

                                {{-- Prayer --}}
                                <div class="tab-pane fade" id="tab3" role="tabpanel">
                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="prayer">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $info['prayer'] ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>
                                </div>

                                {{-- School Uniform --}}
                                <div class="tab-pane fade" id="tab4" role="tabpanel">
                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="uniform">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $info['uniform'] ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>
                                </div>

                                {{-- Fees Structure --}}
                                <div class="tab-pane fade" id="tab5" role="tabpanel">
                                   <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="fees">

                                        <textarea name="content" class="form-control  w-100 editor" rows="12">
                                            {{ $info['feesStructure'] ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>
                                </div>

                                {{-- Transport --}}
                                <div class="tab-pane fade" id="tab6" role="tabpanel">
                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="transport">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $info['vehicle'] ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>
                                </div>

                                {{-- Rules --}}
                                <div class="tab-pane fade" id="tab7" role="tabpanel">
                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="rules">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $info['rules'] ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>
                                </div>

                                {{-- School Desk --}}
                                <div class="tab-pane fade" id="tab8" role="tabpanel">
                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="school_desk">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $info['schoolDeskInformation'] ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>
                                </div>

                            </div>






                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
        
            $('.editor').each(function(){
                CKEDITOR.replace(this, {
                     width: '60%',
                     height: 400
                });
            });
                    

        });
    </script>

</x-app-layout>