<form class="login-form" data-tableClass=".details-table" data-table=".data_ajax"
    action="{{ isset($id) ? route('fees-discount.setFeesAmountToClass', $id) : route('fees-discount.setFeesAmountToClass') }}"
    method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-row">

        <input type="hidden" name="hiden_session" id="hiden_session" value="{{ $session->id }}">
        <input type="hidden" name="hiden_student" id="hiden_student" value="{{ $id ? $id : '' }}">
        <input type="hidden" name="hiden_fees_type" id="hiden_fees_type" value="{{ request()->query('fees_type') ?? '' }}">
        <div class="form-group col-md-12 text-green">
            <label for="warden_name">Current session : <span>{{ $session->name ?? '' }}</span></label>
        </div>
        <div class="form-group col-md-12">
            <label for="warden_name">Class<span class="text-danger">*</span></label>
            <select class="form-control assign_amount dropdown-n" width="100%" name="assign_class"
                @if ($id) disabled @endif data-ajax-url="{{ route('fees-discount.classByStudent') }}"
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
                        <th class="text-center">Fees Type</th>
                        <th>Total</th>
                        <th>Deposit</th>
                        <th>Due</th>
                        <th>Discount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="remove_html_student">

                </tbody>
            </table>


        </div>



    </div>

</form>
