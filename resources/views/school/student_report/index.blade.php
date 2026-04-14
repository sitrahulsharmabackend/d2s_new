 <x-app-layout title="{{ $title }}" :headerelements="$headerelements">

     @include('layouts.breadcrumbs')
     <style>
         .roll-wrapper {
             display: flex;
             flex-wrap: wrap;
         }

         .roll-box {
             width: 35px;
             height: 35px;
             background: #e9ecef;
             border-radius: 4px;
             display: flex;
             align-items: center;
             justify-content: center;
             margin: 6px;
             font-weight: 600;
             cursor: pointer;
             position: relative;
             user-select: none;
         }

         .roll-box input {
             display: none;
         }

         .roll-box.active {
             background: #1f7f7a;
             color: #fff;
         }
     </style>

     <div class="row">
         <!-- Student Report Search Area Start Here -->

         <div class="col-12">
             <div class="card">
                 <div class="card-body">
                     <div class="heading-layout1">
                         <div class="item-title">
                             <h3>Students Report</h3>
                         </div>
                     </div>
                     <form class="new-added-form" id="reportForm" method="GET" action="{{ route('school.student-report.index') }}">

                         <div class="row align-items-end">

                             <!-- <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group">
                                <label>Rajasthan</label>
                                <input type="text" name="state" class="attendance_date form-control input-n"
                                    value="Rajasthan" readonly="readonly">
                            </div> -->

                             <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group">
                                 <label>School</label>
                                 <input type="text" name="school" class="attendance_date form-control input-n"
                                     value="Direct2School" readonly="readonly">
                             </div>

                             <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group">
                                 <label>Select Class</label>
                                 <select class="select2 dropdown-n" name="class_id" id="select_class">
                                     <option value="class">Select Class</option>
                                     @foreach ($assign_class as $class_row)
                                     <option value="{{ $class_row['class_id'] }}">
                                         {{ $class_row['class_section_name'] }}
                                     </option>
                                     @endforeach
                                 </select>

                             </div>
                             <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group">
                                 <label>Select Section</label>

                                 <select class="select2 dropdown-n" name="section_id" id="viewToggle">
                                     <!-- <option value="">Select Section</option> -->
                                     @foreach (collect($assign_class)->unique('section_id') as $section)
                                     <option value="{{ $section['section_id'] }}">
                                         {{ $section['section_name'] }}
                                     </option>
                                     @endforeach
                                 </select>
                             </div>

                             <div class="col-xl-3 col-lg-4 col-md-4 col-12 form-group ml-auto text-right mb-5">
                                 <input type="hidden" name="section_id" id="section_id">
                                 <button type="submit" data-url="{{ route('school.student-report.index') }}"
                                     id="searchBtn" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark">
                                     View Report
                                 </button>
                             </div>
                         </div>
                     </form>
                 </div>
             </div>
         </div>


         <div class="col-12">
             <div class="card">
                 <div class="card-body">
                     <div class="heading-layout1">
                         <div class="item-title">
                             <h3>Students Report</h3>
                         </div>
                     </div>
                     <div class="table-responsive">
                         <table id="table_ajax" class="table table-bordered table-striped table-hover mb-0"
                             data-ajax_url="{{ route('school.student-report.report.ajax') }}">
                             <thead class="thead-light">
                                 <tr class="table-primary text-center align-middle">
                                     <th>Picture</th>
                                     <th>SR NO</th>
                                     <th>Laser No</th>
                                     <th>Roll No</th>
                                     <th>Aadhar No.</th>
                                     <th>Exam Roll No</th>
                                     <th>Student Name</th>
                                     <th>Father Name</th>
                                     <th>Mother Name</th>
                                     <th>Class</th>
                                     <th>Section</th>
                                     <th>Contact</th>
                                     <th>Gender</th>
                                     <th>Token No</th>
                                     <!-- <th>Password</th> -->
                                     <th>Date of Birth</th>
                                     <th>Date of Admission</th>
                                     <th>Admission Year</th>
                                     <th>Address</th>
                                     <th>Email</th>
                                     <th>Rural/Urban</th>
                                     <th>Blood Group</th>
                                     <th>Religion</th>
                                     <!-- <th>PEN No.</th> -->
                                     <th>RTE/NON RTE</th>
                                     <th>Social Category</th>
                                     <th>Action</th>
                                 </tr>
                             </thead>
                             <tbody class="table-group-divider" id="studentTableBody">

                                 <!-- Data will be populated by DataTables via AJAX -->

                             </tbody>
                         </table>
                     </div>
                 </div>
             </div>
         </div>
     </div>


     <script>
      

         $(document).ready(function() {

             $('#table_ajax').DataTable({
                 processing: true,
                 serverSide: true,
                 ajax: {
                     url: $('#table_ajax').data('ajax_url'),
                     type: 'POST',
                     data: function(d) {
                         d._token = $('meta[name="csrf-token"]').attr('content');

                         // optional filters
                         d.class_id = $('#select_class').val();
                         d.section_id = $('#viewToggle').val();
                     }
                 },
                 columns: [{
                         data: 'picture',
                         name: 'picture',
                         orderable: false,
                         searchable: false
                     },
                    //  {
                    //      data: 'DT_RowIndex',
                    //      name: 'DT_RowIndex'
                    //  },
                     {
                         data: 'laser_no',
                         name: 'laser_no'
                     },
                     {
                         data: 'roll_no',
                         name: 'roll_no'
                     },
                     {
                         data: 'aadhar_no',
                         name: 'aadhar_no'
                     },
                     {
                         data: 'exam_roll_no',
                         name: 'exam_roll_no'
                     },
                     {
                         data: 'name',
                         name: 'name'
                     },
                     {
                         data: 'father_name',
                         name: 'father_name'
                     },
                     {
                         data: 'mother_name',
                         name: 'mother_name'
                     },
                     {
                         data: 'class_section',
                         name: 'class_section'
                     },
                     {
                         data: 'section_name',
                         name: 'section_name'
                     },
                     {
                         data: 'contact',
                         name: 'contact'
                     },
                     {
                         data: 'gender',
                         name: 'gender'
                     },
                     {
                         data: 'token_no',
                         name: 'token_no'
                     },
                     // {
                     //     data: 'password',
                     //     name: 'password'
                     // },
                     {
                         data: 'dob',
                         name: 'dob'
                     },
                    //  {
                    //      data: 'admission_date',
                    //      name: 'admission_date'
                    //  },
                     {
                         data: 'admission_year',
                         name: 'admission_year'
                     },
                     {
                         data: 'address',
                         name: 'address'
                     },
                     {
                         data: 'email',
                         name: 'email'
                     },
                     {
                         data: 'rural_urban',
                         name: 'rural_urban'
                     },
                     {
                         data: 'blood_group',
                         name: 'blood_group'
                     },
                     {
                         data: 'religion',
                         name: 'religion'
                     },
                    //  {
                    //      data: 'pen_no',
                    //      name: 'pen_no'
                    //  },
                    //  {
                    //      data: 'rte_type',
                    //      name: 'rte_type'
                    //  },
                     {
                         data: 'social_category',
                         name: 'social_category'
                     },
                     {
                         data: 'action',
                         name: 'action',
                         orderable: false,
                         searchable: false
                     }
                 ]
             });

         });
         scrollX: true
     </script>
     <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
     <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
     <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

     <!-- Required for Excel -->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

     <!-- Required for PDF -->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
 </x-app-layout>