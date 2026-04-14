<x-app-layout title="{{ $title }}" :headerelements="$headerelements">
    <!-- Breadcubs Area Start Here -->
    
    <div class="item-title item-title-n">
        @include('layouts.breadcrumbs')
        <div class="btn-div-n">
            <button class="btn btn-danger modal-trigger primary-btn-n"  id="clearCacheBtn">Clear Cache</button>
        </div>
    </div>  


    <!-- Breadcubs Area End Here -->
    <!-- Dashboard summery Start Here -->
    <div class="row gutters-20">
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-5">
                        <div class="item-icon bg-light-yellow ">
                            <i class="flaticon-classmates text-primary"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="item-content">
                            <div class="item-title">Total Students</div>
                            <div class="item-number"><span class="counter" data-num="{{ $stats['total_students'] }}">{{ $stats['total_students'] }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-5">
                        <div class="item-icon bg-light-green ">
                            <i class="flaticon-classmates text-green"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="item-content">
                            <div class="item-title">Active Students</div>
                            <div class="item-number"><span class="counter" data-num="{{ $stats['active_students'] }}">{{ $stats['active_students'] }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-5">
                        <div class="item-icon bg-light-red ">
                            <i class="flaticon-classmates text-red"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="item-content">
                            <div class="item-title">InActive Students</div>
                            <div class="item-number"><span class="counter" data-num="{{ $stats['inactive_students'] }}">{{ $stats['inactive_students'] }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-5">
                        <div class="item-icon bg-light-red ">
                            <i class="flaticon-classmates text-red"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="item-content">
                            <div class="item-title">Deleted Students</div>
                            <div class="item-number"><span class="counter" data-num="{{ $stats['deleted_students'] }}">{{ $stats['deleted_students'] }}</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-xl-3 col-sm-6 col-12">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-5">
                        <div class="item-icon bg-light-blue">
                            <i class="flaticon-multiple-users-silhouette text-blue"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="item-content">
                            <div class="item-title">Teachers</div>
                            <div class="item-number"><span class="counter" data-num="2250">2,250</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-5">
                        <div class="item-icon bg-light-yellow">
                            <i class="flaticon-couple text-orange"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="item-content">
                            <div class="item-title">Parents</div>
                            <div class="item-number"><span class="counter" data-num="5690">5,690</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="dashboard-summery-one mg-b-20">
                <div class="row align-items-center">
                    <div class="col-5">
                        <div class="item-icon bg-light-red">
                            <i class="flaticon-money text-red"></i>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="item-content">
                            <div class="item-title">Earnings</div>
                            <div class="item-number"><span>$</span><span class="counter"
                                    data-num="193000">1,93,000</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
    <!-- Dashboard summery End Here -->
    <!-- Dashboard Content Start Here -->
    <div class="row">
        <!-- <div class="col-12 col-xl-8 col-6-xxxl">
            <div class="card dashboard-card-one p-0">
                <div class="card-body">
                    <div class="heading-layout1">
                        <div class="item-title">
                            <h3>Earnings</h3>
                        </div>
                        <div class="dropdown">
                            <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                                aria-expanded="false">...</a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-times text-orange-red"></i>Close</a>
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-cogs text-dark-pastel-green"></i>Edit</a>
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-redo-alt text-orange-peel"></i>Refresh</a>
                            </div>
                        </div>
                    </div>
                    <div class="earning-report">
                        <div class="item-content">
                            <div class="single-item pseudo-bg-blue">
                                <h4>Total Collections</h4>
                                <span>75,000</span>
                            </div>
                            <div class="single-item pseudo-bg-red">
                                <h4>Fees Collection</h4>
                                <span>15,000</span>
                            </div>
                        </div>
                        <div class="dropdown">
                            <a class="date-dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                                aria-expanded="false">Jan 20, 2019</a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#">Jan 20, 2019</a>
                                <a class="dropdown-item" href="#">Jan 20, 2021</a>
                                <a class="dropdown-item" href="#">Jan 20, 2020</a>
                            </div>
                        </div>
                    </div>
                    <div class="earning-chart-wrap">
                        <canvas id="earning-line-chart" width="660" height="320"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4 col-3-xxxl">
            <div class="card dashboard-card-two p-0">
                <div class="card-body">
                    <div class="heading-layout1">
                        <div class="item-title">
                            <h3>Expenses</h3>
                        </div>
                        <div class="dropdown">
                            <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                                aria-expanded="false">...</a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-times text-orange-red"></i>Close</a>
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-cogs text-dark-pastel-green"></i>Edit</a>
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-redo-alt text-orange-peel"></i>Refresh</a>
                            </div>
                        </div>
                    </div>
                    <div class="expense-report">
                        <div class="monthly-expense pseudo-bg-Aquamarine">
                            <div class="expense-date">Jan 2019</div>
                            <div class="expense-amount"><span>$</span> 15,000</div>
                        </div>
                        <div class="monthly-expense pseudo-bg-blue">
                            <div class="expense-date">Feb 2019</div>
                            <div class="expense-amount"><span>$</span> 10,000</div>
                        </div>
                        <div class="monthly-expense pseudo-bg-yellow">
                            <div class="expense-date">Mar 2019</div>
                            <div class="expense-amount"><span>$</span> 8,000</div>
                        </div>
                    </div>
                    <div class="expense-chart-wrap">
                        <canvas id="expense-bar-chart" width="100" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="col-12 col-xl-6 col-4-xxxl">
            <div class="card dashboard-card-three p-0">
                <div class="card-body">
                    <div class="heading-layout1">
                        <div class="item-title">
                            <h3>Active Students ({{ $stats['active_students'] }})</h3>
                        </div>
                        <div class="dropdown">
                            <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                                aria-expanded="false">...</a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item filter-option" data-type="gender" href="#"><i
                                        class="fas fa-cogs text-orange-red"></i>Gender</a>
                                <a class="dropdown-item filter-option" data-type="rte" href="#"><i
                                        class="fas fa-cogs text-dark-pastel-green"></i>RTE/NON-RTE</a>
                                <a class="dropdown-item filter-option" data-type="category" href="#"><i
                                        class="fas fa-cogs text-orange-peel"></i>Social Category</a>
                            </div>
                        </div>
                    </div>
                    <div class="doughnut-chart-wrap">
                        <canvas id="student-doughnut-chart" width="100" height="300"></canvas>
                    </div>
                    <div class="student-report">
                        <div class="student-count pseudo-bg-blue">
                            <h4 class="item-title">Female Students</h4>
                            <div class="item-number">45,000</div>
                        </div>
                        <div class="student-count pseudo-bg-yellow">
                            <h4 class="item-title">Male Students</h4>
                            <div class="item-number">1,05,000</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6 col-4-xxxl">
            <div class="card dashboard-card-four p-0">
                <div class="card-body">
                    <div class="heading-layout1">
                        <div class="item-title">
                            <h3>Event Calender</h3>
                        </div>
                        <div class="dropdown">
                            <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                                aria-expanded="false">...</a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-times text-orange-red"></i>Close</a>
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-cogs text-dark-pastel-green"></i>Edit</a>
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-redo-alt text-orange-peel"></i>Refresh</a>
                            </div>
                        </div>
                    </div>
                    <div class="calender-wrap">
                        <div id="fc-calender" class="fc-calender"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="col-lg-6 col-xl-6 col-4-xxxl">
            <div class="card dashboard-card-five p-0">
                <div class="card-body pd-b-14">
                    <div class="heading-layout1">
                        <div class="item-title">
                            <h3>Website Traffic</h3>
                        </div>
                        <div class="dropdown">
                            <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown"
                                aria-expanded="false">...</a>

                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-times text-orange-red"></i>Close</a>
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-cogs text-dark-pastel-green"></i>Edit</a>
                                <a class="dropdown-item" href="#"><i
                                        class="fas fa-redo-alt text-orange-peel"></i>Refresh</a>
                            </div>
                        </div>
                    </div>
                    <h6 class="traffic-title">Unique Visitors</h6>
                    <div class="traffic-number">2,590</div>
                    <div class="traffic-bar">
                        <div class="direct" data-toggle="tooltip" data-placement="top" title="Direct">
                        </div>
                        <div class="search" data-toggle="tooltip" data-placement="top" title="Search">
                        </div>
                        <div class="referrals" data-toggle="tooltip" data-placement="top" title="Referrals">
                        </div>
                        <div class="social" data-toggle="tooltip" data-placement="top" title="Social">
                        </div>
                    </div>
                    <div class="traffic-table table-responsive">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td class="t-title pseudo-bg-Aquamarine">Direct</td>
                                    <td>12,890</td>
                                    <td>50%</td>
                                </tr>
                                <tr>
                                    <td class="t-title pseudo-bg-blue">Search</td>
                                    <td>7,245</td>
                                    <td>27%</td>
                                </tr>
                                <tr>
                                    <td class="t-title pseudo-bg-yellow">Referrals</td>
                                    <td>4,256</td>
                                    <td>8%</td>
                                </tr>
                                <tr>
                                    <td class="t-title pseudo-bg-red">Social</td>
                                    <td>500</td>
                                    <td>7%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> -->
        <div class="col-12 col-xl-6 col-4-xxxl">
            <div class="card dashboard-card-six p-0">
                <div class="card-body">
                    <div class="heading-layout1 mg-b-17">
                        <div class="item-title">
                            <h3>Notice Board</h3>
                        </div>
                    </div>
                    <div class="notice-box-wrap">

                        @foreach($stats['notice_board'] as $OB)

                            @php
                                $type = collect(config('master.notice_type'))
                                        ->firstWhere('id', $OB->notice_type);
                                @endphp

                            <div class="notice-list">
                                <div class="post-date bg-skyblue">{{ \Carbon\Carbon::parse($OB->schedule_at)->format('d M, Y') }}</div>
                                <h6 class="notice-title"><a href="#">{{ $OB->message }}</a></h6>
                                <div class="entry-meta"> {{ $type['name'] ?? '' }} / <span>{{ \Carbon\Carbon::parse($OB->schedule_at)->diffForHumans() }}</span></div>
                            </div>

                        @endforeach
                        


                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Dashboard Content End Here -->
    <!-- Social Media Start Here -->
    <!-- <div class="row mt-5">
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card dashboard-card-seven p-0">
                <div class="social-media bg-fb hover-fb">
                    <div class="media media-none--lg">
                        <div class="social-icon">
                            <i class="fab fa-facebook-f"></i>
                        </div>
                        <div class="media-body space-sm">
                            <h6 class="item-title">Like us on facebook</h6>
                        </div>
                    </div>
                    <div class="social-like">30,000</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card dashboard-card-seven p-0">
                <div class="social-media bg-twitter hover-twitter">
                    <div class="media media-none--lg">
                        <div class="social-icon">
                            <i class="fab fa-twitter"></i>
                        </div>
                        <div class="media-body space-sm">
                            <h6 class="item-title">Follow us on twitter</h6>
                        </div>
                    </div>
                    <div class="social-like">1,11,000</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card dashboard-card-seven p-0">
                <div class="social-media bg-gplus hover-gplus">
                    <div class="media media-none--lg">
                        <div class="social-icon">
                            <i class="fab fa-google-plus-g"></i>
                        </div>
                        <div class="media-body space-sm">
                            <h6 class="item-title">Follow us on googleplus</h6>
                        </div>
                    </div>
                    <div class="social-like">19,000</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card dashboard-card-seven p-0">
                <div class="social-media bg-linkedin hover-linked">
                    <div class="media media-none--lg">
                        <div class="social-icon">
                            <i class="fab fa-linkedin-in"></i>
                        </div>
                        <div class="media-body space-sm">
                            <h6 class="item-title">Follow us on linked</h6>
                        </div>
                    </div>
                    <div class="social-like">45,000</div>
                </div>
            </div>
        </div>
    </div> -->

    <script>
        document.getElementById('clearCacheBtn').addEventListener('click', function() {

            if (!confirm('Are you sure you want to clear cache?')) return;

            fetch("{{ url('/clear-cache') }}")
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                })
                .catch(() => {
                    alert('Something went wrong!');
                });
        });

        let chart;

        function loadStudentChart(type = 'gender') {

            $.ajax({
                url: "{{ route('student.stats')}}",
                type: "GET",
                data: { type: type },
                beforeSend: function() {
                   $('#student-doughnut-chart').html('Loading...');
                },
                success: function(res) {

                    // Chart update
                    if (chart) {
                        chart.destroy();
                    }

                    const ctx = document.getElementById('student-doughnut-chart').getContext('2d');

                    chart = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: res.labels,
                                datasets: [{
                                    data: res.data,
                                    backgroundColor: [
                                        '#4e73df',
                                        '#1cc88a',
                                        '#f6c23e',
                                        '#e74a3b'
                                    ],
                                    borderWidth: 2,
                                    borderColor: '#fff'
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                cutoutPercentage: 65,
                                rotation: -9.4,
                                animation: {
                                  duration: 2000
                                },
                                legend: {
                                  display: false
                                },
                                tooltips: {
                                  enabled: true
                                },
                              }
                        });

                    // Count update
                    let html = '';
                    let colors = ['#4e73df', '#1cc88a', '#f6c23e', '#e74a3b'];
                    let i = 0;
                    $.each(res.total, function(key, value) {
                        html += `
                        <div class="student-count ">
                            <h4 class="item-title">${key}</h4>
                            <div class="item-number">${value}</div>
                        </div>`;
                    });

                    $('.student-report').html(html);
                }
            });
        }

        // Dropdown click
        $(document).on('click', '.filter-option', function(e) {
            e.preventDefault();

            let type = $(this).data('type');
            loadStudentChart(type);
        });

        // Initial load
        $(document).ready(function() {
            loadStudentChart('gender');
        });

    </script>

    <!-- Social Media End Here -->
</x-app-layout>
