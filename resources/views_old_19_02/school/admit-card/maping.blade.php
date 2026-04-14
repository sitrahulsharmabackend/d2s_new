     @if (count($students) > 0)

         <table class="table display text-nowrap">
             <thead>
                 <tr>

                     <th>Select All <input type="checkbox" name="select_all" class="select_all"></th>
                     <th>Student Name</th>
                     <th>Father Name</th>
                 </tr>

             </thead>
             <tbody>
                 @foreach ($students ?? [] as $student)
                     <tr>
                         <td>
                             <input type="checkbox" class="select_student" name="students[{{ $student->id }}]">
                         </td>
                         <td>{{ $student->name }}</td>
                         <td>{{ $student->father_name }}</td>
                     </tr>
                 @endforeach

             </tbody>
             <tfoot>
                 <tr>
                     <td colspan="1"></td>
                     <td><button type="button" class="footer-btn primary-btn-n saveBtn" data-value="old"
                             data-text="Old Card Download">Old Card Download</button>
                     <td><button type="button" class="footer-btn primary-btn-n saveBtn" data-value="new"
                             data-text="New Card Download">New Card Download</button>
                     </td>

                 </tr>
             </tfoot>
         </table>



         <script>
             $('.select_all').on('click', function() {
                 var val = $(this).val();
                 var isChecked = $(this).is(':checked');

                 $(`.select_student`).prop('checked', isChecked);
             });


             $('.saveBtn').on('click', function(e) {
                 e.preventDefault();

                 let $btn = $(this);

                    let  type =  $btn.data('value') ?? 'new';


                 let formData = {
                     students: {},
                     class_id: {{ $class_id }},
                     section_id: {{ $section_id }},
                     exam_id: {{ $exam_id }},
                     type: type
                 };


                 var is_check = true;

                 $('input[type=checkbox]:checked').each(function() {
                     let name = $(this).attr('name');
                     if (!name) return;

                     // match students[ID]
                     let match = name.match(/students\[(\d+)\]/);

                     if (match) {
                         let studentId = match[1];
                         formData.students[studentId] = 1;
                         is_check = false;
                     }
                 });

                 if (is_check) {
                     toaster('Please select at least one student', 'error');
                     return false; // stop execution
                 }

                 $.ajax({
                     url: "{{ route('admit-card.store') }}",
                     type: "POST",
                     data: formData,
                     beforeSend: function() {
                         $btn.prop('disabled', true).text('Downloading...');
                     },
                     xhrFields: {
                         responseType: 'blob' // VERY IMPORTANT
                     },
                     success: function(response, status, xhr) {
                         let contentType = xhr.getResponseHeader("Content-Type") || "";

                         // PDF SUCCESS
                         if (contentType.indexOf("application/pdf") !== -1) {

                             let blob = new Blob([response], {
                                 type: 'application/pdf'
                             });
                             let link = document.createElement('a');
                             link.href = window.URL.createObjectURL(blob);
                             //  link.download = "admit-cards.pdf";
                             const now = new Date();
                             const timestamp =
                                 `${now.getFullYear()}${(now.getMonth()+1).toString().padStart(2,'0')}${now.getDate().toString().padStart(2,'0')}_${now.getHours().toString().padStart(2,'0')}${now.getMinutes().toString().padStart(2,'0')}${now.getSeconds().toString().padStart(2,'0')}`;
                             const file_name = type == 'old' ?  `permission-cards_${timestamp}.pdf` :  `admit-cards_${timestamp}.pdf`;
                             link.download = file_name;


                             link.click();
                         } else {
                             // In case Laravel returns JSON with 200 OK
                             handleJsonBlob(response);
                         }
                     },

                     error: function(xhr) {
                         handleJsonBlob(xhr.response);
                     },
                     complete: function() {
                         $btn.prop('disabled', false).text($btn.data('text'));
                     }
                 });

                 function handleJsonBlob(blob) {
                     if (!blob) {
                         alert('Unexpected error occurred');
                         return;
                     }

                     if (blob instanceof Blob) {
                         let reader = new FileReader();
                         reader.onload = function() {
                             try {
                                 let res = JSON.parse(reader.result);
                                 alert(res.message || 'Something went wrong');
                             } catch (e) {
                                 alert('Something went wrong');
                             }
                         };
                         reader.readAsText(blob);
                     } else {
                         // fallback, in case response is not Blob
                         try {
                             let res = JSON.parse(blob);
                             alert(res.message || 'Something went wrong');
                         } catch (e) {
                             alert('Something went wrong');
                         }
                     }
                 }
             });
         </script>
     @else
         <p>No Students Found</p>
     @endif
