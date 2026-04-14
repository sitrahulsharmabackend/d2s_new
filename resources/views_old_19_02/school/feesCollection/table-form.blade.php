@if ($students)
    @php
        $student = collect($students) ?? null;
        $assignments = $student['fee_assignments'] ?? collect();
    @endphp
    <div class="row">
        <div class="col-12 mb-3">
            <div class="card p-3 mt-3" style="border: 2px solid #008000;">

                <div class="bg-success text-white text-center p-2 fw-bold">
                    Current Session ({{ $student['session_name'] ?? '' }})
                </div>
                <div class="row mt-3">

                    <div class="col-6 mb-2">
                        <span class="text-uppercase fw-bold">{{ $student['name'] }}
                            ({{ $student['father_name'] }})</span>
                    </div>

                    <div class="col-6 mb-2">
                        <strong>Class :</strong> {{ $student['class_name'] }}
                    </div>

                    <div class="col-6 mb-2">
                        <strong>M'Name :</strong> <span class="text-success">{{ $student['mother_name'] }}</span>
                    </div>

                    <div class="col-6 mb-2">
                        <strong>Roll No :</strong> <span class="text-success">{{ $student['roll_no'] }}</span>
                    </div>

                    <div class="col-6 mb-2">
                        <strong>Sr No :</strong> <span class="text-success">{{ $student['sr_no'] }}</span>
                    </div>

                    <div class="col-6 mb-2">
                        <strong>DOB :</strong> <span class="text-success">{{ $student['dob'] }}</span>
                    </div>

                </div>

            </div>
        </div>

        <div class="col-md-12 col-12 mb-3">
            <div class="row">
                <div class="col-md-12 mb-3">

                    <label for="deposit_via">Deposit VIA<span class="text-danger">*</span></label>
                    <select class="form-control " width="100%" name="deposit_via" id="deposit_via" required="">
                        <option value="1" selected="">Fees Type</option>
                        <option value="2">Installments</option>
                    </select>

                </div>
            </div>
        </div>
        <div class="col-md-12 col-12 fees_type_section">
            <table class="table mt-3 table-bordered table-lg text-center installment_class_not">
                <thead class="bg-white">
                    <tr>
                        <th>Fees Type</th>
                        <th>Total</th>
                        <th>Deposit</th>
                        @if ($student['is_discount'])
                            <th>Discount</th>
                        @endif
                        <th>Due</th>
                        <th>Pay Amount</th>
                    </tr>

                </thead>

                <tbody>
                    @foreach ($assignments as $assignment)
                        <tr>
                            <td>{{ $assignment['fee_type_name'] }}</td>
                            <td>{{ $assignment['amount'] }}</td>
                            <td>{{ $assignment['collect_amount'] }}</td>
                            @if ($student['is_discount'])
                                <td>{{ $assignment['discount'] }}</td>
                            @endif

                            <td>{{ $assignment['due_amount'] }}</td>
                            <td> <input
                                    oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\D/g, '') || 0, 10), 0), {{ $assignment['due_amount'] }});"
                                    type="text" name="fees_amount[{{ $assignment['fees_id'] }}]"
                                    class="form-control autocalculate" value="0"></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-white text-dark font-weight-bold installment_class_not">
                    <tr>
                        <td>Total</td>
                        <td>{{ $student['total_amount'] }}</td>
                        <td>{{ $student['collect_amount'] }}</td>
                        @if ($student['is_discount'])
                            <td>{{ $student['total_discount'] }}</td>
                        @endif
                        <td>{{ $student['due_amount'] }}</td>
                        <td class="autocalculate_result">0</td>
                    </tr>
                </tfoot>
            </table>

            <table class="table mt-3 table-bordered table-lg text-center installment_class">
                <thead class="bg-white">
                    <tr>
                        <th>Installment</th>
                        <th>Total</th>
                        <th>Deposit</th>
                        <th>Discount</th>
                        <th>Due</th>
                        <th>Due Date</th>
                        <th>Late Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($student['installment'])

                        @foreach ($student['installment'] as $installment)
                            <tr>

                                <td>
                                    @if ($installment['due'] > 0)
                                        <input type="checkbox" class="mr-2" name="installments[]"
                                            value="{{ $installment['installment_id'] }}" >
                                    @else
                                        <span class="text-success">✔</span>
                                    @endif
                                    {{ $installment['name'] }}
                                </td>
                                <td>{{ $installment['amount'] ?? '' }}</td>
                                <td>{{ $installment['paid_amount'] ?? '' }}</td>
                                <td>{{ $installment['parent_discount_applied'] ?? '' }}</td>
                                <td>{{ $installment['due'] ?? '' }}</td>
                                <td>{{ $installment['due_date'] ?? '' }}</td>
                                <td>{{ $installment['due_amount'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center">No data found</td>
                        </tr>
                    @endif

                </tbody>
            </table>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="paymentMode">Payment Mode</label>
                    <select id="paymentMode" name="paymentMode" class="form-control">
                        <option value="1">Cash</option>
                        <option value="2">Cheque</option>
                        <option value="3">UPI</option>
                        <option value="4">Online Transfer</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="date">Date</label>
                    <input type="text" id="date" name="date" class="form-control"
                        value="{{ date('Y-m-d') }}" readonly>
                </div>
                <div class="col-md-12">
                    <label for="description">Description (if any)</label>
                    <textarea name="description" id="description" class="form-control"></textarea>
                </div>
            </div>

        </div>


    </div>
@endif
