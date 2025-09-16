@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Assignment Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('assignments.index') }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Assignments
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Assignment Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Asset:</strong> {{ $assignment->asset->name }} ({{ $assignment->asset->asset_tag }})
                            </p>
                            <p><strong>Assigned To:</strong> {{ $assignment->user->name }}</p>
                            <p><strong>Assigned Date:</strong>
                                {{ \Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Return Date:</strong>
                                {{ $assignment->return_date ? \Carbon\Carbon::parse($assignment->return_date)->format('M d, Y') : 'Not Returned' }}
                            </p>
                            <p><strong>Status:</strong>
                                <span class="badge {{ $assignment->return_date ? 'bg-success' : 'bg-info' }}">
                                    {{ $assignment->return_date ? 'Returned' : 'Active' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    @if($assignment->notes)
                        <div class="mt-3">
                            <strong>Notes:</strong>
                            <p class="mt-1">{{ $assignment->notes }}</p>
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
                        @if(!$assignment->return_date)
                            <form action="{{ route('assignments.return', $assignment->id) }}" method="POST" class="d-grid">
                                @csrf
                                <button type="submit" class="btn btn-warning"
                                    onclick="return confirm('Are you sure you want to mark this asset as returned?')">
                                    <i class="bi bi-arrow-return-left"></i> Mark as Returned
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('assignments.destroy', $assignment->id) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this assignment record?')">
                                <i class="bi bi-trash"></i> Delete Assignment
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection