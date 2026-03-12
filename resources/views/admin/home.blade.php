@extends('layouts.admin')

@section('content')

<div class="row">

    {{-- Stats Cards --}}
    <div class="col-md-3">
        <div class="card radius-10 border-start border-0 border-3 border-info shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Projects</p>
                        <h4 class="my-1 text-info">{{ $projectCount }}</h4>
                        <p class="mb-0 font-13 text-secondary">Ongoing + Archived</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class='bx bx-briefcase-alt-2'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card radius-10 border-start border-0 border-3 border-danger shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Programs</p>
                        <h4 class="my-1 text-danger">{{ $programCount }}</h4>
                        <p class="mb-0 font-13 text-secondary">Active Programs</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto"><i class='bx bx-notepad'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card radius-10 border-start border-0 border-3 border-success shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Team Members</p>
                        <h4 class="my-1 text-success">{{ $teamCount }}</h4>
                        <p class="mb-0 font-13 text-secondary">Staff & Execs</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class='bx bx-user-pin'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card radius-10 border-start border-0 border-3 border-warning shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Volunteers</p>
                        <h4 class="my-1 text-warning">{{ $volunteerCount }}</h4>
                        <p class="mb-0 font-13 text-secondary">Active Volunteers</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto"><i class='bx bx-group'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card radius-10 border-start border-0 border-3 border-primary shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Latest News</p>
                        <h4 class="my-1 text-primary">{{ $newsCount }}</h4>
                        <p class="mb-0 font-13 text-secondary">Articles Published</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-deepblue text-white ms-auto"><i class='bx bx-news'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card radius-10 border-start border-0 border-3 border-secondary shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Donations (Count)</p>
                        <h4 class="my-1 text-secondary">{{ $donationCount }}</h4>
                        <p class="mb-0 font-13 text-secondary">Total Donations</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-moonlit text-white ms-auto"><i class='bx bx-donate-heart'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card radius-10 border-start border-0 border-3 border-info shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Raised Amount</p>
                        <h4 class="my-1 text-info">{{ number_format($donationSum, 2) }} BDT</h4>
                        <p class="mb-0 font-13 text-secondary">From all active donations</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class='bx bx-money'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Charts --}}
<div class="row">
    <div class="col-12 col-lg-8">
        <div class="card radius-10 shadow-sm">
            <div class="card-header border-bottom-0 bg-transparent">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">Project Overview</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                 <div class="chart-container-1">
                    <canvas id="overviewChart"></canvas>
                 </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card radius-10 shadow-sm">
            <div class="card-header border-bottom-0 bg-transparent">
                <div class="d-flex align-items-center">
                    <div>
                        <h6 class="mb-0">Distribution</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container-2">
                    <canvas id="distributionChart"></canvas>
                 </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Overview Bar Chart
        var ctx = document.getElementById('overviewChart').getContext('2d');
        var overviewChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartData['labels']),
                datasets: [{
                    label: 'Count',
                    data: @json($chartData['data']),
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.5)',
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(75, 192, 192, 0.5)', 
                        'rgba(255, 206, 86, 0.5)', 
                        'rgba(153, 102, 255, 0.5)'
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 99, 132, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(153, 102, 255, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });

        // Distribution Pie Chart
        var ctx2 = document.getElementById('distributionChart').getContext('2d');
        var distributionChart = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Projects', 'Programs', 'Team'],
                datasets: [{
                    data: [{{ $projectCount }}, {{ $programCount }}, {{ $teamCount }}],
                    backgroundColor: [
                        '#36a2eb',
                        '#ff6384',
                        '#4bc0c0'
                    ]
                }]
            },
            options: {
                cutoutPercentage: 70,
            }
        });
    });
</script>
@endpush

