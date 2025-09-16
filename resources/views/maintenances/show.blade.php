@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Maintenance Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('maintenances.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Maintenance
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Maintenance Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Asset:</strong> {{ $maintenance->asset->name }}
                                ({{ $maintenance->asset->asset_tag }})</p>
                            <p><strong>Description:</strong> {{ $maintenance->description }}</p>
                            <p><strong>Scheduled Date:</strong>
                                {{ \Carbon\Carbon::parse($maintenance->scheduled_date)->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Completion Date:</strong>
                                {{ $maintenance->completion_date ? \Carbon\Carbon::parse($maintenance->completion_date)->format('M d, Y') : 'Not Completed' }}
                            </p>
                            <p><strong>Status:</strong>
                                <span class="badge 
                                    @if($maintenance->status == 'completed') bg-success
                                    @elseif($maintenance->status == 'in_progress') bg-warning
                                    @else bg-info @endif">
                                    {{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}
                                </span>
                            </p>
                            <p><strong>Cost:</strong>
                                {{ $maintenance->cost ? 'ETB ' . number_format($maintenance->cost, 2) : 'N/A' }}</p>
                        </div>
                    </div>

                    @if($maintenance->notes)
                        <div class="mt-3">
                            <strong>Notes:</strong>
                            <p class="mt-1">{{ $maintenance->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('maintenances.edit', $maintenance->id) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Edit Maintenance
                        </a>

                        @if($maintenance->status != 'completed')
                            <form action="{{ route('maintenances.complete', $maintenance->id) }}" method="POST" class="d-grid">
                                @csrf
                                <button type="submit" class="btn btn-success"
                                    onclick="return confirm('Are you sure you want to mark this maintenance as completed?')">
                                    <i class="bi bi-check-circle"></i> Mark as Completed
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('maintenances.destroy', $maintenance->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this maintenance record?')">
                                <i class="bi bi-trash"></i> Delete Maintenance
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection