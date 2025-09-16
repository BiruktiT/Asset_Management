@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Dashboard</h1>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary dashboard-card h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Assets</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAssets }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-pc-display fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success dashboard-card h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Available Assets</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $availableAssets }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info dashboard-card h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Assigned Assets</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $assignedAssets }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-person-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning dashboard-card h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Under Maintenance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $maintenanceAssets }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-tools fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title">Assets by Status</h6>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title">Assets by Category</h6>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title">Recent Assignments</h6>
                </div>
                <div class="card-body">
                    @if($recentAssignments->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentAssignments as $assignment)
                                <a href="{{ route('assignments.show', $assignment->id) }}"
                                    class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $assignment->asset->name ?? 'Unknown Asset' }}</h6>
                                        <small>{{ \Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y') }}</small>
                                    </div>
                                    <p class="mb-1">Assigned to: {{ $assignment->user->name ?? 'Unknown User' }}</p>
                                    <small>Tag: {{ $assignment->asset->asset_tag ?? 'N/A' }}</small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No recent assignments</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title">Upcoming Maintenance</h6>
                </div>
                <div class="card-body">
                    @if($upcomingMaintenance->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($upcomingMaintenance as $maintenance)
                                <a href="{{ route('maintenances.show', $maintenance->id) }}"
                                    class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $maintenance->asset->name ?? 'Unknown Asset' }}</h6>
                                        <small>{{ \Carbon\Carbon::parse($maintenance->scheduled_date)->format('M d, Y') }}</small>
                                    </div>
                                    <p class="mb-1">Status: <span
                                            class="badge bg-warning text-dark">{{ ucfirst($maintenance->status) }}</span></p>
                                    <small>Tag: {{ $maintenance->asset->asset_tag ?? 'N/A' }}</small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No upcoming maintenance</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Status Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            const statusChart = new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Assigned', 'Under Maintenance', 'Retired'],
                    datasets: [{
                        data: [{{ $availableAssets }}, {{ $assignedAssets }}, {{ $maintenanceAssets }}, {{ $retiredAssets }}],
                        backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#6c757d']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Category Chart
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            const categoryChart = new Chart(categoryCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($categories->pluck('name')) !!},
                    datasets: [{
                        label: 'Assets by Category',
                        data: {!! json_encode($categories->map(function ($category) {
        return $category->assets_count; })) !!},
                        backgroundColor: '#007bff'
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection