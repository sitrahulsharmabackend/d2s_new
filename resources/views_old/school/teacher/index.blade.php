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
                            onclick="window.location.href='{{ route('teacher.index') }}#create';"><i
                                class="far fa-edit"></i>
                            {{ 'Create Teacher' }}</a>
                    </li>
                @endif
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-teacher"
                            data-ajax-url = "{{ route('teacher.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Name</th>
                                    <th>Email</th>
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



                    <div class="container">
                        <form
                            action="{{ isset($id) ? route('teacher.update', $teacher->id) : route('teacher.store') }}#create"
                            class="form-horizontal form-bordered validate " enctype="multipart/form-data" method="post"
                            accept-charset="utf-8">
                            @csrf
                            @if (isset($id))
                                @method('PUT')
                            @endif
                            <div class="row">

                                <div class="col-md-4 col-sm-6">
                                    <label for="state_id">State</label>
                                    <input type="text" class="form-control" name="state" id="state"
                                        value="{{ $SchoolData->state->name ?? '' }}" readonly>
                                    <input type="hidden" class="form-control" name="state_id" id="state_id"
                                        value="{{ $SchoolData->state_id ?? 0 }}" readonly>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="city_id">City</label>
                                    <input type="text" class="form-control" name="city" id="city"
                                        value="{{ $SchoolData->city->name ?? 0 }}" readonly>
                                    <input type="hidden" class="form-control" name="city_id" id="city_id"
                                        value="{{ $SchoolData->city_id ?? 0 }}" readonly>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="school_id">School</label>
                                    <input type="text" class="form-control" name="school_id" id="school_id"
                                        value="{{ $SchoolData->name ?? '' }}" readonly>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="role_id">Member Type<span class="required">*</span></label>
                                    <select class="form-control" name="role_id" id="role_id" required
                                        onchange="toggleVisibility(this.value)">
                                        <option value="" selected disabled>Select</option>
                                        @foreach ($schoolRoleData as $e)
                                            <option value="{{ $e->id }}" @selected($e->id == old('role_id', isset($teacher) ? $teacher->users->role_id ?? '' : ''))>
                                                {{ $e->name }}</option>
                                        @endforeach

                                    </select>
                                    <span class="error">
                                        @error('role_id')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="first_name">Name <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="first_name" id="first_name"
                                        value="{{ old('first_name', isset($teacher) ? $teacher->first_name : '') }}"
                                        required>
                                    <span class="error">
                                        @error('first_name')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="last_name">Last Name</label>
                                    <input type="text" class="form-control" name="last_name" id="last_name"
                                        value="{{ old('last_name', isset($teacher) ? $teacher->last_name : '') }}">
                                    <span class="error">
                                        @error('last_name')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="email">Email<span class="required">*</span></label>
                                    <input type="email" class="form-control" name="email" id="email"
                                        value="{{ old('email', isset($teacher) ? $teacher->email : '') }}" required
                                        autocomplete="off">
                                    <span class="error">
                                        @error('email')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>



                                <div class="col-md-4 col-sm-6">
                                    <label for="dob">Date of birth</label>
                                    <input type="date" class="form-control" name="dob" id="dob"
                                        value="{{ old('dob', isset($teacher) ? $teacher->dob : '') }}" required>
                                    <span class="error">
                                        @error('dob')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>


                                <div class="col-md-4 col-sm-6">
                                    <label for="password">password</label>
                                    <input type="password" class="form-control" name="password" value=""
                                        id="password" autocomplete="off">
                                    <span class="error">
                                        @error('password')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>

                                <div class="col-md-4 col-sm-6">
                                    <label for="contact">Contact</label>
                                    <input type="text" class="form-control" name="contact"
                                        value="{{ old('contact', isset($teacher) ? $teacher->contact : '') }}"
                                        id="contact" onkeypress="if(this.value.length==12) return false;">
                                    <span class="error">
                                        @error('contact')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label for="class">Class</label>


                                    <select class="form-control select2-initialize" name="class[]" id="class" multiple>
                                        @foreach ($Class ?? [] as $e)
                                        @php
                                        $is_selected = isset($teacher) ? $teacher->class_assign_teacher->contains(function ($item) use (
                                                                $e,
                                                            ) {
                                                                return $item['class_id'] === $e['class_id'] &&
                                                                    $item['section_id'] === $e['section_id'];
                                                            }) : false;
                                    @endphp
                                            <option value="{{ $e['class_section_id'] }}" @selected($e['class_section_id'] == old('class', $is_selected))>
                                                {{ $e['class_section_name'] }}</option>
                                        @endforeach

                                    </select>
                                    <span class="error">
                                        @error('class')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <label for="address">Address</label>
                                    <textarea class="form-control" name="address" id="address">{{ old('address', isset($teacher) ? $teacher->address : '') }}</textarea>
                                    <span class="error">
                                        @error('address')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>

                                <div class="col-md-4 col-sm-6 subject-div">
                                    <label for="subject_id">Subject</label>
                                    <select class="form-control" name="subject_id" id="subject_id">
                                        <option value="" selected>Select</option>
                                        @foreach ($SubjectData ?? [] as $e)
                                            <option value="{{ $e->subject_id }}" @selected($e->subject_id == old('class', isset($teacher) ? $teacher->subject_id : ''))>
                                                {{ $e->subject->name ?? '' }}</option>
                                        @endforeach

                                    </select>
                                    <span class="error">
                                        @error('class')
                                            {{ $message }}
                                        @enderror
                                    </span>
                                </div>

                            </div>



                            <footer class="panel-footer mt-lg mt-2">
                                <div class="row">
                                    <div class="col-md-2 col-md-offset-3">
                                        <button type="submit" class="btn btn-success btn-block" name="submit"
                                            value="save">
                                            <i class="fas fa-plus-circle"></i> Save </button>
                                    </div>
                                </div>
                            </footer>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <script>
        function toggleVisibility(value) {
            if (value == 4) {
                $(".subject-div").css("display", "block");

            } else {
                $(".subject-div").css("display", "none");

            }
        }

        function initializeSelect2() {
            setTimeout(function() {
                $(".select2-initialize").each(function() {
                    if ($(this).data('select2')) {
                        $(this).select2("destroy");
                    }
                    $(this).select2({
                        placeholder: "Select an option",
                        allowClear: true,
                        width: "100%",
                    });
                });
            }, 100);
        }

        $(document).ready(function() {
            initializeSelect2();
            var member_id = document.getElementById('role_id').value ?? '';
            toggleVisibility(member_id)
        });

        $(document).on("click", 'a[data-toggle="tab"]', function() {

            // initializeSelect2();

        });
    </script>
</x-app-layout>
