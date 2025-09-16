@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Maintenance Report</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('reports.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Reports
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Maintenance Summary</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Maintenance</h5>
                            <p class="card-text display-6">
                                {{ $scheduledMaintenances->count() + $inProgressMaintenances->count() + $completedMaintenances->count() }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Scheduled</h5>
                            <p class="card-text display-6">{{ $scheduledMaintenances->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">In Progress</h5>
                            <p class="card-text display-6">{{ $inProgressMaintenances->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Completed</h5>
                            <p class="card-text display-6">{{ $completedMaintenances->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card text-white bg-dark mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Maintenance Cost</h5>
                            <p class="card-text display-6">ETB {{ number_format($totalCost, 2) }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card text-white bg-secondary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Average Cost per Maintenance</h5>
                            <p class="card-text display-6">ETB
                                {{ $completedMaintenances->count() > 0 ? number_format($totalCost / $completedMaintenances->count(), 2) : '0.00' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Scheduled Maintenance</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Asset</th>
                            <th>Description</th>
                            <th>Scheduled Date</th>
                            <th>Days Until</th>
                            <th>Estimated Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($scheduledMaintenances as $maintenance)
                            <tr>
                                <td>{{ $maintenance->asset->name }} ({{ $maintenance->asset->asset_tag }})</td>
                                <td>{{ \Illuminate\Support\Str::limit($maintenance->description, 50) }}</td>
                                <td>{{ \Carbon\Carbon::parse($maintenance->scheduled_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($maintenance->scheduled_date)->diffInDays(now()) }}</td>
                                <td>{{ $maintenance->cost ? 'ETB ' . number_format($maintenance->cost, 2) : 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No scheduled maintenance found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Maintenance In Progress</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Asset</th>
                            <th>Description</th>
                            <th>Scheduled Date</th>
                            <th>Days Overdue</th>
                            <th>Estimated Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inProgressMaintenances as $maintenance)
                            <tr>
                                <td>{{ $maintenance->asset->name }} ({{ $maintenance->asset->asset_tag }})</td>
                                <td>{{ \Illuminate\Support\Str::limit($maintenance->description, 50) }}</td>
                                <td>{{ \Carbon\Carbon::parse($maintenance->scheduled_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($maintenance->scheduled_date)->diffInDays(now()) }}</td>
                                <td>{{ $maintenance->cost ? 'ETB ' . number_format($maintenance->cost, 2) : 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No maintenance in progress found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Completed Maintenance</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Asset</th>
                            <th>Description</th>
                            <th>Scheduled Date</th>
                            <th>Completion Date</th>
                            <th>Duration (Days)</th>
                            <th>Cost</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($completedMaintenances as $maintenance)
                            <tr>
                                <td>{{ $maintenance->asset->name }} ({{ $maintenance->asset->asset_tag }})</td>
                                <td>{{ \Illuminate\Support\Str::limit($maintenance->description, 50) }}</td>
                                <td>{{ \Carbon\Carbon::parse($maintenance->scheduled_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($maintenance->completion_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($maintenance->scheduled_date)->diffInDays($maintenance->completion_date) }}
                                </td>
                                <td>ETB {{ number_format($maintenance->cost, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No completed maintenance found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection