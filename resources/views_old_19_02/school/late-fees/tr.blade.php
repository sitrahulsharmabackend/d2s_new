@php
    $resp = collect($response);
    $rowspan = count($installment_data);
@endphp

@foreach ($installment_data as $i => $row)
    @php
        $findRow = $resp->where('installment_id', $row['installment_id'])->first();
    @endphp

    <tr>
        @if ($i == 0)
            <td rowspan="{{ $rowspan }}">{{getSchoolByClassSectionName($class_id)}}</td>
        @endif

        <td>{{ $row['name'] }}</td>

        <td>
            <input type="date" class="form-control input-n" name="due_date[{{ $class_id }}][{{ $row['installment_id'] }}]"
                value="{{ $findRow['due_date'] ?? '' }}">
        </td>

        <td>
            <input type="text" class="form-control input-n" name="late_fee[{{ $class_id }}][{{ $row['installment_id'] }}]"
                value="{{ $findRow['late_fee'] ?? '' }}" oninput="this.value = this.value.replace(/\D/g,'').slice(0,8)">
        </td>
    </tr>
@endforeach
