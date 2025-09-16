@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Asset Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('assets.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Assets
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Asset Tag:</strong> {{ $asset->asset_tag }}</p>
                            <p><strong>Name:</strong> {{ $asset->name }}</p>
                            <p><strong>Category:</strong> {{ $asset->category ? $asset->category->name : 'N/A' }}</p>
                            <p><strong>Department:</strong> {{ $asset->department ? $asset->department->name : 'N/A' }}</p>
                            <p><strong>Status:</strong>
                                <span class="badge 
                                    @if($asset->status == 'available') bg-success
                                    @elseif($asset->status == 'assigned') bg-info
                                    @elseif($asset->status == 'under_maintenance') bg-warning
                                    @else bg-secondary @endif">
                                    {{ ucfirst($asset->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Model:</strong> {{ $asset->model ?? 'N/A' }}</p>
                            <p><strong>Serial Number:</strong> {{ $asset->serial_number ?? 'N/A' }}</p>
                            <p><strong>Purchase Price:</strong>
                                {{ $asset->purchase_price ? 'ETB ' . number_format($asset->purchase_price, 2) : 'N/A' }}</p>
                            <p><strong>Purchase Date:</strong>
                                {{ $asset->purchase_date ? \Carbon\Carbon::parse($asset->purchase_date)->format('M d, Y') : 'N/A' }}
                            </p>
                        </div>
                    </div>

                    @if($asset->description)
                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p class="mt-1">{{ $asset->description }}</p>
                        </div>
                    @endif

                    @if($asset->specifications)
                        <div class="mt-3">
                            <strong>Specifications:</strong>
                            <p class="mt-1">{{ $asset->specifications }}</p>
                        </div>
                    @endif
                </div>
            </div>

            @if($asset->assignments && $asset->assignments->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">Assignment History</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Assigned To</th>
                                        <th>Assigned Date</th>
                                        <th>Return Date</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($asset->assignments as $assignment)
                                        <tr>
                                            <td>{{ $assignment->user ? $assignment->user->name : 'N/A' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y') }}</td>
                                            <td>{{ $assignment->return_date ? \Carbon\Carbon::parse($assignment->return_date)->format('M d, Y') : 'Not Returned' }}
                                            </td>
                                            <td>{{ $assignment->notes ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            @if($asset->maintenances && $asset->maintenances->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Maintenance History</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>Scheduled Date</th>
                                        <th>Completion Date</th>
                                        <th>Status</th>
                                        <th>Cost</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($asset->maintenances as $maintenance)
                                        <tr>
                                            <td>{{ $maintenance->description }}</td>
                                            <td>{{ \Carbon\Carbon::parse($maintenance->scheduled_date)->format('M d, Y') }}</td>
                                            <td>{{ $maintenance->completion_date ? \Carbon\Carbon::parse($maintenance->completion_date)->format('M d, Y') : 'Not Completed' }}
                                            </td>
                                            <td>
                                                <span class="badge 
                                                        @if($maintenance->status == 'completed') bg-success
                                                        @elseif($maintenance->status == 'in_progress') bg-warning
                                                        @else bg-info @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}
                                                </span>
                                            </td>
                                            <td>{{ $maintenance->cost ? 'ETB ' . number_format($maintenance->cost, 2) : 'N/A' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Asset Image</h5>
                </div>
                <div class="card-body text-center">
                    @if($asset->image)
                        <img src="{{ asset('storage/' . $asset->image) }}" alt="Asset Image" class="img-fluid rounded">
                    @else
                        <div class="text-muted py-5">
                            <i class="bi bi-image" style="font-size: 3rem;"></i>
                            <p class="mt-2">No image available</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Edit Asset
                        </a>

                        @if($asset->status == 'available')
                            <a href="{{ route('assignments.create') }}?asset_id={{ $asset->id }}" class="btn btn-info">
                                <i class="bi bi-person-check"></i> Assign Asset
                            </a>
                        @endif

                        @if($asset->status != 'under_maintenance')
                            <a href="{{ route('maintenances.create') }}?asset_id={{ $asset->id }}" class="btn btn-warning">
                                <i class="bi bi-tools"></i> Schedule Maintenance
                            </a>
                        @endif

                        <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this asset?')">
                                <i class="bi bi-trash"></i> Delete Asset
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection