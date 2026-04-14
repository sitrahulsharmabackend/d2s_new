<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <style>
        #create {
            border: none;
        }

        #create th,
        #create td {
            border: none;
        }
    </style>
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
                        <table class="table table-bordered table-hover table-condensed mb-none table-class"
                            data-ajax-url = "{{ route('class.index') }}"> <!---table-export--->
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
                    <form action="{{ route('class.store') }}#create" class="validate frm-class-create"
                        enctype="multipart/form-data" method="post" accept-charset="utf-8">
                        @csrf
                        <div class="container mt-4">
                            <table class="table" id="create">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Ordinal Name</th>
                                        <th>Roman Name</th>
                                        <th>Cardinal Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="add_new_btn_class">
                                    <tr>
                                        <td>
                                            <input type="text" class="form-control" placeholder="Enter Class"
                                                autofocus name="name[]" value="" />
                                            <span class="error"></span>
                                        </td>
                                        <td> <input type="text" class="form-control"
                                                placeholder="1st, 2nd, 3rd, 4th..." autofocus name="ordinal_name[]"
                                                value="" />
                                            <span class="error"></span>
                                        </td>
                                        <td> <input type="text" class="form-control" placeholder="I, II, III, IV..."
                                                autofocus name="roman_name[]" value="" />
                                            <span class="error"></span>
                                        </td>
                                        <td> <input type="text" class="form-control" placeholder="First, Second..."
                                                autofocus name="cardinal_name[]" value="" />
                                            <span class="error"></span>
                                        </td>
                                        <td class="add-edit-btn"><a href="javascript:void(0);"
                                                class="btn btn-primary btn-sm add mb-1">+</a></td>
                                    </tr>
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-success mt-3 " id="saveBtn">Save</button>
                        </div>

                    </form>

                </div>

                {{-- assign classes --}}
                <div class="tab-pane" id="assign">
                    <div class="container mt-4">
                        <form action="{{ route('class.assign') }}#assign" class="frm-class-assign"
                            enctype="multipart/form-data" method="post" accept-charset="utf-8">
                            @csrf
                            <div class="form-group">
                                <label for="school">Assign School</label>
                                <select id="school" class="form-control change-ajax"
                                    data-ajax-url-select="{{ route('class.class_by_school') }}"
                                    data-target-class="init-assigns" autofocus name="school" required="">
                                    <option value="">Select</option>
                                    @foreach ($School ?? [] as $e)
                                        <option value="{{ $e->id }}">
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
                            <div class="form-group">
                                <label for="classPattern">Class Pattern</label>
                                <select id="classPattern" class="form-control change-ajax"
                                    data-ajax-url-select="{{ route('class.class_by_school') }}" name="pattern"
                                    required="">
                                    <option value="">Select</option>
                                    <option value="ORDINAL">1st, 2nd, 3rd, 4th...</option>
                                    <option value="ROMAN_NUMBER">I, II, III, IV...</option>
                                    <option value="CARDINAL">First, Second...</option>
                                </select>
                                <span class="error">
                                    @error('pattern')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="form-group">
                                <label for="classes">Classes</label>
                                <select id="classes"
                                    class="form-control checked_assign class_assign select2-initialize" name="assign[]"
                                    required="" multiple style="width: 100%;">
                                    @foreach ($optionsData ?? [] as $e)
                                        <option value="{{ $e->id }}">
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
                            <button type="submit" class="btn btn-success"><i
                                    class="fas fa-plus-circle"></i>Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        {{-- edit modal --}}
        <div class="modal fade" id="classModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Class</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="" class="validate submit-form-edit" enctype="multipart/form-data"
                            method="post">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="modal-name" class="control-label">Name:</label>
                                <input type="text" class="form-control" name="name" id="modal-name">
                            </div>
                            <div class="form-group">
                                <label for="ordinal_name-name" class="control-label">Ordinal name:</label>
                                <input type="text" class="form-control" name="ordinal_name"
                                    id="modal-ordinal_name">
                            </div>
                            <div class="form-group">
                                <label for="roman_name-name" class="control-label">Roman name:</label>
                                <input type="text" class="form-control" name="roman_name" id="modal-roman_name">
                            </div>
                            <div class="form-group">
                                <label for="cardinal_name-name" class="control-label">Cardinal name:</label>
                                <input type="text" class="form-control" name="cardinal_name"
                                    id="modal-cardinal_name">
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
