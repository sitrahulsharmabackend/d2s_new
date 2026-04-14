<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <div class="d-flex justify-content-between align-items-center">
        @include('layouts.breadcrumbs')
    </div>

    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body">

                    <h4 class="mb-4">School CMS Content Management</h4>

                    <div id="schoolContentAccordion">

                        {{-- Administrator Notice --}}
                        <div class="card mb-2">
                            <div class="card-header" id="headingAdmin">
                                <h5 class="mb-0">
<button class="btn btn-link font-weight-bold" data-toggle="collapse" data-target="#collapseAdmin">
Administrator Notice
</button>
</h5>
                            </div>

                            <div id="collapseAdmin" class="collapse show" data-parent="#schoolContentAccordion">
                                <div class="card-body">

                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="administrator">

                                        <div class="form-group">
                                            <label>Content</label>
                                            <textarea name="content" class="form-control editor" rows="8">
                                                {{ $administratorHtml ?? '' }}
                                            </textarea>
                                        </div>

                                        <button type="submit" class="primary-btn-n btn-sm">
                                        Save
                                        </button>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- School Timing --}}
                        <div class="card mb-2">
                            <div class="card-header">
                                <h5 class="mb-0">
<button class="btn btn-link font-weight-bold collapsed" data-toggle="collapse" data-target="#collapseTiming">
School Timing
</button>
</h5>
                            </div>

                            <div id="collapseTiming" class="collapse" data-parent="#schoolContentAccordion">
                                <div class="card-body">

                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="school_timing">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $schoolTiming ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- Prayer --}}
                        <div class="card mb-2">
                            <div class="card-header">
                                <h5 class="mb-0">
<button class="btn btn-link font-weight-bold collapsed" data-toggle="collapse" data-target="#collapsePrayer">
Prayer
</button>
</h5>
                            </div>

                            <div id="collapsePrayer" class="collapse" data-parent="#schoolContentAccordion">
                                <div class="card-body">

                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="prayer">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $prayer ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- School Uniform --}}
                        <div class="card mb-2">
                            <div class="card-header">
                                <h5 class="mb-0">
<button class="btn btn-link font-weight-bold collapsed" data-toggle="collapse" data-target="#collapseUniform">
School Uniform
</button>
</h5>
                            </div>

                            <div id="collapseUniform" class="collapse" data-parent="#schoolContentAccordion">
                                <div class="card-body">

                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="uniform">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $uniform ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- Fees Structure --}}
                        <div class="card mb-2">
                            <div class="card-header">
                                <h5 class="mb-0">
<button class="btn btn-link font-weight-bold collapsed" data-toggle="collapse" data-target="#collapseFees">
Fees Structure
</button>
</h5>
                            </div>

                            <div id="collapseFees" class="collapse" data-parent="#schoolContentAccordion">
                                <div class="card-body">

                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="fees">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $feesStructure ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- Transport --}}
                        <div class="card mb-2">
                            <div class="card-header">
                                <h5 class="mb-0">
<button class="btn btn-link font-weight-bold collapsed" data-toggle="collapse" data-target="#collapseTransport">
Transport
</button>
</h5>
                            </div>

                            <div id="collapseTransport" class="collapse" data-parent="#schoolContentAccordion">
                                <div class="card-body">

                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="transport">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $vehicle ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- Rules --}}
                        <div class="card mb-2">
                            <div class="card-header">
                                <h5 class="mb-0">
<button class="btn btn-link font-weight-bold collapsed" data-toggle="collapse" data-target="#collapseRules">
Rules & Regulations
</button>
</h5>
                            </div>

                            <div id="collapseRules" class="collapse" data-parent="#schoolContentAccordion">
                                <div class="card-body">

                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="rules">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $rules ?? '' }}
                                        </textarea>

                                        <button type="submit" class="primary-btn-n btn-sm">Save</button>

                                    </form>

                                </div>
                            </div>
                        </div>

                        {{-- School Desk --}}
                        <div class="card mb-2">
                            <div class="card-header">
                                <h5 class="mb-0">
<button class="btn btn-link font-weight-bold collapsed" data-toggle="collapse" data-target="#collapseDesk">
School Desk Information
</button>
</h5>
                            </div>

                            <div id="collapseDesk" class="collapse" data-parent="#schoolContentAccordion">
                                <div class="card-body">

                                    <form action="{{ route('school.info') }}" id="cms-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="school_desk">

                                        <textarea name="content" class="form-control editor" rows="6">
                                            {{ $schoolDeskInformation ?? '' }}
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
    </div>

    {{-- CKEditor --}}
    <script>
        $(document).ready(function(){
        
            $('.editor').each(function(){
                CKEDITOR.replace(this);
            });
                    

        });
    </script>

</x-app-layout>