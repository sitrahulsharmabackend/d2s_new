<form class="login-form" data-tableClass=".details-table" data-table=".data_ajax"
    action="{{ isset($id) ? route('fees-discount.setFeesTypeToClass', $id) : route('fees-discount.setFeesTypeToClass') }}" method="POST"
    enctype="multipart/form-data">
    @csrf

    <div class="form-row">
        <div class="form-group col-md-12">
            <label for="name">Fees Type <span class="text-danger">*</span></label>
            <select class="form-control {{ $id ? '' : 'select2' }} dropdown-n" width="100%" name="fees_type[]" required
                @if ($id) disabled
    @else
        multiple="multiple" @endif>
                {{-- <option value="All">All</option> --}}
                @foreach ($fees_type ?? [] as $key => $row)
                    <option value="{{ $row->feestype->id }}" {{ $id ? 'selected' : '' }}> {{ $row->feestype->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-12">
            <label for="warden_name">Assign Class<span class="text-danger">*</span></label>
            <select class="form-control select2 select_all dropdown-n" width="100%" name="assign_class[]" required
                multiple="multiple">
                <option value="All">All</option>
                @foreach ($assign_class ?? [] as $class_row)
                    @php
                        $is_selected = $form_data->contains(function ($item) use ($class_row) {
                            return $item['class_id'] === $class_row['class_id'] &&
                                $item['section_id'] === $class_row['section_id'];
                        });
                    @endphp
                    <option value="{{ $class_row['class_id'] }}_{{ $class_row['section_id'] ?? 0 }}"
                        data-section-id="{{ $class_row['section_id'] }}" @selected($is_selected)>
                        {{ $class_row['class_section_name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-12">
            <label for="hostel_no">Nature Of Fees Type<span class="text-danger">*</span></label>
            @php
                $type_of_fees_type_val = $form_data->pluck('type_of_fees_type')[0] ?? '';
            @endphp
            <select class="form-control dropdown-n" name="type_of_fees_type" required>
                <option value="" selected disabled>Select Fee Type</option>
                @foreach ($type_of_fees_type as $key => $val)
                    <option value="{{ $key }}" {{ $type_of_fees_type_val == $key ? 'selected' : '' }}>
                        {{ $val }}</option>
                @endforeach
            </select>
        </div>
    </div>

</form>
