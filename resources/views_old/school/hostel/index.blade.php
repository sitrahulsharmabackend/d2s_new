<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        {{ strpos($title, 'Edit') !== false ? str_replace('Edit', '', $title) : str_replace('Create', '', $title) }}
                        List</a>
                </li>
                <li>
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i>
                        {{ strpos($title, 'Edit') !== false ? $title : 'Create ' . $title }}</a>
                </li>
                @if (strpos($title, 'Edit') !== false)
                    <li>
                        <a href="javascript:void(0);"
                            onclick="window.location.href='{{ route('hostel.index') }}#create';"><i
                                class="far fa-edit"></i>
                            {{ 'Create Hostel' }}</a>
                    </li>
                @endif
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-hostel"
                            data-ajax-url = "{{ route('hostel.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Name</th>
                                    <th>Hostel No</th>
                                    <th>Warden Name</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane " id="create">
                    <div class="container">

                        <form
                            action="{{ isset($id) ? route('hostel.update', $row->id) : route('hostel.store') }}#create"
                            class="validate {{ isset($id) ? '' : 'frm-class-create' }}" enctype="multipart/form-data"
                            method="post" accept-charset="utf-8">
                            @csrf
                            <table class="table table-bordered" id="routeTable">
                                <thead class="">
                                    <tr>
                                        {{-- <th>#</th> --}}
                                        <th>Name</th>
                                        <th>Warden Name</th>
                                        <th>Hostel No</th>
                                        @if (strpos($title, 'Edit') === false)
                                            <th>Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody id="add_new_btn_bus_route">

                                    <tr>

                                        <td><input type="text" class="form-control" placeholder="Enter  Name"
                                                autofocus name="name{{ isset($id) ? '' : '[]' }}"
                                                value="{{ old('name', isset($row) ? $row->name : '') }}" />
                                            <span class="error">
                                                @error('name')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" placeholder="Enter Warden Name"
                                                autofocus name="warden_name{{ isset($id) ? '' : '[]' }}"
                                                value="{{ old('warden_name', isset($row) ? $row->warden_name : '') }}" />

                                            <span class="error">
                                                @error('warden_name')
                                                    {{ $message }}
                                                @enderror
                                            </span>

                                        </td>
                                        <td> <input type="text" class="form-control" placeholder="Enter  Hostel No"
                                                autofocus name="hostel_no{{ isset($id) ? '' : '[]' }}"
                                                value="{{ old('hostel_no', isset($row) ? $row->hostel_no : '') }}" />

                                            <span class="error">
                                                @error('hostel_no')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </td>
                                        @if (strpos($title, 'Edit') === false)
                                            <td>
                                                <a href="javascript:void(0);" class="btn btn-success btn-sm add">+</a>
                                            </td>
                                        @endif
                                    </tr>
                                </tbody>
                            </table>
                            {{-- <button type="button" class="btn btn-warning" id="addRow">+ Add Row</button> --}}
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                   
                </div>
            </div>

        </div>
    </section>

</x-app-layout>
