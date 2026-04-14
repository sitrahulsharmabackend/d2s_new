@if ($students)
   
    @php
        $student = collect($students) ?? null;
        $assignments = $student['fee_assignments'] ?? collect();
        $normalFees = collect($assignments)->whereIn('type_of_fees_type',[1,2]);

        $normal_total = $normalFees->sum('amount');
        $normal_paid = $normalFees->sum('collect_amount');
        $normal_discount = $normalFees->sum('discount');
        $normal_due = $normalFees->sum('due_amount');

        $installmentFees = collect($assignments)->where('type_of_fees_type',3);
        $install_total = $installmentFees->sum('amount');
        $install_paid = $installmentFees->sum('collect_amount');
        $install_discount = $installmentFees->sum('discount');
        $install_due = $installmentFees->sum('due_amount');

    @endphp
     
        <div class="card shadow-sm">
             <div class="card-body" style="padding: 0px;">

                    <label for="deposit_via">Deposit VIA<span class="text-danger">*</span></label>
                    <select class="form-control  dropdown-n" width="100%" name="deposit_via" id="deposit_via" required="">
                        <option value="1" selected="">Fees Type</option>
                        <option value="2">Installments</option>
                    </select>
            <input type="hidden" name="nature_of_fees_type" id="nature_of_fees_type" value=""> 
            @if($normalFees->count() > 0)


            <table class="table mt-3 table-bordered table-lg text-center installment_class_not normal_fees_table">
                <thead class="">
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
                        @if(in_array($assignment['type_of_fees_type'], [1,2]))
                        <tr>
                            <td>{{ $assignment['fee_type_name'] }}</td>
                            <td>{{ $assignment['amount'] }}</td>
                            <td>{{ $assignment['collect_amount'] }}</td>
                            @if ($student['is_discount'])
                                <td>{{ $assignment['discount'] }}</td>
                            @endif

                            <td>{{ $assignment['due_amount'] }}</td>
                            <td>
                                
                                <input
                                    oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\D/g, '') || 0, 10), 0), {{ $assignment['due_amount'] }});"
                                    type="text" name="fees_amount[{{ $assignment['fees_id'] }}]"
                                    class="form-control autocalculate input-n fees_input" value="0"></td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
                <tfoot class="bg-white text-dark font-weight-bold installment_class_not">
                    <tr>
                        <td>Total</td>
                        <td>{{ $normal_total }}</td>
                        <td>{{ $normal_paid }}</td>

                        @if ($student['is_discount'])
                        <td>{{ $normal_discount }}</td>
                        @endif

                        <td>{{ $normal_due }}</td>
                        <td class="autocalculate_result">0</td>
                    </tr>
                </tfoot>
            </table>
            @endif
            @if($installmentFees->count() > 0)

            <table class="table mt-3 table-bordered table-lg text-center installment_class_not installment_fees_table">
                <thead class="">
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

                        @if(in_array($assignment['type_of_fees_type'], [3]))
                        <tr>
                            <td>{{ $assignment['fee_type_name'] }}</td>
                            <td>{{ $assignment['amount'] }}</td>
                            <td>{{ $assignment['collect_amount'] }}</td>
                            @if ($student['is_discount'])
                                <td>{{ $assignment['discount'] }}</td>
                            @endif

                            <td>{{ $assignment['due_amount'] }}</td>
                            <td>
                                <input
                                    oninput="this.value = Math.min(Math.max(parseInt(this.value.replace(/\D/g, '') || 0, 10), 0), {{ $assignment['due_amount'] }});"
                                    type="text" name="fees_amount[{{ $assignment['fees_id'] }}]"
                                    class="form-control insta_autocalculate input-n fees_input" value="0"></td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
                <tfoot class="bg-white text-dark font-weight-bold installment_class_not">
                    <tr>
                        <td>Total</td>
                        <td>{{ $install_total }}</td>
                        <td>{{ $install_paid }}</td>

                    @if ($student['is_discount'])
                        <td>{{ $install_discount }}</td>
                    @endif

                        <td>{{ $install_due }}</td>
                        <td class="insta_autocalculate_result">0</td>
                    </tr>
                </tfoot>
            </table>
            @endif

            <table class="table mt-3 table-bordered table-lg text-center installment_class">
                <thead class="bg-white">
                    <tr>
                        <th>Installment</th>
                        <th>Total</th>
                        <th>Deposit</th>
                        @if ($student['is_discount'])
                        <th>Discount</th>
                        @endif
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
                                @if ($student['is_discount'])
                                <td>{{ $installment['parent_discount_applied'] ?? '' }}</td>
                                @endif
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
                <tfoot>
                    
                </tfoot>
            </table>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="paymentMode">Payment Mode</label>
                    <select id="paymentMode" name="paymentMode" class="form-control dropdown-n">
                        <option value="1">Cash</option>
                        <option value="2">Cheque</option>
                        <option value="3">UPI</option>
                        <option value="4">Online Transfer</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" class="form-control input-n date"
                        value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label for="description">Description (if any)</label>
                    <textarea name="description" id="description" class="form-control textarea-n"></textarea>
                </div>
            </div>

        </div>

@endif
