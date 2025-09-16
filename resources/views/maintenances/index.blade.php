@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Maintenance Management</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('maintenances.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle"></i> Schedule Maintenance
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Asset</th>
                            <th>Description</th>
                            <th>Scheduled Date</th>
                            <th>Completion Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($maintenances as $maintenance)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $maintenance->asset->name }} ({{ $maintenance->asset->asset_tag }})</td>
                                <td>{{ \Illuminate\Support\Str::limit($maintenance->description, 50) }}</td>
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
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('maintenances.show', $maintenance->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <a href="{{ route('maintenances.edit', $maintenance->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        @if($maintenance->status != 'completed')
                                            <form action="{{ route('maintenances.complete', $maintenance->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Are you sure you want to mark this maintenance as completed?')">
                                                    <i class="bi bi-check-circle"></i> Complete
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('maintenances.destroy', $maintenance->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this maintenance record?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No maintenance records found. <a
                                        href="{{ route('maintenances.create') }}">Schedule your first maintenance</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection