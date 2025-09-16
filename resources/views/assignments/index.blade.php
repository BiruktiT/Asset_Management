@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Assignments Management</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('assignments.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle"></i> Assign Asset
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
                            <th>Assigned To</th>
                            <th>Assigned Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $assignment->asset->name }} ({{ $assignment->asset->asset_tag }})</td>
                                <td>{{ $assignment->user->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y') }}</td>
                                <td>{{ $assignment->return_date ? \Carbon\Carbon::parse($assignment->return_date)->format('M d, Y') : 'Not Returned' }}
                                </td>
                                <td>
                                    <span class="badge {{ $assignment->return_date ? 'bg-success' : 'bg-info' }}">
                                        {{ $assignment->return_date ? 'Returned' : 'Active' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        @if(!$assignment->return_date)
                                            <form action="{{ route('assignments.return', $assignment->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-warning"
                                                    onclick="return confirm('Are you sure you want to mark this asset as returned?')">
                                                    <i class="bi bi-arrow-return-left"></i> Return
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('assignments.destroy', $assignment->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this assignment record?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No assignments found. <a
                                        href="{{ route('assignments.create') }}">Create your first assignment</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection