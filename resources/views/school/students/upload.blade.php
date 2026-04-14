 <div id="feedback" class="mt-0"></div>

 <form id="importForm" enctype="multipart/form-data" data-action="{{ route('student.import') }}" method="POST">
     @csrf
     <div class="modal-body">
         <!-- <div class="form-group">
             <input type="hidden" name="school_id" value="{{ @$School_id ?? 0 }}">
             <label for="class" class="col-form-label">Select Class</label>
             <select class="form-control change-event dropdown-n" id="class" name="class" >
                 <option value="">Select Class</option>
                 @foreach ($Class ?? [] as $e)
                     <option value="{{ $e['class_section_id'] }}" >
                         {{ $e['class_section_name'] }}</option>
                 @endforeach
             </select>
         </div> -->
         <div class="form-group">
             <label>Import Excel</label>
             <input type="file" name="file" id="file" accept=".xlsx, .xls, .csv"
                 class="form-control change-event" required>
         </div>
     </div>
 </form>

 <div class="form-group px-3">
     <div id="import-error-container" class="import-error-container d-none">
         <h4 class="text-danger mb-3">🚫 Import Failed: Validation Errors</h4>

         <!-- <input type="hidden" id="error-search" class="form-control mb-3" placeholder="🔍 Search by field or value...">

         <div class="accordion mt-3" id="errorAccordion">
         </div> -->


         <!-- <div class="import-error-container d-none mt-3"> -->
            <h5 class="text-danger">Import Errors</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Row</th>
                            <th>Field</th>
                            <th>Error</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody id="errorTableBody"></tbody>
                </table>
            </div>
        <!-- </div> -->
     </div>
 </div>
