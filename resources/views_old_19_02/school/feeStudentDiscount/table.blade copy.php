@if ($students->isEmpty())
    <tr>
        <td colspan="8" class="text-center">No data found</td>
    </tr>
@endif
@foreach ($students as $student)
    <tr id="{{ $student['id'] }}">
        <td>{{ $loop->iteration }}.</td>
        <td><strong>{{ $student['name'] }}</strong> <small>({{ $student['father_name'] }})</small></td>

        @php $assignments = collect($student)['fee_assignments'] ?? collect(); @endphp

        <td>
            <table class="table table-bordered">
                <tbody>
                    @foreach ($assignments ?? [] as $assignment)
                        <tr>
                            <td>{{ $assignment['fee_type_name'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </td>
        <td>
            <table class="table table-bordered">
                <tbody>
                    @foreach ($assignments ?? [] as $assignment)
                        <tr>
                            <td>{{ $assignment['amount'] }}</td>
                        </tr>
                    @endforeach

                </tbody>
            </table>

        </td>
        <td>
            <table class="table table-bordered">
                <tbody>
                    @foreach ($assignments ?? [] as $assignment)
                        <tr>
                            <td>{{ $assignment['collect_amount'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </td>


        <td>
            <table class="table table-bordered">
                <tbody>
                    @foreach ($assignments ?? [] as $assignment)
                        <tr>
                            <td>{{ $assignment['due_amount'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </td>
        <td>

            <table class="table table-bordered">
                <tbody>
                    @foreach ($assignments ?? [] as $assignment)
                        <tr>
                            <td><input type="text" class="form-control"
                                    name="discounts[{{ $student['class_id'] }}][{{ $student['section_id'] }}][{{ $assignment['fees_id'] }}][{{ $student['id'] }}]"
                                    value="{{ $assignment['discount'] }}"
                                    oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\D/g, '') || 0, 10), 0), {{ $assignment['due_amount'] + $assignment['discount'] }});">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </td>



        <td><button class="btn btn-success btn-save-student" data-tr-id="{{ $student['id'] }}"
                data-section-id="{{ $student['class_id'] }}" data-class-id="{{ $student['section_id'] }}"
                data-action="http://127.0.0.1:8000/school/fees-student-discount/set-fees-amount-to-student">Save</button>
        </td>
    </tr>
    <form></form>
@endforeach
