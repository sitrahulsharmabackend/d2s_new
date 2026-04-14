<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        {{ strpos($title, 'Edit') !== false ? str_replace('Edit', '', $title) : str_replace('Create', '', $title) }}
                        List</a>
                </li>
                @if (strpos($title, 'Edit') !== false)
                    <li class="">
                        <a href="#edit" data-toggle="tab"><i class="far fa-edit"></i>
                            {{ strpos($title, 'Edit') !== false ? $title : 'Create ' . $title }}</a>
                    </li>
                    <li class="">
                        <a href="#assign" data-toggle="tab"><i class="far fa-forward"></i> {{ 'Assign School' }}</a>
                    </li>
                @endif
                <li class="">
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i> {{ 'Create session' }}</a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-session"
                            data-ajax-url = "{{ route('session.index') }}"> <!---table-export--->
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
                <div class="tab-pane " id="edit">
                    <div class="form-section">
                        <form
                            action="{{ isset($id) ? route('session.update', $session->id) : route('session.store') }}#edit"
                            class="form-horizontal form-bordered validate" enctype="multipart/form-data" method="post"
                            accept-charset="utf-8">
                            @csrf
                            @if (isset($id))
                                @method('PUT')
                            @endif

                            <div id="">
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label">Name <span class="required">*</span></label>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" autofocus name="name"
                                            value="{{ old('name', isset($session) ? $session->name : '') }}" />
                                        <span class="error">
                                            @error('name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-success" name="submit" value="save">
                                            <i class="fas fa-plus-circle"></i> Save </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

                <div class="tab-pane " id="create">
                    <div class="form-section">
                        <form action="{{ route('session.store') }}#create"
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

                        <form action="{{ isset($id) ? route('session.assign', $session->id) : '#' }}#assign"
                            class="form-horizontal form-bordered validate" enctype="multipart/form-data" method="post"
                            accept-charset="utf-8">
                            @csrf
                            @if (isset($id))
                                @method('PUT')
                            @endif
                            <div class="form-group row">
                                <label class="col-md-3 control-label">Assign School </label>
                                <div class="col-md-6">
                                    <select class="form-control select2-initialize" autofocus name="assign[]"
                                        multiple="multiple">
                                        @foreach ($School ?? [] as $e)
                                            <option value="{{ $e->id }}" @selected(in_array($e->id, old('assign', isset($session) ? $session->sessionAssignSchool->pluck('school_id')->toArray() : [])))>
                                                {{ $e->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="error">
                                        @error('assign')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-success" name="submit" value="save">
                                        <i class="fas fa-plus-circle"></i> Save </button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        </div>
    </section>

</x-app-layout>
