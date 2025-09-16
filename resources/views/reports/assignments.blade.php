@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Assignments Report</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('reports.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Reports
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Assignments Summary</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Total Assignments</h5>
                            <p class="card-text display-6">{{ $currentAssignments->count() + $pastAssignments->count() }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Active Assignments</h5>
                            <p class="card-text display-6">{{ $currentAssignments->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Completed Assignments</h5>
                            <p class="card-text display-6">{{ $pastAssignments->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Current Assignments</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Asset</th>
                            <th>Assigned To</th>
                            <th>Assigned Date</th>
                            <th>Days Assigned</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($currentAssignments as $assignment)
                            <tr>
                                <td>{{ $assignment->asset->name }} ({{ $assignment->asset->asset_tag }})</td>
                                <td>{{ $assignment->user->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($assignment->assigned_date)->diffInDays(now()) }}</td>
                                <td>{{ $assignment->notes ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No current assignments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Past Assignments</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Asset</th>
                            <th>Assigned To</th>
                            <th>Assigned Date</th>
                            <th>Return Date</th>
                            <th>Assignment Duration (Days)</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pastAssignments as $assignment)
                            <tr>
                                <td>{{ $assignment->asset->name }} ({{ $assignment->asset->asset_tag }})</td>
                                <td>{{ $assignment->user->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($assignment->return_date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($assignment->assigned_date)->diffInDays($assignment->return_date) }}
                                </td>
                                <td>{{ $assignment->notes ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No past assignments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection