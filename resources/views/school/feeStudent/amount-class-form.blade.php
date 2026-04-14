<style>
    .fees-table input.form-control {
        width: 100%;
        min-width: 90px;
        /* apne hisaab se badhao: 100px / 120px */
    }
</style>
<form class="login-form" data-tableClass=".details-table" data-table=".data_ajax"
    action="{{ isset($id) ? route('fees.setFeesAmountToClass', $id) : route('fees.setFeesAmountToClass') }}"
    method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-row">

        <input type="hidden" name="hiden_session" id="hiden_session" value="{{ $session->id }}">
        <input type="hidden" name="hiden_student" id="hiden_student" value="{{ $id ? $id : '' }}">
        <div class="form-group col-md-12 text-green">
            <label for="warden_name">Current session : <span>{{ $session->name ?? '' }}</span></label>
        </div>
        <div class="form-group col-md-12">
            <label for="warden_name">Class<span class="text-danger">*</span></label>
            <select class="form-control assign_amount dropdown-n" width="100%" name="assign_class"
                @if ($id) disabled @endif data-ajax-url="{{ route('fees.classByStudent') }}"
                required>
                <option value="" select disabled>Select</option>
                @foreach ($assign_class ?? [] as $class_row)
                    @php
                        $is_selected =
                            $user &&
                            $class_row['class_id'] === $user->class_id &&
                            $class_row['section_id'] === $user->section_id;
                    @endphp

                    <option value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] ?? 0 }}"
                        data-section-id="{{ $class_row['section_id'] }}" data-class-id="{{ $class_row['class_id'] }}"
                        @selected($is_selected)>
                        {{ $class_row['class_section_name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Students</th>
                        <th class="text-center">Fees Type & Installments</th>
                        {{-- <th>Installments</th> --}}
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="remove_html_student">
                    {{-- @foreach ($fees_type as $row)
                        < ?php
                        $fees_amount = 0;
                        ?>
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            <td><input type="text" class="form-control input-n"
                                    name="fees[{{ $row['class_id'] }}][{{ $row['section_id'] }}][{{ $row['fees_type_assign_school_id'] }}]"
                                    value="{{ $fees_amount }}"
                                    oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 10000000)">
                            </td>
                            @foreach ($installmentData as $inst_row)
                                <td><input type="text" class="form-control input-n"
                                        name="installment[{{ $row['class_id'] }}][{{ $row['section_id'] }}][{{ $row['fees_type_assign_school_id'] }}][{{ $inst_row['installment_id'] }}]"
                                        value="{{ $fees_amount }}"
                                        oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\\D/g, '') || 0, 10), 0), 10000000)">
                                </td>
                            @endforeach

                        </tr>
                    @endforeach --}}

                </tbody>
            </table>
            @if(!isset($id))

            <div class="mb-2 text-right">
                <button class="btn btn-success all-btn-save-student"
                    data-action="{{ route('fees.setFeesAmountToStudent') }}">
                    Save All
                </button>
            </div>

            @endif
        </div>



    </div>

</form>
<style>
    .fees-table-wrapper {
        overflow-x: auto;
    }
    .fees-table th:first-child,
    .fees-table td:first-child {
        position: sticky;
        left: 0;
        background: #fff;
        z-index: 2;
    }
</style>
