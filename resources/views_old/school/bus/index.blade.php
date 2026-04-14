<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
<style>
    label {
    font-weight: bold;
    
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
                <li>
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i>
                        {{ strpos($title, 'Edit') !== false ? $title : 'Create ' . $title }}</a>
                </li>
                @if (strpos($title, 'Edit') !== false)
                    <li>
                        <a href="javascript:void(0);"
                            onclick="window.location.href='{{ route('bus.index') }}#create';"><i
                                class="far fa-edit"></i>
                            {{ 'Create Bus' }}</a>
                    </li>
                @endif
                <li class="">
                    <a href="#assign" data-toggle="tab"><i class="fas fa-user-shield"></i>
                        Assign Bus</a>
                </li>

            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-bus"
                            data-ajax-url = "{{ route('bus.index') }}" > <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Bus</th>
                                    <th>Number</th>
                                    <th>Capacity</th>
                                    <th>Driver Name</th>
                                    <th>Driver Contact Number</th>
                                    <th>Description</th>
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
                    <form></form>



                    <div class="container">
                        <form action="{{ isset($id) ? route('bus.update', $row->id) : route('bus.store') }}#create"
                            class="form-horizontal form-bordered validate " enctype="multipart/form-data" method="post"
                            accept-charset="utf-8">
                            @csrf
                            @if (isset($id))
                                @method('PUT')
                            @endif
                            <div class="row">

                                <div class="col-md-4 col-sm-6">
                                    <label for="name">Bus Name <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        value="{{ old('name', isset($row) ? $row->name : '') }}" required>
                                    <span class="error">
                                        @error('name')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="bus_number">Bus Number<span class="required">*</span></label>
                                    <input type="text" class="form-control" name="bus_number" id="bus_number"
                                        value="{{ old('bus_number', isset($row) ? $row->bus_number : '') }}">
                                    <span class="error">
                                        @error('bus_number')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="capacity">Capacity<span class="required">*</span></label>
                                    <select class="form-control" name="capacity" id="capacity" required>
                                        <option value="" selected disabled>Select</option>
                                        @foreach (range(1, 100) as $i)
                                            <option @selected($i == old('capacity', isset($row) ? $row->capacity : '')) value="{{ $i }}">
                                                {{ $i }}</option>
                                        @endforeach

                                    </select>
                                    <span class="error">
                                        @error('capacity')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="driver_name">Driver Name<span class="required">*</span></label>
                                    <input type="text" class="form-control" name="driver_name" id="driver_name"
                                        value="{{ old('driver_name', isset($row) ? $row->driver_name : '') }}"
                                        required>
                                    <span class="error">
                                        @error('driver_name')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>

                                <div class="col-md-4 col-sm-6">
                                    <label for="driver_contact_number">Driver Contact Number<span
                                            class="required">*</span></label>
                                    <input type="text" class="form-control" name="driver_contact_number"
                                        value="{{ old('driver_contact_number', isset($row) ? $row->driver_contact_number : '') }}"
                                        id="driver_contact_number"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
                                    <span class="error">
                                        @error('driver_contact_number')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" name="description" id="description">{{ old('description', isset($row) ? $row->description : '') }}</textarea>
                                    <span class="error">
                                        @error('description')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>

                            </div>



                            <footer class="panel-footer mt-lg mt-2">
                                <div class="row">
                                    <div class="col-md-2 col-md-offset-3">
                                        <button type="submit" class="btn btn-success" name="submit" value="save">
                                            <i class="fas fa-plus-circle"></i> Save </button>
                                    </div>
                                </div>
                            </footer>
                        </form>
                    </div>
                </div>
                <div class="tab-pane " id="assign">
                    <form></form>

                    <form action="{{ route('bus.assign') }}#assign" class="validate" enctype="multipart/form-data"
                        method="post" accept-charset="utf-8">
                        @csrf
                        <div class="container mt-4">
                            <div class="row mb-3">

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="bus_assign">Bus</label>
                                        <select class="form-control select2" name="bus" id="bus_assign" required>
                                            <option value="" selected disabled>Select Bus</option>
                                            @foreach ($BusData ?? [] as $e)
                                                <option value="{{ $e['id'] }}" @selected($e['id'] == old('bus'))>
                                                    {{ $e['name'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('bus')
                                            <span class="error">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="class_assign">Select Class</label>
                                        <select class="form-control" name="class" id="class_assign"
                                            data-ajax="{{ route('bus.classByStudent') }}" required>
                                            <option value="" selected disabled>Select Class</option>
                                            @foreach ($Class ?? [] as $e)
                                                <option value="{{ $e['class_section_id'] }}"
                                                    @selected($e['class_section_id'] === old('class'))>
                                                    {{ $e['class_section_name'] }}</option>
                                            @endforeach
                                        </select>
                                        @error('class')
                                            <span class="error">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="student_assign">Select Class</label>
                                        <select class="form-control select2-initialize" name="student[]"
                                            id="student_assign" multiple="multiple">
                                            <option value="w">Select Class</option>

                                        </select>
                                        @error('student')
                                            <span class="error">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                            <button type="submit" class="btn btn-success  mt-2" name="submit" value="save">
                                <i class="fas fa-plus-circle"></i> Save </button>

                    </form>

                </div>
            </div>

        </div>
    </section>

</x-app-layout>
