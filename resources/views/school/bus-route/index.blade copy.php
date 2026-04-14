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
                            onclick="window.location.href='{{ route('bus-route.index') }}#create';"><i
                                class="far fa-edit"></i>
                            {{ 'Create Bus Route' }}</a>
                    </li>
                @endif
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-bus-route"
                            data-ajax-url = "{{ route('bus-route.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Route Name</th>
                                    <th>Route Details</th>
                                    <th>Route fare</th>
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


                    <div class="container">
                        <form
                            action="{{ isset($id) ? route('bus-route.update', $row->id) : route('bus-route.store') }}#create"
                            class=" validate {{ isset($id) ? '' : 'frm-class-create' }}" enctype="multipart/form-data"
                            method="post" accept-charset="utf-8">
                            @csrf
                            <table class="table table-bordered" id="routeTable">
                                <thead class="">
                                    <tr>
                                        {{-- <th>#</th> --}}
                                        <th>Route Name</th>
                                        <th>Route Detail</th>
                                        <th>Route Fare</th>
                                        @if (strpos($title, 'Edit') === false)

                                        <th>Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody id="add_new_btn_bus_route">
                                    <!-- First row by default -->

                                    <tr>

                                        <td><input type="text" class="form-control" placeholder="Enter Route Name"
                                                autofocus name="routename{{ isset($id) ? '' : '[]' }}"
                                                value="{{ old('routename', isset($row) ? $row->routename : '') }}" />
                                            <span class="error">
                                                @error('routename')
                                                    {{ $message }}
                                                @enderror
                                            </span>
                                        </td>
                                        <td>
                                            <textarea style="min-width: 350px;" class="form-control" placeholder="Route Detail" autofocus
                                                name="routedetail{{ isset($id) ? '' : '[]' }}">{{ old('routedetail', isset($row) ? $row->routedetail : '') }}</textarea>
                                            <span class="error">
                                                @error('routedetail')
                                                    {{ $message }}
                                                @enderror
                                            </span>

                                        </td>
                                        <td> <input style="max-width: 150px;" type="text" class="form-control"
                                                placeholder="Route Fare" autofocus
                                                name="routefare{{ isset($id) ? '' : '[]' }}"
                                                value="{{ old('routefare', isset($row) ? $row->routefare : '') }}" />
                                            <span class="error">
                                                @error('routefare')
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
