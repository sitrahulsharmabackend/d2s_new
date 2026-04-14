<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    @include('layouts.breadcrumbs')
    <div class="container-fluid">
        <div class="row">
            <!-- Student Report Table Area Start Here -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="heading-layout1">
                            <div class="item-title">
                                <h3>Student Report</h3>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0">
                                <thead class="thead-light">
                                    <tr class="table-primary">
                                        <th scope="col">Picture</th>
                                        <th scope="col">SR NO</th>
                                        <th scope="col">Laser No</th>
                                        <th scope="col">Roll No</th>
                                        <th scope="col">Aadhar No.</th>
                                        <th scope="col">Exam Roll No</th>
                                        <th scope="col">Student Name</th>
                                        <th scope="col">Father Name</th>
                                        <th scope="col">Mother Name</th>
                                        <th scope="col">Class</th>
                                        <th scope="col">Section</th>
                                        <th scope="col">Contact</th>
                                        <th scope="col">Gender</th>
                                        <th scope="col">Token</th>
                                        <th scope="col">Password</th>
                                        <th scope="col">Date of Birth</th>
                                        <th scope="col">Date of Admission</th>
                                        <th scope="col">Admission Year</th>
                                        <th scope="col">Address</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Rural/Urban</th>
                                        <th scope="col">Blood Group</th>
                                        <th scope="col">Religion</th>
                                        <th scope="col">PEN No.</th>
                                        <th scope="col">RTE/NON RTE</th>
                                        <th scope="col">Social Category</th>

                                    </tr>
                                </thead>
                                <tbody class="table-group-divider">
                                    @forelse($students as $index => $student)
                                    <tr class="align-middle">
                                        <td>
                                            <img src="{{ asset('images/default-profile.png') }}" style="width:50px;height:50px;">
                                        </td>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $student->laser_no ?? '-' }}</td>
                                        <td>{{ $student->roll_no ?? '-' }}</td>
                                        <td>{{ $student->aadhar_no ?? '-' }}</td>
                                        <td>{{ $student->exam_roll_no ?? '-' }}</td>
                                        <td>{{ $student->name ?? '-' }}</td>
                                        <td>{{ $student->father_name ?? '-' }}</td>
                                        <td>{{ $student->mother_name ?? '-' }}</td>
                                        <td>{{ $student->class_id ?? '-' }}</td>
                                        <td>{{ $student->section_id ?? '-' }}</td>
                                        <td>{{ $student->contact ?? '-' }}</td>
                                        <td>{{ $student->gender ?? '-' }}</td>
                                        <td>{{ $student->token ?? '-' }}</td>
                                        <td>{{ $student->password ?? '-' }}</td>
                                        <td>{{ $student->dob ?? '-' }}</td>
                                        <td>{{ $student->admission_date ?? '-' }}</td>
                                        <td>{{ $student->admission_year ?? '-' }}</td>
                                        <td>{{ $student->address ?? '-' }}</td>
                                        <td>{{ $student->email ?? '-' }}</td>
                                        <td>{{ $student->area_type ?? '-' }}</td>
                                        <td>{{ $student->blood_group ?? '-' }}</td>
                                        <td>{{ $student->religion ?? '-' }}</td>
                                        <td>{{ $student->pen_no ?? '-' }}</td>
                                        <td>{{ $student->rte ?? '-' }}</td>
                                        <td>{{ $student->category ?? '-' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="26" class="text-center">No Students Found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>