 @if (count($assign_subject) > 0)
     @if (count($students) > 0)

         <table class="table display text-nowrap">
             <thead>
                 <tr>
                     <th>Student Name</th>
                     @foreach ($assign_subject ?? [] as $subject_row)
                         <th>{{ @$subject_row->subject->name ?? '' }}</th>
                     @endforeach
                 </tr>
                 <tr>
                     <th>
                         <input type="checkbox" name="student_checkbox" class="student_checkbox"> Select Global ALL
                     </th>
                     @foreach ($assign_subject ?? [] as $subject_row)
                         <th>
                             <input type="checkbox" name="select_all" class="select_all"
                                 value="{{ @$subject_row->subject->id ?? '' }}"> Select ALL
                         </th>
                     @endforeach
                 </tr>
             </thead>
             <tbody>
                 @php
                     $selected = $selected_records
                         ->map(function ($row) {
                             return $row->student_id . '_' . $row->subject_id;
                         })
                         ->toArray();
                 @endphp
                 @foreach ($students ?? [] as $student)
                     <tr>
                         <td>{{ $student->name .' ('.$student->father_name.')('.$student->classes?->classes?->name.' '.$student->section?->name.')' }}</td>
                         @foreach ($assign_subject ?? [] as $subject_row)
                             @php
                                 $key = $student->id . '_' . $subject_row->subject->id;
                             @endphp
                             <td>
                                 <input type="checkbox"
                                     name="assign[{{ $subject_row->subject->id }}][{{ $student->id }}]"
                                     class="select_global select_{{ $subject_row->subject->id }}"
                                     {{ in_array($key, $selected) ? 'checked' : '' }}>
                             </td>
                         @endforeach
                     </tr>
                 @endforeach

             </tbody>
             <tfoot>
                 <tr>
                     <td colspan="{{ count($assign_subject) }}"></td>
                     <td><button type="button" class="footer-btn primary-btn-n" id="saveBtn">Save and Lock</button>
                     </td>

                 </tr>
             </tfoot>
         </table>



         <script>
             $('.select_all').on('click', function() {
                 var val = $(this).val();
                 var isChecked = $(this).is(':checked');

                 $(`.select_${val}`).prop('checked', isChecked);
             });

             $('.student_checkbox').on('click', function() {
                 var isChecked = $(this).is(':checked');

                 $('.select_all, .select_global').prop('checked', isChecked);

             });

             $('#saveBtn').on('click', function(e) {
                 e.preventDefault();

                 let $btn = $(this);

                 let formData = {
                     assign: {},
                     class_id: "{{ $class_id }}",
                     _token: "{{ csrf_token() }}"
                 };

                 $('input[type=checkbox]:checked').each(function() {
                     let name = $(this).attr('name');
                     if (!name) return;

                     let match = name.match(/assign\[(\d+)\]\[(\d+)\]/);
                     if (match) {
                         let subjectId = match[1];
                         let studentId = match[2];

                         if (!formData.assign[subjectId]) {
                             formData.assign[subjectId] = {};
                         }
                         formData.assign[subjectId][studentId] = 1;
                     }
                 });

                 $.ajax({
                     url: "{{ route('subjects.students') }}",
                     type: "POST",
                     data: formData,
                     beforeSend: function() {
                         $btn.prop('disabled', true).text('Saving...');
                     },
                     success: function(res) {
                         toastr.success(res.message);
                         setTimeout(() => {
                             location.reload();
                         }, 400);

                     },
                     error: function(err) {
                         toastr.error('Something went wrong');
                     },
                     complete: function() {
                         $btn.prop('disabled', false).text('Save and Lock');
                     }
                 });
             });
         </script>
     @else
         <p>No Students Found</p>
     @endif
 @else
     <p>No optional subjects Found</p>
 @endif
