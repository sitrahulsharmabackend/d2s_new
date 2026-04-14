<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        {{ strpos($title, 'Edit') !== false ? str_replace('Edit', '', $title) : str_replace('Create', '', $title) }}
                        List</a>
                </li>
                {{-- @if (strpos($title, 'Edit') !== false)
                <li class="">
                    <a href="#edit" data-toggle="tab"><i class="far fa-edit"></i>
                        {{ strpos($title, 'Edit') !== false ? $title : 'Create ' . $title }}</a>
                </li>

            @endif --}}
                <li class="">
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i> {{ 'Create ' . $title }}</a>
                </li>
                <li class="">
                    <a href="#assign" data-toggle="tab"><i class="far fa-forward"></i> {{ 'Assign School' }}</a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-installment"
                            data-ajax-url = "{{ route('installment.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane " id="create">
                    <form></form>
                      <div class="form-section">
                        <form action="{{ route('installment.store') }}#create"
                            class="form-horizontal form-bordered  frm-submit" enctype="multipart/form-data"
                            method="post" accept-charset="utf-8">
                            @csrf

                            <div id="add_new_btn">
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Name <span class="required">*</span></label>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" autofocus name="name[]"
                                            value="{{ old('name[0]') }}" required/>
                                        <span class="error">
                                            @error('name.0')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-md-2">
                                        <a href="javascript:void(0);" class="btn btn-primary btn-sm add-btn add">+</a>
                                    </div>
                                </div>
                            </div>

                            <footer class="panel-footer mt-lg">
                                <div class="row">
                                    <div class="col-md-2 offset-md-3">
                                        <button type="submit" class="btn btn-success" name="submit"
                                            value="save">
                                            <i class="fas fa-plus-circle"></i> Save
                                        </button>
                                    </div>
                                </div>
                            </footer>
                        </form>
                    </div>
                </div>

                <div class="tab-pane " id="assign">
                     <div class="form-section">
                        <form action="{{ route('installment.assign') }}#assign"
                            class="form-horizontal form-bordered validate" enctype="multipart/form-data" method="post"
                            accept-charset="utf-8">
                            @csrf

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Assign School</label>
                                <div class="col-md-6">
                                    <select class="form-control change-ajax select2-initialize"
                                        data-ajax-url-select="{{ route('installment.installment_by_school') }}"
                                        data-target-class="init-assigns" name="school" required>
                                        <option value="">Select</option>
                                        @foreach ($School ?? [] as $e)
                                            <option value="{{ $e->id }}" @selected(old('school') == $e->id)>
                                                {{ $e->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="error">
                                        @error('school')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Assign Installment</label>
                                <div class="col-md-9">
                                    <select class="form-control replace-html select2-initialize init-assigns"
                                        name="assign[]" multiple="multiple">
                                    </select>
                                    <span class="error">
                                        @error('assign')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                            </div>

                            <footer class="panel-footer mt-lg">
                                <div class="row">
                                    <div class="col-md-2 offset-md-3">
                                        <button type="submit" class="btn btn-success" name="submit"
                                            value="save">
                                            <i class="fas fa-plus-circle"></i> Save
                                        </button>
                                    </div>
                                </div>
                            </footer>
                        </form>
                    </div>
                  
                </div>


            </div>
        </div>
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Installment</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="" class="validate" enctype="multipart/form-data" method="post">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="modal-name" class="control-label">Name:</label>
                                <input type="text" class="form-control" name="name" id="modal-name"
                                    required="">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </section>
   
</x-app-layout>
